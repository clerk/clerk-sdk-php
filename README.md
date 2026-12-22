<p align="center">
  <a href="https://clerk.com?utm_source=github&utm_medium=clerk-backend-php" target="_blank" rel="noopener noreferrer">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="https://images.clerk.com/static/logo-dark-mode-400x400.png">
      <img src="https://images.clerk.com/static/logo-light-mode-400x400.png" height="64">
    </picture>
  </a>
  <br />
</p>

# clerkinc/backend-php

<div align="center">

[![Chat on Discord](https://img.shields.io/discord/856971667393609759.svg?logo=discord)](https://clerk.com/discord)
[![Clerk documentation](https://img.shields.io/badge/documentation-clerk-green.svg)](https://clerk.com/docs?utm_source=github&utm_medium=koa)
[![Follow on X](https://img.shields.io/twitter/follow/clerk?style=social)](https://x.com/intent/follow?screen_name=clerk)

[Changelog](https://github.com/clerk/backend-php/blob/main/CHANGELOG.md)
·
[Ask a Question](https://github.com/clerk/backend-php/discussions)

</div>

---

## Overview

[Clerk](https://clerk.com?utm_source=github&utm_medium=clerk-backend-php) is the easiest way to add authentication and user management to your application. To gain a better understanding of the Clerk Backend API, refer to the <a href="https://clerk.com/docs/reference/backend-api" target="_blank">Backend API</a> documentation.

<!-- Start Summary [summary] -->
## Summary

Clerk Backend API: The Clerk REST Backend API, meant to be accessed by backend servers.

### Versions

When the API changes in a way that isn't compatible with older versions, a new version is released.
Each version is identified by its release date, e.g. `2025-04-10`. For more information, please see [Clerk API Versions](https://clerk.com/docs/versioning/available-versions).

Please see https://clerk.com/docs for more information.

More information about the API can be found at https://clerk.com/docs
<!-- End Summary [summary] -->

<!-- Start Table of Contents [toc] -->
## Table of Contents
<!-- $toc-max-depth=2 -->
* [clerkinc/backend-php](#clerkincbackend-php)
  * [Overview](#overview)
  * [SDK Installation](#sdk-installation)
  * [Usage](#usage)
  * [SDK Example Usage](#sdk-example-usage)
  * [Request Authentication](#request-authentication)
  * [Authentication](#authentication)
  * [Available Resources and Operations](#available-resources-and-operations)
  * [Retries](#retries)
  * [Error Handling](#error-handling)
  * [Server Selection](#server-selection)
* [Development](#development)
  * [Maturity](#maturity)
  * [Support](#support)
  * [Contributing](#contributing)
  * [Security](#security)
  * [License](#license)

<!-- End Table of Contents [toc] -->

<!-- Start SDK Installation [installation] -->
## SDK Installation

The SDK relies on [Composer](https://getcomposer.org/) to manage its dependencies.

To install the SDK and add it as a dependency to an existing `composer.json` file:
```bash
composer require "clerkinc/backend-php"
```
<!-- End SDK Installation [installation] -->

## Usage

Retrieve your Backend API key from the [API Keys](https://dashboard.clerk.com/last-active?path=api-keys) screen in your Clerk dashboard and set it as an environment variable in a `.env` file:

```sh
CLERK_PUBLISHABLE_KEY=pk_*******
CLERK_SECRET_KEY=sk_******
```

<!-- Start SDK Example Usage [usage] -->
## SDK Example Usage

### Example

```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->emailAddresses->get(
    emailAddressId: '<id>'
);

if ($response->emailAddress !== null) {
    // handle response
}
```
<!-- End SDK Example Usage [usage] -->

## Request Authentication

Use the [authenticateRequest](https://github.com/clerk/clerk-sdk-php/tree/main/src/Helpers/Jwks/AuthenticateRequest.php) method to authenticate a request from your app's frontend (when using a Clerk frontend SDK) to Clerk's Backend API. For example the following utility function checks if the user is effectively signed in:

```php
use GuzzleHttp\Psr7\Request;
use Clerk\Backend\Helpers\Jwks\AuthenticateRequestOptions;
use Clerk\Backend\Helpers\Jwks\AuthenticateRequest;
use Clerk\Backend\Helpers\Jwks\RequestState;

class UserAuthentication
{
    public static function isSignedIn(Request $request): bool
    {
        $options = new AuthenticateRequestOptions(
            secretKey: getenv("CLERK_SECRET_KEY"),
            authorizedParties: ["https://example.com"]
        );

        $requestState = AuthenticateRequest::authenticateRequest($request, $options);

        return $requestState->isSignedIn();
    }
}
```

If the request is correctly authenticated, the token's payload is made available in `$requestState->payload`. Otherwise the reason for the token verification failure is given by `requestState->errorReason`.


<!-- Start Authentication [security] -->
## Authentication

### Per-Client Security Schemes

This SDK supports the following security scheme globally:

| Name         | Type | Scheme      |
| ------------ | ---- | ----------- |
| `bearerAuth` | http | HTTP Bearer |

To authenticate with the API the `bearerAuth` parameter must be set when initializing the SDK. For example:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();



$response = $sdk->miscellaneous->getPublicInterstitial(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```
<!-- End Authentication [security] -->

<!-- Start Available Resources and Operations [operations] -->
## Available Resources and Operations

<details open>
<summary>Available methods</summary>

### [ActorTokens](docs/sdks/actortokens/README.md)

* [create](docs/sdks/actortokens/README.md#create) - Create actor token
* [revoke](docs/sdks/actortokens/README.md#revoke) - Revoke actor token

### [AdminPortalLinkTokens](docs/sdks/adminportallinktokens/README.md)

* [createAdminPortalLinkToken](docs/sdks/adminportallinktokens/README.md#createadminportallinktoken) - Create an Admin Portal Link Token
* [revokeAdminPortalLinkToken](docs/sdks/adminportallinktokens/README.md#revokeadminportallinktoken) - Revoke an Admin Portal Link Token

### [AgentTasks](docs/sdks/agenttasks/README.md)

* [create](docs/sdks/agenttasks/README.md#create) - Create agent task
* [revoke](docs/sdks/agenttasks/README.md#revoke) - Revoke agent task

### [AllowlistIdentifiers](docs/sdks/allowlistidentifiers/README.md)

* [list](docs/sdks/allowlistidentifiers/README.md#list) - List all identifiers on the allow-list
* [create](docs/sdks/allowlistidentifiers/README.md#create) - Add identifier to the allow-list
* [delete](docs/sdks/allowlistidentifiers/README.md#delete) - Delete identifier from allow-list

### [APIKeys](docs/sdks/apikeys/README.md)

* [createApiKey](docs/sdks/apikeys/README.md#createapikey) - Create an API Key
* [getApiKeys](docs/sdks/apikeys/README.md#getapikeys) - Get API Keys
* [getApiKey](docs/sdks/apikeys/README.md#getapikey) - Get an API Key by ID
* [updateApiKey](docs/sdks/apikeys/README.md#updateapikey) - Update an API Key
* [deleteApiKey](docs/sdks/apikeys/README.md#deleteapikey) - Delete an API Key
* [getApiKeySecret](docs/sdks/apikeys/README.md#getapikeysecret) - Get an API Key Secret
* [revokeApiKey](docs/sdks/apikeys/README.md#revokeapikey) - Revoke an API Key
* [verifyApiKey](docs/sdks/apikeys/README.md#verifyapikey) - Verify an API Key

### [BetaFeatures](docs/sdks/betafeatures/README.md)

* [updateInstanceSettings](docs/sdks/betafeatures/README.md#updateinstancesettings) - Update instance settings
* [~~updateProductionInstanceDomain~~](docs/sdks/betafeatures/README.md#updateproductioninstancedomain) - Update production instance domain :warning: **Deprecated**

### [Billing](docs/sdks/billing/README.md)

* [listPlans](docs/sdks/billing/README.md#listplans) - List all billing plans
* [listPrices](docs/sdks/billing/README.md#listprices) - List all billing prices
* [createPrice](docs/sdks/billing/README.md#createprice) - Create a custom billing price
* [listSubscriptionItems](docs/sdks/billing/README.md#listsubscriptionitems) - List all subscription items
* [cancelSubscriptionItem](docs/sdks/billing/README.md#cancelsubscriptionitem) - Cancel a subscription item
* [extendSubscriptionItemFreeTrial](docs/sdks/billing/README.md#extendsubscriptionitemfreetrial) - Extend free trial for a subscription item
* [createPriceTransition](docs/sdks/billing/README.md#createpricetransition) - Create a price transition for a subscription item
* [applySubscriptionItemDiscount](docs/sdks/billing/README.md#applysubscriptionitemdiscount) - Apply a discount to a subscription item
* [removeSubscriptionItemDiscount](docs/sdks/billing/README.md#removesubscriptionitemdiscount) - Remove a discount from a subscription item
* [listStatements](docs/sdks/billing/README.md#liststatements) - List all billing statements
* [getStatement](docs/sdks/billing/README.md#getstatement) - Retrieve a billing statement
* [getStatementPaymentAttempts](docs/sdks/billing/README.md#getstatementpaymentattempts) - List payment attempts for a billing statement

### [BlocklistIdentifiers](docs/sdks/blocklistidentifiers/README.md)

* [list](docs/sdks/blocklistidentifiers/README.md#list) - List all identifiers on the block-list
* [create](docs/sdks/blocklistidentifiers/README.md#create) - Add identifier to the block-list
* [delete](docs/sdks/blocklistidentifiers/README.md#delete) - Delete identifier from block-list

### [Clients](docs/sdks/clients/README.md)

* [~~list~~](docs/sdks/clients/README.md#list) - List all clients :warning: **Deprecated**
* [verify](docs/sdks/clients/README.md#verify) - Verify a client
* [get](docs/sdks/clients/README.md#get) - Get a client
* [revoke](docs/sdks/clients/README.md#revoke) - Revoke a client

### [Directories](docs/sdks/directories/README.md)

* [list](docs/sdks/directories/README.md#list) - List all directories
* [create](docs/sdks/directories/README.md#create) - Create a directory
* [get](docs/sdks/directories/README.md#get) - Retrieve a directory
* [update](docs/sdks/directories/README.md#update) - Update a directory
* [delete](docs/sdks/directories/README.md#delete) - Delete a directory
* [rotateApiKey](docs/sdks/directories/README.md#rotateapikey) - Rotate a directory's API key
* [listGroups](docs/sdks/directories/README.md#listgroups) - List directory groups
* [getGroup](docs/sdks/directories/README.md#getgroup) - Retrieve a directory group
* [listGroupMembers](docs/sdks/directories/README.md#listgroupmembers) - List directory group members
* [listGroupRoleMappings](docs/sdks/directories/README.md#listgrouprolemappings) - List directory group role mappings
* [createGroupRoleMapping](docs/sdks/directories/README.md#creategrouprolemapping) - Create a directory group role mapping
* [replaceGroupRoleMappings](docs/sdks/directories/README.md#replacegrouprolemappings) - Replace directory group role mappings
* [deleteGroupRoleMapping](docs/sdks/directories/README.md#deletegrouprolemapping) - Delete a directory group role mapping

### [Domains](docs/sdks/domains/README.md)

* [list](docs/sdks/domains/README.md#list) - List all instance domains
* [add](docs/sdks/domains/README.md#add) - Add a domain
* [delete](docs/sdks/domains/README.md#delete) - Delete a domain
* [update](docs/sdks/domains/README.md#update) - Update a domain

### [EmailAddresses](docs/sdks/emailaddresses/README.md)

* [create](docs/sdks/emailaddresses/README.md#create) - Create an email address
* [get](docs/sdks/emailaddresses/README.md#get) - Retrieve an email address
* [delete](docs/sdks/emailaddresses/README.md#delete) - Delete an email address
* [update](docs/sdks/emailaddresses/README.md#update) - Update an email address
* [prepareVerification](docs/sdks/emailaddresses/README.md#prepareverification) - Send a verification code to an email address
* [attemptVerification](docs/sdks/emailaddresses/README.md#attemptverification) - Verify a code sent to an email address
* [replaceForUser](docs/sdks/emailaddresses/README.md#replaceforuser) - Replace a user's email address

### [~~EmailAndSmsTemplates~~](docs/sdks/emailandsmstemplates/README.md)

* [~~upsert~~](docs/sdks/emailandsmstemplates/README.md#upsert) - Update a template for a given type and slug :warning: **Deprecated**

### [~~EmailSMSTemplates~~](docs/sdks/emailsmstemplates/README.md)

* [~~list~~](docs/sdks/emailsmstemplates/README.md#list) - List all templates :warning: **Deprecated**
* [~~get~~](docs/sdks/emailsmstemplates/README.md#get) - Retrieve a template :warning: **Deprecated**
* [~~revert~~](docs/sdks/emailsmstemplates/README.md#revert) - Revert a template :warning: **Deprecated**
* [~~toggleTemplateDelivery~~](docs/sdks/emailsmstemplates/README.md#toggletemplatedelivery) - Toggle the delivery by Clerk for a template of a given type and slug :warning: **Deprecated**

### [EnterpriseConnections](docs/sdks/enterpriseconnections/README.md)

* [list](docs/sdks/enterpriseconnections/README.md#list) - List enterprise connections
* [create](docs/sdks/enterpriseconnections/README.md#create) - Create an enterprise connection
* [get](docs/sdks/enterpriseconnections/README.md#get) - Retrieve an enterprise connection
* [update](docs/sdks/enterpriseconnections/README.md#update) - Update an enterprise connection
* [delete](docs/sdks/enterpriseconnections/README.md#delete) - Delete an enterprise connection
* [listTestRuns](docs/sdks/enterpriseconnections/README.md#listtestruns) - List enterprise connection test runs
* [createTestRun](docs/sdks/enterpriseconnections/README.md#createtestrun) - Create an enterprise connection test run

### [InstanceSettings](docs/sdks/instancesettings/README.md)

* [get](docs/sdks/instancesettings/README.md#get) - Fetch the current instance
* [update](docs/sdks/instancesettings/README.md#update) - Update instance settings
* [updateRestrictions](docs/sdks/instancesettings/README.md#updaterestrictions) - Update instance restrictions
* [getCommunication](docs/sdks/instancesettings/README.md#getcommunication) - Get instance communication settings
* [updateCommunication](docs/sdks/instancesettings/README.md#updatecommunication) - Update instance communication settings
* [getOAuthApplicationSettings](docs/sdks/instancesettings/README.md#getoauthapplicationsettings) - Get OAuth application settings
* [updateOAuthApplicationSettings](docs/sdks/instancesettings/README.md#updateoauthapplicationsettings) - Update OAuth application settings
* [changeDomain](docs/sdks/instancesettings/README.md#changedomain) - Update production instance domain
* [getOrganizationSettings](docs/sdks/instancesettings/README.md#getorganizationsettings) - Get instance organization settings
* [updateOrganizationSettings](docs/sdks/instancesettings/README.md#updateorganizationsettings) - Update instance organization settings
* [getInstanceProtect](docs/sdks/instancesettings/README.md#getinstanceprotect) - Get instance protect settings
* [updateInstanceProtect](docs/sdks/instancesettings/README.md#updateinstanceprotect) - Update instance protect settings

### [Invitations](docs/sdks/invitations/README.md)

* [create](docs/sdks/invitations/README.md#create) - Create an invitation
* [list](docs/sdks/invitations/README.md#list) - List all invitations
* [bulkCreate](docs/sdks/invitations/README.md#bulkcreate) - Create multiple invitations
* [delete](docs/sdks/invitations/README.md#delete) - Delete an invitation
* [revoke](docs/sdks/invitations/README.md#revoke) - Revokes an invitation

### [Jwks](docs/sdks/jwks/README.md)

* [getJWKS](docs/sdks/jwks/README.md#getjwks) - Retrieve the JSON Web Key Set of the instance

### [JwtTemplates](docs/sdks/jwttemplates/README.md)

* [list](docs/sdks/jwttemplates/README.md#list) - List all templates
* [create](docs/sdks/jwttemplates/README.md#create) - Create a JWT template
* [get](docs/sdks/jwttemplates/README.md#get) - Retrieve a template
* [update](docs/sdks/jwttemplates/README.md#update) - Update a JWT template
* [delete](docs/sdks/jwttemplates/README.md#delete) - Delete a Template

### [Logs](docs/sdks/logs/README.md)

* [list](docs/sdks/logs/README.md#list) - List all logs
* [getSchema](docs/sdks/logs/README.md#getschema) - Retrieve the payload schema of a log event type
* [listTypes](docs/sdks/logs/README.md#listtypes) - List all log event types
* [listGroupEvents](docs/sdks/logs/README.md#listgroupevents) - List an event group's logs
* [get](docs/sdks/logs/README.md#get) - Retrieve a single log

### [M2m](docs/sdks/m2m/README.md)

* [createToken](docs/sdks/m2m/README.md#createtoken) - Create a M2M Token
* [listTokens](docs/sdks/m2m/README.md#listtokens) - Get M2M Tokens
* [revokeToken](docs/sdks/m2m/README.md#revoketoken) - Revoke a M2M Token
* [verifyToken](docs/sdks/m2m/README.md#verifytoken) - Verify a M2M Token

### [Machines](docs/sdks/machines/README.md)

* [list](docs/sdks/machines/README.md#list) - Get a list of machines for an instance
* [create](docs/sdks/machines/README.md#create) - Create a machine
* [get](docs/sdks/machines/README.md#get) - Retrieve a machine
* [update](docs/sdks/machines/README.md#update) - Update a machine
* [delete](docs/sdks/machines/README.md#delete) - Delete a machine
* [getSecretKey](docs/sdks/machines/README.md#getsecretkey) - Retrieve a machine secret key
* [rotateSecretKey](docs/sdks/machines/README.md#rotatesecretkey) - Rotate a machine's secret key
* [createScope](docs/sdks/machines/README.md#createscope) - Create a machine scope
* [deleteScope](docs/sdks/machines/README.md#deletescope) - Delete a machine scope

### [Miscellaneous](docs/sdks/miscellaneous/README.md)

* [getPublicInterstitial](docs/sdks/miscellaneous/README.md#getpublicinterstitial) - Returns the markup for the interstitial page

### [OauthAccessTokens](docs/sdks/oauthaccesstokens/README.md)

* [verify](docs/sdks/oauthaccesstokens/README.md#verify) - Verify an OAuth Access Token

### [OauthApplications](docs/sdks/oauthapplications/README.md)

* [list](docs/sdks/oauthapplications/README.md#list) - Get a list of OAuth applications for an instance
* [create](docs/sdks/oauthapplications/README.md#create) - Create an OAuth application
* [get](docs/sdks/oauthapplications/README.md#get) - Retrieve an OAuth application by ID
* [update](docs/sdks/oauthapplications/README.md#update) - Update an OAuth application
* [delete](docs/sdks/oauthapplications/README.md#delete) - Delete an OAuth application
* [uploadLogo](docs/sdks/oauthapplications/README.md#uploadlogo) - Upload a logo for the OAuth application
* [rotateSecret](docs/sdks/oauthapplications/README.md#rotatesecret) - Rotate the client secret of the given OAuth application
* [revokeToken](docs/sdks/oauthapplications/README.md#revoketoken) - Revoke an OAuth application token

### [OrganizationDomains](docs/sdks/organizationdomains/README.md)

* [create](docs/sdks/organizationdomains/README.md#create) - Create a new organization domain.
* [list](docs/sdks/organizationdomains/README.md#list) - Get a list of all domains of an organization.
* [update](docs/sdks/organizationdomains/README.md#update) - Update an organization domain.
* [delete](docs/sdks/organizationdomains/README.md#delete) - Remove a domain from an organization.
* [verifyOwnership](docs/sdks/organizationdomains/README.md#verifyownership) - Mark an organization domain's ownership as verified
* [listAll](docs/sdks/organizationdomains/README.md#listall) - List all organization domains

### [OrganizationInvitations](docs/sdks/organizationinvitations/README.md)

* [getAll](docs/sdks/organizationinvitations/README.md#getall) - Get a list of organization invitations for the current instance
* [create](docs/sdks/organizationinvitations/README.md#create) - Create and send an organization invitation
* [list](docs/sdks/organizationinvitations/README.md#list) - Get a list of organization invitations
* [bulkCreate](docs/sdks/organizationinvitations/README.md#bulkcreate) - Bulk create and send organization invitations
* [~~listPending~~](docs/sdks/organizationinvitations/README.md#listpending) - Get a list of pending organization invitations :warning: **Deprecated**
* [get](docs/sdks/organizationinvitations/README.md#get) - Retrieve an organization invitation by ID
* [revoke](docs/sdks/organizationinvitations/README.md#revoke) - Revoke a pending organization invitation

### [OrganizationMemberships](docs/sdks/organizationmemberships/README.md)

* [create](docs/sdks/organizationmemberships/README.md#create) - Create a new organization membership
* [list](docs/sdks/organizationmemberships/README.md#list) - Get a list of all members of an organization
* [update](docs/sdks/organizationmemberships/README.md#update) - Update an organization membership
* [delete](docs/sdks/organizationmemberships/README.md#delete) - Remove a member from an organization
* [updateMetadata](docs/sdks/organizationmemberships/README.md#updatemetadata) - Merge and update organization membership metadata

### [OrganizationPermissions](docs/sdks/organizationpermissions/README.md)

* [list](docs/sdks/organizationpermissions/README.md#list) - Get a list of all organization permissions
* [create](docs/sdks/organizationpermissions/README.md#create) - Create a new organization permission
* [get](docs/sdks/organizationpermissions/README.md#get) - Get an organization permission
* [update](docs/sdks/organizationpermissions/README.md#update) - Update an organization permission
* [delete](docs/sdks/organizationpermissions/README.md#delete) - Delete an organization permission

### [OrganizationRoles](docs/sdks/organizationroles/README.md)

* [list](docs/sdks/organizationroles/README.md#list) - Get a list of organization roles
* [create](docs/sdks/organizationroles/README.md#create) - Create an organization role
* [get](docs/sdks/organizationroles/README.md#get) - Retrieve an organization role
* [update](docs/sdks/organizationroles/README.md#update) - Update an organization role
* [delete](docs/sdks/organizationroles/README.md#delete) - Delete an organization role
* [assignPermission](docs/sdks/organizationroles/README.md#assignpermission) - Assign a permission to an organization role
* [removePermission](docs/sdks/organizationroles/README.md#removepermission) - Remove a permission from an organization role

### [Organizations](docs/sdks/organizations/README.md)

* [list](docs/sdks/organizations/README.md#list) - Get a list of organizations for an instance
* [create](docs/sdks/organizations/README.md#create) - Create an organization
* [get](docs/sdks/organizations/README.md#get) - Retrieve an organization by ID or slug
* [update](docs/sdks/organizations/README.md#update) - Update an organization
* [delete](docs/sdks/organizations/README.md#delete) - Delete an organization
* [mergeMetadata](docs/sdks/organizations/README.md#mergemetadata) - Merge and update metadata for an organization
* [replaceMetadata](docs/sdks/organizations/README.md#replacemetadata) - Replace metadata for an organization
* [uploadLogo](docs/sdks/organizations/README.md#uploadlogo) - Upload a logo for the organization
* [deleteLogo](docs/sdks/organizations/README.md#deletelogo) - Delete the organization's logo.
* [getBillingSubscription](docs/sdks/organizations/README.md#getbillingsubscription) - Retrieve an organization's billing subscription
* [getBillingCreditBalance](docs/sdks/organizations/README.md#getbillingcreditbalance) - Retrieve an organization's credit balance
* [adjustBillingCreditBalance](docs/sdks/organizations/README.md#adjustbillingcreditbalance) - Adjust an organization's credit balance

### [PhoneNumbers](docs/sdks/phonenumbers/README.md)

* [create](docs/sdks/phonenumbers/README.md#create) - Create a phone number
* [get](docs/sdks/phonenumbers/README.md#get) - Retrieve a phone number
* [delete](docs/sdks/phonenumbers/README.md#delete) - Delete a phone number
* [update](docs/sdks/phonenumbers/README.md#update) - Update a phone number
* [prepareVerification](docs/sdks/phonenumbers/README.md#prepareverification) - Send a verification code to a phone number
* [attemptVerification](docs/sdks/phonenumbers/README.md#attemptverification) - Verify a code sent to a phone number
* [replaceForUser](docs/sdks/phonenumbers/README.md#replaceforuser) - Replace a user's phone number

### [ProxyChecks](docs/sdks/proxychecks/README.md)

* [verify](docs/sdks/proxychecks/README.md#verify) - Verify the proxy configuration for your domain

### [RedirectUrls](docs/sdks/redirecturls/README.md)

* [list](docs/sdks/redirecturls/README.md#list) - List all redirect URLs
* [create](docs/sdks/redirecturls/README.md#create) - Create a redirect URL
* [get](docs/sdks/redirecturls/README.md#get) - Retrieve a redirect URL
* [delete](docs/sdks/redirecturls/README.md#delete) - Delete a redirect URL

### [RoleSets](docs/sdks/rolesets/README.md)

* [list](docs/sdks/rolesets/README.md#list) - Get a list of role sets
* [create](docs/sdks/rolesets/README.md#create) - Create a role set
* [get](docs/sdks/rolesets/README.md#get) - Retrieve a role set
* [update](docs/sdks/rolesets/README.md#update) - Update a role set
* [replace](docs/sdks/rolesets/README.md#replace) - Replace a role set
* [addRoles](docs/sdks/rolesets/README.md#addroles) - Add roles to a role set
* [replaceRole](docs/sdks/rolesets/README.md#replacerole) - Replace a role in a role set

### [~~SamlConnections~~](docs/sdks/samlconnections/README.md)

* [~~list~~](docs/sdks/samlconnections/README.md#list) - Get a list of SAML Connections for an instance :warning: **Deprecated**
* [~~create~~](docs/sdks/samlconnections/README.md#create) - Create a SAML Connection :warning: **Deprecated**
* [~~get~~](docs/sdks/samlconnections/README.md#get) - Retrieve a SAML Connection by ID :warning: **Deprecated**
* [~~update~~](docs/sdks/samlconnections/README.md#update) - Update a SAML Connection :warning: **Deprecated**
* [~~delete~~](docs/sdks/samlconnections/README.md#delete) - Delete a SAML Connection :warning: **Deprecated**

### [ScimDirectories](docs/sdks/scimdirectories/README.md)

* [list](docs/sdks/scimdirectories/README.md#list) - List all directories
* [create](docs/sdks/scimdirectories/README.md#create) - Create a directory
* [get](docs/sdks/scimdirectories/README.md#get) - Retrieve a directory
* [update](docs/sdks/scimdirectories/README.md#update) - Update a directory
* [delete](docs/sdks/scimdirectories/README.md#delete) - Delete a directory
* [rotateApiKey](docs/sdks/scimdirectories/README.md#rotateapikey) - Rotate a directory's API key
* [listGroupRoleMappings](docs/sdks/scimdirectories/README.md#listgrouprolemappings) - List SCIM group role mappings
* [createGroupRoleMapping](docs/sdks/scimdirectories/README.md#creategrouprolemapping) - Create a SCIM group role mapping
* [replaceGroupRoleMappings](docs/sdks/scimdirectories/README.md#replacegrouprolemappings) - Replace SCIM group role mappings
* [deleteGroupRoleMapping](docs/sdks/scimdirectories/README.md#deletegrouprolemapping) - Delete a SCIM group role mapping

### [Sessions](docs/sdks/sessions/README.md)

* [list](docs/sdks/sessions/README.md#list) - List all sessions
* [create](docs/sdks/sessions/README.md#create) - Create a new active session
* [get](docs/sdks/sessions/README.md#get) - Retrieve a session
* [update](docs/sdks/sessions/README.md#update) - Update a session
* [refresh](docs/sdks/sessions/README.md#refresh) - Refresh a session
* [getReverification](docs/sdks/sessions/README.md#getreverification) - Retrieve a reverification
* [revoke](docs/sdks/sessions/README.md#revoke) - Revoke a session
* [createToken](docs/sdks/sessions/README.md#createtoken) - Create a session token
* [createTokenFromTemplate](docs/sdks/sessions/README.md#createtokenfromtemplate) - Create a session token from a JWT template

### [SigningKeys](docs/sdks/signingkeys/README.md)

* [list](docs/sdks/signingkeys/README.md#list) - List signing keys
* [promote](docs/sdks/signingkeys/README.md#promote) - Promote a signing key
* [rollback](docs/sdks/signingkeys/README.md#rollback) - Roll back to a signing key
* [revoke](docs/sdks/signingkeys/README.md#revoke) - Revoke a signing key

### [SignInTokens](docs/sdks/signintokens/README.md)

* [create](docs/sdks/signintokens/README.md#create) - Create sign-in token
* [revoke](docs/sdks/signintokens/README.md#revoke) - Revoke the given sign-in token

### [SignUps](docs/sdks/signups/README.md)

* [get](docs/sdks/signups/README.md#get) - Retrieve a sign-up by ID
* [update](docs/sdks/signups/README.md#update) - Update a sign-up

### [SsoBypassAllowlistUsers](docs/sdks/ssobypassallowlistusers/README.md)

* [list](docs/sdks/ssobypassallowlistusers/README.md#list) - List the SSO bypass allowlist
* [create](docs/sdks/ssobypassallowlistusers/README.md#create) - Add a user to the SSO bypass allowlist
* [delete](docs/sdks/ssobypassallowlistusers/README.md#delete) - Remove a user from the SSO bypass allowlist

### [~~Templates~~](docs/sdks/templates/README.md)

* [~~preview~~](docs/sdks/templates/README.md#preview) - Preview changes to a template :warning: **Deprecated**

### [TestingTokens](docs/sdks/testingtokens/README.md)

* [create](docs/sdks/testingtokens/README.md#create) - Retrieve a new testing token

### [Users](docs/sdks/users/README.md)

* [list](docs/sdks/users/README.md#list) - List all users
* [create](docs/sdks/users/README.md#create) - Create a new user
* [count](docs/sdks/users/README.md#count) - Count users
* [get](docs/sdks/users/README.md#get) - Retrieve a user
* [update](docs/sdks/users/README.md#update) - Update a user
* [delete](docs/sdks/users/README.md#delete) - Delete a user
* [ban](docs/sdks/users/README.md#ban) - Ban a user
* [unban](docs/sdks/users/README.md#unban) - Unban a user
* [bulkBan](docs/sdks/users/README.md#bulkban) - Ban multiple users
* [bulkUnban](docs/sdks/users/README.md#bulkunban) - Unban multiple users
* [lock](docs/sdks/users/README.md#lock) - Lock a user
* [unlock](docs/sdks/users/README.md#unlock) - Unlock a user
* [merge](docs/sdks/users/README.md#merge) - Merge another user into this user
* [setProfileImage](docs/sdks/users/README.md#setprofileimage) - Set user profile image
* [deleteProfileImage](docs/sdks/users/README.md#deleteprofileimage) - Delete user profile image
* [updateMetadata](docs/sdks/users/README.md#updatemetadata) - Merge and update a user's metadata
* [replaceMetadata](docs/sdks/users/README.md#replacemetadata) - Replace a user's metadata
* [getBillingSubscription](docs/sdks/users/README.md#getbillingsubscription) - Retrieve a user's billing subscription
* [getBillingCreditBalance](docs/sdks/users/README.md#getbillingcreditbalance) - Retrieve a user's credit balance
* [adjustBillingCreditBalance](docs/sdks/users/README.md#adjustbillingcreditbalance) - Adjust a user's credit balance
* [getOAuthAccessToken](docs/sdks/users/README.md#getoauthaccesstoken) - Retrieve the OAuth access token of a user
* [getOrganizationMemberships](docs/sdks/users/README.md#getorganizationmemberships) - Retrieve all memberships for a user
* [getOrganizationInvitations](docs/sdks/users/README.md#getorganizationinvitations) - Retrieve all invitations for a user
* [removePassword](docs/sdks/users/README.md#removepassword) - Remove a user's password
* [verifyPassword](docs/sdks/users/README.md#verifypassword) - Verify the password of a user
* [verifyTotp](docs/sdks/users/README.md#verifytotp) - Verify a TOTP or backup code for a user
* [disableMfa](docs/sdks/users/README.md#disablemfa) - Disable a user's MFA methods
* [deleteBackupCodes](docs/sdks/users/README.md#deletebackupcodes) - Disable all user's Backup codes
* [deletePasskey](docs/sdks/users/README.md#deletepasskey) - Delete a user passkey
* [~~listTrustedDevices~~](docs/sdks/users/README.md#listtrusteddevices) - List a user's trusted devices :warning: **Deprecated**
* [~~revokeTrustedDevice~~](docs/sdks/users/README.md#revoketrusteddevice) - Revoke a user's trusted device :warning: **Deprecated**
* [listBiometricCredentials](docs/sdks/users/README.md#listbiometriccredentials) - List a user's biometric credentials
* [revokeBiometricCredential](docs/sdks/users/README.md#revokebiometriccredential) - Revoke a user's biometric credential
* [deleteWeb3Wallet](docs/sdks/users/README.md#deleteweb3wallet) - Delete a user web3 wallet
* [deleteTOTP](docs/sdks/users/README.md#deletetotp) - Delete all the user's TOTPs
* [deleteExternalAccount](docs/sdks/users/README.md#deleteexternalaccount) - Delete External Account
* [setPasswordCompromised](docs/sdks/users/README.md#setpasswordcompromised) - Set a user's password as compromised
* [unsetPasswordCompromised](docs/sdks/users/README.md#unsetpasswordcompromised) - Unset a user's password as compromised
* [getInstanceOrganizationMemberships](docs/sdks/users/README.md#getinstanceorganizationmemberships) - Get a list of all organization memberships within an instance.

### [WaitlistEntries](docs/sdks/waitlistentries/README.md)

* [list](docs/sdks/waitlistentries/README.md#list) - List all waitlist entries
* [create](docs/sdks/waitlistentries/README.md#create) - Create a waitlist entry
* [bulkCreate](docs/sdks/waitlistentries/README.md#bulkcreate) - Create multiple waitlist entries
* [delete](docs/sdks/waitlistentries/README.md#delete) - Delete a pending waitlist entry
* [invite](docs/sdks/waitlistentries/README.md#invite) - Invite a waitlist entry
* [reject](docs/sdks/waitlistentries/README.md#reject) - Reject a waitlist entry

### [Webhooks](docs/sdks/webhooks/README.md)

* [createSvixApp](docs/sdks/webhooks/README.md#createsvixapp) - Create a Svix app
* [deleteSvixApp](docs/sdks/webhooks/README.md#deletesvixapp) - Delete a Svix app
* [generateSvixAuthURL](docs/sdks/webhooks/README.md#generatesvixauthurl) - Create a Svix Dashboard URL

</details>
<!-- End Available Resources and Operations [operations] -->

<!-- Start Retries [retries] -->
## Retries

Some of the endpoints in this SDK support retries. If you use the SDK without any configuration, it will fall back to the default retry strategy provided by the API. However, the default retry strategy can be overridden on a per-operation basis, or across the entire SDK.

To change the default retry strategy for a single API call, simply provide an `Options` object built with a `RetryConfig` object to the call:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Utils\Retry;

$sdk = Backend\ClerkBackend::builder()->build();



$response = $sdk->miscellaneous->getPublicInterstitial(
    request: $request,
    options: Utils\Options::builder()->setRetryConfig(
        new Retry\RetryConfigBackoff(
            initialInterval: 1,
            maxInterval:     50,
            exponent:        1.1,
            maxElapsedTime:  100,
            retryConnectionErrors: false,
        ))->build()
);

if ($response->statusCode === 200) {
    // handle response
}
```

If you'd like to override the default retry strategy for all operations that support retries, you can pass a `RetryConfig` object to the `SDKBuilder->setRetryConfig` function when initializing the SDK:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Utils\Retry;

$sdk = Backend\ClerkBackend::builder()
    ->setRetryConfig(
        new Retry\RetryConfigBackoff(
            initialInterval: 1,
            maxInterval:     50,
            exponent:        1.1,
            maxElapsedTime:  100,
            retryConnectionErrors: false,
        )
  )
    ->build();



$response = $sdk->miscellaneous->getPublicInterstitial(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```
<!-- End Retries [retries] -->

<!-- Start Error Handling [errors] -->
## Error Handling

Handling errors in this SDK should largely match your expectations. All operations return a response object or throw an exception.

By default an API error will raise a `Errors\SDKException` exception, which has the following properties:

| Property       | Type                                    | Description           |
|----------------|-----------------------------------------|-----------------------|
| `$message`     | *string*                                | The error message     |
| `$statusCode`  | *int*                                   | The HTTP status code  |
| `$rawResponse` | *?\Psr\Http\Message\ResponseInterface*  | The raw HTTP response |
| `$body`        | *string*                                | The response content  |

When custom error responses are specified for an operation, the SDK may also throw their associated exception. You can refer to respective *Errors* tables in SDK docs for more details on possible exception types for each operation. For example, the `verify` method throws the following exceptions:

| Error Type          | Status Code   | Content Type     |
| ------------------- | ------------- | ---------------- |
| Errors\ClerkErrors  | 400, 401, 404 | application/json |
| Errors\SDKException | 4XX, 5XX      | \*/\*            |

### Example

```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;
use Clerk\Backend\Models\Errors;

$sdk = Backend\ClerkBackend::builder()
    ->setSecurity(
        '<YOUR_BEARER_TOKEN_HERE>'
    )
    ->build();

try {
    $response = $sdk->clients->verify(
        request: $request
    );

    if ($response->client !== null) {
        // handle response
    }
} catch (Errors\ClerkErrorsThrowable $e) {
    // handle $e->$container data
    throw $e;
} catch (Errors\SDKException $e) {
    // handle default exception
    throw $e;
}
```
<!-- End Error Handling [errors] -->

<!-- Start Server Selection [server] -->
## Server Selection

### Override Server URL Per-Client

The default server can be overridden globally using the `setServerUrl(string $serverUrl)` builder method when initializing the SDK client instance. For example:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Clerk\Backend;

$sdk = Backend\ClerkBackend::builder()
    ->setServerURL('https://api.clerk.com/v1')
    ->build();



$response = $sdk->miscellaneous->getPublicInterstitial(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```
<!-- End Server Selection [server] -->


<!-- Placeholder for Future Speakeasy SDK Sections -->

# Development

## Maturity

This SDK is in beta, and there may be breaking changes between versions without a major version update. Therefore, we recommend pinning usage
to a specific package version. This way, you can install the same version each time without breaking changes unless you are intentionally
looking for the latest version.

## Support

You can get in touch with us in any of the following ways:

- Join the official community [Clerk Discord server](https://clerk.com/discord)
- Create a [GitHub Discussion](https://github.com/clerk/backend-php/discussions)
- Contact options listed on [Clerk Support page](https://clerk.com/support?utm_source=github&utm_medium=clerk-backend-php)

## Contributing

We're open to all community contributions!

## Security

`clerkinc/backend-php` follows good practices of security, but 100% security cannot be assured.

`clerkinc/backend-php` is provided **"as is"** without any **warranty**. Use at your own risk.

_For more information and to report security issues, please refer to the [security documentation](https://github.com/clerk/backend-php/blob/main/docs/SECURITY.md)._

## License

This project is licensed under the **MIT license**.

See [LICENSE](https://github.com/clerk/backend-php/blob/main/LICENSE) for more information.
