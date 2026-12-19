# OrganizationCursorPage

A page of organizations from `GET /v1/organizations` with `pagination=cursor`.


## Fields

| Field                                                                                              | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `data`                                                                                             | array<[Components\Organization](../../Models/Components/Organization.md)>                          | :heavy_check_mark:                                                                                 | N/A                                                                                                |
| `cursor`                                                                                           | [Components\OrganizationCursorPageCursor](../../Models/Components/OrganizationCursorPageCursor.md) | :heavy_check_mark:                                                                                 | Cursor information for pagination.                                                                 |