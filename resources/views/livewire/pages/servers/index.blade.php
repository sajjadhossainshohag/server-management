<div class="grid gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.92fr,1.08fr] lg:px-8">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-600">Servers</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-950">Add an Ubuntu host</h1>
        </div>

        <form wire:submit="createServer" class="mt-8 space-y-4">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="server-name" value="Name" />
                    <x-text-input id="server-name" wire:model="name" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="server-host" value="IP address" />
                    <x-text-input id="server-host" wire:model="host" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('host')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="server-port" value="SSH port" />
                    <x-text-input id="server-port" type="number" wire:model="port" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('port')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="server-username" value="SSH user" />
                    <x-text-input id="server-username" wire:model="username" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('username')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="server-region" value="Region" />
                    <x-text-input id="server-region" wire:model="region" class="mt-2 block w-full" />
                </div>
                <div>
                    <x-input-label for="server-ssh-key" value="SSH key" />
                    <select id="server-ssh-key" wire:model="ssh_key_id" class="mt-2 block w-full rounded-2xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                        <option value="">Attach later</option>
                        @foreach ($sshKeys as $sshKey)
                            <option value="{{ $sshKey->id }}">{{ $sshKey->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-primary-button>Create server</x-primary-button>
        </form>

        @if ($issuedBootstrapCommand)
            <div class="mt-8 rounded-3xl border border-cyan-200 bg-cyan-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-cyan-700">Bootstrap Command</p>
                <pre class="mt-3 overflow-x-auto rounded-2xl bg-slate-950 px-4 py-3 text-xs text-cyan-200">{{ $issuedBootstrapCommand }}</pre>
            </div>
        @endif
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-950">Managed servers</h2>
        <div class="mt-6 space-y-3">
            @forelse ($servers as $server)
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-4">
                        <a href="{{ route('servers.show', $server) }}" wire:navigate class="min-w-0">
                            <p class="font-medium text-slate-900">{{ $server->name }}</p>
                            <p class="text-sm text-slate-500">{{ $server->username }}@{{ $server->host }}:{{ $server->port }}</p>
                        </a>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide {{ $server->status === 'ready' ? 'bg-emerald-100 text-emerald-700' : ($server->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">{{ $server->status }}</span>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <button wire:click="issueBootstrap({{ $server->id }})" class="rounded-full border border-slate-300 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-slate-700">Issue bootstrap</button>
                        <button wire:click="provision({{ $server->id }})" class="rounded-full bg-slate-950 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-white">Queue provisioning</button>
                    </div>
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 px-4 py-6 text-sm text-slate-500">No servers added yet.</p>
            @endforelse
        </div>
    </section>
</div>
