<div class="grid gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.95fr,1.05fr] lg:px-8">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-600">SSH Access</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-950">Team keys</h1>
        </div>

        <form wire:submit="save" class="mt-8 space-y-4">
            <div>
                <x-input-label for="key-name" value="Name" />
                <x-text-input id="key-name" wire:model="name" class="mt-2 block w-full" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="public-key" value="Public key" />
                <textarea id="public-key" wire:model="public_key" class="mt-2 h-28 w-full rounded-2xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500"></textarea>
                <x-input-error :messages="$errors->get('public_key')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="private-key" value="Private key" />
                <textarea id="private-key" wire:model="private_key" class="mt-2 h-40 w-full rounded-2xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500"></textarea>
                <x-input-error :messages="$errors->get('private_key')" class="mt-2" />
            </div>
            <x-primary-button>Add SSH key</x-primary-button>
        </form>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-950">Stored keys</h2>
        <div class="mt-6 space-y-3">
            @forelse ($sshKeys as $sshKey)
                <div class="rounded-2xl border border-slate-200 px-4 py-3">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-medium text-slate-900">{{ $sshKey->name }}</p>
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">{{ $sshKey->fingerprint }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Encrypted</span>
                    </div>
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 px-4 py-6 text-sm text-slate-500">No SSH keys stored for this team yet.</p>
            @endforelse
        </div>
    </section>
</div>
