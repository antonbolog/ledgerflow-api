# Graph Report - ledgerflow-api  (2026-12-28)

## Corpus Check
- 286 files · ~170,605 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1884 nodes · 3917 edges · 185 communities (147 shown, 38 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 87 edges (avg confidence: 0.84)
- Token cost: 640,203 input · 0 output

## Graph Freshness
- Built from commit: `137fc1f8`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- PaymentProjectionVerifierTest.php
- Atomic Write and Projection Gate Concepts
- Payment Smoke Command Tests
- Projection Gate and Atomic Transactions
- DatabaseProjectionRebuild
- User
- Initiation
- Merchant OAuth and BFF Decisions
- RelayTransport
- Outbox Relay Failure Handling
- RecordingConnection
- RelayConfiguration
- Agent Instructions and CI Jobs
- Relay and Gate Specifications
- Psr\Log\LoggerInterface
- Illuminate\Support\Str
- Development Environment and CI Contract
- PaymentInitiationContext
- RuntimeException
- DatabaseOutboxRepair
- Architecture Overview and Demo
- Payment Intent Arbitration and Deadline
- ADR Index and Outbox Delivery
- Roadmap and API Interfaces
- Projection Verification and Relay Operations
- Disposable Access and Outbox Status Tests
- Illuminate\Testing\TestResponse
- Illuminate\Http\Request
- Payment Initiated Outbox Writer
- ADR 0003 — PostgreSQL idempotency arbitration
- InitiationDeadlineTest.php
- ProjectionConfiguration
- devDependencies
- Projection Rebuild Tests
- Payment Aggregate Persistence Tests
- InitiationDeadlineCandidatesTest.php
- PaymentOutboxRetryTest.php
- Runtime Contract and Payment Smoke
- The sequence
- MerchantLoginController
- OutboxRelayTest.php
- Payment Write and Query Flow
- Module Boundary Test Helpers
- Payment Initiation Validation
- Smoke and Verification Commands
- Projection Configuration and Provider
- PassportFoundationTest.php
- PaymentProjectionConsumerTest.php
- RelayPaymentOutboxCommandTest.php
- Recent Payment Intents Endpoint
- Projection Gate Lock Tests
- Deadline Margin and Projector Probes
- IntegrationDatabase
- PaymentInitiatedEnvelope
- Disposable Access Commit Tests
- Payment Query Tests
- StoredIdempotencyReceipt
- Initiate Payment Request Rules
- Laravel\Passport\Passport
- RepairOutcome
- ProjectionEnvelopeRejected
- VerificationEnvelope
- Projection Consumer Tests
- Compose Services and Process Topology
- Merchant Provider and OAuth Authorization
- Outbox Repair and Commit Boundary Tests
- DatabasePaymentIntentDeadline
- Database Payment Query
- Outbox Repair Command
- composer.json
- require-dev
- InitiationIntentArbitrationTest.php
- Illuminate\Database\QueryException
- Merchant/composer.json
- Projection Verifier Test Helpers
- Payments Resilience Evidence
- OpenApiContractTest.php
- config
- Recent Intents Query Adapter
- Outbox Retry and Identity Tests
- Idempotency Receipt Reservation
- PaymentProjectionConsumer
- Passport Disposable Merchant Access
- Payments/composer.json
- IdempotencyPayloadMismatch
- Payments Provider and Rebuild Command
- require
- scripts
- Payments API Contracts
- MerchantLogoutController.php
- MerchantServiceProvider.php
- InitiatePayment
- TransportBackoff
- keywords
- Illuminate\Database\Schema\Blueprint
- Illuminate\Support\Facades\Schema
- Payment Initiated Event
- Documentation Instructions
- Illuminate\Database\Migrations\Migration
- MerchantServiceProvider
- Arbitration Deadline Test Helpers
- FailingLogger
- Problem Details Responses
- extra
- Payment Query Port
- rector.php
- psr-4
- logging.php
- TestCase
- Idempotency Contention
- NginxAccessLogContractTest.php
- publish-images.sh
- modules.php
- Token-scanner enforcement limits
- Payments and Merchant Bounded Contexts
- Idempotency Receipts Port
- Pending Intent
- Projected Intent
- Controller.php
- entrypoint.sh
- 10-create-test-database.sh
- $_SERVER Env-Precedence Defect
- Scheduler Contract
- CLAUDE.md → AGENTS.md pointer
- Empty Domain directories are deliberate
- Outbox payload read back, never re-serialised
- Evidence Recording Rule
- Queue Failure Ownership
- First Vertical Slice Scenario
- Payments Tracer Bullet
- Filament Admin Boundary
- Payments Agent Boundaries
- Payments Agent Evidence
- Payments Agent Invariants
- Payments Agent Scope
- Payments CLAUDE Adapter
- Permissive robots.txt Crawl Policy
- Test Evidence Quality
- Test Isolation
- Tests CLAUDE Adapter

## God Nodes (most connected - your core abstractions)
1. `Merchant` - 61 edges
2. `ProjectionGate` - 44 edges
3. `PaymentInitiated` - 40 edges
4. `RetryingAtomicTransaction` - 40 edges
5. `User` - 39 edges
6. `PaymentInitiationContext` - 38 edges
7. `DatabaseProjectionVerifier` - 33 edges
8. `PaymentInitiatedEnvelope` - 32 edges
9. `IntegrationDatabase` - 32 edges
10. `Runtime Contract` - 32 edges

## Surprising Connections (you probably didn't know these)
- `GitHub Actions OIDC Trust` --semantically_similar_to--> `Publish-only OIDC Token`  [INFERRED] [semantically similar]
  docs/architecture/deployment-boundaries.md → .github/AGENTS.md
- `Protected Payments Concerns` --semantically_similar_to--> `One-connection Transaction Ownership`  [INFERRED] [semantically similar]
  AGENTS.md → Modules/Payments/AGENTS.md
- `Module Layout and Boundaries` --semantically_similar_to--> `Payments Architecture Rules`  [INFERRED] [semantically similar]
  AGENTS.md → docs/testing/payments-resilience.md
- `Documentation Rules` --semantically_similar_to--> `Documentation Ownership`  [INFERRED] [semantically similar]
  docs/README.md → AGENTS.md
- `Repository Ownership` --semantically_similar_to--> `Three-repository System`  [INFERRED] [semantically similar]
  docs/architecture/deployment-boundaries.md → ARCHITECTURE.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Payment Delivery Pipeline** — docs_architecture_payments_flow_post_api_payments, docs_architecture_payments_flow_atomic_payment_write_path, docs_architecture_payments_flow_payment_outbox, docs_architecture_payments_flow_payments_outbox_relay, docs_operations_runtime_contract_payments_projection_queue, docs_architecture_payments_flow_projection_consumer, docs_architecture_payments_flow_payment_details, docs_architecture_payments_flow_get_api_payments_paymentid [EXTRACTED 1.00]
- **Shared Projection Gate Participants** — modules_payments_agents_shared_projection_gate_check, docs_architecture_payments_flow_post_api_payments, docs_architecture_payments_flow_get_api_payments_paymentid, docs_architecture_payments_flow_get_api_payment_intents, docs_architecture_payments_flow_payments_outbox_relay, docs_architecture_payments_flow_projection_consumer, docs_operations_runtime_contract_payments_projections_verify, docs_operations_runtime_contract_payments_outbox_repair, docs_architecture_payments_flow_payment_projection_controls [INFERRED 0.95]
- **Payment Smoke Run** — docs_operations_runtime_contract_payments_smoke, docs_operations_runtime_contract_payments_smoke_enabled_switch, docs_operations_runtime_contract_disposable_smoke_access, docs_operations_runtime_contract_smoke_clock_tolerance, docs_operations_runtime_contract_smoke_signal_handling_and_revocation, docs_architecture_payments_flow_post_api_payments, docs_architecture_payments_flow_get_api_payments_paymentid [EXTRACTED 1.00]
- **BFF Concurrent Refresh Correctness** — docs_specifications_merchant_oauth_bff_authentication_bff_refresh_flow, docs_adr_0007_opaque_bff_session_custody_redis_set_nx_px_refresh_lock, docs_adr_0007_opaque_bff_session_custody_versioned_session_record_compare_and_set, docs_specifications_merchant_oauth_bff_authentication_passport_refresh_rotation_compare_and_set, docs_adr_0007_opaque_bff_session_custody_server_side_bff_session_record [EXTRACTED 1.00]
- **Payment Initiation Attempt** — docs_adr_0005_payments_projection_gate_and_rebuild_ownership_payments_projection_gate, docs_adr_0008_payment_intent_arbitration_and_deadline_combined_intent_and_key_lookup, docs_adr_0008_payment_intent_arbitration_and_deadline_absolute_initiation_deadline_e, docs_adr_0003_postgresql_idempotency_arbitration_named_on_conflict_target, docs_adr_0003_postgresql_idempotency_arbitration_atomic_receipt_event_and_outbox_transaction, docs_adr_0008_payment_intent_arbitration_and_deadline_typed_deadline_refusal, docs_adr_0008_payment_intent_arbitration_and_deadline_transaction_timeout_server_side_stop [EXTRACTED 1.00]
- **Projection Rebuild Ownership and Recovery** — docs_adr_0005_payments_projection_gate_and_rebuild_ownership_lock_before_claiming_rebuild_ownership, docs_architecture_payments_flow_payment_projection_controls, docs_adr_0005_payments_projection_gate_and_rebuild_ownership_lock_possession_ownership_fence, docs_adr_0005_payments_projection_gate_and_rebuild_ownership_cleared_at_projection_condition_marker, docs_adr_0005_payments_projection_gate_and_rebuild_ownership_replay_from_canonical_stored_events [EXTRACTED 1.00]
- **Paths that acquire the shared projection gate** — docs_specifications_payments_initiation_and_idempotency_atomic_write, docs_specifications_payments_projection_and_query_database_payment_query, docs_specifications_payments_outbox_delivery_lock_through_push_relay, docs_specifications_payments_projection_and_query_consumer_transaction, docs_operations_runtime_contract_payments_projections_verify, docs_specifications_payments_verification_and_rebuild_outbox_repair, docs_specifications_payments_verification_and_rebuild_projection_gate [EXTRACTED 1.00]
- **Payment event delivery from initiation to read model** — docs_specifications_payments_initiation_and_idempotency_atomic_write, docs_specifications_payments_outbox_delivery_payment_outbox, docs_specifications_payments_outbox_delivery_lock_through_push_relay, docs_specifications_payments_outbox_delivery_payments_projection_queue, docs_specifications_payments_projection_and_query_consumer_transaction, docs_specifications_payments_projection_and_query_payment_details [EXTRACTED 1.00]
- **Payments operator recovery commands** — docs_specifications_payments_projection_and_query_outbox_retry, docs_operations_runtime_contract_payments_projections_verify, docs_specifications_payments_verification_and_rebuild_outbox_repair, docs_specifications_payments_verification_and_rebuild_projections_rebuild [INFERRED 0.95]
- **Separation of Poison Budget from Transport and Backlog** — docs_specifications_payments_projection_and_query_failure_classification, docs_specifications_payments_projection_and_query_projection_failure_generation_fence, docs_specifications_payments_outbox_delivery_state_transitions, docs_specifications_payments_outbox_delivery_writer_ownership_split [EXTRACTED 1.00]
- **Deferred Projection Gate and Its Reciprocal Obligations** — docs_adr_0004_lock_through_push_outbox_relay_hs_1, docs_specifications_payments_verification_and_rebuild_projection_gate, docs_specifications_payments_outbox_delivery_initial_relay_algorithm, docs_specifications_payments_projection_and_query_consumer_transaction [EXTRACTED 1.00]

## Communities (185 total, 38 thin omitted)

### Community 0 - "PaymentProjectionVerifierTest.php"
Cohesion: 0.08
Nodes (11): verify(), self, VerificationReport, DatabaseProjectionVerifier, CarbonImmutable, VerificationFinding, self, VerificationConfiguration (+3 more)

### Community 1 - "Atomic Write and Projection Gate Concepts"
Cohesion: 0.06
Nodes (49): Ambiguous Commit Outcome, ADR Candidate Backlog, Redis/SQS Capability Map, SQS Adoption Boundary, One Job, One Transport Rule, Source-of-Truth Hierarchy, Payments-Specific Transactional Outbox Choice, payments:outbox:retry (+41 more)

### Community 2 - "Payment Smoke Command Tests"
Cohesion: 0.08
Nodes (26): Illuminate\Http\Client\ConnectionException, Illuminate\Http\Client\Factory, Illuminate\Http\Client\PendingRequest, Illuminate\Http\Client\Request, Illuminate\Http\Client\Response, Illuminate\Support\Facades\Http, Modules\Merchant\Application\Identity\DisposableMerchantAccess, SmokePaymentCommand (+18 more)

### Community 3 - "Projection Gate and Atomic Transactions"
Cohesion: 0.10
Nodes (16): Closure, Illuminate\Database\ConnectionInterface, Illuminate\Database\DeadlockException, Illuminate\Database\DetectsLostConnections, Illuminate\Validation\Rule, run(), RetryingAtomicTransaction, ProjectionGateState (+8 more)

### Community 4 - "DatabaseProjectionRebuild"
Cohesion: 0.09
Nodes (10): rebuild(), RebuildReason, self, RebuildOutcome, DatabaseProjectionRebuild, RebuildReason, self, RebuildConfiguration (+2 more)

### Community 5 - "User"
Cohesion: 0.08
Nodes (19): DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Seeder, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable (+11 more)

### Community 6 - "Initiation"
Cohesion: 0.08
Nodes (12): Illuminate\Contracts\Debug\ExceptionHandler, Illuminate\Support\Facades\Auth, PaymentIntentHeaders, intentExpiryIn(), intentHeaders(), intentPost(), __construct(), showPayment() (+4 more)

### Community 7 - "Merchant OAuth and BFF Decisions"
Cohesion: 0.12
Nodes (36): ADR 0006: Merchant OAuth Behind a Next.js BFF, Confidential Client With PKCE, Laravel Passport Authorization and Resource Server, merchant_web Session Guard, Next.js BFF, Refresh Rotation Ceiling, Separate Merchant and Operator Identity Providers, Session-Free Merchant Resource Routes (+28 more)

### Community 8 - "RelayTransport"
Cohesion: 0.08
Nodes (15): Illuminate\Cache\ArrayStore, Illuminate\Cache\RedisStore, Illuminate\Console\Scheduling\Schedule, Illuminate\Contracts\Console\Kernel, Illuminate\Queue\Jobs\InspectedJob, Illuminate\Queue\SyncQueue, Illuminate\Support\Collection, Illuminate\Support\ConfigurationUrlParser (+7 more)

### Community 9 - "Outbox Relay Failure Handling"
Cohesion: 0.11
Nodes (10): Illuminate\Contracts\Queue\Factory, PaymentIntentSessionTerminated, self, ProjectionFailureClassification, OutboxRelay, self, RejectingQueue, RedisException (+2 more)

### Community 10 - "RecordingConnection"
Cohesion: 0.13
Nodes (3): LogicException, IncompleteVerificationScope, RecordingConnection

### Community 11 - "RelayConfiguration"
Cohesion: 0.13
Nodes (7): Illuminate\Contracts\Cache\Factory, PaymentOutboxStatusCommand, RelayPaymentOutboxCommand, self, RelayConfiguration, RelayHeartbeat, stdClass

### Community 12 - "Agent Instructions and CI Jobs"
Cohesion: 0.12
Nodes (20): .github CLAUDE.md Adapter, ledgerflow-api Agent Instructions, Current Capabilities, Makefile Public Interface, payments:smoke Capability, Protected Payments Concerns, Working Method and Tools, Filament Admin Boundary (+12 more)

### Community 13 - "Relay and Gate Specifications"
Cohesion: 0.17
Nodes (23): ADR 0004: Lock-Through-Push Outbox Relay, Claim/Lease Publishing (Rejected), False-Positive Publication Acknowledgement, HS-1: Projection Gate Omission, Lock-Through-Push Publishing, OutboxRelay::relayOne(), OutboxRelay, ProjectPaymentEvent (+15 more)

### Community 14 - "Psr\Log\LoggerInterface"
Cohesion: 0.17
Nodes (5): Illuminate\Console\Command, Illuminate\Database\Connection, PaymentOutboxRetryCommand, ProjectionFailureRecorder, Psr\Log\LoggerInterface

### Community 15 - "Illuminate\Support\Str"
Cohesion: 0.12
Nodes (8): Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\HasMany, Merchant, MerchantFactory, insertPaymentDetails(), insertReceipt()

### Community 16 - "Development Environment and CI Contract"
Cohesion: 0.14
Nodes (22): PaymentOutboxStatusCommand, Five-State Relay Heartbeat, RelayHeartbeat, schedule:work First-Tick Latency, Development Environment Specification, CI Contract, Destructive Command Prohibition, dev-xdebug Image Stage (+14 more)

### Community 17 - "PaymentInitiationContext"
Cohesion: 0.14
Nodes (11): PaymentInitiationContext, arm(), recheck(), Initiations, intentCandidateIntents(), intentHistorical(), intentReceiptRow(), intentReceipts() (+3 more)

### Community 18 - "RuntimeException"
Cohesion: 0.13
Nodes (9): self, ProjectionRebuilding, ProjectionEnvelopeMissing, RebuildFenceFailed, RebuildStepFailed, VerificationSnapshotUnavailable, Modules\Payments\Application\Rebuild\RebuildReason, StringCodeException (+1 more)

### Community 19 - "DatabaseOutboxRepair"
Cohesion: 0.18
Nodes (5): DatabaseOutboxRepair, RepairMutationState, RepairReason, RepairMutationState, RepairIntent

### Community 20 - "Architecture Overview and Demo"
Cohesion: 0.14
Nodes (19): Documentation Ownership, Ledgerflow Architecture, Three-repository System, Deployment Boundaries, Frontend Deployment Gate, GitHub Actions OIDC Trust, OpenSearch Adoption Gate, Repository Ownership (+11 more)

### Community 21 - "Payment Intent Arbitration and Deadline"
Cohesion: 0.18
Nodes (20): ADR 0003: PostgreSQL Idempotency Arbitration, Atomic Receipt, Event and Outbox Transaction, Complete Idempotency Receipt, Laravel ConcurrencyErrorDetector, Named ON CONFLICT Target, Outbox Payload Read-Back, Owned SQLSTATE Retry Allowlist, Redis Lock as Idempotency Authority (Rejected) (+12 more)

### Community 22 - "ADR Index and Outbox Delivery"
Cohesion: 0.14
Nodes (20): ADR 0004 — Lock-Through-Push Outbox Relay, HS-1 — Deliberately Omitted Projection Gate, Lock-Through-Push Publication, Safe Duplicate Over Lost Message, Architecture Decision Records Index, Lightweight ADR Format, Messaging and Queues, payments-projection Logical Queue (+12 more)

### Community 23 - "Roadmap and API Interfaces"
Cohesion: 0.19
Nodes (20): Interfaces and Realtime, BFF Session Custody, OAuth Authorization Server, Passport API Authentication, Redis Pub/Sub Transient Fan-out, Reverb WebSocket Boundary, GET /api/payment-intents, Query-free Access Logs (+12 more)

### Community 24 - "Projection Verification and Relay Operations"
Cohesion: 0.17
Nodes (20): payment_outbox, payment_projector_receipts, Payments Outbox Relay, Projection Consumer, payments:outbox:repair, payments-projection Queue, payments:projections:rebuild, payments:projections:verify (+12 more)

### Community 25 - "Disposable Access and Outbox Status Tests"
Cohesion: 0.12
Nodes (11): Faker\Generator, Illuminate\Database\Events\QueryExecuted, Illuminate\Hashing\HashManager, Illuminate\Support\Carbon, Laravel\Passport\PersonalAccessTokenFactory, competingPersonalAccessClient(), disposableBearerUser(), disposableExceptionExposure() (+3 more)

### Community 26 - "Illuminate\Testing\TestResponse"
Cohesion: 0.19
Nodes (7): Illuminate\Testing\TestResponse, Laravel\Passport\Client, callLogout(), callPayments(), loggedInMerchant(), Authorization, probeThroughProxy()

### Community 27 - "Illuminate\Http\Request"
Cohesion: 0.19
Nodes (9): ProblemType, ProblemDetailsMapper, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Request, Laravel\Passport\Exceptions\OAuthServerException, RequireProofKeyForCodeExchange (+1 more)

### Community 28 - "Payment Initiated Outbox Writer"
Cohesion: 0.18
Nodes (8): PaymentInitiated, OutboxEnvelopeNotDerivable, self, PaymentOutboxWriter, handWrittenPaymentInitiated(), runOutboxWriter(), Spatie\EventSourcing\Projectionist, Spatie\EventSourcing\StoredEvents\StoredEvent

### Community 29 - "ADR 0003 — PostgreSQL idempotency arbitration"
Cohesion: 0.12
Nodes (18): ADR 0001 — Custom DDD module layout, Cross-module access only through Application, Four-layer module convention (Domain/Application/Infrastructure/Http), Rejected: third-party DDD scaffolding package, ADR 0002 — Payments Domain event-sourcing allowlist, Exact class-name matching, never namespace prefixes, LEDGERFLOW_DOMAIN_ALLOWLIST constant, Projector named and excluded from Domain (+10 more)

### Community 30 - "InitiationDeadlineTest.php"
Cohesion: 0.14
Nodes (11): ContentionProbe, boundedAwait(), boundedAwaitInsideMargin(), boundedContention(), boundedContext(), boundedExpectAttemptOrder(), boundedExpiryIn(), boundedLog() (+3 more)

### Community 31 - "ProjectionConfiguration"
Cohesion: 0.14
Nodes (7): AppServiceProvider, HorizonServiceProvider, Illuminate\Console\Events\CommandStarting, Illuminate\Support\ServiceProvider, Laravel\Horizon\Horizon, Laravel\Horizon\ProvisioningPlan, Laravel\Horizon\SupervisorOptions

### Community 32 - "devDependencies"
Cohesion: 0.11
Nodes (17): concurrently, laravel-vite-plugin, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite (+9 more)

### Community 33 - "Projection Rebuild Tests"
Cohesion: 0.13
Nodes (7): Illuminate\Support\Str, Modules\Payments\Infrastructure\Projection\ProjectionGateState, isolationGateState(), expectAbandonedRebuildGateClosed(), rebuildLockHeld(), rebuildSeed(), Pdo\Mysql

### Community 34 - "Payment Aggregate Persistence Tests"
Cohesion: 0.16
Nodes (10): DomainException, PaymentAlreadyInitiated, self, PaymentAggregate, static, persistOnePayment(), initiateOn(), Spatie\EventSourcing\AggregateRoots\AggregateRoot (+2 more)

### Community 35 - "InitiationDeadlineCandidatesTest.php"
Cohesion: 0.13
Nodes (11): deadlineAt(), deadlineAwait(), deadlineAwaitClockPast(), deadlineExpectGateFirstOnEveryAttempt(), deadlineHarness(), deadlineObservedRows(), deadlineServerMessage(), deadlineStatementLog() (+3 more)

### Community 36 - "PaymentOutboxRetryTest.php"
Cohesion: 0.15
Nodes (12): Illuminate\Console\Events\CommandFinished, Illuminate\Log\Events\MessageLogged, Illuminate\Support\Arr, Illuminate\Support\Facades\Event, Closure, run(), ArrayObject, recorder() (+4 more)

### Community 37 - "Runtime Contract and Payment Smoke"
Cohesion: 0.21
Nodes (17): Immutable Artifact Delivery, Planned AWS Topology, Runtime Contract, AWS Readiness Gates, Database Schema Lifecycle, Disposable Smoke Access, ECR Image Publishing, ECS Fargate Container Contract (+9 more)

### Community 38 - "The sequence"
Cohesion: 0.12
Nodes (17): 10. Stop, 1. Initiate a payment, 2. Watch the read model catch up, 3. Prove idempotency, 4. Take Redis away, 5. Give Redis back, 6. Break the read model on purpose, 7. Detect the corruption, read-only (+9 more)

### Community 39 - "MerchantLoginController"
Cohesion: 0.18
Nodes (8): Illuminate\Contracts\Auth\Factory, Illuminate\Contracts\Auth\StatefulGuard, Illuminate\Contracts\View\View, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Redirect, Laravel\Passport\Http\Controllers\AccessTokenController, MerchantLoginController, EndMerchantAuthorizationSession

### Community 40 - "OutboxRelayTest.php"
Cohesion: 0.12
Nodes (7): Illuminate\Contracts\Queue\ShouldQueueAfterCommit, Illuminate\Database\Events\TransactionRolledBack, Illuminate\Support\Facades\Log, ProjectPaymentEvent, ArrayObject, relayCapturedLogs(), relayLogField()

### Community 41 - "Payment Write and Query Flow"
Cohesion: 0.23
Nodes (16): Tenant-scoped Merchant Authorization, Payments Flow, Atomic Payment Write Path, Gated Projection Rebuild, GET /api/payments/{paymentId}, payment_details, payment_idempotency_receipts, PaymentAggregate (+8 more)

### Community 42 - "Module Boundary Test Helpers"
Cohesion: 0.22
Nodes (12): Illuminate\Database\ConcurrencyErrorDetector, Illuminate\Database\DetectsConcurrencyErrors, Spatie\EventSourcing\Attributes\EventVersion, ledgerflowAfterCommitOptIns(), ledgerflowCallReceiver(), ledgerflowEnvironmentBranches(), ledgerflowFirstStringArgument(), ledgerflowHelperCalls() (+4 more)

### Community 43 - "Payment Initiation Validation"
Cohesion: 0.17
Nodes (3): InvalidArgumentException, InvalidPaymentInitiation, self

### Community 44 - "Smoke and Verification Commands"
Cohesion: 0.17
Nodes (7): VerificationFinding, VerificationExample, VerifyPaymentProjectionsCommand, Modules\Payments\Application\Verification\ProjectionVerifier, SensitiveParameter, Symfony\Component\Console\Exception\ExceptionInterface, Symfony\Component\Console\Input\InputInterface

### Community 45 - "Projection Configuration and Provider"
Cohesion: 0.16
Nodes (3): self, ProjectionConfiguration, PaymentsServiceProvider

### Community 46 - "PassportFoundationTest.php"
Cohesion: 0.13
Nodes (8): Carbon\CarbonInterval, Illuminate\Auth\SessionGuard, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\Route, Laravel\Passport\Guards\TokenGuard, Laravel\Passport\PassportServiceProvider, Symfony\Component\HttpKernel\Exception\HttpException, preflightFromBrowserOrigin()

### Community 47 - "PaymentProjectionConsumerTest.php"
Cohesion: 0.19
Nodes (6): Illuminate\Database\UniqueConstraintViolationException, SqlStates, StringCodePdoException, classifiedFailure(), Throwable, PDOException

### Community 48 - "RelayPaymentOutboxCommandTest.php"
Cohesion: 0.16
Nodes (8): Factory, Illuminate\Contracts\Foundation\Application, bindRelayCommand(), passContexts(), passLogs(), ArrayObject, Closure, steppingClock()

### Community 49 - "Recent Payment Intents Endpoint"
Cohesion: 0.25
Nodes (6): Illuminate\Http\JsonResponse, Modules\Merchant\Application\Identity\MerchantContext, QueryPaymentController, RecentPaymentIntentsController, Modules\Payments\Application\Query\PaymentQuery, CountingMerchantContext

### Community 50 - "Projection Gate Lock Tests"
Cohesion: 0.20
Nodes (4): AdvisoryExclusiveWaiter, ProjectionGateLocks, gate(), markRebuilding()

### Community 51 - "Deadline Margin and Projector Probes"
Cohesion: 0.19
Nodes (5): DeadlineMarginProbe, IdentityRecorder, ThrowingProjector, Spatie\EventSourcing\EventHandlers\Projectors\Projector, SplObjectStorage

### Community 52 - "IntegrationDatabase"
Cohesion: 0.14
Nodes (3): boundedRows(), arbitrationObservedRows(), IntegrationDatabase

### Community 53 - "PaymentInitiatedEnvelope"
Cohesion: 0.24
Nodes (4): Carbon\CarbonImmutable, PaymentInitiatedEnvelope, CarbonImmutable, self

### Community 54 - "Disposable Access Commit Tests"
Cohesion: 0.17
Nodes (8): Illuminate\Database\Console\WipeCommand, Illuminate\Database\Events\TransactionCommitted, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Process, Illuminate\Support\Facades\Schedule, Symfony\Component\Console\Input\ArrayInput

### Community 55 - "Payment Query Tests"
Cohesion: 0.18
Nodes (7): Illuminate\Database\Events\TransactionBeginning, paymentQueryAdapter(), paymentQueryRecentPaymentIds(), paymentQuerySql(), paymentQueryStatements(), ArrayObject, PaymentQuery

### Community 56 - "StoredIdempotencyReceipt"
Cohesion: 0.21
Nodes (4): Illuminate\Database\Query\Builder, ReceiptCandidate, self, StoredIdempotencyReceipt

### Community 58 - "Laravel\Passport\Passport"
Cohesion: 0.24
Nodes (4): Laravel\Passport\ClientRepository, Laravel\Passport\Passport, ProvisionBffClientCommand, PersonalAccessClientSeeder

### Community 59 - "RepairOutcome"
Cohesion: 0.32
Nodes (5): repair(), RepairMutationState, RepairReason, self, RepairOutcome

### Community 61 - "VerificationEnvelope"
Cohesion: 0.24
Nodes (5): self, VerificationEnvelope, verificationCanonicalEvent(), verificationCanonicalPayload(), verificationEnvelope()

### Community 62 - "Projection Consumer Tests"
Cohesion: 0.17
Nodes (5): Modules\Payments\Infrastructure\Projection\ProjectionOutcome, ArrayObject, projectionCapturedLogs(), projectionEnvelope(), projectionLogContexts()

### Community 63 - "Compose Services and Process Topology"
Cohesion: 0.38
Nodes (12): Docker Compose Stack, app Service, horizon Service, Xdebug Compose Override Template, app Xdebug Service, postgres Service, projection Compose Profile, redis Service (+4 more)

### Community 64 - "Merchant Provider and OAuth Authorization"
Cohesion: 0.23
Nodes (7): Illuminate\Cache\RateLimiting\Limit, Illuminate\Contracts\Auth\Authenticatable, Illuminate\Database\Eloquent\Relations\Relation, Illuminate\Support\Facades\RateLimiter, Laravel\Passport\Http\Controllers\AuthorizationController, MerchantAuthorizationController, OAuthClient

### Community 65 - "Outbox Repair and Commit Boundary Tests"
Cohesion: 0.17
Nodes (4): Illuminate\Database\DatabaseManager, Illuminate\Database\Events\TransactionCommitting, installContentionRig(), repairSeed()

### Community 66 - "DatabasePaymentIntentDeadline"
Cohesion: 0.23
Nodes (3): PaymentIntentDeadlineRefused, self, DatabasePaymentIntentDeadline

### Community 67 - "Database Payment Query"
Cohesion: 0.26
Nodes (4): PaymentNotFound, self, ProjectedPayment, DatabasePaymentQuery

### Community 68 - "Outbox Repair Command"
Cohesion: 0.27
Nodes (4): RepairPaymentOutboxCommand, Modules\Payments\Application\Repair\OutboxRepair, Modules\Payments\Application\Repair\RepairMutationState, Modules\Payments\Application\Repair\RepairReason

### Community 69 - "composer.json"
Cohesion: 0.18
Nodes (10): autoload-dev, psr-4, description, license, minimum-stability, name, prefer-stable, Tests\\ (+2 more)

### Community 70 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, driftingly/rector-laravel, fakerphp/faker, larastan/larastan, laravel/pint, mockery/mockery, nunomaduro/collision, pestphp/pest (+3 more)

### Community 71 - "InitiationIntentArbitrationTest.php"
Cohesion: 0.25
Nodes (5): Illuminate\Support\Sleep, Modules\Payments\Application\Initiation\IdempotencyReceipts, arbitrationCommitCompetitor(), arbitrationRacing(), RacingReceipts

### Community 72 - "Illuminate\Database\QueryException"
Cohesion: 0.25
Nodes (5): Laravel\Passport\Bridge\RefreshTokenRepository, League\OAuth2\Server\Exception\OAuthServerException, AtomicRefreshTokenRepository, accessTokenId(), grantedPair()

### Community 73 - "Merchant/composer.json"
Cohesion: 0.18
Nodes (10): autoload, autoload-dev, psr-4, psr-4, description, name, Modules\\Merchant\\, Modules\\Merchant\\Database\\Factories\\ (+2 more)

### Community 74 - "Projection Verifier Test Helpers"
Cohesion: 0.20
Nodes (5): verifierBulkSeed(), verifierCounts(), verifierPlans(), verifierRun(), verifierSeed()

### Community 75 - "Payments Resilience Evidence"
Cohesion: 0.24
Nodes (10): Module Layout and Boundaries, ANT-18 CI Harness Retirement, Payments Resilience Test Plan, Critical End-to-end Paths, In-process Failure Injection, Initiation Evidence, Outbox Relay Evidence, Payments Architecture Rules (+2 more)

### Community 76 - "OpenApiContractTest.php"
Cohesion: 0.27
Nodes (3): openApiBodyProperties(), openApiDocument(), openApiOperation()

### Community 77 - "config"
Cohesion: 0.20
Nodes (10): pestphp/pest-plugin, php-http/discovery, wikimedia/composer-merge-plugin, config, allow-plugins, optimize-autoloader, platform, preferred-install (+2 more)

### Community 78 - "Recent Intents Query Adapter"
Cohesion: 0.24
Nodes (4): Illuminate\Database\Query\JoinClause, self, ProjectionRebuilding, RecentIntents

### Community 79 - "Outbox Retry and Identity Tests"
Cohesion: 0.22
Nodes (5): Illuminate\Database\QueryException, operatorCapturedLogs(), operatorEnvelope(), operatorLogsOfCategory(), ArrayObject

### Community 80 - "Idempotency Receipt Reservation"
Cohesion: 0.22
Nodes (3): self, ReservationRaced, DatabaseIdempotencyReceipts

### Community 83 - "Payments/composer.json"
Cohesion: 0.22
Nodes (8): autoload, autoload-dev, psr-4, psr-4, description, name, Modules\\Payments\\, Modules\\Payments\\Tests\\

### Community 84 - "IdempotencyPayloadMismatch"
Cohesion: 0.29
Nodes (4): Illuminate\Auth\AuthenticationException, Illuminate\Validation\ValidationException, IdempotencyPayloadMismatch, self

### Community 85 - "Payments Provider and Rebuild Command"
Cohesion: 0.39
Nodes (3): Command, RebuildPaymentProjectionsCommand, Modules\Payments\Application\Rebuild\ProjectionRebuild

### Community 86 - "require"
Cohesion: 0.25
Nodes (8): require, laravel/framework, laravel/horizon, laravel/passport, laravel/tinker, nwidart/laravel-modules, php, spatie/laravel-event-sourcing

### Community 87 - "scripts"
Cohesion: 0.25
Nodes (8): scripts, post-autoload-dump, post-update-cmd, pre-package-uninstall, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump, Illuminate\\Foundation\\ComposerScripts::prePackageUninstall, @php artisan package:discover --ansi, @php artisan vendor:publish --tag=laravel-assets --ansi --force

### Community 88 - "Payments API Contracts"
Cohesion: 0.29
Nodes (8): Eight Production Types Budget, No Dependency Without a Consumer, Payment Initiation and Idempotency Specification, Exact stored response replay, POST /api/payments contract, RFC 9457 Problem Details Contract, Problem Details mapping by exception type, GET /api/payments/{paymentId} contract

### Community 89 - "MerchantLogoutController.php"
Cohesion: 0.36
Nodes (4): Illuminate\Http\Response, Laravel\Passport\AccessToken, MerchantLogoutController, MerchantTokenRevocation

### Community 90 - "MerchantServiceProvider.php"
Cohesion: 0.29
Nodes (3): NoAuthenticatedMerchantUser, self, AuthenticatedMerchantContext

### Community 91 - "InitiatePayment"
Cohesion: 0.39
Nodes (5): InitiatePayment, AtomicTransaction, IdempotencyReceipts, PaymentIntentDeadline, InitiatePaymentController

### Community 93 - "keywords"
Cohesion: 0.29
Nodes (7): keywords, cqrs, ddd, event-sourcing, fintech, laravel, payments

### Community 96 - "Payment Initiated Event"
Cohesion: 0.29
Nodes (3): DateTimeImmutable, DateTimeZone, Spatie\EventSourcing\StoredEvents\ShouldBeStored

### Community 97 - "Documentation Instructions"
Cohesion: 0.29
Nodes (6): Documentation Instructions, Documentation Ownership Map, Ownership, Rules, Update the Smallest Canonical Document, docs CLAUDE.md Adapter

### Community 99 - "MerchantServiceProvider"
Cohesion: 0.38
Nodes (3): MerchantServiceProvider, AuthFactory, StatefulGuard

### Community 100 - "Arbitration Deadline Test Helpers"
Cohesion: 0.29
Nodes (6): self, deadlineInitiate(), boundedRun(), arbitrationInitiate(), relay(), projectionConsumer()

### Community 101 - "FailingLogger"
Cohesion: 0.38
Nodes (4): relayWithRejectingTransport(), FailingLogger, Psr\Log\AbstractLogger, Stringable

### Community 103 - "extra"
Cohesion: 0.33
Nodes (6): extra, laravel, merge-plugin, dont-discover, include, Modules/*/composer.json

### Community 105 - "rector.php"
Cohesion: 0.33
Nodes (5): Rector\Config\RectorConfig, Rector\Php55\Rector\String_\StringClassNameToClassConstantRector, RectorLaravel\Rector\ArrayDimFetch\EnvVariableToEnvHelperRector, RectorLaravel\Rector\ArrayDimFetch\ServerVariableToRequestFacadeRector, RectorLaravel\Set\LaravelSetList

### Community 106 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 107 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 108 - "TestCase"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, TestCase

### Community 110 - "NginxAccessLogContractTest.php"
Cohesion: 0.60
Nodes (3): nginxDirectives(), nginxSelectedLogFormat(), nginxStatements()

### Community 120 - "Token-scanner enforcement limits"
Cohesion: 0.67
Nodes (3): Named Laravel global-helper denylist, Token-scanner enforcement limits, Native single-segment PHP types outside the exception

### Community 121 - "Payments and Merchant Bounded Contexts"
Cohesion: 0.67
Nodes (3): ADR 0001 Custom DDD Module Layout, ADR 0002 Payments Domain Event-Sourcing Allowlist, Payments and Merchant Bounded Contexts

## Knowledge Gaps
- **124 isolated node(s):** `private`, `$schema`, `build`, `dev`, `type` (+119 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **38 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `ProjectionGate` connect `Projection Gate and Atomic Transactions` to `Outbox Relay Failure Handling`, `RelayConfiguration`, `Psr\Log\LoggerInterface`, `InitiationDeadlineTest.php`, `Projection Rebuild Tests`, `InitiationDeadlineCandidatesTest.php`, `OutboxRelayTest.php`, `RelayPaymentOutboxCommandTest.php`, `Projection Gate Lock Tests`, `Payment Query Tests`, `Projection Consumer Tests`, `Outbox Repair and Commit Boundary Tests`, `Database Payment Query`, `Outbox Repair Command`, `InitiationIntentArbitrationTest.php`, `Projection Verifier Test Helpers`, `Recent Intents Query Adapter`, `PaymentProjectionConsumer`, `Payments Provider and Rebuild Command`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **Why does `Merchant` connect `Illuminate\Support\Str` to `Projection Gate and Atomic Transactions`, `User`, `Initiation`, `PaymentInitiationContext`, `Illuminate\Testing\TestResponse`, `Payment Initiated Outbox Writer`, `InitiationDeadlineTest.php`, `Projection Rebuild Tests`, `Payment Aggregate Persistence Tests`, `InitiationDeadlineCandidatesTest.php`, `PaymentOutboxRetryTest.php`, `Disposable Access Commit Tests`, `Payment Query Tests`, `Projection Consumer Tests`, `Outbox Repair and Commit Boundary Tests`, `InitiationIntentArbitrationTest.php`, `Projection Verifier Test Helpers`, `OpenApiContractTest.php`, `Outbox Retry and Identity Tests`, `Passport Disposable Merchant Access`?**
  _High betweenness centrality (0.040) - this node is a cross-community bridge._
- **Why does `PaymentInitiationContext` connect `PaymentInitiationContext` to `DatabasePaymentIntentDeadline`, `Projection Gate and Atomic Transactions`, `InitiationDeadlineCandidatesTest.php`, `Arbitration Deadline Test Helpers`, `Initiation`, `InitiationIntentArbitrationTest.php`, `Idempotency Receipt Reservation`, `StoredIdempotencyReceipt`, `InitiatePayment`, `Idempotency Receipts Port`, `InitiationDeadlineTest.php`?**
  _High betweenness centrality (0.023) - this node is a cross-community bridge._
- **What connects `private`, `$schema`, `build` to the rest of the system?**
  _124 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `PaymentProjectionVerifierTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.08055152394775036 - nodes in this community are weakly interconnected._
- **Should `Atomic Write and Projection Gate Concepts` be split into smaller, more focused modules?**
  _Cohesion score 0.06037414965986394 - nodes in this community are weakly interconnected._
- **Should `Payment Smoke Command Tests` be split into smaller, more focused modules?**
  _Cohesion score 0.07801418439716312 - nodes in this community are weakly interconnected._