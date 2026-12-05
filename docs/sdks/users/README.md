# Users

## Overview

### Available Operations

* [list](#list) - List all users
* [create](#create) - Create a new user
* [count](#count) - Count users
* [get](#get) - Retrieve a user
* [update](#update) - Update a user
* [delete](#delete) - Delete a user
* [ban](#ban) - Ban a user
* [unban](#unban) - Unban a user
* [bulkBan](#bulkban) - Ban multiple users
* [bulkUnban](#bulkunban) - Unban multiple users
* [lock](#lock) - Lock a user
* [unlock](#unlock) - Unlock a user
* [merge](#merge) - Merge another user into this user
* [setProfileImage](#setprofileimage) - Set user profile image
* [deleteProfileImage](#deleteprofileimage) - Delete user profile image
* [updateMetadata](#updatemetadata) - Merge and update a user's metadata
* [replaceMetadata](#replacemetadata) - Replace a user's metadata
* [getBillingSubscription](#getbillingsubscription) - Retrieve a user's billing subscription
* [getBillingCreditBalance](#getbillingcreditbalance) - Retrieve a user's credit balance
* [adjustBillingCreditBalance](#adjustbillingcreditbalance) - Adjust a user's credit balance
* [getOAuthAccessToken](#getoauthaccesstoken) - Retrieve the OAuth access token of a user
* [getOrganizationMemberships](#getorganizationmemberships) - Retrieve all memberships for a user
* [getOrganizationInvitations](#getorganizationinvitations) - Retrieve all invitations for a user
* [removePassword](#removepassword) - Remove a user's password
* [verifyPassword](#verifypassword) - Verify the password of a user
* [verifyTotp](#verifytotp) - Verify a TOTP or backup code for a user
* [disableMfa](#disablemfa) - Disable a user's MFA methods
* [deleteBackupCodes](#deletebackupcodes) - Disable all user's Backup codes
* [deletePasskey](#deletepasskey) - Delete a user passkey
* [~~listTrustedDevices~~](#listtrusteddevices) - List a user's trusted devices :warning: **Deprecated**
* [~~revokeTrustedDevice~~](#revoketrusteddevice) - Revoke a user's trusted device :warning: **Deprecated**
* [listBiometricCredentials](#listbiometriccredentials) - List a user's biometric credentials
* [revokeBiometricCredential](#revokebiometriccredential) - Revoke a user's biometric credential
* [deleteWeb3Wallet](#deleteweb3wallet) - Delete a user web3 wallet
* [deleteTOTP](#deletetotp) - Delete all the user's TOTPs
* [deleteExternalAccount](#deleteexternalaccount) - Delete External Account
* [setPasswordCompromised](#setpasswordcompromised) - Set a user's password as compromised
* [unsetPasswordCompromised](#unsetpasswordcompromised) - Unset a user's password as compromised
* [getInstanceOrganizationMemberships](#getinstanceorganizationmemberships) - Get a list of all organization memberships within an instance.

## list

Returns a list of all users.
The users are returned sorted by creation date, with the newest users appearing first.

To walk more than a few pages, paginate with `starting_after` rather than `offset`.
A cursor page costs the same no matter how far into the list it sits, while a large `offset`
has to walk and discard every row before it, so it gets progressively slower and eventually
times out. Cursor pagination requires the `created_at` ordering, which is the default.

### Example Usage

<!-- UsageSnippet language="php" operationID="GetUserList" method="get" path="/users" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$request = new Operations\GetUserListRequest(
    lastActiveAtBefore: 1700690400000,
    lastActiveAtAfter: 1700690400000,
    lastActiveAtSince: 1700690400000,
    createdAtBefore: 1730160000000,
    createdAtAfter: 1730160000000,
    lastSignInAtBefore: 1700690400000,
    lastSignInAtAfter: 1700690400000,
);

$response = $sdk->users->list(
    request: $request
);

if ($response->userListOrCursorPage !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                      | Type                                                                           | Required                                                                       | Description                                                                    |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ |
| `$request`                                                                     | [Operations\GetUserListRequest](../../Models/Operations/GetUserListRequest.md) | :heavy_check_mark:                                                             | The request object to use for the request.                                     |

### Response

**[?Operations\GetUserListResponse](../../Models/Operations/GetUserListResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 403, 422  | application/json    |
| Errors\ClerkErrors  | 503                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## create

Creates a new user. Your user management settings determine how you should setup your user model.

By default, any email address and phone number created using this method is marked as verified. Use the `email_address_identification_status` and `phone_number_identification_status` arrays to instead create some or all of them as reserved (unverified but usable for sign-in and locked so no other user can claim them).

Note: If you are performing a migration, check out our guide on [zero downtime migrations](https://clerk.com/docs/deployments/migrate-overview).

The following rate limit rules apply to this endpoint: 1000 requests per 10 seconds for production instances and 100 requests per 10 seconds for development instances

### Example Usage

<!-- UsageSnippet language="php" operationID="CreateUser" method="post" path="/users" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$request = new Operations\CreateUserRequestBody();

$response = $sdk->users->create(
    request: $request
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                            | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `$request`                                                                           | [Operations\CreateUserRequestBody](../../Models/Operations/CreateUserRequestBody.md) | :heavy_check_mark:                                                                   | The request object to use for the request.                                           |

### Response

**[?Operations\CreateUserResponse](../../Models/Operations/CreateUserResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 400, 401, 402, 403, 422 | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## count

Returns a total count of all users that match the given filtering criteria.

### Example Usage

<!-- UsageSnippet language="php" operationID="GetUsersCount" method="get" path="/users/count" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$request = new Operations\GetUsersCountRequest(
    lastActiveAtBefore: 1700690400000,
    lastActiveAtAfter: 1700690400000,
    lastActiveAtSince: 1700690400000,
    createdAtBefore: 1730160000000,
    createdAtAfter: 1730160000000,
    lastSignInAtBefore: 1700690400000,
    lastSignInAtAfter: 1700690400000,
);

$response = $sdk->users->count(
    request: $request
);

if ($response->totalCount !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                          | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `$request`                                                                         | [Operations\GetUsersCountRequest](../../Models/Operations/GetUsersCountRequest.md) | :heavy_check_mark:                                                                 | The request object to use for the request.                                         |

### Response

**[?Operations\GetUsersCountResponse](../../Models/Operations/GetUsersCountResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 422                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## get

Retrieve the details of a user

### Example Usage

<!-- UsageSnippet language="php" operationID="GetUser" method="get" path="/users/{user_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->get(
    userId: '<id>'
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                 | Type                                                                                                                      | Required                                                                                                                  | Description                                                                                                               |
| ------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- |
| `userId`                                                                                                                  | *string*                                                                                                                  | :heavy_check_mark:                                                                                                        | The ID of the user to retrieve                                                                                            |
| `includeDirectoryData`                                                                                                    | *?bool*                                                                                                                   | :heavy_minus_sign:                                                                                                        | When `true`, the user includes `directories`, their Directory Sync links and the groups they<br/>belong to in each directory. |

### Response

**[?Operations\GetUserResponse](../../Models/Operations/GetUserResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 404, 422  | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## update

Update a user's attributes.

You can set the user's primary contact identifiers (email address and phone numbers) by updating the `primary_email_address_id` and `primary_phone_number_id` attributes respectively.
Both IDs should correspond to verified identifications that belong to the user.

You can remove a user's username by setting the username attribute to null or the blank string "".

As of API version 2026-05-12, this endpoint no longer accepts `public_metadata`, `private_metadata`, or `unsafe_metadata`.
Use `PATCH /v1/users/{user_id}/metadata` to merge updates into existing metadata, or `PUT /v1/users/{user_id}/metadata` to replace a metadata field entirely.

### Example Usage

<!-- UsageSnippet language="php" operationID="UpdateUser" method="patch" path="/users/{user_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$requestBody = new Operations\UpdateUserRequestBody();

$response = $sdk->users->update(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                            | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `userId`                                                                             | *string*                                                                             | :heavy_check_mark:                                                                   | The ID of the user to update                                                         |
| `requestBody`                                                                        | [Operations\UpdateUserRequestBody](../../Models/Operations/UpdateUserRequestBody.md) | :heavy_check_mark:                                                                   | N/A                                                                                  |

### Response

**[?Operations\UpdateUserResponse](../../Models/Operations/UpdateUserResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 400, 401, 404, 409, 422 | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## delete

Delete the specified user

### Example Usage

<!-- UsageSnippet language="php" operationID="DeleteUser" method="delete" path="/users/{user_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->delete(
    userId: '<id>'
);

if ($response->deletedObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                    | Type                         | Required                     | Description                  |
| ---------------------------- | ---------------------------- | ---------------------------- | ---------------------------- |
| `userId`                     | *string*                     | :heavy_check_mark:           | The ID of the user to delete |

### Response

**[?Operations\DeleteUserResponse](../../Models/Operations/DeleteUserResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 404       | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## ban

Marks the given user as banned, which means that all their sessions and OAuth grants are revoked and they are not allowed to sign in again. Revoked OAuth grants are not restored if the user is unbanned.

### Example Usage

<!-- UsageSnippet language="php" operationID="BanUser" method="post" path="/users/{user_id}/ban" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->ban(
    userId: '<id>'
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                 | Type                      | Required                  | Description               |
| ------------------------- | ------------------------- | ------------------------- | ------------------------- |
| `userId`                  | *string*                  | :heavy_check_mark:        | The ID of the user to ban |

### Response

**[?Operations\BanUserResponse](../../Models/Operations/BanUserResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 402                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## unban

Removes the ban mark from the given user.

### Example Usage

<!-- UsageSnippet language="php" operationID="UnbanUser" method="post" path="/users/{user_id}/unban" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->unban(
    userId: '<id>'
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                   | Type                        | Required                    | Description                 |
| --------------------------- | --------------------------- | --------------------------- | --------------------------- |
| `userId`                    | *string*                    | :heavy_check_mark:          | The ID of the user to unban |

### Response

**[?Operations\UnbanUserResponse](../../Models/Operations/UnbanUserResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 402                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## bulkBan

Marks multiple users as banned, which means that all their sessions are revoked and they are not allowed to sign in again.

### Example Usage

<!-- UsageSnippet language="php" operationID="UsersBan" method="post" path="/users/ban" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$request = new Operations\UsersBanRequestBody(
    userIds: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->users->bulkBan(
    request: $request
);

if ($response->userList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                        | Type                                                                             | Required                                                                         | Description                                                                      |
| -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| `$request`                                                                       | [Operations\UsersBanRequestBody](../../Models/Operations/UsersBanRequestBody.md) | :heavy_check_mark:                                                               | The request object to use for the request.                                       |

### Response

**[?Operations\UsersBanResponse](../../Models/Operations/UsersBanResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 402            | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## bulkUnban

Removes the ban mark from multiple users.

### Example Usage

<!-- UsageSnippet language="php" operationID="UsersUnban" method="post" path="/users/unban" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$request = new Operations\UsersUnbanRequestBody(
    userIds: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->users->bulkUnban(
    request: $request
);

if ($response->userList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                            | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `$request`                                                                           | [Operations\UsersUnbanRequestBody](../../Models/Operations/UsersUnbanRequestBody.md) | :heavy_check_mark:                                                                   | The request object to use for the request.                                           |

### Response

**[?Operations\UsersUnbanResponse](../../Models/Operations/UsersUnbanResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 402            | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## lock

Marks the given user as locked, which means they are not allowed to sign in again until the lock expires.
Lock duration can be configured in the instance's restrictions settings.

### Example Usage

<!-- UsageSnippet language="php" operationID="LockUser" method="post" path="/users/{user_id}/lock" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->lock(
    userId: '<id>'
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                  | Type                       | Required                   | Description                |
| -------------------------- | -------------------------- | -------------------------- | -------------------------- |
| `userId`                   | *string*                   | :heavy_check_mark:         | The ID of the user to lock |

### Response

**[?Operations\LockUserResponse](../../Models/Operations/LockUserResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## unlock

Removes the lock from the given user.

### Example Usage

<!-- UsageSnippet language="php" operationID="UnlockUser" method="post" path="/users/{user_id}/unlock" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->unlock(
    userId: '<id>'
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                    | Type                         | Required                     | Description                  |
| ---------------------------- | ---------------------------- | ---------------------------- | ---------------------------- |
| `userId`                     | *string*                     | :heavy_check_mark:           | The ID of the user to unlock |

### Response

**[?Operations\UnlockUserResponse](../../Models/Operations/UnlockUserResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## merge

Moves the identifications, connected accounts, passkeys, TOTP, backup codes, organization
memberships, membership requests, suggestions and metadata of the user in `from_user_id` onto the
user in the path, then deletes the `from_user_id` user.
Where both users have a value, the user in the path keeps its own. First and last name, profile
image, `external_id`, and the password are taken from the `from_user_id` user only where the user in
the path has none, so if it has no password, the `from_user_id` user's password signs in to it
afterwards. When both users have the same
identifier, the verified copy is kept. The `from_user_id` user's sessions are revoked.
With `dry_run`, the merge is computed and returned but nothing is changed.

A merge cannot be undone. The response's `deleted_user` is the `from_user_id` user as it was before
the merge, so store it if you may need it. It does not include passwords, TOTP secrets, backup codes,
passkeys or connected-account tokens, which cannot be restored. Use `dry_run` to preview a merge.

The merge sends a `user.merged` webhook alongside `user.updated` and `user.deleted`. Webhooks are not
delivered in order, so `user.updated` (the user now owning the `from_user_id` user's emails) can arrive
before `user.deleted`; handle `user.merged` by moving the `from_user_id` user's data to the user rather
than relying on that order. Moved organization memberships keep their ID, so their
`organizationMembership.updated` webhook carries the same membership ID with a different user.

Some users cannot be merged. The request then fails with a 409 `user_merge_not_allowed` error whose
`meta.reasons` lists every reason that applies:
- `user_banned`, `from_user_banned`: either user is banned.
- `user_directory_managed`, `from_user_directory_managed`: either user is linked to a SCIM directory.
- `from_user_enterprise_account`: the `from_user_id` user has a SAML or enterprise SSO account.
- `from_user_billing_payer`: the `from_user_id` user is a billing payer.
- `from_user_student_pack`: the `from_user_id` user has claimed a student pack.
- `too_many_resources`: the users have too many identifications and organization memberships, requests
  and suggestions combined to merge in one request. This reason is returned on its own.
- `same_user`: `from_user_id` is the user in the path.

### Example Usage

<!-- UsageSnippet language="php" operationID="MergeUser" method="post" path="/users/{user_id}/merge" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$requestBody = new Operations\MergeUserRequestBody(
    fromUserId: '<id>',
);

$response = $sdk->users->merge(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                          | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `userId`                                                                           | *string*                                                                           | :heavy_check_mark:                                                                 | The ID of the user that remains after the merge                                    |
| `requestBody`                                                                      | [Operations\MergeUserRequestBody](../../Models/Operations/MergeUserRequestBody.md) | :heavy_check_mark:                                                                 | N/A                                                                                |

### Response

**[?Operations\MergeUserResponse](../../Models/Operations/MergeUserResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 404, 409, 422  | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## setProfileImage

Update a user's profile image

### Example Usage

<!-- UsageSnippet language="php" operationID="SetUserProfileImage" method="post" path="/users/{user_id}/profile_image" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$requestBody = new Operations\SetUserProfileImageRequestBody();

$response = $sdk->users->setProfileImage(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `userId`                                                                                               | *string*                                                                                               | :heavy_check_mark:                                                                                     | The ID of the user to update the profile image for                                                     |
| `requestBody`                                                                                          | [Operations\SetUserProfileImageRequestBody](../../Models/Operations/SetUserProfileImageRequestBody.md) | :heavy_check_mark:                                                                                     | N/A                                                                                                    |

### Response

**[?Operations\SetUserProfileImageResponse](../../Models/Operations/SetUserProfileImageResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 404       | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## deleteProfileImage

Delete a user's profile image

### Example Usage

<!-- UsageSnippet language="php" operationID="DeleteUserProfileImage" method="delete" path="/users/{user_id}/profile_image" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->deleteProfileImage(
    userId: '<id>'
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                          | Type                                               | Required                                           | Description                                        |
| -------------------------------------------------- | -------------------------------------------------- | -------------------------------------------------- | -------------------------------------------------- |
| `userId`                                           | *string*                                           | :heavy_check_mark:                                 | The ID of the user to delete the profile image for |

### Response

**[?Operations\DeleteUserProfileImageResponse](../../Models/Operations/DeleteUserProfileImageResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 404                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## updateMetadata

Update a user's metadata attributes by merging existing values with the provided parameters.

This endpoint behaves differently than the *Update a user* endpoint.
Metadata values will not be replaced entirely.
Instead, a deep merge will be performed.
Deep means that any nested JSON objects will be merged as well.

You can remove metadata keys at any level by setting their value to `null`.

### Example Usage

<!-- UsageSnippet language="php" operationID="UpdateUserMetadata" method="patch" path="/users/{user_id}/metadata" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->updateMetadata(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                             | Type                                                                                                  | Required                                                                                              | Description                                                                                           |
| ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `userId`                                                                                              | *string*                                                                                              | :heavy_check_mark:                                                                                    | The ID of the user whose metadata will be updated and merged                                          |
| `requestBody`                                                                                         | [?Operations\UpdateUserMetadataRequestBody](../../Models/Operations/UpdateUserMetadataRequestBody.md) | :heavy_minus_sign:                                                                                    | N/A                                                                                                   |

### Response

**[?Operations\UpdateUserMetadataResponse](../../Models/Operations/UpdateUserMetadataResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 404, 422  | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## replaceMetadata

Replace a user's metadata attributes with the provided values.

Unlike `PATCH /v1/users/{user_id}/metadata` (merge semantics), this endpoint
replaces the supplied metadata fields entirely — the prior contents of each
supplied field are discarded. Fields omitted from the request body are
left unchanged.

Prefer the `PATCH` endpoint for partial updates. Use `PUT` only when you
explicitly intend to overwrite a metadata field wholesale.

### Example Usage

<!-- UsageSnippet language="php" operationID="ReplaceUserMetadata" method="put" path="/users/{user_id}/metadata" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->replaceMetadata(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                               | Type                                                                                                    | Required                                                                                                | Description                                                                                             |
| ------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- |
| `userId`                                                                                                | *string*                                                                                                | :heavy_check_mark:                                                                                      | The ID of the user whose metadata will be replaced                                                      |
| `requestBody`                                                                                           | [?Operations\ReplaceUserMetadataRequestBody](../../Models/Operations/ReplaceUserMetadataRequestBody.md) | :heavy_minus_sign:                                                                                      | N/A                                                                                                     |

### Response

**[?Operations\ReplaceUserMetadataResponse](../../Models/Operations/ReplaceUserMetadataResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 404, 422  | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## getBillingSubscription

Retrieves the billing subscription for the specified user.
This includes subscription details, active plans, billing information, and payment status.
The subscription contains subscription items which represent the individual plans the user is subscribed to.

### Example Usage

<!-- UsageSnippet language="php" operationID="GetUserBillingSubscription" method="get" path="/users/{user_id}/billing/subscription" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->getBillingSubscription(
    userId: '<id>'
);

if ($response->commerceSubscription !== null) {
    // handle response
}
```

### Parameters

| Parameter                                         | Type                                              | Required                                          | Description                                       |
| ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- |
| `userId`                                          | *string*                                          | :heavy_check_mark:                                | The ID of the user whose subscription to retrieve |

### Response

**[?Operations\GetUserBillingSubscriptionResponse](../../Models/Operations/GetUserBillingSubscriptionResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 400, 401, 403, 404, 422 | application/json        |
| Errors\ClerkErrors      | 500                     | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## getBillingCreditBalance

Retrieves the current credit balance for the specified user.
Credits can be applied during checkout to reduce the charge or automatically applied to upcoming recurring charges

### Example Usage

<!-- UsageSnippet language="php" operationID="GetUserBillingCreditBalance" method="get" path="/users/{user_id}/billing/credits" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->getBillingCreditBalance(
    userId: '<id>'
);

if ($response->commerceCreditBalanceResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                           | Type                                                | Required                                            | Description                                         |
| --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- |
| `userId`                                            | *string*                                            | :heavy_check_mark:                                  | The ID of the user whose credit balance to retrieve |

### Response

**[?Operations\GetUserBillingCreditBalanceResponse](../../Models/Operations/GetUserBillingCreditBalanceResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 400, 401, 403, 404, 422 | application/json        |
| Errors\ClerkErrors      | 500                     | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## adjustBillingCreditBalance

Increases or decreases the credit balance for the specified user.
Each adjustment is recorded as a ledger entry. The idempotency_key parameter
ensures that duplicate requests are safely handled.

### Example Usage

<!-- UsageSnippet language="php" operationID="AdjustUserBillingCreditBalance" method="post" path="/users/{user_id}/billing/credits" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Components;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$adjustCreditBalanceRequest = new Components\AdjustCreditBalanceRequest(
    amount: 562473,
    action: Components\Action::Decrease,
    idempotencyKey: '<value>',
);

$response = $sdk->users->adjustBillingCreditBalance(
    userId: '<id>',
    adjustCreditBalanceRequest: $adjustCreditBalanceRequest

);

if ($response->commerceCreditLedgerResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `userId`                                                                                       | *string*                                                                                       | :heavy_check_mark:                                                                             | The ID of the user whose credit balance to adjust                                              |
| `adjustCreditBalanceRequest`                                                                   | [Components\AdjustCreditBalanceRequest](../../Models/Components/AdjustCreditBalanceRequest.md) | :heavy_check_mark:                                                                             | Parameters for the credit balance adjustment                                                   |

### Response

**[?Operations\AdjustUserBillingCreditBalanceResponse](../../Models/Operations/AdjustUserBillingCreditBalanceResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\ClerkErrors           | 400, 401, 403, 404, 409, 422 | application/json             |
| Errors\ClerkErrors           | 500                          | application/json             |
| Errors\SDKException          | 4XX, 5XX                     | \*/\*                        |

## getOAuthAccessToken

Fetch the corresponding OAuth access token for a user that has previously authenticated with a particular OAuth provider.
For OAuth 2.0, if the access token has expired and we have a corresponding refresh token, the access token will be refreshed transparently the new one will be returned.
If another request is still refreshing the token, this endpoint may return HTTP 409 with the `resource_locked` error code. Retry the request after a short delay.

### Example Usage

<!-- UsageSnippet language="php" operationID="GetOAuthAccessToken" method="get" path="/users/{user_id}/oauth_access_tokens/{provider}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Operations;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

$request = new Operations\GetOAuthAccessTokenRequest(
    userId: '<id>',
    provider: '<value>',
);

$response = $sdk->users->getOAuthAccessToken(
    request: $request
);

if ($response->oAuthAccessToken !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\GetOAuthAccessTokenRequest](../../Models/Operations/GetOAuthAccessTokenRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\GetOAuthAccessTokenResponse](../../Models/Operations/GetOAuthAccessTokenResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 404, 409, 422  | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## getOrganizationMemberships

Retrieve a paginated list of the user's organization memberships

### Example Usage

<!-- UsageSnippet language="php" operationID="UsersGetOrganizationMemberships" method="get" path="/users/{user_id}/organization_memberships" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->getOrganizationMemberships(
    userId: '<id>',
    limit: 10,
    offset: 0

);

if ($response->organizationMemberships !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                 | Type                                                                                                                                      | Required                                                                                                                                  | Description                                                                                                                               |
| ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| `userId`                                                                                                                                  | *string*                                                                                                                                  | :heavy_check_mark:                                                                                                                        | The ID of the user whose organization memberships we want to retrieve                                                                     |
| `limit`                                                                                                                                   | *?int*                                                                                                                                    | :heavy_minus_sign:                                                                                                                        | Applies a limit to the number of results returned.<br/>Can be used for paginating the results together with `offset`.                     |
| `offset`                                                                                                                                  | *?int*                                                                                                                                    | :heavy_minus_sign:                                                                                                                        | Skip the first `offset` results when paginating.<br/>Needs to be an integer greater or equal to zero.<br/>To be used in conjunction with `limit`. |

### Response

**[?Operations\UsersGetOrganizationMembershipsResponse](../../Models/Operations/UsersGetOrganizationMembershipsResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## getOrganizationInvitations

Retrieve a paginated list of the user's organization invitations

### Example Usage

<!-- UsageSnippet language="php" operationID="UsersGetOrganizationInvitations" method="get" path="/users/{user_id}/organization_invitations" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->getOrganizationInvitations(
    userId: '<id>',
    limit: 10,
    offset: 0

);

if ($response->organizationInvitationsWithPublicOrganizationData !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                 | Type                                                                                                                                      | Required                                                                                                                                  | Description                                                                                                                               |
| ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| `userId`                                                                                                                                  | *string*                                                                                                                                  | :heavy_check_mark:                                                                                                                        | The ID of the user whose organization invitations we want to retrieve                                                                     |
| `limit`                                                                                                                                   | *?int*                                                                                                                                    | :heavy_minus_sign:                                                                                                                        | Applies a limit to the number of results returned.<br/>Can be used for paginating the results together with `offset`.                     |
| `offset`                                                                                                                                  | *?int*                                                                                                                                    | :heavy_minus_sign:                                                                                                                        | Skip the first `offset` results when paginating.<br/>Needs to be an integer greater or equal to zero.<br/>To be used in conjunction with `limit`. |
| `status`                                                                                                                                  | [?Operations\QueryParamStatus](../../Models/Operations/QueryParamStatus.md)                                                               | :heavy_minus_sign:                                                                                                                        | Filter organization invitations based on their status                                                                                     |

### Response

**[?Operations\UsersGetOrganizationInvitationsResponse](../../Models/Operations/UsersGetOrganizationInvitationsResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 403, 404       | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## removePassword

Removes the password credential from the given user. This is a privileged operation and does not require the user's current password. Password removal is allowed even when the user has no other sign-in method configured.

If the user does not have a password, the user is returned unchanged and no password-deletion or user-update event is emitted. By default, existing sessions remain active. Set `sign_out_of_other_sessions` to `true` to revoke sessions active when the request is processed.

### Example Usage

<!-- UsageSnippet language="php" operationID="RemoveUserPassword" method="post" path="/users/{user_id}/remove_password" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->removePassword(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                             | Type                                                                                                  | Required                                                                                              | Description                                                                                           |
| ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `userId`                                                                                              | *string*                                                                                              | :heavy_check_mark:                                                                                    | The ID of the user whose password to remove                                                           |
| `requestBody`                                                                                         | [?Operations\RemoveUserPasswordRequestBody](../../Models/Operations/RemoveUserPasswordRequestBody.md) | :heavy_minus_sign:                                                                                    | N/A                                                                                                   |

### Response

**[?Operations\RemoveUserPasswordResponse](../../Models/Operations/RemoveUserPasswordResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 403, 404  | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## verifyPassword

Check that the user's password matches the supplied input.
Useful for custom auth flows and re-verification.

### Example Usage

<!-- UsageSnippet language="php" operationID="VerifyPassword" method="post" path="/users/{user_id}/verify_password" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->verifyPassword(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                     | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `userId`                                                                                      | *string*                                                                                      | :heavy_check_mark:                                                                            | The ID of the user for whom to verify the password                                            |
| `requestBody`                                                                                 | [?Operations\VerifyPasswordRequestBody](../../Models/Operations/VerifyPasswordRequestBody.md) | :heavy_minus_sign:                                                                            | N/A                                                                                           |

### Response

**[?Operations\VerifyPasswordResponse](../../Models/Operations/VerifyPasswordResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## verifyTotp

Verify that the provided TOTP or backup code is valid for the user.
Verifying a backup code will result it in being consumed (i.e. it will
become invalid).
Useful for custom auth flows and re-verification.

### Example Usage

<!-- UsageSnippet language="php" operationID="VerifyTOTP" method="post" path="/users/{user_id}/verify_totp" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->verifyTotp(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                             | Type                                                                                  | Required                                                                              | Description                                                                           |
| ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- |
| `userId`                                                                              | *string*                                                                              | :heavy_check_mark:                                                                    | The ID of the user for whom to verify the TOTP                                        |
| `requestBody`                                                                         | [?Operations\VerifyTOTPRequestBody](../../Models/Operations/VerifyTOTPRequestBody.md) | :heavy_minus_sign:                                                                    | N/A                                                                                   |

### Response

**[?Operations\VerifyTOTPResponse](../../Models/Operations/VerifyTOTPResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## disableMfa

Disable all of a user's MFA methods (e.g. OTP sent via SMS, TOTP on their authenticator app) at once.

### Example Usage

<!-- UsageSnippet language="php" operationID="DisableMFA" method="delete" path="/users/{user_id}/mfa" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->disableMfa(
    userId: '<id>'
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                               | Type                                                    | Required                                                | Description                                             |
| ------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------- |
| `userId`                                                | *string*                                                | :heavy_check_mark:                                      | The ID of the user whose MFA methods are to be disabled |

### Response

**[?Operations\DisableMFAResponse](../../Models/Operations/DisableMFAResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 404                 | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## deleteBackupCodes

Disable all of a user's backup codes.

### Example Usage

<!-- UsageSnippet language="php" operationID="DeleteBackupCode" method="delete" path="/users/{user_id}/backup_code" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->deleteBackupCodes(
    userId: '<id>'
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                | Type                                                     | Required                                                 | Description                                              |
| -------------------------------------------------------- | -------------------------------------------------------- | -------------------------------------------------------- | -------------------------------------------------------- |
| `userId`                                                 | *string*                                                 | :heavy_check_mark:                                       | The ID of the user whose backup codes are to be deleted. |

### Response

**[?Operations\DeleteBackupCodeResponse](../../Models/Operations/DeleteBackupCodeResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 404                 | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## deletePasskey

Delete the passkey identification for a given user. The user is notified through email or SMS unless the passkey registration was never completed.

### Example Usage

<!-- UsageSnippet language="php" operationID="UserPasskeyDelete" method="delete" path="/users/{user_id}/passkeys/{passkey_identification_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->deletePasskey(
    userId: '<id>',
    passkeyIdentificationId: '<id>'

);

if ($response->deletedObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                         | Type                                              | Required                                          | Description                                       |
| ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- |
| `userId`                                          | *string*                                          | :heavy_check_mark:                                | The ID of the user that owns the passkey identity |
| `passkeyIdentificationId`                         | *string*                                          | :heavy_check_mark:                                | The ID of the passkey identity to be deleted      |

### Response

**[?Operations\UserPasskeyDeleteResponse](../../Models/Operations/UserPasskeyDeleteResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403, 404            | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## ~~listTrustedDevices~~

Returns the active trusted devices enrolled by the user.

> :warning: **DEPRECATED**: This will be removed in a future release, please migrate away from it as soon as possible.

### Example Usage

<!-- UsageSnippet language="php" operationID="ListUserTrustedDevices" method="get" path="/users/{user_id}/trusted_devices" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->listTrustedDevices(
    userId: '<id>'
);

if ($response->trustedDeviceList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                             | Type                                                  | Required                                              | Description                                           |
| ----------------------------------------------------- | ----------------------------------------------------- | ----------------------------------------------------- | ----------------------------------------------------- |
| `userId`                                              | *string*                                              | :heavy_check_mark:                                    | The ID of the user whose trusted devices are returned |

### Response

**[?Operations\ListUserTrustedDevicesResponse](../../Models/Operations/ListUserTrustedDevicesResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403, 404            | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## ~~revokeTrustedDevice~~

Revokes an active trusted device enrolled by the user.

> :warning: **DEPRECATED**: This will be removed in a future release, please migrate away from it as soon as possible.

### Example Usage

<!-- UsageSnippet language="php" operationID="RevokeUserTrustedDevice" method="delete" path="/users/{user_id}/trusted_devices/{trusted_device_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->revokeTrustedDevice(
    userId: '<id>',
    trustedDeviceId: '<id>'

);

if ($response->trustedDevice !== null) {
    // handle response
}
```

### Parameters

| Parameter                                       | Type                                            | Required                                        | Description                                     |
| ----------------------------------------------- | ----------------------------------------------- | ----------------------------------------------- | ----------------------------------------------- |
| `userId`                                        | *string*                                        | :heavy_check_mark:                              | The ID of the user that owns the trusted device |
| `trustedDeviceId`                               | *string*                                        | :heavy_check_mark:                              | The ID of the trusted device to revoke          |

### Response

**[?Operations\RevokeUserTrustedDeviceResponse](../../Models/Operations/RevokeUserTrustedDeviceResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403, 404            | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## listBiometricCredentials

Returns the active biometric credentials enrolled by the user.

### Example Usage

<!-- UsageSnippet language="php" operationID="ListUserBiometricCredentials" method="get" path="/users/{user_id}/biometric_credentials" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->listBiometricCredentials(
    userId: '<id>'
);

if ($response->biometricCredentialList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                   | Type                                                        | Required                                                    | Description                                                 |
| ----------------------------------------------------------- | ----------------------------------------------------------- | ----------------------------------------------------------- | ----------------------------------------------------------- |
| `userId`                                                    | *string*                                                    | :heavy_check_mark:                                          | The ID of the user whose biometric credentials are returned |

### Response

**[?Operations\ListUserBiometricCredentialsResponse](../../Models/Operations/ListUserBiometricCredentialsResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403, 404            | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## revokeBiometricCredential

Revokes an active biometric credential enrolled by the user.

### Example Usage

<!-- UsageSnippet language="php" operationID="RevokeUserBiometricCredential" method="delete" path="/users/{user_id}/biometric_credentials/{biometric_credential_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->revokeBiometricCredential(
    userId: '<id>',
    biometricCredentialId: '<id>'

);

if ($response->biometricCredential !== null) {
    // handle response
}
```

### Parameters

| Parameter                                             | Type                                                  | Required                                              | Description                                           |
| ----------------------------------------------------- | ----------------------------------------------------- | ----------------------------------------------------- | ----------------------------------------------------- |
| `userId`                                              | *string*                                              | :heavy_check_mark:                                    | The ID of the user that owns the biometric credential |
| `biometricCredentialId`                               | *string*                                              | :heavy_check_mark:                                    | The ID of the biometric credential to revoke          |

### Response

**[?Operations\RevokeUserBiometricCredentialResponse](../../Models/Operations/RevokeUserBiometricCredentialResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 403, 404            | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## deleteWeb3Wallet

Delete the web3 wallet identification for a given user.

### Example Usage

<!-- UsageSnippet language="php" operationID="UserWeb3WalletDelete" method="delete" path="/users/{user_id}/web3_wallets/{web3_wallet_identification_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->deleteWeb3Wallet(
    userId: '<id>',
    web3WalletIdentificationId: '<id>'

);

if ($response->deletedObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                        | Type                                             | Required                                         | Description                                      |
| ------------------------------------------------ | ------------------------------------------------ | ------------------------------------------------ | ------------------------------------------------ |
| `userId`                                         | *string*                                         | :heavy_check_mark:                               | The ID of the user that owns the web3 wallet     |
| `web3WalletIdentificationId`                     | *string*                                         | :heavy_check_mark:                               | The ID of the web3 wallet identity to be deleted |

### Response

**[?Operations\UserWeb3WalletDeleteResponse](../../Models/Operations/UserWeb3WalletDeleteResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 403, 404       | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## deleteTOTP

Deletes all of the user's TOTPs.

### Example Usage

<!-- UsageSnippet language="php" operationID="DeleteTOTP" method="delete" path="/users/{user_id}/totp" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->deleteTOTP(
    userId: '<id>'
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                        | Type                                             | Required                                         | Description                                      |
| ------------------------------------------------ | ------------------------------------------------ | ------------------------------------------------ | ------------------------------------------------ |
| `userId`                                         | *string*                                         | :heavy_check_mark:                               | The ID of the user whose TOTPs are to be deleted |

### Response

**[?Operations\DeleteTOTPResponse](../../Models/Operations/DeleteTOTPResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 404                 | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## deleteExternalAccount

Delete an external account by ID.

### Example Usage

<!-- UsageSnippet language="php" operationID="DeleteExternalAccount" method="delete" path="/users/{user_id}/external_accounts/{external_account_id}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->deleteExternalAccount(
    userId: '<id>',
    externalAccountId: '<id>'

);

if ($response->deletedObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                | Type                                     | Required                                 | Description                              |
| ---------------------------------------- | ---------------------------------------- | ---------------------------------------- | ---------------------------------------- |
| `userId`                                 | *string*                                 | :heavy_check_mark:                       | The ID of the user's external account    |
| `externalAccountId`                      | *string*                                 | :heavy_check_mark:                       | The ID of the external account to delete |

### Response

**[?Operations\DeleteExternalAccountResponse](../../Models/Operations/DeleteExternalAccountResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 403, 404       | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |

## setPasswordCompromised

Sets the given user's password as compromised. The user will be prompted to reset their password on their next sign-in.
When the password was not already compromised, or when `revoke_all_sessions` is `true`, it also marks all of the user's devices as untrusted. On instances with Device Trust enabled, the next password sign-in on any of those devices can require a Device Trust challenge.
Calling it again on a password that is already compromised, without `revoke_all_sessions`, changes nothing.

### Example Usage

<!-- UsageSnippet language="php" operationID="SetUserPasswordCompromised" method="post" path="/users/{user_id}/password/set_compromised" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->setPasswordCompromised(
    userId: '<id>',
    requestBody: $requestBody

);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                             | Type                                                                                                                  | Required                                                                                                              | Description                                                                                                           |
| --------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------- |
| `userId`                                                                                                              | *string*                                                                                                              | :heavy_check_mark:                                                                                                    | The ID of the user to set the password as compromised                                                                 |
| `requestBody`                                                                                                         | [?Operations\SetUserPasswordCompromisedRequestBody](../../Models/Operations/SetUserPasswordCompromisedRequestBody.md) | :heavy_minus_sign:                                                                                                    | N/A                                                                                                                   |

### Response

**[?Operations\SetUserPasswordCompromisedResponse](../../Models/Operations/SetUserPasswordCompromisedResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 400, 401, 403, 404, 422 | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## unsetPasswordCompromised

Sets the given user's password as no longer compromised. The user will no longer be prompted to reset their password on their next sign-in.

If the user is in reserved-email password quarantine, the quarantine is preserved and the returned user will still have `requires_password_reset` set to `true`. Reserved-email password quarantine can only be cleared by completing a password reset or changing/removing the password.

### Example Usage

<!-- UsageSnippet language="php" operationID="UnsetUserPasswordCompromised" method="post" path="/users/{user_id}/password/unset_compromised" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->unsetPasswordCompromised(
    userId: '<id>'
);

if ($response->user !== null) {
    // handle response
}
```

### Parameters

| Parameter                                              | Type                                                   | Required                                               | Description                                            |
| ------------------------------------------------------ | ------------------------------------------------------ | ------------------------------------------------------ | ------------------------------------------------------ |
| `userId`                                               | *string*                                               | :heavy_check_mark:                                     | The ID of the user to unset the compromised status for |

### Response

**[?Operations\UnsetUserPasswordCompromisedResponse](../../Models/Operations/UnsetUserPasswordCompromisedResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ClerkErrors      | 400, 401, 403, 404, 422 | application/json        |
| Errors\SDKException     | 4XX, 5XX                | \*/\*                   |

## getInstanceOrganizationMemberships

Retrieves all organization user memberships for the given instance.

### Example Usage

<!-- UsageSnippet language="php" operationID="InstanceGetOrganizationMemberships" method="get" path="/organization_memberships" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->users->getInstanceOrganizationMemberships(
    limit: 10,
    offset: 0

);

if ($response->organizationMemberships !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                          | Type                                                                                                                                                                                                                               | Required                                                                                                                                                                                                                           | Description                                                                                                                                                                                                                        |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `orderBy`                                                                                                                                                                                                                          | *?string*                                                                                                                                                                                                                          | :heavy_minus_sign:                                                                                                                                                                                                                 | Sorts organizations memberships by phone_number, email_address, created_at, first_name, last_name or username.<br/>By prepending one of those values with + or -,<br/>we can choose to sort in ascending (ASC) or descending (DESC) order. |
| `limit`                                                                                                                                                                                                                            | *?int*                                                                                                                                                                                                                             | :heavy_minus_sign:                                                                                                                                                                                                                 | Applies a limit to the number of results returned.<br/>Can be used for paginating the results together with `offset`.                                                                                                              |
| `offset`                                                                                                                                                                                                                           | *?int*                                                                                                                                                                                                                             | :heavy_minus_sign:                                                                                                                                                                                                                 | Skip the first `offset` results when paginating.<br/>Needs to be an integer greater or equal to zero.<br/>To be used in conjunction with `limit`.                                                                                  |

### Response

**[?Operations\InstanceGetOrganizationMembershipsResponse](../../Models/Operations/InstanceGetOrganizationMembershipsResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\ClerkErrors  | 400, 401, 422       | application/json    |
| Errors\ClerkErrors  | 500                 | application/json    |
| Errors\SDKException | 4XX, 5XX            | \*/\*               |