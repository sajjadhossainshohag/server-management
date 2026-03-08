<div class="grid gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.95fr,1.05fr] lg:px-8">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-600">Sites</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-950">Create a Laravel site</h1>
        </div>

        <form wire:submit="createSite" class="mt-8 space-y-4">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="site-name" value="Name" />
                    <x-text-input id="site-name" wire:model="name" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="site-domain" value="Domain" />
                    <x-text-input id="site-domain" wire:model="domain" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('domain')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="site-repository" value="Repository" />
                    <x-text-input id="site-repository" wire:model="repository" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('repository')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="site-branch" value="Branch" />
                    <x-text-input id="site-branch" wire:model="branch" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('branch')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <x-input-label for="deploy-path" value="Deploy path" />
                    <x-text-input id="deploy-path" wire:model="deploy_path" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('deploy_path')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="php-version" value="PHP version" />
                    <x-text-input id="php-version" wire:model="php_version" class="mt-2 block w-full" />
                    <x-input-error :messages="$errors->get('php_version')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="server-id" value="Target server" />
                    <select id="server-id" wire:model="server_id" class="mt-2 block w-full rounded-2xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                        <option value="">Select a server</option>
                        @foreach ($servers as $server)
                            <option value="{{ $server->id }}">{{ $server->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('server_id')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="site-env" value="Environment file" />
                <textarea id="site-env" wire:model="environment" class="mt-2 h-40 w-full rounded-2xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500"></textarea>
                <x-input-error :messages="$errors->get('environment')" class="mt-2" />
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700">
                    <input type="checkbox" wire:model="run_migrations" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500" />
                    Run migrations
                </label>
                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700">
                    <input type="checkbox" wire:model="install_node_dependencies" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500" />
                    Build frontend assets
                </label>
                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700">
                    <input type="checkbox" wire:model="deploy_script_enabled" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500" />
                    Custom deploy hook
                </label>
            </div>

            @if ($deploy_script_enabled)
                <div>
                    <x-input-label for="deploy-script" value="Deploy script" />
                    <textarea id="deploy-script" wire:model="deploy_script" class="mt-2 h-28 w-full rounded-2xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500"></textarea>
                </div>
            @endif

            <x-primary-button>Create site</x-primary-button>
        </form>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-950">Managed sites</h2>
        <div class="mt-6 space-y-3">
            @forelse ($sites as $site)
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-4">
                        <a href="{{ route('sites.show', $site) }}" wire:navigate class="min-w-0">
                            <p class="font-medium text-slate-900">{{ $site->name }}</p>
                            <p class="text-sm text-slate-500">{{ $site->domain }} · {{ $site->server->name }}</p>
                        </a>
                        <button wire:click="deploy({{ $site->id }})" class="rounded-full bg-slate-950 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-white">Deploy</button>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">{{ $site->repository }} @ {{ $site->branch }}</p>
                    @if ($site->deployments->first())
                        <p class="mt-2 text-xs uppercase tracking-[0.24em] text-slate-500">Latest deployment: {{ $site->deployments->first()->status }}</p>
                    @endif
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 px-4 py-6 text-sm text-slate-500">No sites created yet.</p>
            @endforelse
        </div>
    </section>
</div>
