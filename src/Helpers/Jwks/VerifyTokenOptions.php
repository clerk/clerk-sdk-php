<?php

namespace Clerk\Backend\Helpers\Jwks;

class VerifyTokenOptions
{
    private const DEFAULT_CLOCK_SKEW_MS = 5000;
    private const DEFAULT_API_URL = 'https://api.clerk.com';
    private const DEFAULT_API_VERSION = 'v1';

    private ?string $secretKey;
    private ?string $machineSecretKey;
    private ?string $jwtKey;
    /** @var ?array<string> */
    private ?array $audiences;
    /** @var ?array<string> */
    private ?array $authorizedParties;
    private int $clockSkewInMs;
    private string $apiUrl;
    private string $apiVersion;
    private bool $skipJwksCache;
    /**
     * Options to configure VerifyToken::verifyToken.
     *
     * @param  ?string  $secretKey  The Clerk secret key from the API Keys page in the Clerk Dashboard. (Optional)
     * @param  ?string  $machineSecretKey  The Machine secret key for verifying M2M tokens. (Optional)
     * @param  ?string  $jwtKey  PEM Public String (RSA, or EC on the P-256 curve) used to verify the session token in a networkless manner. When it cannot verify the token's algorithm and a secret key is set, the JWKS is used instead. (Optional)
     * @param  ?array<string>  $audiences  A list of audiences to verify against.
     * @param  ?array<string>  $authorizedParties  An allowlist of origins to verify against.
     * @param  ?int  $clockSkewInMs  Allowed time difference (in milliseconds) between the Clerk server (which generates the token) and the clock of the user's application server when validating a token. Defaults to 5000 ms.
     * @param  ?string  $apiUrl  The Clerk Backend API endpoint. Defaults to 'https://api.clerk.com'
     * @param  ?string  $apiVersion  The version passed to the Clerk API. Defaults to 'v1'
     * @param  ?bool  $skipJwksCache  Whether to skip the JWKS cache. Defaults to false.
     * @throws TokenVerificationException
     */
    public function __construct(
        ?string $secretKey = null,
        ?string $machineSecretKey = null,
        ?string $jwtKey = null,
        ?array $audiences = null,
        ?array $authorizedParties = null,
        ?int $clockSkewInMs = self::DEFAULT_CLOCK_SKEW_MS,
        ?string $apiUrl = self::DEFAULT_API_URL,
        ?string $apiVersion = self::DEFAULT_API_VERSION,
        ?bool $skipJwksCache = false
    ) {
        if (empty($secretKey) && empty($machineSecretKey) && empty($jwtKey)) {
            throw new TokenVerificationException(TokenVerificationErrorReason::$SECRET_KEY_MISSING);
        }

        $this->secretKey = $secretKey;
        $this->machineSecretKey = $machineSecretKey;
        $this->jwtKey = $jwtKey;
        $this->audiences = $audiences;
        $this->authorizedParties = $authorizedParties;
        $this->clockSkewInMs = $clockSkewInMs;
        $this->apiUrl = $apiUrl;
        $this->apiVersion = $apiVersion;
        $this->skipJwksCache = $skipJwksCache;
    }

    public function getSecretKey(): ?string
    {
        return $this->secretKey;
    }

    public function getMachineSecretKey(): ?string
    {
        return $this->machineSecretKey;
    }

    public function getJwtKey(): ?string
    {
        return $this->jwtKey;
    }

    /**
     * @return ?array<string>
     */
    public function getAudiences(): ?array
    {
        return $this->audiences;
    }

    /**
     * @return ?array<string>
     */
    public function getAuthorizedParties(): ?array
    {
        return $this->authorizedParties;
    }

    public function getClockSkewInMs(): int
    {
        return $this->clockSkewInMs;
    }

    public function getApiUrl(): string
    {
        return $this->apiUrl;
    }

    public function getApiVersion(): string
    {
        return $this->apiVersion;
    }

    /**
     * @return bool
     */
    public function getSkipJwksCache(): bool
    {
        return $this->skipJwksCache;
    }
}
