<?php

namespace Clerk\Backend\Helpers\Jwks;

use Exception;
use Firebase\JWT\BeforeValidException;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use phpseclib3\Crypt\PublicKeyLoader;
use stdClass;

class VerifyToken
{
    /** Session token algorithms that RSA keys can verify. */
    private const RSA_ALGORITHMS = ['RS256', 'RS384', 'RS512'];

    /** The only session token algorithm that EC keys can verify, on the P-256 curve. */
    private const EC_ALGORITHM = 'ES256';

    private static ?Cache $jwkCache = null;

    private static bool $warnedLocalKeyFallback = false;

    /**
     * Verifies the given JWT token.
     *
     * @param  string  $token  The JWT token to verify.
     * @param  VerifyTokenOptions  $options  The options to use for the verification.
     * @return stdClass The payload of the verified token.
     *
     * @throws TokenVerificationException If the token could not be verified.
     */
    public static function verifyToken(string $token, VerifyTokenOptions $options): stdClass
    {
        // Check if this is a machine token that needs API verification
        if (TokenTypes::isMachineToken($token)) {
            return self::verifyMachineToken($token, $options);
        }

        $key = $options->getJwtKey() !== null
            ? self::getLocalJwtKey($token, $options->getJwtKey(), $options)
            : self::getRemoteJwtKey($token, self::parseAlgorithm($token), $options);

        JWT::$leeway = $options->getClockSkewInMs() / 1000;

        try {
            $payload = JWT::decode($token, $key);
        } catch (ExpiredException $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_EXPIRED, $ex);
        } catch (BeforeValidException $ex) {
            // either the token is not yet eligle ('nbf' claim) or if it's not been created yet ('iat' claim)
            $payload = $ex->getPayload();

            if (isset($payload->nbf) && time() < $payload->nbf) {
                throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_NOT_ACTIVE_YET, $ex);
            }

