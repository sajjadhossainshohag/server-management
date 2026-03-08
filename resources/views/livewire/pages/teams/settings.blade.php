<div class="grid gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.85fr,1.15fr] lg:px-8">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-600">Team</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-950">Settings</h1>
        </div>

        <form wire:submit="save" class="mt-8 space-y-4">
            <div>
                <x-input-label for="team-name" value="Team name" />
                <x-text-input id="team-name" wire:model="name" class="mt-2 block w-full" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <x-primary-button>Save team</x-primary-button>
        </form>

        <div class="mt-10">
            <h2 class="text-lg font-semibold text-slate-950">Switch workspace</h2>
            <div class="mt-4 space-y-2">
                @foreach ($teams as $team)
                    <button wire:click="switchTeam({{ $team->id }})" class="flex w-full items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 text-left">
                        <span class="font-medium text-slate-900">{{ $team->name }}</span>
                        <span class="text-xs uppercase tracking-[0.24em] text-slate-500">{{ $team->pivot->role }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-950">Current members</h2>
        <div class="mt-6 space-y-3">
            @foreach ($members as $member)
                <div class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3">
                    <div>
                        <p class="font-medium text-slate-900">{{ $member->user->name }}</p>
                        <p class="text-sm text-slate-500">{{ $member->user->email }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $member->role }}</span>
                </div>
            @endforeach
        </div>
    </section>
</div>
