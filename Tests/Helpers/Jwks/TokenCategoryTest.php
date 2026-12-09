<?php

declare(strict_types=1);

namespace Clerk\Backend\Tests\Helpers\Jwks;

use Clerk\Backend\Helpers\Jwks\AuthenticateRequest;
use Clerk\Backend\Helpers\Jwks\AuthenticateRequestOptions;
use Clerk\Backend\Helpers\Jwks\TokenTypes;
use Clerk\Backend\Helpers\Jwks\TokenVerificationErrorReason;
use Clerk\Backend\Helpers\Jwks\TokenVerificationException;
use Clerk\Backend\Helpers\Jwks\VerifyToken;
use Clerk\Backend\Helpers\Jwks\VerifyTokenOptions;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TokenCategoryTest extends TestCase
{
    public static function verifyTokenCases(): array
    {
        return [
            'session token' => [TokenTypes::SESSION_TOKEN_CATEGORY, true],
            'jwt template' => [TokenTypes::JWT_TEMPLATE_CATEGORY, true],
            'm2m token' => ['cl_B7d4PD333AAA', false],
            'id token' => ['cl_B7d4PD444AAA', false],
            'absent' => [null, false],
        ];
    }

    public static function authenticateRequestCases(): array
    {
        return [
            'session token' => [TokenTypes::SESSION_TOKEN_CATEGORY, true],
            'jwt template' => [TokenTypes::JWT_TEMPLATE_CATEGORY, false],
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
            $this->expectExceptionMessage(TokenVerificationErrorReason::$TOKEN_INVALID_CATEGORY->getMessage());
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
                $this->assertEquals(TokenVerificationErrorReason::$TOKEN_INVALID_CATEGORY, $state->getErrorReason());
            }
        }
    }

    public function test_category_is_checked_before_resolving_the_key(): void
    {
        [$token] = Utils::generateTokenKeyPair(keySize: 2048, category: 'cl_B7d4PD444AAA');

        $this->expectException(TokenVerificationException::class);
        $this->expectExceptionMessage(TokenVerificationErrorReason::$TOKEN_INVALID_CATEGORY->getMessage());

        VerifyToken::verifyToken($token, new VerifyTokenOptions(secretKey: 'sk_test_invalid', apiUrl: 'http://127.0.0.1:1'));
    }

    public function test_authenticate_request_checks_category_before_resolving_the_key(): void
    {
        [$token] = Utils::generateTokenKeyPair(keySize: 2048, category: TokenTypes::JWT_TEMPLATE_CATEGORY);

        $state = AuthenticateRequest::authenticateRequest(
            new Request('GET', 'http://localhost:3000', ['Authorization' => "Bearer {$token}"]),
            new AuthenticateRequestOptions(secretKey: 'sk_test_invalid'),
        );

        $this->assertTrue($state->isSignedOut());
        $this->assertEquals(TokenVerificationErrorReason::$TOKEN_INVALID_CATEGORY, $state->getErrorReason());
    }
}
