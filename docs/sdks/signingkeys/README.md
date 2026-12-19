# SigningKeys

## Overview

### Available Operations

* [list](#list) - List signing keys
* [promote](#promote) - Promote a signing key
* [rollback](#rollback) - Roll back to a signing key
* [revoke](#revoke) - Revoke a signing key

## list

Returns a paginated list of the instance's active (`signing` and `verify_only`) signing keys, ordered newest first.
Revoked keys are excluded. Private key material is never returned.

### Example Usage

<!-- UsageSnippet language="php" operationID="ListSigningKeys" method="get" path="/signing_keys" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->signingKeys->list(
    limit: 10,
    offset: 0

);

if ($response->signingKeys !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                 | Type                                                                                                                                      | Required                                                                                                                                  | Description                                                                                                                               |
| ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| `limit`                                                                                                                                   | *?int*                                                                                                                                    | :heavy_minus_sign:                                                                                                                        | Applies a limit to the number of results returned.<br/>Can be used for paginating the results together with `offset`.                     |
| `offset`                                                                                                                                  | *?int*                                                                                                                                    | :heavy_minus_sign:                                                                                                                        | Skip the first `offset` results when paginating.<br/>Needs to be an integer greater or equal to zero.<br/>To be used in conjunction with `limit`. |

### Response

**[?Operations\ListSigningKeysResponse](../../Models/Operations/ListSigningKeysResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 403, 422  | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## promote

Promotes a `verify_only` signing key to `signing` so that it signs new tokens, demoting the previously active signing key to `verify_only`.
The demoted key continues to verify existing tokens until it is revoked.

Only promote a new key after all of your token verifiers and JWKS caches have fetched it; otherwise tokens signed by the promoted key may be rejected until caches refresh. The API does not enforce a wait because only you know when your verifiers have the new key.

### Example Usage

<!-- UsageSnippet language="php" operationID="PromoteSigningKey" method="post" path="/signing_keys/{signing_key_id}/promote" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->signingKeys->promote(
    signingKeyId: '<id>'
);

if ($response->signingKey !== null) {
    // handle response
}
```

### Parameters

| Parameter                             | Type                                  | Required                              | Description                           |
| ------------------------------------- | ------------------------------------- | ------------------------------------- | ------------------------------------- |
| `signingKeyId`                        | *string*                              | :heavy_check_mark:                    | The ID of the signing key to promote. |

### Response

**[?Operations\PromoteSigningKeyResponse](../../Models/Operations/PromoteSigningKeyResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 401, 403, 404, 409, 422 | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## rollback

Promotes a `verify_only` signing key back to `signing` as a rollback of a previous promotion, demoting the currently active signing key to `verify_only` without scheduling automatic revocation of the demoted key.

### Example Usage

<!-- UsageSnippet language="php" operationID="RollbackSigningKey" method="post" path="/signing_keys/{signing_key_id}/rollback" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->signingKeys->rollback(
    signingKeyId: '<id>'
);

if ($response->signingKey !== null) {
    // handle response
}
```

### Parameters

| Parameter                                  | Type                                       | Required                                   | Description                                |
| ------------------------------------------ | ------------------------------------------ | ------------------------------------------ | ------------------------------------------ |
| `signingKeyId`                             | *string*                                   | :heavy_check_mark:                         | The ID of the signing key to roll back to. |

### Response

**[?Operations\RollbackSigningKeyResponse](../../Models/Operations/RollbackSigningKeyResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 401, 403, 404, 409, 422 | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## revoke

Revokes a `verify_only` signing key so that it is no longer trusted for token verification or published in JWKS.
The currently active `signing` key cannot be revoked; promote another key first.

Only revoke a demoted key after all tokens signed with it have expired and no verifiers still rely on it. The API does not enforce a wait because only you know when your verifiers no longer need the old key.

### Example Usage

<!-- UsageSnippet language="php" operationID="RevokeSigningKey" method="post" path="/signing_keys/{signing_key_id}/revoke" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->signingKeys->revoke(
    signingKeyId: '<id>'
);

if ($response->signingKey !== null) {
    // handle response
}
```

### Parameters

| Parameter                            | Type                                 | Required                             | Description                          |
| ------------------------------------ | ------------------------------------ | ------------------------------------ | ------------------------------------ |
| `signingKeyId`                       | *string*                             | :heavy_check_mark:                   | The ID of the signing key to revoke. |

### Response

**[?Operations\RevokeSigningKeyResponse](../../Models/Operations/RevokeSigningKeyResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 401, 403, 404, 409, 422 | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |