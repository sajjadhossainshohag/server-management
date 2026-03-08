<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 32)->default('viewer');
            $table->timestamps();
            $table->unique(['team_id', 'user_id']);
        });

        Schema::create('ssh_keys', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->text('public_key');
            $table->longText('private_key');
            $table->string('fingerprint')->nullable();
            $table->timestamps();
        });

        Schema::create('servers', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ssh_key_id')->nullable()->constrained('ssh_keys')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('host');
            $table->unsignedSmallInteger('port')->default(22);
            $table->string('username')->default('forge');
            $table->string('status')->default('pending');
            $table->string('os_name')->nullable();
            $table->string('os_version')->nullable();
            $table->string('provider')->default('manual');
            $table->string('region')->nullable();
            $table->json('desired_state')->nullable();
            $table->json('observed_state')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('bootstrapped_at')->nullable();
            $table->timestamps();
        });

        Schema::create('server_bootstrap_tokens', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('server_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('token')->unique();
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('server_provisioning_runs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('server_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('pending');
            $table->text('summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('server_provisioning_steps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('server_provisioning_run_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('status')->default('pending');
            $table->longText('output')->nullable();
            $table->longText('error_output')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('sites', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('server_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('domain');
            $table->string('repository');
            $table->string('branch')->default('main');
            $table->string('deploy_path');
            $table->string('php_version')->default('8.3');
            $table->boolean('deploy_script_enabled')->default(false);
            $table->text('deploy_script')->nullable();
            $table->boolean('run_migrations')->default(false);
            $table->boolean('install_node_dependencies')->default(false);
            $table->longText('environment')->nullable();
            $table->json('desired_state')->nullable();
            $table->json('observed_state')->nullable();
            $table->timestamps();
        });

        Schema::create('deployments', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('pending');
            $table->string('release_name')->nullable();
            $table->string('commit_hash')->nullable();
            $table->string('branch')->nullable();
            $table->string('current_path')->nullable();
            $table->string('previous_path')->nullable();
            $table->boolean('migration_mode')->default(false);
            $table->boolean('rollback_performed')->default(false);
            $table->text('summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('deployment_steps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('deployment_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('status')->default('pending');
            $table->longText('output')->nullable();
            $table->longText('error_output')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('deployment_steps');
        Schema::dropIfExists('deployments');
        Schema::dropIfExists('sites');
        Schema::dropIfExists('server_provisioning_steps');
        Schema::dropIfExists('server_provisioning_runs');
        Schema::dropIfExists('server_bootstrap_tokens');
        Schema::dropIfExists('servers');
        Schema::dropIfExists('ssh_keys');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('teams');
    }
};
