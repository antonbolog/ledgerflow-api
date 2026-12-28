# Interfaces and Realtime

This document defines the ownership boundaries between the Laravel API, the merchant dashboard,
the internal admin panel, and realtime delivery. Exact route schemas belong in feature
specifications and generated API contracts once implementation begins.

## User interfaces

| Surface | Owner | Audience | Primary protocol |
|---|---|---|---|
| Merchant API (`/api/*`) | `ledgerflow-api` | The `ledgerflow-spa` BFF, on behalf of merchant users | HTTPS JSON |
| Merchant dashboard | `ledgerflow-spa` | Merchant users | Browser application |
| Admin panel (`/admin`), planned | `ledgerflow-api` | Authorized business operators | Filament server-driven UI |
| Realtime channels | `ledgerflow-api` | Authenticated merchant dashboard sessions | WebSocket/Reverb |

`ledgerflow-spa` never reads this repository's database, Redis keys, queues, or AWS services
directly. It consumes stable API contracts and authorized realtime events. Its BFF session store is
its own Redis namespace under separate ACL credentials, which `ledgerflow-api` never reads; see
[ADR 0007](../adr/0007-opaque-bff-session-custody.md).

## Authentication and authorization

Laravel Passport is the API authentication mechanism as of ANT-29: both `/api/*` routes run behind
`auth:api`, `Modules\Merchant\Application\Identity\MerchantContext` resolves that guard, and
`Modules\Merchant` owns merchant-user identity. Sanctum is removed and `personal_access_tokens` is
dropped, which revoked every token it had issued.

**Authentication is proved with real tokens, not test doubles**: a test mints a genuine Passport
token and sends it as an `Authorization: Bearer` header rather than installing a user through
`actingAs`, so the guard is what resolves the merchant.

**The browser contract above the token is decided and only partly implemented.**
[ADR 0006](../adr/0006-merchant-oauth-bff-authentication.md) selects Passport as the OAuth 2.0
authorization and resource server, the Authorization Code Grant with PKCE, and a confidential
first-party client owned by the Next.js BFF in `ledgerflow-spa`.
[ADR 0007](../adr/0007-opaque-bff-session-custody.md) supersedes ADR 0006's token cookies: the BFF
holds the access and refresh tokens only in a server-side session record in Redis, the browser holds
one opaque `__Host-` session cookie that carries no token, and the BFF calls `/api/*` with
`Authorization: Bearer` so the browser never reaches a resource endpoint directly.
Merchant resource routes stay session-free; a dedicated `merchant_web` session guard serves only
OAuth login and authorization, and the planned Filament panel authenticates operators through a
separate guard over a separate identity provider.
The sequences, cookie attributes, lifetimes, refresh and retry rules, and the limitations Passport
does not close are canonical in
[merchant OAuth and BFF authentication](../specifications/merchant/oauth-bff-authentication.md).

**ANT-29 has implemented the resource server and the authorization server.** Access tokens live 15
minutes, refresh tokens 14 days and personal access tokens one hour; no scope is defined; and CORS is
explicit, granting no browser origin.
The authorization server exposes `GET /oauth/authorize` and `POST /oauth/token` and nothing else,
enforces `S256` PKCE before the grant sees the request, signs merchants in on a throttled login page
over the `merchant_web` session guard, invalidates that session once an authenticated merchant has
attempted one authorization, and skips consent for one configured client id only.
Refresh rotation is a compare-and-set, `POST /api/auth/logout` revokes the presented access token
and its refresh token in one transaction, and `passport:purge` runs daily as bookkeeping.
Token-family tracking, replay detection and cascading revocation are not implemented and are not
claimed; password-change and WebSocket revocation stay deferred; the deployment domains remain open
items in that specification.
Local tooling mints tokens through a seeded personal access client that exists only in the local and
testing environments, and registers the local BFF client through `make demo-bff-client`.
None of them may be inferred from local development defaults.
The default-off `payments:smoke` command is the one exception to local-only personal access clients:
each enabled run uses its own disposable client, in any environment, under the
[runtime contract](../operations/runtime-contract.md#manual-payment-smoke).

Merchant authorization is tenant-scoped on the server. A merchant identifier supplied by a
client is never sufficient authority for accessing a payment.

Filament is planned and not installed. When it lands it uses a separately authorized admin access
path at `/admin`, authenticating operators through a separate identity provider rather than the
merchant provider that serves OAuth authorization; its session-cookie isolation is owned by that
panel's own contract. Model policies and explicit authorization protect both generated CRUD and
custom actions. Admin access does not imply DevOps or raw-data authority.

## Admin boundary

Filament is intended for business workflows such as:

- merchant and user support;
- payment search and read-only lifecycle inspection;
- explicitly authorized actions such as a future refund command;
- account restrictions and auditable business interventions;
- business-facing audit history.

Filament must not provide generic mutation of stored events, projections, outbox rows, payment
status, queue state, or AWS resources. A business action calls the same Application command and
domain invariants as an API action; it does not update event-sourced state directly.

Queue failures, DLQ redrive, Horizon operations, projection repair, and infrastructure state stay
in developer/DevOps tools unless a narrowly scoped operator workflow is separately designed,
authorized, and audited.

## WebSocket boundary

Laravel Reverb terminates WebSocket connections and authorizes private channels through the API
application. Redis Pub/Sub may fan broadcasts across multiple Reverb instances in local or AWS
topologies.

```text
ledgerflow-spa -> HTTPS API -> ledgerflow-api
ledgerflow-spa -> WebSocket -> Reverb -> authenticated channel
application event -> broadcast event -> Redis Pub/Sub -> Reverb instances -> browser
```

Redis Pub/Sub is transient fan-out. It is not a durable queue and cannot be the authority for a
payment transition. The browser must recover missed state through an API read after reconnecting.

**WebSocket authentication is deliberately deferred behind a separate contract.**
A browser WebSocket handshake cannot carry an `Authorization` header, so channel authorization
cannot reuse the BFF's bearer hop and would have to be proxied through the BFF instead. Reverb is
not installed and no merchant-facing realtime use case is specified, so the design is not invented
here. See
[merchant OAuth and BFF authentication](../specifications/merchant/oauth-bff-authentication.md#deferred).

## Contract ownership

- `ledgerflow-api` owns request, response, error, authentication, authorization, and broadcast
  event contracts.
- `ledgerflow-spa` owns rendering, client state, interaction, and reconnect behavior.
- Cross-repository changes require a versioned or backward-compatible contract plus coordinated
  acceptance evidence.
- Realtime events accelerate the UI; they never replace the query API as the recovery path.

## Deferred decisions

- exact API versioning and generated client approach;
- production hostnames, listed as an open item in
  [merchant OAuth and BFF authentication](../specifications/merchant/oauth-bff-authentication.md#open-items-owned-by-the-implementation-tasks);
- Next.js rendering mode and hosting topology;
- WebSocket channel authentication, channel names, event payloads, and reconnect/backfill strategy;
- admin role model, MFA policy, and audit-log implementation.

These decisions move into feature specifications or ADRs when their implementation milestone
starts.

