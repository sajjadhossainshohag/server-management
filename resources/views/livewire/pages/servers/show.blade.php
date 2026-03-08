<div class="space-y-8 px-4 py-8 sm:px-6 lg:px-8">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-600">Server</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-950">{{ $server->name }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ $server->username }}@{{ $server->host }}:{{ $server->port }}</p>
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide {{ $server->status === 'ready' ? 'bg-emerald-100 text-emerald-700' : ($server->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">{{ $server->status }}</span>
    </div>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-950">Bootstrap Tokens</h2>
            <div class="mt-4 space-y-3">
                @forelse ($server->bootstrapTokens as $token)
                    <div class="rounded-2xl border border-slate-200 px-4 py-3 text-sm">
                        <p class="font-medium text-slate-900">{{ $token->uuid }}</p>
                        <p class="text-slate-500">Expires {{ optional($token->expires_at)->diffForHumans() }} · {{ $token->used_at ? 'Used' : 'Pending' }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No bootstrap tokens issued yet.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-950">Attached Sites</h2>
            <div class="mt-4 space-y-3">
                @forelse ($server->sites as $site)
                    <a href="{{ route('sites.show', $site) }}" wire:navigate class="block rounded-2xl border border-slate-200 px-4 py-3">
                        <p class="font-medium text-slate-900">{{ $site->name }}</p>
                        <p class="text-sm text-slate-500">{{ $site->domain }}</p>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">No sites connected to this server yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-950">Provisioning Timeline</h2>
        <div class="mt-6 space-y-6">
            @forelse ($server->provisioningRuns as $run)
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-slate-900">{{ $run->uuid }}</p>
                            <p class="text-sm text-slate-500">{{ $run->summary ?: 'Provisioning run' }}</p>
                        </div>
                        <span class="text-xs uppercase tracking-[0.24em] text-slate-500">{{ $run->status }}</span>
                    </div>
                    <div class="mt-4 space-y-3">
                        @foreach ($run->steps as $step)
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
                <p class="text-sm text-slate-500">No provisioning runs recorded.</p>
            @endforelse
        </div>
    </section>
</div>
