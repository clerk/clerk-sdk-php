<?php

declare(strict_types=1);

namespace Clerk\Backend\Tests\Helpers\Jwks;

use Clerk\Backend\Helpers\Jwks\AuthenticateRequest;
use Clerk\Backend\Helpers\Jwks\AuthenticateRequestException;
use Clerk\Backend\Helpers\Jwks\AuthenticateRequestOptions;
use Clerk\Backend\Helpers\Jwks\AuthErrorReason;
use Clerk\Backend\Helpers\Jwks\Cache;
use Clerk\Backend\Helpers\Jwks\TokenVerificationErrorReason;
use Clerk\Backend\Helpers\Jwks\VerifyToken;
use Clerk\Backend\Helpers\Jwks\VerifyTokenOptions;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\TestCase;

final class AuthenticateRequestTest extends TestCase
{
    private JwksHelpersFixture $fixture;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fixture = new JwksHelpersFixture();
    }

    public function test_authenticate_request_no_session_token()
    {
        $arOptions = new AuthenticateRequestOptions('sk_test_SecretKey');

        $request = new Request('GET', $this->fixture->requestUrl);
        $state = AuthenticateRequest::authenticateRequest($request, $arOptions);

        $this->assertTrue($state->isSignedOut());
        $this->assertEquals(AuthErrorReason::$SESSION_TOKEN_MISSING, $state->getErrorReason());
        $this->assertNull($state->getToken());
        $this->assertNull($state->getPayload());
    }

    public function test_authenticate_request_no_secret_key()
    {
        $this->expectException(AuthenticateRequestException::class);
        $this->expectExceptionMessage('Missing Clerk Secret Key.');

        new AuthenticateRequestOptions();
    }
    public function test_authenticate_request_jwt_key_falls_back_to_jwks_with_secret_key()
    {
        // GIVEN an RSA JWT key and a secret key, and an ES256 token whose key is in the JWKS.
        // AuthenticateRequestOptions has no API URL, so the JWKS cache for the default Backend
        // API is seeded instead of serving the JWKS.
        $secretKey = 'sk_test_'.bin2hex(random_bytes(8));
        [$token, , $ecJwk] = Utils::generateEs256TokenKeyPair();
        [, $rsaKey] = Utils::generateTokenKeyPair();
        $cacheKey = (new \ReflectionMethod(VerifyToken::class, 'jwkCacheKey'))->invoke(null, new VerifyTokenOptions(secretKey: $secretKey));
        $cache = new \ReflectionProperty(VerifyToken::class, 'jwkCache');
        if ($cache->getValue() === null) {
            $cache->setValue(null, new Cache());
        }
        $cache->getValue()->set($cacheKey, json_encode([$ecJwk], JSON_THROW_ON_ERROR));

        $request = new Request('GET', $this->fixture->requestUrl, ['Authorization' => "Bearer {$token}"]);
        $errorLog = ini_set('error_log', '/dev/null');
        try {
            $state = AuthenticateRequest::authenticateRequest($request, new AuthenticateRequestOptions(secretKey: $secretKey, jwtKey: $rsaKey));
        } finally {
            ini_set('error_log', $errorLog);
        }

        // THEN the secret key reaches the JWKS fallback and the token verifies
        $this->assertTrue($state->isSignedIn(), (string) $state->getErrorReason()?->getMessage());
        $this->assertEquals('Test', $state->getPayload()->name);
    }

    public function test_authenticate_request_jwt_key_fallback_jwks_unreachable_signed_out()
    {
        // GIVEN an RSA JWT key, a secret key, an ES256 token, and a Backend API that cannot be
        // reached (requests go through a proxy address where nothing listens)
        [$token] = Utils::generateEs256TokenKeyPair();
        [, $rsaKey] = Utils::generateTokenKeyPair();
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $proxy = 'http://'.stream_socket_get_name($socket, false);
        fclose($socket);

        $request = new Request('GET', $this->fixture->requestUrl, ['Authorization' => "Bearer {$token}"]);
        $options = new AuthenticateRequestOptions(secretKey: 'sk_test_'.bin2hex(random_bytes(8)), jwtKey: $rsaKey);
        $previousProxy = getenv('HTTPS_PROXY');
        $errorLog = ini_set('error_log', '/dev/null');
        putenv("HTTPS_PROXY={$proxy}");
        try {
            $state = AuthenticateRequest::authenticateRequest($request, $options);
        } finally {
            putenv($previousProxy === false ? 'HTTPS_PROXY' : "HTTPS_PROXY={$previousProxy}");
            ini_set('error_log', $errorLog);
        }

        // THEN the request is signed out instead of the network error escaping
        $this->assertTrue($state->isSignedOut());
        $this->assertSame(TokenVerificationErrorReason::$JWK_FAILED_TO_LOAD, $state->getErrorReason());
    }

    /**
     * @requires CLERK_SECRET_KEY
     * @requires CLERK_SESSION_TOKEN
     */
    public function test_authenticate_request_cookie()
    {
        Utils::skipIfEnvVarsNotSet($this, ['CLERK_SECRET_KEY', 'CLERK_SESSION_TOKEN']);

        $arOptions = new AuthenticateRequestOptions(
            secretKey: $this->fixture->secretKey,
            audiences: $this->fixture->audiences,
            authorizedParties: [$this->fixture->authorizedParty],
        );

        $request = new Request('GET', $this->fixture->requestUrl, [
            'Cookie' => "__session={$this->fixture->sessionToken}",
        ]);

        $state = AuthenticateRequest::authenticateRequest($request, $arOptions);

        Utils::assertState($this, $state, $this->fixture->sessionToken);
    }

    /**
     * @requires CLERK_SECRET_KEY
     * @requires CLERK_SESSION_TOKEN
     */
    public function test_authenticate_request_bearer()
    {
        Utils::skipIfEnvVarsNotSet($this, ['CLERK_SECRET_KEY', 'CLERK_SESSION_TOKEN']);

        $arOptions = new AuthenticateRequestOptions(
            secretKey: $this->fixture->secretKey,
            audiences: $this->fixture->audiences,
            authorizedParties: [$this->fixture->authorizedParty]
        );

        $request = new Request('GET', $this->fixture->requestUrl, [
            'Authorization' => 'Bearer '.$this->fixture->sessionToken,
        ]);

        $state = AuthenticateRequest::authenticateRequest($request, $arOptions);

        Utils::assertState($this, $state, $this->fixture->sessionToken);
    }

    public function test_authenticate_request_local()
    {
        Utils::skipIfEnvVarsNotSet($this, ['CLERK_JWT_KEY', 'CLERK_SESSION_TOKEN']);

        $arOptions = new AuthenticateRequestOptions(
            jwtKey: $this->fixture->jwtKey,
            audiences: $this->fixture->audiences,
            authorizedParties: [$this->fixture->authorizedParty],
        );

        $request = new Request('GET', $this->fixture->requestUrl, [
            'Authorization' => 'Bearer '.$this->fixture->sessionToken,
        ]);

        $state = AuthenticateRequest::authenticateRequest($request, $arOptions);

        Utils::assertState($this, $state, $this->fixture->sessionToken);
    }
}
