# Forge-Like Server Management App Plan

## Goal

Build a Forge-like server management platform using Laravel 12 and Livewire 4 for provisioning servers, deploying applications, and managing ongoing operations.

## Product Direction

This should be treated as an infrastructure product, not a CRUD dashboard. The first version should prioritize safe automation, clear operational visibility, and strict security boundaries.

## MVP Scope

### Include

- User authentication
- Teams, roles, and permissions
- Add existing servers via SSH
- Provision Ubuntu servers
- Install and configure Nginx, PHP, MySQL or PostgreSQL, Redis, and Supervisor
- Create and manage sites
- Deploy Laravel applications from Git
- Manage environment variables
- SSL issuance with Let's Encrypt
- Queue worker and scheduler management
- Basic backup workflows
- Basic server health and deployment status
- Activity and audit logs

### Defer

- Kubernetes support
- Advanced cluster management
- Multi-region orchestration
- Complex blue-green or canary deployment systems
- Broad OS support beyond Ubuntu
- Deep billing automation
- Full multi-cloud abstraction from day one

## Architecture

### Core Stack

- Laravel 12 as the application backend
- Livewire 4 for the operator UI
- Laravel queues for all long-running infrastructure actions
- Scheduled jobs for reconciliation and health checks
- Remote SSH execution layer for provisioning and deployments
- Cloud provider adapters where direct server creation is needed later

### Major Modules

- Authentication and identity
- Teams and memberships
- Roles and permissions
- SSH key management
- Cloud account integrations
- Servers
- Provisioning runs
- Sites
- Deployments
- Databases
- SSL certificates
- Workers and daemons
- Backups
- Monitoring
- Notifications
- Audit logs

## Core Engineering Rules

- Every infrastructure action is asynchronous
- Every remote action is idempotent
- Every step is logged with status, output, and timestamps
- Secrets are encrypted at rest
- Provisioning scripts are versioned
- Deployment and provisioning workflows are explicit state machines
- UI components trigger jobs and workflows, but do not contain orchestration logic
- Desired state and actual state are stored separately where practical

## High-Level Data Model

Suggested core entities:

- `users`
- `teams`
- `team_members`
- `roles`
- `permissions`
- `ssh_keys`
- `cloud_accounts`
- `servers`
- `server_provisioning_runs`
- `server_provisioning_steps`
- `sites`
- `deployments`
- `deployment_steps`
- `databases`
- `workers`
- `scheduled_jobs`
- `ssl_certificates`
- `backups`
- `server_metrics`
- `activity_logs`

## Provisioning Engine

Provisioning is one of the two core subsystems and should be implemented as dedicated services, not scattered shell commands.

## Forge-Style Bootstrap Flow

If the goal is to behave like Forge, the first step should not depend on full remote orchestration from the panel. Instead, the platform should generate a one-time bootstrap command that the user pastes into a fresh VPS terminal.

### User Flow

1. User creates a fresh VPS manually
2. User adds the server in the panel with IP address and metadata
3. The platform generates a one-time bootstrap command
4. User pastes the command into the VPS terminal as `root`
5. The VPS downloads a bootstrap script from the platform
6. The script installs base dependencies and creates the `forge` user
7. The server calls back or is marked ready for deeper provisioning
8. The platform continues ongoing management over SSH as the `forge` user

### Example Bootstrap Command

```bash
curl -fsSL https://your-panel.example.com/bootstrap/{token} | sudo bash
```

The token should be high-entropy, short-lived, single-use, and served only over HTTPS.

### Bootstrap Phase Responsibilities

The bootstrap script should do only the minimum needed to establish trust and prepare the machine:

- Verify the server is running a supported OS, such as Ubuntu 22.04 or 24.04
- Verify the script is running as `root`
- Create the `forge` user if it does not exist
- Create `/home/forge/.ssh`
- Add the platform-managed public key to `authorized_keys`
- Apply correct file permissions
- Install baseline packages such as `curl`, `git`, `unzip`, `nginx`, `supervisor`, and firewall tools
- Install PHP and required extensions
- Install Composer
- Write a machine identity marker if needed
- Notify the platform that bootstrap succeeded

### Post-Bootstrap Responsibilities

After bootstrap, the Laravel application should use SSH as the `forge` user for all ongoing operations:

- Install or update site configuration
- Manage deployment commands
- Configure queue workers
- Manage cron and scheduler entries
- Issue SSL certificates
- Run verification and health checks

### Required Backend Pieces

Suggested implementation pieces:

- `servers` table for base server records
- `server_bootstrap_tokens` table for one-time bootstrap access
- `BootstrapToken` model
- `BootstrapController`
- `ServerBootstrapService`
- route that returns the install script as plain text
- optional bootstrap callback endpoint for success reporting

