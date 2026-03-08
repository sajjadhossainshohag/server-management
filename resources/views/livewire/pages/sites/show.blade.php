<div class="space-y-8 px-4 py-8 sm:px-6 lg:px-8">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-600">Site</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-950">{{ $site->name }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ $site->domain }} · {{ $site->repository }} @ {{ $site->branch }}</p>
        </div>
        <a href="{{ route('servers.show', $site->server) }}" wire:navigate class="rounded-full border border-slate-300 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-slate-700">View server</a>
    </div>

    <section class="grid gap-6 lg:grid-cols-[0.8fr,1.2fr]">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-950">Release settings</h2>
            <dl class="mt-6 space-y-4 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-slate-500">Deploy path</dt>
                    <dd class="font-medium text-slate-900">{{ $site->deploy_path }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-slate-500">PHP</dt>
                    <dd class="font-medium text-slate-900">{{ $site->php_version }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-slate-500">Migrations</dt>
                    <dd class="font-medium text-slate-900">{{ $site->run_migrations ? 'Enabled' : 'Disabled' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-slate-500">Zero downtime</dt>
                    <dd class="font-medium text-slate-900">Atomic symlink switch</dd>
                </div>
            </dl>

            <div class="mt-6">
                <h3 class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Environment</h3>
                <pre class="mt-3 overflow-x-auto rounded-2xl bg-slate-950 px-4 py-3 text-xs text-cyan-200">{{ $site->environment }}</pre>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-950">Deployment history</h2>
            <div class="mt-6 space-y-4">
                @forelse ($site->deployments as $deployment)
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-slate-900">{{ $deployment->release_name ?: $deployment->uuid }}</p>
                                <p class="text-sm text-slate-500">{{ $deployment->summary ?: 'Deployment run' }}</p>
                            </div>
                            <span class="text-xs uppercase tracking-[0.24em] text-slate-500">{{ $deployment->status }}</span>
                        </div>
                        <div class="mt-4 space-y-3">
                            @foreach ($deployment->steps as $step)
                                <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                    <div class="flex items-center justify-between">
                                        <p class="font-medium text-slate-900">{{ $step->name }}</p>
                                        <span class="text-xs uppercase tracking-wide text-slate-500">{{ $step->status }}</span>
                                    </div>
                                    @if ($step->output)
                                        <pre class="mt-3 overflow-x-auto rounded-xl bg-slate-950 px-3 py-2 text-xs text-cyan-200">{{ $step->output }}</pre>
                                    @endif
                                    @if ($step->error_output)
                                        <pre class="mt-3 overflow-x-auto rounded-xl bg-rose-950 px-3 py-2 text-xs text-rose-200">{{ $step->error_output }}</pre>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No deployments have been recorded for this site.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
