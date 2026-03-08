<div class="space-y-8 px-4 py-8 sm:px-6 lg:px-8">
    <div>
        <p class="text-sm uppercase tracking-[0.24em] text-cyan-600">Audit</p>
        <h1 class="mt-2 text-3xl font-semibold text-slate-950">Operational activity</h1>
    </div>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="space-y-3">
            @forelse ($logs as $log)
                <div class="rounded-2xl border border-slate-200 px-4 py-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-medium text-slate-900">{{ $log->action }}</p>
                            <p class="text-sm text-slate-500">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}</p>
                        </div>
                        @if ($log->subject_type)
                            <span class="text-xs uppercase tracking-[0.24em] text-slate-500">{{ class_basename($log->subject_type) }}</span>
                        @endif
                    </div>
                    @if ($log->metadata)
                        <pre class="mt-3 overflow-x-auto rounded-xl bg-slate-950 px-3 py-2 text-xs text-cyan-200">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No activity has been recorded for this team.</p>
            @endforelse
        </div>
    </section>
</div>
