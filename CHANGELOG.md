# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.3.0] - 2026-12-12

### Fixed
- `#[Authenticated]` on both a class and its method no longer authenticates the
  request twice; identical declarations add their middleware once.
- `#[Authenticated]` combined with `#[GuestOnly]`, or two declarations with
  different `profile` values, now fail route extraction with
  `InvalidRouteDefinitionException` instead of building an unreachable or
  double-authenticated route.

### Changed
- `#[Authenticated]` and `#[GuestOnly]` implement
  `AggregatingRouteAttributeModifierInterface` and contribute unique middleware
  under `sirix.authentication.authenticate` (shared) and
  `sirix.authentication.guest_only`; `getMiddleware()` now returns an empty list.
- Requires `sirix/mezzio-routing-contracts` ^1.2.1 and conflicts with
  `sirix/mezzio-routing-attributes` <1.4.2.
- Upgrading: re-warm the compiled route cache; artifacts built by earlier
  versions keep the old middleware lists.
- Development: dropped Rector's `SetList::NAMING` from `rector.php`; Rector 2.9
  removed the set.

## [2.2.1] - 2026-11-22

### Fixed
- `AuthenticationManager::logout()` on a manager without a named storage (the
  container's `AuthManagerInterface`) now deletes the token from the storage
  that issued it. Before, it deleted from the default storage, so a token from
  another storage stayed valid while the transport was still detached. A token
  whose storage is not registered now fails loudly. Custom storages must issue
  tokens whose `getStorage()` returns their name under `authentication.storages`.
- `SessionTokenStorage` regenerates the session ID on login (`create()`). Logout
  does not regenerate: with `mezzio-session-ext` in `non_locking` mode the old
  session ID would keep the token record.

### Changed
- `same_site` (global `authentication.cookie.same_site` and per-profile
  `transport_options.same_site`) must be `Lax`, `Strict` or `None`,
  case-insensitive, and is emitted in that canonical form. Other values fail
  container construction. `SameSite=None` without `Secure` is still accepted.

## [2.2.0] - 2026-11-21

### Added
- PHP 8.6 support.

### Changed
- Development tooling: PHPUnit `^12.5`; mocks without expectations are now
  stubs. Rector targets PHP 8.3 (`UP_TO_PHP_83`) without the `EARLY_RETURN`
  set; PHP CS Fixer uses `@PHP8x3Migration`. CI runs PHP 8.3–8.6.
- Dev dependency `mezzio/mezzio-router` is now `^3.17 || ^4.1`: 3.15 and 3.16
  allow no supported PHP version.
- Added tests for the default-storage `AuthenticationManager`, invalid
  `authentication.storages` mappings, wrongly typed and blank cookie transport
  options, full cookie attributes on attach and detach, strict bearer scheme
  parsing, a well-formed but unknown token in `AuthenticateMiddleware`, non-list
  `roles` payloads and the HTTP exception defaults.

### Removed
- PHP 8.2 support. The supported window is now PHP 8.3–8.6.

## [2.1.0] - 2026-08-18

### Added
- `#[Authenticated]` and `#[GuestOnly]` accept an optional `profile` argument to select a named authentication profile.
- `ProfileMiddlewareFactory` resolves spec-based profile middleware via the routing-attributes pipeline.
- Added named authentication profiles through `authentication.profiles` and `AuthenticationProfileProviderInterface`. Each profile binds one token transport, storage, manager, and required/optional authentication middleware.
- Added per-profile built-in `transport_options`, with profile values taking precedence over global bearer or cookie options, and named application-provided transport mappings through `authentication.transports`.

### Changed
- Default-profile attribute behavior unchanged; profile selection is opt-in.
- Bumped `sirix/mezzio-routing-contracts` to `^1.1` and `sirix/mezzio-routing-attributes` to `^1.3`.

### Fixed
- Corrected the documentation of the built-in cookie transport `secure` default to `false`.

### Migration
- Existing `default_storage`, `transport.driver`, and `transport.storage` configuration remains supported without deprecation. To opt into profiles, add `authentication.profiles`, choose `authentication.default_profile` explicitly when unqualified services should use one, and use `AuthenticationProfileProviderInterface` to register routes for non-default profiles.

## [2.0.0] - 2026-08-13

### Changed
- **Breaking:** `AuthManagerInterface::login()` is now request- and response-aware. Replace `login($payload, $storage, $expiresAt)` with `login($request, $response, $payload, $expiresAt)`; it creates a token in the configured transport storage and attaches it to the response.
- **Breaking:** authentication requires both a token and actor. An actor provider that returns `null` rejects the token.
- **Breaking:** authentication middleware now propagates `StorageException` when a supplied token cannot be verified because storage is unavailable. `OptionalAuthenticateMiddleware` no longer passes through this failure, preventing `GuestOnlyMiddleware` from failing open.
- `authentication.transport.storage` is validated by `TokenStorageProviderFactory`; an unknown storage now raises `InvalidConfigValueException` during service creation.
- Invalid and expired session token records are discarded.
- Unified the built-in cookie transport default name as `sirix_authentication`.
- Unified the built-in cookie transport `secure` default as `false`;
- Updated the supported `sirix/container-resolver` constraint to `^0.2 || ^1.0`.

### Added
- Added `authentication.bearer.header` and `authentication.bearer.scheme` settings for the built-in bearer transport.

### Migration
- Update login handlers to pass the current request and response to `AuthManagerInterface::login()` and use its returned response.
- Ensure every accepted token can resolve to an `ActorInterface`; return `null` only to reject a token.
- Ensure your error middleware handles `StorageException` for requests carrying a token.

## [1.0.1] - 2026-08-12

### Changed
- Updated `sirix/container-resolver` dependency to `^0.2` (from `^0.1.0`).

## [1.0.0] - 2026-06-02

### Added
- Stable release of the token-based authentication package for Mezzio.
- Documented `sirix.authentication.context`, `sirix.authentication.token`, and `sirix.authentication.actor` as stable request attribute integration points.

### Changed
- Updated routing integration dependency to stable `sirix/mezzio-routing-contracts:^1.0`.
- Removed pre-1.0 Composer stability metadata.
- Clarified that `AuthManagerInterface` is the canonical HTTP request-aware API.
- Clarified that `SecurityActorProviderInterface` is for non-request or application-managed contexts and is not automatically synchronized with the current HTTP request.
- Updated routing attribute documentation for `sirix/mezzio-routing-attributes:^1.0`.
- Moved exception classes to the `Sirix\Mezzio\Authentication\Exception` namespace.
- Made factories use `sirix/container-resolver` for strict container service and configuration resolution instead of silently falling back.

### Documentation
- Removed the pre-1.0 warning.
- Documented request-bound authentication state, RBAC integration through `sirix.authentication.actor`, session middleware ordering, and cookie transport production recommendations.

## [0.1.0] - 2026-05-11

### Added
- Initial release of the authentication package for Mezzio.
- `AuthenticationManager` for login/logout/check/guest operations.
- Token-based authentication with `AuthToken` value object.
- `TokenAuthenticator` for authenticating tokens and resolving actors.
- `AuthenticationContext` for holding current authentication state.
- `TokenStorageProvider` with support for multiple storage backends.
- `NullTokenStorage` for testing/stateless scenarios.
- `SessionTokenStorage` for session-based token persistence via `mezzio/mezzio-session`.
- `BearerTokenTransport` for extracting tokens from `Authorization: Bearer` header.
- `CookieTokenTransport` for extracting/attaching tokens via cookies.
- `PayloadActorProvider` for extracting actor roles from token payload.
- `ContextActorProvider` for resolving the current actor from authentication context.
- `GuestActor` with default `guest` role.
- `TokenActor` for actors with token-derived roles.
- `NullActorProvider` for testing.
- `AuthenticateMiddleware` — PSR-15 middleware requiring authentication (throws 401).
- `OptionalAuthenticateMiddleware` — PSR-15 middleware for optional authentication.
- `GuestOnlyMiddleware` — PSR-15 middleware allowing only unauthenticated users (throws 403).
- `#[Authenticated]` and `#[GuestOnly]` attributes for optional routing-attributes integration.
- `AuthenticationException` (401) and `AlreadyAuthenticatedException` (403).
- `AuthenticationAttributes` enum for request attribute keys.
- Full PSR-11 factory support with `ConfigProvider` for laminas-servicemanager.