            if (isset($payload->iat) && time() < $payload->iat) {
                throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_IAT_IN_THE_FUTURE, $ex);
            }

            throw $ex;

        } catch (SignatureInvalidException $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID_SIGNATURE, $ex);
        } catch (Exception $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID, $ex);
        }

        if ($options->getAudiences() !== null) {
            if (isset($payload->aud) && ! in_array($payload->aud, $options->getAudiences())) {
                throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID_AUDIENCE);
            }
        }

        if ($options->getAuthorizedParties() !== null && $options->getAuthorizedParties() !== []) {
            if (isset($payload->azp) && ! in_array($payload->azp, $options->getAuthorizedParties())) {
                throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID_AUTHORIZED_PARTIES);
            }
        }

        // Process organization claims if present
        if (isset($payload->v) && $payload->v === '2' && isset($payload->o) && is_object($payload->o)) {
            $orgClaims = $payload->o;

            // Add derived organization claims
            if (isset($orgClaims->id)) {
                $payload->org_id = $orgClaims->id;
            }
            if (isset($orgClaims->slg)) {
                $payload->org_slug = $orgClaims->slg;
            }
            if (isset($orgClaims->rol)) {
                $payload->org_role = $orgClaims->rol;
            }

            // Compute and add org_permissions if features and permissions are present
            if (isset($payload->fea) && isset($orgClaims->per) && isset($orgClaims->fpm)) {
                $features = explode(',', $payload->fea);
                $permissions = explode(',', $orgClaims->per);
                $mappings = explode(',', $orgClaims->fpm);

                $orgPermissions = [];
                for ($idx = 0; $idx < count($mappings); $idx++) {
                    $mapping = $mappings[$idx];
                    $featureParts = explode(':', $features[$idx]);

                    if (count($featureParts) !== 2) {
                        continue;
                    }

                    $scope = $featureParts[0];
                    $feature = $featureParts[1];

                    if (! str_contains($scope, 'o')) {
                        continue;
                    }

                    $binary = ltrim(decbin((int) $mapping), '0');
                    $reversedBinary = strrev($binary);

                    for ($i = 0; $i < strlen($reversedBinary); $i++) {
                        if ($reversedBinary[$i] === '1' && $i < count($permissions)) {
                            $orgPermissions[] = "org:{$feature}:{$permissions[$i]}";
                        }
                    }
                }

                if (! empty($orgPermissions)) {
                    $payload->org_permissions = $orgPermissions;
                }
            }
        }

        return $payload;
    }

    /**
     * Resolves the key for the pinned PEM public key (networkless verification).
     *
     * The pinned key decides which algorithms it can verify: an RSA key verifies RS256, RS384
     * and RS512, and a P-256 EC key verifies ES256 only. When the token is signed with an
     * algorithm the pinned key cannot verify (for example, an ES256 token with an RSA key pinned
     * before the instance started signing with ES256), verification falls back to the JWKS if a
     * secret key is configured, and fails otherwise.
     */
    private static function getLocalJwtKey(string $token, string $jwtKey, VerifyTokenOptions $options): Key
    {
        try {
            $publicKey = PublicKeyLoader::load($jwtKey)->toString('PKCS8');
        } catch (Exception $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_LOCAL_INVALID, $ex);
        }

        $opensslKey = openssl_pkey_get_public($publicKey);
        if ($opensslKey === false) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_LOCAL_INVALID);
        }
        $details = openssl_pkey_get_details($opensslKey);
        if ($details === false) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_LOCAL_INVALID);
        }

        $algorithms = match (true) {
            $details['type'] === OPENSSL_KEYTYPE_RSA => self::RSA_ALGORITHMS,
            $details['type'] === OPENSSL_KEYTYPE_EC && ($details['ec']['curve_name'] ?? null) === 'prime256v1' => [self::EC_ALGORITHM],
            default => throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_LOCAL_INVALID),
        };

        $alg = self::parseAlgorithm($token);
        if (in_array($alg, $algorithms, true)) {
            return new Key($opensslKey, $alg);
        }

        if ($options->getSecretKey() === null && $options->getMachineSecretKey() === null) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID_SIGNATURE);
        }

        if (! self::$warnedLocalKeyFallback) {
            self::$warnedLocalKeyFallback = true;
            error_log("Clerk: the configured JWT key cannot verify {$alg} session tokens, so they are verified against the JWKS instead. Update the JWT key from the Clerk Dashboard to keep verifying them without a network request.");
        }

        return self::getRemoteJwtKey($token, $alg, $options);
    }

    private static function getRemoteJwtKey(string $token, string $alg, VerifyTokenOptions $options): Key
    {
        $kid = self::parseKid($token);

        return self::keyFromJwk(self::findRemoteJwk($kid, $options), $alg);
    }

    /**
     * Finds the JWK for the given kid. The whole JWKS is cached per configuration; when a cached
     * JWKS does not contain the kid (for example, after a signing key was added), the JWKS is
     * fetched again once and replaces the cached one.
     *
     * @return array<string, mixed>
     */
    private static function findRemoteJwk(string $kid, VerifyTokenOptions $options): array
    {
        if (self::$jwkCache === null) {
            self::$jwkCache = new Cache();
        }

        $cacheKey = self::jwkCacheKey($options);

        if (! $options->getSkipJwksCache()) {
            $cachedKeys = self::$jwkCache->get($cacheKey);
            if ($cachedKeys !== null) {
                $jwk = self::findJwk(json_decode($cachedKeys, true), $kid);
                if ($jwk !== null) {
                    return $jwk;
                }
            }
        }

        $keys = self::fetchJwks($options);

        if (! $options->getSkipJwksCache()) {
            self::$jwkCache->set($cacheKey, json_encode($keys, JSON_THROW_ON_ERROR));
        }

        $jwk = self::findJwk($keys, $kid);
        if ($jwk === null) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_KID_MISMATCH);
        }

        return $jwk;
    }

    /**
     * @return ?array<string, mixed>
     */
    private static function findJwk(mixed $keys, string $kid): ?array
    {
        if (! is_array($keys)) {
            return null;
        }

        foreach ($keys as $key) {
            if (is_array($key) && ($key['kid'] ?? null) === $kid) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Builds the verification key for a JWK. The algorithm is bound by the key: an RSA JWK
     * verifies RS256, RS384 or RS512, a P-256 EC JWK verifies ES256 only, and a JWK that carries
     * "alg" verifies that algorithm only. A token whose algorithm the key does not permit fails
     * with an invalid signature.
     *
     * @param  array<string, mixed>  $jwk
     */
    private static function keyFromJwk(array $jwk, string $alg): Key
    {
        $compatible = match ($jwk['kty'] ?? null) {
            'RSA' => in_array($alg, self::RSA_ALGORITHMS, true),
            'EC' => $alg === self::EC_ALGORITHM && ($jwk['crv'] ?? null) === 'P-256',
            default => false,
        };
        if (! $compatible || (isset($jwk['alg']) && $jwk['alg'] !== $alg)) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID_SIGNATURE);
        }

        $requiredMembers = $jwk['kty'] === 'RSA' ? ['n', 'e'] : ['x', 'y'];
        foreach ($requiredMembers as $member) {
            if (! isset($jwk[$member]) || ! is_string($jwk[$member])) {
                throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_REMOTE_INVALID);
            }
        }

        try {
            $key = JWK::parseKey(['alg' => $alg] + $jwk);
        } catch (Exception $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_FAILED_TO_RESOLVE, $ex);
        }
        if ($key === null) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_FAILED_TO_RESOLVE);
        }

        return $key;
    }

    /**
     * Returns the token's "alg" header, rejecting algorithms Clerk session tokens are never
     * signed with (such as "none" or HS256).
     */
    private static function parseAlgorithm(string $token): string
    {
        $alg = self::parseHeader($token)->alg ?? null;
        if (! is_string($alg) || ! in_array($alg, [...self::RSA_ALGORITHMS, self::EC_ALGORITHM], true)) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID);
        }

        return $alg;
    }

    private static function parseKid(string $token): string
    {
        $kid = self::parseHeader($token)->kid ?? null;
        if (! is_string($kid)) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_KID_MISMATCH);
        }

        return $kid;
    }

    private static function parseHeader(string $token): stdClass
    {
        try {
            $header = JWT::jsonDecode(JWT::urlsafeB64Decode(explode('.', $token)[0]));
        } catch (Exception $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID, $ex);
        }
        if (! $header instanceof stdClass) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID);
        }

        return $header;
    }

    private static function jwkCacheKey(VerifyTokenOptions $options): string
    {
        $scope = json_encode([
            $options->getApiUrl(),
            $options->getApiVersion(),
            self::getJwksAuthKey($options),
        ], JSON_THROW_ON_ERROR);

        return hash('sha256', $scope);
    }

    private static function getJwksAuthKey(VerifyTokenOptions $options): string
    {
        if ($options->getSecretKey() === null && $options->getMachineSecretKey() === null) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$SECRET_KEY_MISSING);
        }

        // Use machine secret key if available, otherwise fall back to secret key
        return $options->getMachineSecretKey() ?? $options->getSecretKey();
    }

    /**
     * Fetches the JWKS keys. The response is decoded directly rather than through the generated
     * Jwks model, which does not carry the "y" coordinate of EC keys.
     *
     * @return array<mixed>
     */
    private static function fetchJwks(VerifyTokenOptions $options): array
    {
        $authKey = self::getJwksAuthKey($options);

        // Bounded so a slow Backend API cannot hold up the request being authenticated.
        $client = new Client(['connect_timeout' => 5, 'timeout' => 10]);
        try {
            $response = $client->request('GET', "{$options->getApiUrl()}/{$options->getApiVersion()}/jwks", [
                'headers' => [
                    'Authorization' => "Bearer {$authKey}",
                ],
            ]);
        } catch (GuzzleException $ex) {
            // An invalid secret key (4xx), a Backend API error (5xx) and a network failure all
            // mean the JWKS could not be loaded.
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_FAILED_TO_LOAD, $ex instanceof Exception ? $ex : null);
        }

        try {
            $jwks = json_decode((string) $response->getBody(), true, flags: JSON_THROW_ON_ERROR);
        } catch (Exception $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_FAILED_TO_LOAD, $ex);
        }

        if (! is_array($jwks)) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_FAILED_TO_LOAD);
        }

        if (! isset($jwks['keys']) || ! is_array($jwks['keys'])) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$JWK_REMOTE_INVALID);
        }

        return $jwks['keys'];
    }

    /**
     * Verifies machine tokens via API call to /m2m_tokens/verify endpoint.
     *
     * @param  string  $token  The machine token to verify.
     * @param  VerifyTokenOptions  $options  The options to use for the verification.
     * @return stdClass The payload of the verified token.
     *
     * @throws TokenVerificationException If the token could not be verified.
     */
    private static function verifyMachineToken(string $token, VerifyTokenOptions $options): stdClass
    {
        // Ensure we have either a secret key or machine secret key
        if ($options->getSecretKey() === null && $options->getMachineSecretKey() === null) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$SECRET_KEY_MISSING);
        }

        // Use machine secret key if available, otherwise fall back to secret key
        $authKey = $options->getMachineSecretKey() !== null
            ? $options->getMachineSecretKey()
            : $options->getSecretKey();

        $client = new Client();
        try {
            $response = $client->request('POST', "{$options->getApiUrl()}/{$options->getApiVersion()}/m2m_tokens/verify", [
                'headers' => [
                    'Authorization' => "Bearer {$authKey}",
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'token' => $token,
                ],
            ]);
        } catch (ClientException $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID, $ex);
        }

        try {
            $responseData = json_decode((string) $response->getBody(), true);
            if ($responseData === null) {
                throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID);
            }

            // Convert array to stdClass to match expected return type
            return (object) $responseData;
        } catch (Exception $ex) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$TOKEN_INVALID, $ex);
        }
    }
}
