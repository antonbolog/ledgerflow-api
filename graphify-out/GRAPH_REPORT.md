# Graph Report - ledgerflow-api  (2026-12-23)

## Corpus Check
- 296 files · ~163,790 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1787 nodes · 3418 edges · 166 communities (145 shown, 21 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 80 edges (avg confidence: 0.86)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `fc8f5a38`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ModuleBoundaryTest.php
- Illuminate\Support\Facades\Schema
- RecordingConnection
- RelayTransport
- MerchantLogoutController.php
- The sequence
- PaymentQueryTest.php
- DatabaseProjectionRebuild
- IntegrationDatabase
- RepairOutcome
- ProjectionRebuildTest.php
- Illuminate\Testing\TestResponse
- ADR 0003 — PostgreSQL idempotency arbitration
- RelayConfiguration
- Initial Relay Algorithm
- ADR 0004 — Lock-Through-Push Outbox Relay
- Deterministic Consumer Transaction
- Closure
- InitiationDeadlineCandidatesTest.php
- Initiation
- PaymentInitiationContext
- devDependencies
- StoredIdempotencyReceipt
- MerchantLoginController
- PaymentOutboxRetryTest.php
- Payments Module Instructions
- Docker Compose Local Stack
- Documentation Instructions
- GET /api/payments/{paymentId} Owned Payment Query
- TransportBackoff
- OpenApiContractTest.php
- OutboxRelayTest.php
- PaymentProjectionConsumerTest.php
- InitiationIntentArbitrationTest.php
- GET /api/payments/{paymentId} Contract
- RelayHeartbeat
- InitiationDeadlineTest.php
- ProjectionConfiguration
- IntentReceiptsTest.php
- composer.json
- require-dev
- Test Instructions
- Merchant/composer.json
- PaymentInitiated
- Canonical Repository Instructions (root AGENTS.md)
- config
- Decision
- One Job, One Transport Rule
- RelayPaymentOutboxCommandTest.php
- PassportFoundationTest.php
- RejectingQueue
- Paired Scheduler+Horizon Activation
- RuntimeException
- Psr\Log\LoggerInterface
- Illuminate\Support\Str
- Payments/composer.json
- CI GitHub Actions Workflow
- require
- scripts
- Merchant OAuth and BFF Authentication Specification
- T8 — Horizon-Supervised Projection Consumer
- PaymentsServiceProvider.php
- FailingLogger
- keywords
- Laravel\Passport\Passport
- DatabaseOutboxRepair
- extra
- rector.php
- PaymentInitiatedEnvelope
- User
- psr-4
- logging.php
- PaymentProjectionVerifierTest.php
- Token-scanner enforcement limits
- Deferred Sanctum/SPA Session Decisions
- oauth-bff-authentication.md
- Illuminate\Support\Facades\DB
- modules.php
- Five-State Relay Heartbeat
- Payments and Merchant Bounded Contexts
- Public Makefile Interface
- Controller.php
- entrypoint.sh
- 10-create-test-database.sh
- Filament Admin Boundary
- Cross-Repository Contract Ownership
- $_SERVER Env-Precedence Defect
- .github/AGENTS.md
- InitiatePayment
- CLAUDE.md → AGENTS.md pointer
- Empty Domain directories are deliberate
- Outbox payload read back, never re-serialised
- First Vertical Slice Scenario
- Permissive robots.txt Crawl Policy
- Merchant
- Sequences
- Modules\Merchant\Application\Identity\MerchantContext
- DatabaseOutboxRepair.php
- OutboxEnvelopeNotDerivable
- PaymentProjectionConsumer
- ProjectionEnvelopeRejected
- ProjectionGate
- OutboxRelay
- TestCase
- publish-images.sh
- 0006 - Authenticate merchants with Passport OAuth 2.0 behind a Next.js BFF
- AdvisoryExclusiveWaiter
- MerchantServiceProvider.php
- 0007 - Hold merchant OAuth tokens in a server-side BFF session behind an opaque cookie
- DatabasePaymentIntentDeadline
- BFF state in Redis
- Origins
- Throwable
- VerificationEnvelope
- Illuminate\Database\QueryException
- RetryingAtomicTransaction
- Illuminate\Database\Migrations\Migration
- Illuminate\Database\Schema\Blueprint
- Illuminate\Http\Request
- NginxAccessLogContractTest.php
- MerchantServiceProvider
- Illuminate\Console\Command
- IdempotencyPayloadMismatch

## God Nodes (most connected - your core abstractions)
1. `Merchant` - 58 edges
2. `ProjectionGate` - 44 edges
3. `PaymentInitiated` - 40 edges
4. `RetryingAtomicTransaction` - 40 edges
5. `PaymentInitiationContext` - 38 edges
6. `User` - 34 edges
7. `DatabaseProjectionVerifier` - 33 edges
8. `PaymentInitiatedEnvelope` - 32 edges
9. `IntegrationDatabase` - 31 edges
10. `PaymentProjectionConsumer` - 30 edges

## Surprising Connections (you probably didn't know these)
- `Unknown and Foreign Payment IDs Answer Identically` --semantically_similar_to--> `Sensitive Payment Data Never Logged`  [INFERRED] [semantically similar]
  README.md → AGENTS.md
- `No Second Development Environment in CI` --conceptually_related_to--> `Docker Compose Local Stack`  [INFERRED]
  .github/AGENTS.md → compose.yaml
- `Record Evidence Only After Source Inspection and Validation` --semantically_similar_to--> `Payments Evidence Discipline (real infra only when needed)`  [INFERRED] [semantically similar]
  docs/AGENTS.md → Modules/Payments/AGENTS.md
- `Payments Evidence Discipline (real infra only when needed)` --semantically_similar_to--> `Avoid Sleeps When Synchronization Is Possible`  [INFERRED] [semantically similar]
  Modules/Payments/AGENTS.md → tests/AGENTS.md
- `Payments Evidence Discipline (real infra only when needed)` --semantically_similar_to--> `Non-Vacuous Controls and Proven Failure Paths`  [INFERRED] [semantically similar]
  Modules/Payments/AGENTS.md → tests/AGENTS.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Asynchronous Payments Projection Delivery Flow** — readme_post_api_payments, agents_outbox_relay, agents_payments_projection_queue, agents_projection_consumer, readme_payment_details_read_model, readme_get_api_payments_paymentid [EXTRACTED 1.00]
- **Make-Driven Validation Contract Across Local and CI** — agents_make_public_interface, agents_make_check, agents_make_ci, _github_workflows_ci_check_job, _github_agents_no_duplicate_command_sequences, compose_stack [EXTRACTED 1.00]
- **POST to GET Payments Delivery Pipeline** — docs_specifications_payments_initiation_and_idempotency_atomic_write, docs_specifications_payments_outbox_delivery_initial_relay_algorithm, docs_architecture_messaging_and_queues_payments_projection_queue, docs_specifications_payments_projection_and_query_consumer_transaction, docs_specifications_payments_projection_and_query_query_contract, docs_operations_runtime_contract_projection_profile_pairing [EXTRACTED 1.00]
- **Separation of Poison Budget from Transport and Backlog** — docs_specifications_payments_projection_and_query_failure_classification, docs_specifications_payments_projection_and_query_projection_failure_generation_fence, docs_specifications_payments_projection_and_query_operator_retry_command, docs_specifications_payments_outbox_delivery_state_transitions, docs_specifications_payments_outbox_delivery_writer_ownership_split [EXTRACTED 1.00]
- **Deferred Projection Gate and Its Reciprocal Obligations** — docs_adr_0004_lock_through_push_outbox_relay_hs_1, docs_specifications_payments_verification_and_rebuild_projection_gate, docs_specifications_payments_outbox_delivery_initial_relay_algorithm, docs_specifications_payments_projection_and_query_consumer_transaction, docs_specifications_payments_projection_and_query_query_contract, docs_roadmap_t11 [EXTRACTED 1.00]
- **Path-Scoped Agent Instruction System with CLAUDE.md Parity** — agents_repository_instructions, _github_agents_github_automation_instructions, modules_payments_agents_payments_module_instructions, docs_agents_documentation_instructions, tests_agents_test_instructions, agents_make_agent_check [EXTRACTED 1.00]

## Communities (166 total, 21 thin omitted)

### Community 0 - "ModuleBoundaryTest.php"
Cohesion: 0.07
Nodes (22): DomainException, Illuminate\Database\ConcurrencyErrorDetector, Illuminate\Database\DetectsConcurrencyErrors, InvalidArgumentException, InvalidPaymentInitiation, self, PaymentAlreadyInitiated, self (+14 more)

### Community 2 - "RecordingConnection"
Cohesion: 0.14
Nodes (3): LogicException, IncompleteVerificationScope, RecordingConnection

### Community 3 - "RelayTransport"
Cohesion: 0.07
Nodes (17): Illuminate\Cache\ArrayStore, Illuminate\Cache\RedisStore, Illuminate\Console\Scheduling\Schedule, Illuminate\Contracts\Console\Kernel, Illuminate\Queue\Jobs\InspectedJob, Illuminate\Queue\SyncQueue, Illuminate\Support\Carbon, Illuminate\Support\Collection (+9 more)

### Community 4 - "MerchantLogoutController.php"
Cohesion: 0.28
Nodes (4): Laravel\Passport\AccessToken, Laravel\Passport\Contracts\OAuthenticatable, MerchantLogoutController, MerchantTokenRevocation

### Community 5 - "The sequence"
Cohesion: 0.11
Nodes (17): 10. Stop, 1. Initiate a payment, 2. Watch the read model catch up, 3. Prove idempotency, 4. Take Redis away, 5. Give Redis back, 6. Break the read model on purpose, 7. Detect the corruption, read-only (+9 more)

### Community 6 - "PaymentQueryTest.php"
Cohesion: 0.05
Nodes (24): ProblemType, ProblemDetails, Illuminate\Database\Query\JoinClause, Illuminate\Http\JsonResponse, PaymentNotFound, self, findOwned(), PendingIntent (+16 more)

### Community 7 - "DatabaseProjectionRebuild"
Cohesion: 0.13
Nodes (6): rebuild(), RebuildReason, self, RebuildOutcome, DatabaseProjectionRebuild, RebuildReason

### Community 8 - "IntegrationDatabase"
Cohesion: 0.14
Nodes (3): boundedRows(), arbitrationObservedRows(), IntegrationDatabase

### Community 9 - "RepairOutcome"
Cohesion: 0.32
Nodes (5): repair(), RepairMutationState, RepairReason, self, RepairOutcome

### Community 10 - "ProjectionRebuildTest.php"
Cohesion: 0.10
Nodes (8): self, RebuildConfiguration, ProjectionGateLocks, expectAbandonedRebuildGateClosed(), rebuildLockHeld(), rebuildSeed(), rebuildWithConfig(), rebuildWithFailingLogger()

### Community 11 - "Illuminate\Testing\TestResponse"
Cohesion: 0.16
Nodes (10): Illuminate\Database\Events\TransactionBeginning, Illuminate\Testing\TestResponse, Laravel\Passport\Client, callLogout(), callPayments(), loggedInMerchant(), accessTokenId(), grantedPair() (+2 more)

### Community 12 - "ADR 0003 — PostgreSQL idempotency arbitration"
Cohesion: 0.10
Nodes (21): ADR 0001 — Custom DDD module layout, Cross-module access only through Application, Four-layer module convention (Domain/Application/Infrastructure/Http), Rejected: third-party DDD scaffolding package, ADR 0002 — Payments Domain event-sourcing allowlist, Exact class-name matching, never namespace prefixes, LEDGERFLOW_DOMAIN_ALLOWLIST constant, Projector named and excluded from Domain (+13 more)

### Community 13 - "RelayConfiguration"
Cohesion: 0.20
Nodes (4): PaymentOutboxStatusCommand, self, RelayConfiguration, stdClass

### Community 14 - "Initial Relay Algorithm"
Cohesion: 0.11
Nodes (24): Ambiguous Commit Outcome, HS-1 — Deliberately Omitted Projection Gate, OutboxRelay::relayOne(), RelayPaymentOutboxCommand, SKIP LOCKED Relay Concurrency, Event and Delivery Path, Rebuild Path, M4 — Relay, Projection, and Query (+16 more)

### Community 15 - "ADR 0004 — Lock-Through-Push Outbox Relay"
Cohesion: 0.18
Nodes (24): Ledgerflow architecture index, Payments vertical slice, ADR 0004 — Lock-Through-Push Outbox Relay, Lightweight ADR Format, Architecture Decision Records Index, Messaging and Queues, Payments Flow, Runtime Contract (+16 more)

### Community 16 - "Deterministic Consumer Transaction"
Cohesion: 0.14
Nodes (16): Payments Minimal Data Model, Payments Write Path, Payments Tracer Bullet, T10 — Verification and Targeted Repair, T6 — Atomic Idempotent Payment Initiation, Atomic Idempotent Write, T3 Blocking Compatibility Evidence (Q1–Q5), Merchant-Scoped Idempotency Receipt (+8 more)

### Community 17 - "Closure"
Cohesion: 0.06
Nodes (21): Closure, Command, Illuminate\Contracts\Auth\Authenticatable, Illuminate\Foundation\Http\FormRequest, Illuminate\Validation\Rule, Laravel\Passport\Http\Controllers\AuthorizationController, MerchantAuthorizationController, OAuthClient (+13 more)

### Community 18 - "InitiationDeadlineCandidatesTest.php"
Cohesion: 0.13
Nodes (11): deadlineAt(), deadlineAwait(), deadlineAwaitClockPast(), deadlineExpectGateFirstOnEveryAttempt(), deadlineHarness(), deadlineObservedRows(), deadlineServerMessage(), deadlineStatementLog() (+3 more)

### Community 19 - "Initiation"
Cohesion: 0.13
Nodes (9): Illuminate\Contracts\Debug\ExceptionHandler, Illuminate\Support\Facades\Auth, intentExpiryIn(), intentHeaders(), intentPost(), showPayment(), Initiation, callPaymentRoutes() (+1 more)

### Community 20 - "PaymentInitiationContext"
Cohesion: 0.11
Nodes (12): reserveIntent(), PaymentInitiationContext, arm(), recheck(), self, installContentionRig(), deadlineInitiate(), boundedRun() (+4 more)

### Community 21 - "devDependencies"
Cohesion: 0.11
Nodes (17): concurrently, laravel-vite-plugin, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite (+9 more)

### Community 22 - "StoredIdempotencyReceipt"
Cohesion: 0.21
Nodes (3): ReceiptCandidate, self, StoredIdempotencyReceipt

### Community 23 - "MerchantLoginController"
Cohesion: 0.16
Nodes (8): Illuminate\Contracts\Auth\Factory, Illuminate\Contracts\Auth\StatefulGuard, Illuminate\Contracts\View\View, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Redirect, Laravel\Passport\Http\Controllers\AccessTokenController, MerchantLoginController, EndMerchantAuthorizationSession

### Community 24 - "PaymentOutboxRetryTest.php"
Cohesion: 0.11
Nodes (14): Carbon\CarbonInterval, Illuminate\Console\Events\CommandFinished, Illuminate\Log\Events\MessageLogged, Illuminate\Support\Arr, Illuminate\Support\Facades\Event, operatorCapturedLogs(), operatorEnvelope(), operatorLogsOfCategory() (+6 more)

### Community 25 - "Payments Module Instructions"
Cohesion: 0.12
Nodes (19): ADR 0001 Custom DDD Module Layout, Merchant Bounded Context, Custom DDD Module Layout (Domain/Application/Infrastructure/Http), One-Connection Transaction Ownership, Payments Bounded Context, Sensitive Payment Data Never Logged, Boundaries, Payments Compatibility Contracts (aliases, versions, payloads, fingerprints) (+11 more)

### Community 26 - "Docker Compose Local Stack"
Cohesion: 0.27
Nodes (11): make projection-contract Disposable Compose Proof, make projection-start / projection-stop Pair Activation, app (PHP-FPM) Service, horizon Service (projection profile), postgres Service, projection Compose Profile, redis Service, scheduler Service (projection profile) (+3 more)

### Community 27 - "Documentation Instructions"
Cohesion: 0.17
Nodes (12): Ledgerflow Fintech System, docs/roadmap.md Delivery Authority, Documentation Instructions, Documentation Ownership Map, Ownership, Rules, Update the Smallest Canonical Document, docs CLAUDE.md Adapter (+4 more)

### Community 28 - "GET /api/payments/{paymentId} Owned Payment Query"
Cohesion: 0.21
Nodes (12): ADR 0004 Lock-Through-Push Outbox Relay, Single-Owner Messaging and Queue Ownership, Scheduler-Driven Outbox Relay, payments:outbox:retry Reactivation Command, payments-projection Redis Queue, Horizon-Supervised Projection Consumer, Monotonic projection_failure_generation Fence, Deferred Shared Projection Gate (T11) (+4 more)

### Community 30 - "OpenApiContractTest.php"
Cohesion: 0.27
Nodes (3): openApiBodyProperties(), openApiDocument(), openApiOperation()

### Community 31 - "OutboxRelayTest.php"
Cohesion: 0.18
Nodes (6): Illuminate\Database\Events\TransactionCommitted, Illuminate\Database\Events\TransactionRolledBack, ArrayObject, relay(), relayCapturedLogs(), relayLogField()

### Community 32 - "PaymentProjectionConsumerTest.php"
Cohesion: 0.09
Nodes (12): Illuminate\Database\UniqueConstraintViolationException, Illuminate\Support\Facades\Log, Modules\Payments\Infrastructure\Projection\ProjectionOutcome, ArrayObject, projectionCapturedLogs(), projectionEnvelope(), projectionLogContexts(), SqlStates (+4 more)

### Community 33 - "InitiationIntentArbitrationTest.php"
Cohesion: 0.17
Nodes (7): Illuminate\Database\Query\Builder, ReservationRaced, DatabaseIdempotencyReceipts, Modules\Payments\Application\Initiation\IdempotencyReceipts, arbitrationCommitCompetitor(), arbitrationRacing(), RacingReceipts

### Community 34 - "GET /api/payments/{paymentId} Contract"
Cohesion: 0.22
Nodes (10): Eight Production Types Budget, Query a Payment Endpoint, Delivery Status Summary, T9 — Merchant-Scoped Payment Query, No Dependency Without a Consumer, POST /api/payments Contract, RFC 9457 Problem Details Contract, DatabasePaymentQuery Adapter (+2 more)

### Community 35 - "RelayHeartbeat"
Cohesion: 0.23
Nodes (4): Illuminate\Contracts\Cache\Factory, RelayPaymentOutboxCommand, RelayHeartbeat, Modules\Payments\Infrastructure\Relay\RelayOutcome

### Community 36 - "InitiationDeadlineTest.php"
Cohesion: 0.19
Nodes (9): boundedAwait(), boundedAwaitInsideMargin(), boundedContext(), boundedExpectAttemptOrder(), boundedExpiryIn(), boundedLog(), boundedWrites(), ArrayObject (+1 more)

### Community 38 - "ProjectionConfiguration"
Cohesion: 0.08
Nodes (10): AppServiceProvider, HorizonServiceProvider, Illuminate\Console\Events\CommandStarting, Illuminate\Support\ServiceProvider, Laravel\Horizon\Horizon, Laravel\Horizon\ProvisioningPlan, Laravel\Horizon\SupervisorOptions, self (+2 more)

### Community 39 - "IntentReceiptsTest.php"
Cohesion: 0.25
Nodes (7): Initiations, intentCandidateIntents(), intentHistorical(), intentReceiptRow(), intentReceipts(), intentReserve(), IdempotencyReceipts

### Community 40 - "composer.json"
Cohesion: 0.18
Nodes (10): autoload-dev, psr-4, description, license, minimum-stability, name, prefer-stable, Tests\\ (+2 more)

### Community 41 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, driftingly/rector-laravel, fakerphp/faker, larastan/larastan, laravel/pint, mockery/mockery, nunomaduro/collision, pestphp/pest (+3 more)

### Community 42 - "Test Instructions"
Cohesion: 0.22
Nodes (10): Record Evidence Only After Source Inspection and Validation, Payments Evidence Discipline (real infra only when needed), Evidence quality, Isolation, ledgerflow_test Mutation Boundary, Never Flush Shared Redis; Delete Only Owned Keys, Avoid Sleeps When Synchronization Is Possible, Non-Vacuous Controls and Proven Failure Paths (+2 more)

### Community 43 - "Merchant/composer.json"
Cohesion: 0.18
Nodes (10): autoload, autoload-dev, psr-4, psr-4, description, name, Modules\\Merchant\\, Modules\\Merchant\\Database\\Factories\\ (+2 more)

### Community 44 - "PaymentInitiated"
Cohesion: 0.14
Nodes (10): DateTimeImmutable, DateTimeZone, Illuminate\Database\Events\QueryExecuted, PaymentInitiated, persistOnePayment(), handWrittenPaymentInitiated(), runOutboxWriter(), Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent (+2 more)

### Community 45 - "Canonical Repository Instructions (root AGENTS.md)"
Cohesion: 0.25
Nodes (8): GitHub Automation Instructions, No Second Development Environment in CI, .github CLAUDE.md Adapter, ADR 0002 Payments Domain Event-Sourcing Allowlist, make agent-check Instruction Parity Guard, Nested AGENTS.md Path Scoping with CLAUDE.md Adapters, Canonical Repository Instructions (root AGENTS.md), Framework-Independent Domain with Event-Sourcing Allowlist

### Community 46 - "config"
Cohesion: 0.20
Nodes (10): pestphp/pest-plugin, php-http/discovery, wikimedia/composer-merge-plugin, config, allow-plugins, optimize-autoloader, platform, preferred-install (+2 more)

### Community 47 - "Decision"
Cohesion: 0.05
Nodes (39): 0004 — Publish the payment outbox with a lock-through-push relay, without a shared projection gate, Alternatives considered, Consequences, Context, Decision, HS-1 — the shared projection gate is deliberately omitted here, Measured evidence, Related (+31 more)

### Community 48 - "One Job, One Transport Rule"
Cohesion: 0.22
Nodes (10): ADR Candidate Backlog, OpenSearch Adoption Gate, Planned AWS Topology, One Image, Independently Supervised Processes, Redis/SQS Capability Map, SQS Adoption Boundary, One Job, One Transport Rule, Source-of-Truth Hierarchy (+2 more)

### Community 49 - "RelayPaymentOutboxCommandTest.php"
Cohesion: 0.22
Nodes (7): Illuminate\Contracts\Foundation\Application, bindRelayCommand(), passContexts(), passLogs(), ArrayObject, Closure, steppingClock()

### Community 50 - "PassportFoundationTest.php"
Cohesion: 0.14
Nodes (7): Illuminate\Auth\SessionGuard, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\Route, Laravel\Passport\Guards\TokenGuard, Laravel\Passport\PassportServiceProvider, Symfony\Component\HttpKernel\Exception\HttpException, preflightFromBrowserOrigin()

### Community 51 - "RejectingQueue"
Cohesion: 0.28
Nodes (4): Illuminate\Contracts\Queue\Factory, self, RejectingQueue, RedisException

### Community 52 - "Paired Scheduler+Horizon Activation"
Cohesion: 0.22
Nodes (9): payments-projection Logical Queue, Application Process Topology, Repository Deploy Ownership, Bounded projection-contract Deadline, Paired Scheduler+Horizon Activation, Container Contract, Disposable-Project Image Build Limitation, Queue Transport Policy (+1 more)

### Community 53 - "RuntimeException"
Cohesion: 0.12
Nodes (9): self, ProjectionRebuilding, ProjectionEnvelopeMissing, RebuildFenceFailed, RebuildStepFailed, VerificationSnapshotUnavailable, Modules\Payments\Application\Rebuild\RebuildReason, StringCodeException (+1 more)

### Community 54 - "Psr\Log\LoggerInterface"
Cohesion: 0.20
Nodes (4): Factory, Illuminate\Database\Connection, ProjectionFailureRecorder, Psr\Log\LoggerInterface

### Community 55 - "Illuminate\Support\Str"
Cohesion: 0.12
Nodes (4): Illuminate\Support\Str, insertPaymentDetails(), insertReceipt(), Pdo\Mysql

### Community 56 - "Payments/composer.json"
Cohesion: 0.22
Nodes (8): autoload, autoload-dev, psr-4, psr-4, description, name, Modules\\Payments\\, Modules\\Payments\\Tests\\

### Community 57 - "CI GitHub Actions Workflow"
Cohesion: 0.32
Nodes (8): Least-Privilege Job Permissions and Non-Persisted Credentials, Workflows Must Not Duplicate Tool Command Sequences, check Job (make ci), Compose Diagnostics on Failure Step, CI GitHub Actions Workflow, make check Validation Contract, make ci Full Contract, Makefile as Public Development Interface

### Community 58 - "require"
Cohesion: 0.25
Nodes (8): require, laravel/framework, laravel/horizon, laravel/passport, laravel/tinker, nwidart/laravel-modules, php, spatie/laravel-event-sourcing

### Community 59 - "scripts"
Cohesion: 0.25
Nodes (8): scripts, post-autoload-dump, post-update-cmd, pre-package-uninstall, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump, Illuminate\\Foundation\\ComposerScripts::prePackageUninstall, @php artisan package:discover --ansi, @php artisan vendor:publish --tag=laravel-assets --ansi --force

### Community 60 - "Merchant OAuth and BFF Authentication Specification"
Cohesion: 0.12
Nodes (17): Browser-to-BFF CSRF and origin validation, Client registration, Cookie contract, Decision, Deferred, Given, Guard layout, Limitations and non-claims (+9 more)

### Community 61 - "T8 — Horizon-Supervised Projection Consumer"
Cohesion: 0.18
Nodes (13): Lock-Through-Push Publication, Safe Duplicate Over Lost Message, Queue Failure Ownership, Required Operational Evidence, T8 — Horizon-Supervised Projection Consumer, SQLSTATE Retry Allowlist, False-Positive Publication Acknowledgement, Outbox State Transitions (+5 more)

### Community 62 - "PaymentsServiceProvider.php"
Cohesion: 0.13
Nodes (11): Illuminate\Database\ConnectionInterface, Illuminate\Database\Events\TransactionCommitting, PaymentOutboxWriter, ContentionProbe, IdentityRecorder, boundedContention(), ThrowingProjector, Spatie\EventSourcing\EventHandlers\Projectors\Projector (+3 more)

### Community 63 - "FailingLogger"
Cohesion: 0.38
Nodes (4): relayWithRejectingTransport(), FailingLogger, Psr\Log\AbstractLogger, Stringable

### Community 64 - "keywords"
Cohesion: 0.29
Nodes (7): keywords, cqrs, ddd, event-sourcing, fintech, laravel, payments

### Community 65 - "Laravel\Passport\Passport"
Cohesion: 0.26
Nodes (4): Laravel\Passport\ClientRepository, Laravel\Passport\Passport, ProvisionBffClientCommand, PersonalAccessClientSeeder

### Community 66 - "DatabaseOutboxRepair"
Cohesion: 0.24
Nodes (4): DatabaseOutboxRepair, RepairMutationState, RepairReason, Modules\Payments\Application\Repair\RepairReason

### Community 67 - "extra"
Cohesion: 0.33
Nodes (6): extra, laravel, merge-plugin, dont-discover, include, Modules/*/composer.json

### Community 68 - "rector.php"
Cohesion: 0.33
Nodes (5): Rector\Config\RectorConfig, Rector\Php55\Rector\String_\StringClassNameToClassConstantRector, RectorLaravel\Rector\ArrayDimFetch\EnvVariableToEnvHelperRector, RectorLaravel\Rector\ArrayDimFetch\ServerVariableToRequestFacadeRector, RectorLaravel\Set\LaravelSetList

### Community 69 - "PaymentInitiatedEnvelope"
Cohesion: 0.26
Nodes (4): Carbon\CarbonImmutable, PaymentInitiatedEnvelope, CarbonImmutable, ReflectionProperty

### Community 70 - "User"
Cohesion: 0.13
Nodes (10): DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Foundation\Auth\User, Illuminate\Support\Facades\Hash, SetDemoPasswordCommand, User, MerchantDatabaseSeeder (+2 more)

### Community 71 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 72 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 73 - "PaymentProjectionVerifierTest.php"
Cohesion: 0.06
Nodes (17): verify(), self, VerificationReport, DatabaseProjectionVerifier, CarbonImmutable, VerificationFinding, self, VerificationConfiguration (+9 more)

### Community 74 - "Token-scanner enforcement limits"
Cohesion: 0.50
Nodes (4): ModuleBoundaryTest Architecture Enforcement, Named Laravel global-helper denylist, Token-scanner enforcement limits, Native single-segment PHP types outside the exception

### Community 75 - "Deferred Sanctum/SPA Session Decisions"
Cohesion: 0.50
Nodes (4): Frontend Deployment Gate, Deferred Sanctum/SPA Session Decisions, MerchantContext Tenant Resolution, Sanctum Bearer-Token Authentication

### Community 76 - "oauth-bff-authentication.md"
Cohesion: 0.25
Nodes (8): Deployment Boundaries, GitHub Actions OIDC Role Assumption, Immutable Artifact Delivery Model, Three-Repository Ownership Split, Interfaces and Realtime, User Interface Surface Ownership, Ledgerflow System Overview, Payments Specifications Index

### Community 77 - "Illuminate\Support\Facades\DB"
Cohesion: 0.10
Nodes (10): Illuminate\Database\Console\WipeCommand, Illuminate\Database\DatabaseManager, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Process, Illuminate\Support\Facades\Schedule, repairSeed() (+2 more)

### Community 79 - "Five-State Relay Heartbeat"
Cohesion: 0.67
Nodes (3): PaymentOutboxStatusCommand, Five-State Relay Heartbeat, schedule:work First-Tick Latency

### Community 80 - "Payments and Merchant Bounded Contexts"
Cohesion: 0.67
Nodes (3): ADR 0001 Custom DDD Module Layout, ADR 0002 Payments Domain Event-Sourcing Allowlist, Payments and Merchant Bounded Contexts

### Community 81 - "Public Makefile Interface"
Cohesion: 0.67
Nodes (3): Public Makefile Interface, PHPStan Level 10 Without Baseline, Resilience Test Environment Rules

### Community 90 - "InitiatePayment"
Cohesion: 0.36
Nodes (6): Illuminate\Http\Response, InitiatePayment, AtomicTransaction, IdempotencyReceipts, PaymentIntentDeadline, InitiatePaymentController

### Community 114 - "Merchant"
Cohesion: 0.13
Nodes (13): Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Eloquent\Relations\HasMany, Illuminate\Notifications\Notifiable (+5 more)

### Community 115 - "Sequences"
Cohesion: 0.20
Nodes (10): 1. Login, 2. Authorization redirect, 3. Callback, 4. Token exchange, 5. Authenticated request, 6. Refresh, 7. Retry, 8. Logout (+2 more)

### Community 116 - "Modules\Merchant\Application\Identity\MerchantContext"
Cohesion: 0.13
Nodes (5): Modules\Merchant\Application\Identity\MerchantContext, PaymentIntentHeaders, __construct(), recentIntents(), CountingMerchantContext

### Community 117 - "DatabaseOutboxRepair.php"
Cohesion: 0.25
Nodes (3): RepairMutationState, RepairIntent, Modules\Payments\Application\Repair\RepairMutationState

### Community 119 - "PaymentProjectionConsumer"
Cohesion: 0.21
Nodes (4): Illuminate\Contracts\Queue\ShouldQueueAfterCommit, PaymentProjectionConsumer, ProjectPaymentEvent, ProjectionOutcome

### Community 124 - "ProjectionEnvelopeRejected"
Cohesion: 0.19
Nodes (3): self, self, ProjectionEnvelopeRejected

### Community 125 - "ProjectionGate"
Cohesion: 0.25
Nodes (7): ProjectionGateState, ProjectionGate, Modules\Payments\Infrastructure\Projection\ProjectionGateState, isolationGateState(), controlRowViolation(), gate(), markRebuilding()

### Community 127 - "TestCase"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, TestCase

### Community 129 - "0006 - Authenticate merchants with Passport OAuth 2.0 behind a Next.js BFF"
Cohesion: 0.22
Nodes (9): 0006 - Authenticate merchants with Passport OAuth 2.0 behind a Next.js BFF, Alternatives considered, Consequences, Context, Decision, Related, Why a confidential client with PKCE rather than a public one, Why a dedicated `merchant_web` guard, and what it does not buy (+1 more)

### Community 130 - "AdvisoryExclusiveWaiter"
Cohesion: 0.23
Nodes (3): Illuminate\Support\Sleep, AdvisoryExclusiveWaiter, DeadlineMarginProbe

### Community 131 - "MerchantServiceProvider.php"
Cohesion: 0.20
Nodes (6): Illuminate\Cache\RateLimiting\Limit, Illuminate\Database\Eloquent\Relations\Relation, Illuminate\Support\Facades\RateLimiter, NoAuthenticatedMerchantUser, self, AuthenticatedMerchantContext

### Community 132 - "0007 - Hold merchant OAuth tokens in a server-side BFF session behind an opaque cookie"
Cohesion: 0.22
Nodes (9): 0007 - Hold merchant OAuth tokens in a server-side BFF session behind an opaque cookie, Alternatives considered, Consequences, Context, Decision, Related, What of ADR 0006 is superseded, and what stands, Why a crash after rotation is session loss, not self-healing (+1 more)

### Community 135 - "DatabasePaymentIntentDeadline"
Cohesion: 0.21
Nodes (4): PaymentIntentDeadlineRefused, self, DatabasePaymentIntentDeadline, Modules\Payments\Application\Initiation\PaymentIntentDeadline

### Community 137 - "BFF state in Redis"
Cohesion: 0.50
Nodes (4): BFF state in Redis, Identifiers are bearer secrets, OAuth transaction record, Session record

### Community 139 - "Origins"
Cohesion: 0.67
Nodes (3): Origins, What production requires, What the local origins mean

### Community 145 - "Throwable"
Cohesion: 0.15
Nodes (9): ProblemType, ProblemDetailsMapper, Illuminate\Auth\AuthenticationException, Illuminate\Validation\ValidationException, PaymentIntentSessionTerminated, self, self, ProjectionFailureClassification (+1 more)

### Community 148 - "VerificationEnvelope"
Cohesion: 0.27
Nodes (5): self, VerificationEnvelope, verificationCanonicalEvent(), verificationCanonicalPayload(), verificationEnvelope()

### Community 150 - "Illuminate\Database\QueryException"
Cohesion: 0.24
Nodes (4): Illuminate\Database\QueryException, Laravel\Passport\Bridge\RefreshTokenRepository, League\OAuth2\Server\Exception\OAuthServerException, AtomicRefreshTokenRepository

### Community 153 - "RetryingAtomicTransaction"
Cohesion: 0.12
Nodes (10): Illuminate\Database\DeadlockException, Illuminate\Database\DetectsLostConnections, IdempotencyContention, self, RetryingAtomicTransaction, Modules\Payments\Application\Initiation\AtomicTransaction, Closure, run() (+2 more)

### Community 156 - "Illuminate\Http\Request"
Cohesion: 0.23
Nodes (7): Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Request, Laravel\Passport\Exceptions\OAuthServerException, RequireProofKeyForCodeExchange, Symfony\Component\HttpFoundation\Response

### Community 157 - "NginxAccessLogContractTest.php"
Cohesion: 0.60
Nodes (3): nginxDirectives(), nginxSelectedLogFormat(), nginxStatements()

### Community 173 - "MerchantServiceProvider"
Cohesion: 0.38
Nodes (3): MerchantServiceProvider, AuthFactory, StatefulGuard

### Community 175 - "Illuminate\Console\Command"
Cohesion: 0.31
Nodes (3): Illuminate\Console\Command, IssueDemoTokenCommand, PaymentOutboxRetryCommand

## Knowledge Gaps
- **211 isolated node(s):** `name`, `description`, `Modules\\Merchant\\`, `Modules\\Merchant\\Database\\Factories\\`, `Modules\\Merchant\\Database\\Seeders\\` (+206 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **21 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Merchant` connect `Merchant` to `PaymentQueryTest.php`, `ProjectionRebuildTest.php`, `Illuminate\Testing\TestResponse`, `InitiationDeadlineCandidatesTest.php`, `Initiation`, `PaymentInitiationContext`, `Illuminate\Database\QueryException`, `PaymentOutboxRetryTest.php`, `RetryingAtomicTransaction`, `OpenApiContractTest.php`, `PaymentProjectionConsumerTest.php`, `InitiationIntentArbitrationTest.php`, `InitiationDeadlineTest.php`, `IntentReceiptsTest.php`, `PaymentInitiated`, `Illuminate\Support\Str`, `PaymentsServiceProvider.php`, `Laravel\Passport\Passport`, `User`, `PaymentProjectionVerifierTest.php`, `Illuminate\Support\Facades\DB`, `Modules\Merchant\Application\Identity\MerchantContext`?**
  _High betweenness centrality (0.045) - this node is a cross-community bridge._
- **Why does `ProjectionGate` connect `ProjectionGate` to `PaymentQueryTest.php`, `ProjectionRebuildTest.php`, `RelayConfiguration`, `InitiationDeadlineCandidatesTest.php`, `RetryingAtomicTransaction`, `OutboxRelayTest.php`, `PaymentProjectionConsumerTest.php`, `InitiationIntentArbitrationTest.php`, `InitiationDeadlineTest.php`, `RelayPaymentOutboxCommandTest.php`, `RuntimeException`, `Psr\Log\LoggerInterface`, `PaymentsServiceProvider.php`, `PaymentInitiatedEnvelope`, `PaymentProjectionVerifierTest.php`, `Illuminate\Support\Facades\DB`, `DatabaseOutboxRepair.php`, `PaymentProjectionConsumer`, `OutboxRelay`?**
  _High betweenness centrality (0.028) - this node is a cross-community bridge._
- **Why does `ProjectionEnvelopeRejected` connect `ProjectionEnvelopeRejected` to `PaymentProjectionConsumerTest.php`, `DatabaseOutboxRepair`, `PaymentInitiatedEnvelope`, `PaymentProjectionVerifierTest.php`, `DatabaseOutboxRepair.php`, `RuntimeException`, `PaymentProjectionConsumer`, `PaymentOutboxRetryTest.php`?**
  _High betweenness centrality (0.026) - this node is a cross-community bridge._
- **What connects `name`, `description`, `Modules\\Merchant\\` to the rest of the system?**
  _211 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ModuleBoundaryTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.06570048309178744 - nodes in this community are weakly interconnected._
- **Should `RecordingConnection` be split into smaller, more focused modules?**
  _Cohesion score 0.13538461538461538 - nodes in this community are weakly interconnected._
- **Should `RelayTransport` be split into smaller, more focused modules?**
  _Cohesion score 0.07057057057057058 - nodes in this community are weakly interconnected._