<?php

return [
    'bootstrap_token_ttl_minutes' => env('FORGE_BOOTSTRAP_TOKEN_TTL', 30),
    'bootstrap_public_key' => env('FORGE_SSH_PUBLIC_KEY', ''),
    'supported_ubuntu_versions' => ['22.04', '24.04'],
    'team_roles' => [
        'owner' => [
            'teams.manage',
            'ssh-keys.manage',
            'servers.view',
            'servers.manage',
            'servers.bootstrap',
            'servers.provision',
            'sites.view',
            'sites.manage',
            'deployments.view',
            'deployments.manage',
            'audit-logs.view',
        ],
        'admin' => [
            'ssh-keys.manage',
            'servers.view',
            'servers.manage',
            'servers.bootstrap',
            'servers.provision',
            'sites.view',
            'sites.manage',
            'deployments.view',
            'deployments.manage',
            'audit-logs.view',
        ],
        'operator' => [
            'servers.view',
            'servers.bootstrap',
            'servers.provision',
            'sites.view',
            'deployments.view',
            'deployments.manage',
            'audit-logs.view',
        ],
        'viewer' => [
            'servers.view',
            'sites.view',
            'deployments.view',
            'audit-logs.view',
        ],
    ],
];
