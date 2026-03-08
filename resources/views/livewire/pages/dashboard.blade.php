<div class="space-y-8 px-4 py-8 sm:px-6 lg:px-8">
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'Servers', 'value' => $stats['servers'], 'tone' => 'from-cyan-500/20 to-cyan-600/5'],
            ['label' => 'Healthy Servers', 'value' => $stats['healthyServers'], 'tone' => 'from-emerald-500/20 to-emerald-600/5'],
            ['label' => 'Sites', 'value' => $stats['sites'], 'tone' => 'from-amber-500/20 to-amber-600/5'],
            ['label' => 'Deployments', 'value' => $stats['deployments'], 'tone' => 'from-fuchsia-500/20 to-fuchsia-600/5'],
        ] as $stat)
            <div class="rounded-3xl border border-white/10 bg-gradient-to-br {{ $stat['tone'] }} p-5 shadow-lg shadow-slate-950/10">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-4 text-4xl font-semibold text-slate-950">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.2fr,0.8fr]">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-cyan-600">Provisioning</p>
                    <h2 class="mt-2 text-2xl font-semibold text-slate-950">Latest server runs</h2>
                </div>
                <a href="{{ route('servers.index') }}" wire:navigate class="text-sm font-medium text-cyan-700">Open servers</a>
            </div>

            <div class="mt-6 space-y-3">
                @forelse ($latestProvisioningRuns as $run)
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3">
                        <div>
                            <p class="font-medium text-slate-900">{{ $run->server->name }}</p>
                            <p class="text-sm text-slate-500">{{ $run->summary ?: 'Queued run' }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide {{ $run->status === 'succeeded' ? 'bg-emerald-100 text-emerald-700' : ($run->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">{{ $run->status }}</span>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 px-4 py-6 text-sm text-slate-500">No provisioning runs yet.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-slate-950 p-6 text-white shadow-lg shadow-slate-950/25">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-cyan-300">Current Team</p>
            <h2 class="mt-2 text-3xl font-semibold">{{ $team->name }}</h2>
            <p class="mt-3 max-w-sm text-sm text-slate-300">Manual Ubuntu onboarding, encrypted SSH key management, queued provisioning, and atomic Laravel deploys are all available from this workspace.</p>

            <div class="mt-8 space-y-3">
                @forelse ($latestDeployments as $deployment)
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                        <div class="flex items-center justify-between">
                            <p class="font-medium">{{ $deployment->site->name }}</p>
                            <span class="text-xs uppercase tracking-[0.24em] text-slate-300">{{ $deployment->status }}</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-300">{{ $deployment->summary ?: 'Queued deployment' }}</p>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-white/15 px-4 py-6 text-sm text-slate-300">No deployments yet.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
