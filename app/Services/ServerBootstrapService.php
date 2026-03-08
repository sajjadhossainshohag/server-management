<?php

namespace App\Services;

use App\Models\Server;
use App\Models\ServerBootstrapToken;
use App\Models\User;
use Illuminate\Support\Carbon;

class ServerBootstrapService
{
    public function issue(Server $server, ?User $user = null): ServerBootstrapToken
    {
        $server->bootstrapTokens()
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->update(['expires_at' => now()]);

        return $server->bootstrapTokens()->create([
            'created_by' => $user?->id,
            'expires_at' => Carbon::now()->addMinutes((int) config('forge.bootstrap_token_ttl_minutes', 30)),
        ]);
    }

    public function renderScript(ServerBootstrapToken $token): string
    {
        $server = $token->server()->with('team')->firstOrFail();
        $publicKey = trim((string) config('forge.bootstrap_public_key'));
        $callbackUrl = route('bootstrap.callback', $token->token);
        $host = config('app.url');

        return <<<BASH
#!/usr/bin/env bash
set -euo pipefail

if [ "$(id -u)" -ne 0 ]; then
  echo "Bootstrap must run as root."
  exit 1
fi

if ! command -v lsb_release >/dev/null 2>&1; then
  apt-get update && apt-get install -y lsb-release
fi

UBUNTU_VERSION="\$(lsb_release -rs)"
case "\$UBUNTU_VERSION" in
  22.04|24.04) ;;
  *)
    echo "Unsupported Ubuntu version: \$UBUNTU_VERSION"
    exit 1
    ;;
esac

if [ -z "{$publicKey}" ]; then
  echo "FORGE_SSH_PUBLIC_KEY is not configured on the panel."
  exit 1
fi

id -u forge >/dev/null 2>&1 || useradd -m -s /bin/bash forge
mkdir -p /home/forge/.ssh
echo '{$publicKey}' > /home/forge/.ssh/authorized_keys
chown -R forge:forge /home/forge/.ssh
chmod 700 /home/forge/.ssh
chmod 600 /home/forge/.ssh/authorized_keys

export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get install -y curl git unzip nginx supervisor redis-server software-properties-common ca-certificates ufw
add-apt-repository -y ppa:ondrej/php
apt-get update
apt-get install -y php8.3 php8.3-cli php8.3-fpm php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-mysql php8.3-pgsql php8.3-redis
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
echo "{$server->uuid}" > /etc/forge-panel-server-id

curl -fsS -X POST "{$callbackUrl}" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d "{\"status\":\"succeeded\",\"hostname\":\"\$(hostname)\",\"os_version\":\"\$UBUNTU_VERSION\",\"panel\":\"{$host}\"}"

echo "Bootstrap complete."
BASH;
    }
}
