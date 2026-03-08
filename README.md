# Server Management Panel

This project is a Laravel 12 + Livewire application for managing infrastructure in a Forge-style workflow. It is built around team-scoped access, SSH-based server management, queued provisioning and deployment jobs, and audit visibility for operational actions.

## Current Scope

The codebase currently includes:

- Authentication with Laravel Breeze and Livewire/Volt
- Team-aware workspace handling with automatic current-team recovery
- Team roles and permissions powered by `spatie/laravel-permission`
- SSH key storage per team
- Manual server registration
- Single-use bootstrap token issuance and bootstrap callback flow
- Queued server provisioning runs with step logging
- Site creation tied to a server
- Queued deployment runs with step logging and rollback attempt
- Team-scoped audit log viewer
- Pest feature tests covering permissions, tenant isolation, bootstrap flow, and deployment dispatching

## Core Workflow

1. Register or sign in.
2. Add an SSH key for the active team.
3. Create a server record.
4. Issue a bootstrap command for that server.
5. Run the generated command on a fresh Ubuntu server as `root`.
6. Trigger provisioning from the panel.
7. Create a site and trigger deployments.
8. Review provisioning, deployment, and audit history in the UI.

## Stack

- PHP 8.4
- Laravel 12
- Livewire 3 + Volt
- Tailwind CSS + Vite
- Pest 4
- Database queue, cache, and session drivers by default

## Local Setup

### Requirements

- PHP 8.4+
- Composer
- Node.js + npm
- SQLite, MySQL, or PostgreSQL

### Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

You can also use the bundled Composer setup script:

```bash
composer run setup
```

## Environment Notes

These values matter for the infrastructure flows:

- `APP_URL`: used when generating bootstrap and callback URLs
- `FORGE_SSH_PUBLIC_KEY`: public key injected into the remote `forge` user during bootstrap
- `QUEUE_CONNECTION`: should be a working async driver if you want provisioning and deployment jobs to run outside the request cycle

The default `.env.example` uses:

- `DB_CONNECTION=sqlite`
- `QUEUE_CONNECTION=database`
- `SESSION_DRIVER=database`
- `CACHE_STORE=database`

If you stay on SQLite locally, make sure the database file exists and migrations have been run.

## Running The App

For the full local development loop:

```bash
composer run dev
```

That starts:

- the Laravel application server
- the queue listener
- the Vite dev server

If you only need the frontend assets built once:

```bash
npm run build
```

## Testing

Run the test suite with:

```bash
php artisan test --compact
```

Current feature coverage includes:

- bootstrap token lifecycle
- team isolation
- permission enforcement
- deployment job dispatching
- current team recovery

## Project Structure

- `app/Livewire/Pages`: operator-facing pages such as dashboard, servers, sites, SSH keys, teams, and audit logs
- `app/Jobs`: queued provisioning and deployment entry points
- `app/Services`: bootstrap, connection, provisioning, deployment, and config-building services
- `app/Models`: teams, servers, sites, deployments, provisioning runs, SSH keys, and activity logs
- `routes/web.php`: dashboard, team, server, site, audit log, and bootstrap routes

## Bootstrap Flow

When a bootstrap token is issued, the UI generates a one-time command like:

```bash
curl -fsSL http://your-app.test/bootstrap/{token} | sudo bash
```

The served script currently:

- validates it is running as `root`
- checks for supported Ubuntu versions
- creates the `forge` user
- writes the configured panel SSH public key
- installs baseline packages and PHP 8.3
- reports completion back to the panel

Because the bootstrap URL is generated from `APP_URL`, use a reachable URL when testing against a real VPS.

## Provisioning And Deployment

Provisioning and deployment are executed through queued jobs:

- `RunServerProvisioning`
- `RunSiteDeployment`

Each workflow stores per-step output in the database so the UI can show status history. The current implementation is an early functional foundation and should be treated as a controlled starting point for more robust remote orchestration.

## Status

This repository is not a generic Laravel starter anymore. It is an in-progress infrastructure control panel with the main team, server, site, bootstrap, deployment, and audit foundations already in place.
