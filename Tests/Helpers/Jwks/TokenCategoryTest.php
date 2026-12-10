<?php

declare(strict_types=1);

namespace Clerk\Backend\Tests\Helpers\Jwks;

use Clerk\Backend\Helpers\Jwks\AuthenticateRequest;
use Clerk\Backend\Helpers\Jwks\AuthenticateRequestOptions;
use Clerk\Backend\Helpers\Jwks\AuthErrorReason;
use Clerk\Backend\Helpers\Jwks\TokenVerificationErrorReason;
use Clerk\Backend\Helpers\Jwks\TokenVerificationException;
use Clerk\Backend\Helpers\Jwks\VerifyToken;
use Clerk\Backend\Helpers\Jwks\VerifyTokenOptions;
use Firebase\JWT\JWT;
use GuzzleHttp\Psr7\Request;
use InvalidArgumentException;
use phpseclib3\Crypt\RSA;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TokenCategoryTest extends TestCase
{
    public static function verifyTokenCases(): array
    {
        return [
            'session token' => ['cl_B7d4PD111AAA', true],
            'jwt template' => ['cl_B7d4PD222AAA', true],
            'm2m token' => ['cl_B7d4PD333AAA', false],
            'id token' => ['cl_B7d4PD444AAA', false],
            'absent' => [null, false],
        ];
    }

    public static function authenticateRequestCases(): array
    {
        return [
            'session token' => ['cl_B7d4PD111AAA', true],
            'jwt template' => ['cl_B7d4PD222AAA', false],
            'm2m token' => ['cl_B7d4PD333AAA', false],
            'id token' => ['cl_B7d4PD444AAA', false],
            'absent' => [null, false],
        ];
    }

    #[DataProvider('verifyTokenCases')]
    public function test_verify_token_category(?string $category, bool $accepted): void
    {
        [$token, $jwtKey] = Utils::generateTokenKeyPair(keySize: 2048, category: $category);

        if (! $accepted) {
            $this->expectException(TokenVerificationException::class);
            $this->expectExceptionMessage(TokenVerificationErrorReason::$TOKEN_INVALID->getMessage());
        }

        $payload = VerifyToken::verifyToken($token, new VerifyTokenOptions(jwtKey: $jwtKey));

        $this->assertEquals('Test', $payload->name);
    }

    #[DataProvider('authenticateRequestCases')]
    public function test_authenticate_request_category(?string $category, bool $accepted): void
    {
        [$token, $jwtKey] = Utils::generateTokenKeyPair(keySize: 2048, category: $category);

        foreach (['Authorization' => "Bearer {$token}", 'Cookie' => "__session={$token}"] as $name => $value) {
            $state = AuthenticateRequest::authenticateRequest(
                new Request('GET', 'http://localhost:3000', [$name => $value]),
                new AuthenticateRequestOptions(jwtKey: $jwtKey),
            );

            $this->assertSame($accepted, $state->isSignedIn());
            if (! $accepted) {
                $this->assertEquals(AuthErrorReason::$TOKEN_TYPE_MISMATCH, $state->getErrorReason());
            }
        }
    }

    public function test_category_is_checked_before_resolving_the_key(): void
    {
        [$token] = Utils::generateTokenKeyPair(keySize: 2048, category: 'cl_B7d4PD444AAA');

        $this->expectException(TokenVerificationException::class);
        $this->expectExceptionMessage(TokenVerificationErrorReason::$TOKEN_INVALID->getMessage());

        VerifyToken::verifyToken($token, new VerifyTokenOptions(secretKey: 'sk_test_invalid', apiUrl: 'http://127.0.0.1:1'));
    }

    public function test_authenticate_request_checks_category_before_resolving_the_key(): void
    {
        [$token] = Utils::generateTokenKeyPair(keySize: 2048, category: 'cl_B7d4PD222AAA');

        $state = AuthenticateRequest::authenticateRequest(
            new Request('GET', 'http://localhost:3000', ['Authorization' => "Bearer {$token}"]),
            new AuthenticateRequestOptions(secretKey: 'sk_test_invalid'),
        );

        $this->assertTrue($state->isSignedOut());
        $this->assertEquals(AuthErrorReason::$TOKEN_TYPE_MISMATCH, $state->getErrorReason());
    }

    public static function malformedHeaderCases(): array
    {
        return [
            'array header' => ['["cl_B7d4PD111AAA"]', 'token-invalid', 'token-invalid'],
            'null header' => ['null', 'token-invalid', 'token-invalid'],
            'string header' => ['"cl_B7d4PD111AAA"', 'token-invalid', 'token-invalid'],
            'numeric cat' => ['{"alg":"RS256","typ":"JWT","cat":111}', 'token-invalid', 'token-type-mismatch'],
            'array cat' => ['{"alg":"RS256","typ":"JWT","cat":["cl_B7d4PD111AAA"]}', 'token-invalid', 'token-type-mismatch'],
        ];
    }

    #[DataProvider('malformedHeaderCases')]
    public function test_verify_token_rejects_malformed_header(string $header, string $reason, string $_requestReason): void
    {
        [$token, $jwtKey] = self::tokenWithHeader($header);

        try {
            VerifyToken::verifyToken($token, new VerifyTokenOptions(jwtKey: $jwtKey));
            $this->fail('Expected TokenVerificationException');
        } catch (TokenVerificationException $e) {
            $this->assertSame($reason, $e->getReason()->getId());
        }
    }

    #[DataProvider('malformedHeaderCases')]
    public function test_authenticate_request_rejects_malformed_header(string $header, string $_verifyReason, string $reason): void
    {
        [$token, $jwtKey] = self::tokenWithHeader($header);

        $state = AuthenticateRequest::authenticateRequest(
            new Request('GET', 'http://localhost:3000', ['Authorization' => "Bearer {$token}"]),
            new AuthenticateRequestOptions(jwtKey: $jwtKey),
        );

        $this->assertTrue($state->isSignedOut());
        $this->assertSame($reason, $state->getErrorReason()?->getId());
    }

    public static function segmentCountCases(): array
    {
        [$token] = Utils::generateTokenKeyPair(keySize: 2048);
        [$header, $payload, $signature] = explode('.', $token);

        return [
            'header only' => [$header],
            'two segments' => ["{$header}.{$payload}"],
            'four segments' => ["{$header}.{$payload}.{$signature}.{$signature}"],
        ];
    }

    #[DataProvider('segmentCountCases')]
    public function test_verify_token_rejects_wrong_segment_count(string $token): void
    {
        $this->expectException(TokenVerificationException::class);
        $this->expectExceptionMessage(TokenVerificationErrorReason::$TOKEN_INVALID->getMessage());

        VerifyToken::verifyToken($token, new VerifyTokenOptions(secretKey: 'sk_test_invalid', apiUrl: 'http://127.0.0.1:1'));
    }

    #[DataProvider('segmentCountCases')]
    public function test_authenticate_request_rejects_wrong_segment_count(string $token): void
    {
        $state = AuthenticateRequest::authenticateRequest(
            new Request('GET', 'http://localhost:3000', ['Authorization' => "Bearer {$token}"]),
            new AuthenticateRequestOptions(secretKey: 'sk_test_invalid'),
        );

        $this->assertTrue($state->isSignedOut());
        $this->assertEquals(TokenVerificationErrorReason::$TOKEN_INVALID, $state->getErrorReason());
    }

    public static function missingClaimCases(): array
    {
        $exp = (new \DateTimeImmutable('+1 minute'))->getTimestamp();

        return [
            'handshake' => [['handshake' => ['__session=abc; Path=/; Secure; SameSite=Lax']]],
            'no sub' => [['exp' => $exp, 'name' => 'Test']],
            'no exp' => [['sub' => 'user_123', 'name' => 'Test']],
            'non-string sub' => [['sub' => 123, 'exp' => $exp, 'name' => 'Test']],
        ];
    }

    #[DataProvider('missingClaimCases')]
    public function test_verify_token_requires_sub_and_exp(array $payload): void
    {
        [$token, $jwtKey] = self::signedToken($payload);

        $this->expectException(TokenVerificationException::class);
        $this->expectExceptionMessage(TokenVerificationErrorReason::$TOKEN_INVALID->getMessage());

        VerifyToken::verifyToken($token, new VerifyTokenOptions(jwtKey: $jwtKey));
    }

    #[DataProvider('missingClaimCases')]
    public function test_authenticate_request_requires_sub_and_exp(array $payload): void
    {
        [$token, $jwtKey] = self::signedToken($payload);

        foreach (['Authorization' => "Bearer {$token}", 'Cookie' => "__session={$token}"] as $name => $value) {
            $state = AuthenticateRequest::authenticateRequest(
                new Request('GET', 'http://localhost:3000', [$name => $value]),
                new AuthenticateRequestOptions(jwtKey: $jwtKey),
            );

            $this->assertTrue($state->isSignedOut());
            $this->assertEquals(TokenVerificationErrorReason::$TOKEN_INVALID, $state->getErrorReason());
        }
    }

    public function test_authenticate_request_skips_category_check_for_machine_tokens(): void
    {
        try {
            $state = AuthenticateRequest::authenticateRequest(
                new Request('GET', 'http://localhost:3000', ['Authorization' => 'Bearer mt_1234567890abcdefghijklmnopqrst']),
                new AuthenticateRequestOptions(secretKey: "sk_test_\n"),
            );
            $reason = $state->getErrorReason()?->getId();
        } catch (InvalidArgumentException) {
            $reason = null;
        }

        $this->assertNotContains($reason, ['token-invalid', 'token-type-mismatch']);
    }

    public static function prefixedTokenCases(): array
    {
        [$sessionToken] = Utils::generateTokenKeyPair(keySize: 2048);

        return [
            'oauth token' => ['oat_1234567890abcdefghijklmnopqrst'],
            'api key' => ['ak_1234567890abcdefghijklmnopqrst'],
            'oauth prefixed session token' => ["oat_{$sessionToken}"],
            'api key prefixed session token' => ["ak_{$sessionToken}"],
        ];
    }

    #[DataProvider('prefixedTokenCases')]
    public function test_authenticate_request_does_not_sign_in_prefixed_tokens(string $token): void
    {
        [, $jwtKey] = Utils::generateTokenKeyPair(keySize: 2048);

        $state = AuthenticateRequest::authenticateRequest(
            new Request('GET', 'http://localhost:3000', ['Authorization' => "Bearer {$token}"]),
            new AuthenticateRequestOptions(jwtKey: $jwtKey, acceptsToken: ['any']),
        );

        $this->assertTrue($state->isSignedOut());
        $this->assertEquals(TokenVerificationErrorReason::$TOKEN_INVALID, $state->getErrorReason());
    }

    private static function signedToken(array $payload): array
    {
        $privateKey = RSA::createKey(2048)->withPadding(RSA::SIGNATURE_PKCS1);
        $token = JWT::encode($payload, $privateKey, 'RS256', 'ins_abcdefghijklmnopqrstuvwxyz0', ['cat' => 'cl_B7d4PD111AAA']);

        return [$token, $privateKey->getPublicKey()->toString('PKCS8')];
    }

    private static function tokenWithHeader(string $header): array
    {
        [$token, $jwtKey] = Utils::generateTokenKeyPair(keySize: 2048);
        [, $payload, $signature] = explode('.', $token);

        return [JWT::urlsafeB64Encode($header).".{$payload}.{$signature}", $jwtKey];
    }
}
