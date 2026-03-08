<?php

namespace App\Services;

use App\Models\Site;

class NginxConfigBuilder
{
    public function build(Site $site): string
    {
        $publicPath = "{$site->deploy_path}/current/public";

        return <<<CONF
server {
    listen 80;
    server_name {$site->domain};
    root {$publicPath};

    index index.php index.html;
    charset utf-8;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    access_log /var/log/nginx/{$site->name}-access.log;
    error_log /var/log/nginx/{$site->name}-error.log;

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php{$site->php_version}-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
CONF;
    }
}