Suggested token fields:

- `server_id`
- `token`
- `expires_at`
- `used_at`
- `created_by`

### Security Requirements

- Serve bootstrap scripts over HTTPS only
- Make tokens single-use
- Add a short expiry window such as 15 to 30 minutes
- Audit token creation and usage
- Never expose long-lived secrets in the command itself
- Mask sensitive values in logs

### Suggested Services

- `ServerConnectionService`
- `RemoteCommandBus`
- `ProvisioningBlueprint`
- `ProvisioningStepRunner`
- `ServerRecipe` classes per supported OS version
- `ServerStateSynchronizer`

### Provisioning Flow

1. Validate SSH connectivity
2. Detect OS and version
3. Create or verify deploy user
4. Apply basic hardening rules
5. Install required system packages
6. Install runtime services
7. Write and enable service configs
8. Verify service health
9. Save actual server state
10. Mark provisioning result and expose logs in UI

## Deployment System

Deployments are the second core subsystem and should be modeled explicitly.

### Deployment Flow

1. Resolve site and deployment settings
2. Fetch repository updates
3. Checkout target branch or commit
4. Create a new release directory
5. Write or link environment configuration
6. Install dependencies
7. Build assets when required
8. Run migrations if enabled
9. Reload PHP, Nginx, workers, or other services
10. Run health checks
11. Switch current release symlink
12. Mark deployment successful or failed

### Release Strategy

Use a release-based directory structure:

- `releases/{timestamp-hash}`
- `current` symlink to active release
- shared storage outside the release directory
- rollback by repointing the active symlink

## Livewire UI Structure

The UI should be operational and status-driven.

### Suggested Areas

- Dashboard
- Server list
- Server detail page
- Provisioning timeline and logs
- Site list
- Site detail page
- Deployment history and logs
- SSL management
- Database management
- Worker and scheduler management
- Backups
- Team settings
- Audit log viewer

### UX Priorities

- Clear action states
- Real-time or near-real-time job progress
- Structured logs for each step
- Strong error reporting
- Safe confirmation flows for destructive actions

## Security Baseline

This product manages infrastructure, so security is a first-order requirement.

- Encrypt secrets at rest
- Isolate team resources and secrets
- Record every privileged action in audit logs
- Mask secrets in logs and UI
- Enforce strict authorization around team and server actions
- Support two-factor authentication
- Verify webhook signatures
- Use least-privilege tokens for cloud integrations
- Decide early whether private SSH keys are stored by the platform

## Testing Strategy

Testing should be layered and focused on failure handling, retries, and tenant isolation.

### Test Layers

- Unit tests for command builders and workflow services
- Feature tests for user flows and permissions
- Integration tests for queue-driven orchestration
- Snapshot or golden tests for generated config files
- Mocked SSH and provider adapter tests
- Smoke tests against real disposable servers in staging or CI

### Critical Cases

- Partial provisioning failure
- Retry after transient SSH failure
- Duplicate job execution
- Failed deployment rollback
- Secret leakage into logs
- Cross-team authorization leaks
- Drift between desired and actual server state

## Delivery Plan

### Phase 1: Foundation

- Laravel 12 app setup
- Livewire 4 admin shell
- Authentication
- Teams and permissions
- Queue and notification setup
- Audit logging foundation

### Phase 2: Server Management Core

- SSH key management
- Add existing server by SSH
- Connectivity validation
- Server status sync
- Server details UI

### Phase 3: Provisioning Engine

- Remote command abstraction
- Provisioning workflows and step tracking
- Ubuntu server recipes
- Provisioning logs and failure handling

### Phase 4: Site Management

- Create and edit sites
- Nginx virtual host generation
- PHP runtime configuration
- SSL issuance and renewal

### Phase 5: Deployment System

- Git integration
- Deployment workflows
- Release directories
- Rollback support
- Deployment logs

### Phase 6: Operations

- Queue worker management
- Scheduler management
- Backups
- Basic monitoring and alerts

### Phase 7: Hardening and Polish

- Retry and reconciliation logic
- Better observability
- UI improvements
- Documentation
- Operational safeguards

## Key Early Decisions Needed

These should be resolved before implementation starts:

- Self-hosted only or SaaS multi-tenant
- Ubuntu-only for MVP or broader OS support
- Which cloud providers matter first
- Whether the platform stores private SSH keys
- Laravel-only deployments first or more generic stacks
- Whether billing is part of MVP

## Recommended Implementation Principle

Build the smallest version that can safely provision a server, deploy a Laravel app, show logs, and recover from common failure cases. Reliability and traceability matter more than feature count in the first release.
