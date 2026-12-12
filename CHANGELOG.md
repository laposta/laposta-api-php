# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.5.0] - 2026-12-12

### Added

- `LabelApi` (`Laposta::labelApi()`) for the labels of a list: `all()`, `get()`, `create()`, `update()` (rename, recolor) and `delete()` with an optional `force` for a label that is still in use.
- `AutomationApi` (`Laposta::automationApi()`): `all()` with an optional `AutomationStatus` filter, `get()`, and the actions `start()`, `stop()` and `refresh()` (activate the changes of an active automation).
- `PartnerApi` (`Laposta::partnerApi()`) with `accounts()`, and partner API key support: set the account to work in with the new `accountId` constructor argument or `Laposta::setAccountId()`; it is sent as the Basic authentication password.
- Filters, ordering and cursor pagination for the listings: `MemberListQuery` (state, label, search, `order_by`, order), `CampaignListQuery` (status) and `ReportListQuery`, accepted by `MemberApi::all()`, `CampaignApi::all()` and `ReportApi::all()`.
- `MemberApi::page()`, `CampaignApi::page()` and `ReportApi::page()`, returning a `PageResult` with `items()`, `hasMore()`, `nextCursor()` and `next()`.
- `MemberState`, `CampaignStatus` and `AutomationStatus` enums.
- `ApiException::getErrorDetails()` for the `details` of an error, such as where a label is still in use or why an automation could not be started.
- Examples for labels, labels of a member (`add_labels`, `remove_labels`), automations, paging through members and partner accounts.

### Changed

- `HistoryResult` now extends `PageResult`; its public methods are unchanged.
- `MemberApi::all()`, `CampaignApi::all()` and `ReportApi::all()` take an optional query; without one they send the same request as before.

## [2.4.0] - 2026-05-19

### Added

- `MemberApi::history()` and `CampaignApi::history()` for cursor-paginated member and campaign event history.
- `MemberHistoryQuery` and `CampaignHistoryQuery` for typed history parameters, including cursor pagination, `limit`, event-date range filters, event-date ordering, and member-history campaign filtering.
- `HistoryResult` for history responses, with helpers for events, pagination/order/filter metadata, next cursor, fetching the next page, and returning the decoded response data.
- `SortOrder` enum and shared query parameter helpers/interfaces for reusable typed query handling.
- `DateTimeInterface` support for history event-date filters and `CampaignApi::schedule()`, while keeping existing string arguments backward compatible.
- Runnable member and campaign history examples with `HistoryResult` helpers, bounded pagination loops, filter/order options, and concise event output.
- Schedule example coverage using a `DateTimeImmutable` value.
- Unit and integration coverage for history request parameters, cursor continuation, deterministic member-history pagination, campaign-history response shape, and schedule datetime handling.

## [2.3.0] - 2026-03-17

### Added

- Version-scoped release build that rewrites the public namespace to the release semver, for example `LapostaApi230`.
- Release smoke test and packaged archive for the version-scoped distribution.

## [2.2.0] - 2025-01-09

### Added

- Scoped distribution build tooling and release workflow for plugin-safe usage.
- Scoped build smoke test script.
- Third-party PSR license copies in `third-party-licenses/`.

### Changed

- Manual installation documentation to recommend the scoped build and clarify unscoped usage risks.

## [2.1.0] - 2025-01-06

### Added

- `ListApi::syncMembers()` for the JSON actions-based member sync endpoint, plus the accompanying `SyncAction` enum, integration test, and runnable example.

### Deprecated

- `ListApi::addOrUpdateMembers()` and `BulkMode` now point to the new syncMembers + SyncAction API.


## [2.0.1] - 2025-05-29

### Fixed

- Removed directories from `.gitattributes` that should be included in repository archives

## [2.0.0] - 2025-05-27

### Added

- API instance reuse via caching for improved performance
- Methods to manage caching behavior (enabling, disabling, clearing)
- Default use of cached instances in all API retrieval methods
- Expanded test coverage for instance reuse, disabling, and clearing of cached instances

## [2.0.0-rc.1] - 2025-05-20

### Changed

- Fully rewritten codebase; not backward compatible with v1.x
- Configuration and usage structure updated (see [README](README.md))
