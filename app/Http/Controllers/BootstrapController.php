<?php

namespace App\Http\Controllers;

use App\Models\ServerBootstrapToken;
use App\Services\ActivityLogRecorder;
use App\Services\ServerBootstrapService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BootstrapController extends Controller
{
    public function show(string $token, ServerBootstrapService $bootstrapService, ActivityLogRecorder $activity): Response
    {
        $bootstrapToken = ServerBootstrapToken::where('token', $token)->firstOrFail();

        abort_unless($bootstrapToken->isValid(), 410);

        $bootstrapToken->forceFill(['used_at' => now()])->save();

        $activity->record('bootstrap-token.used', $bootstrapToken->server->team, $bootstrapToken->creator, $bootstrapToken->server, [
            'token_uuid' => $bootstrapToken->uuid,
        ]);

        return response($bootstrapService->renderScript($bootstrapToken), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function callback(string $token, Request $request, ActivityLogRecorder $activity): Response
    {
        $bootstrapToken = ServerBootstrapToken::where('token', $token)->firstOrFail();
        $server = $bootstrapToken->server;
        $status = (string) $request->string('status', 'failed');

        $server->update([
            'status' => $status === 'succeeded' ? 'ready' : 'failed',
            'os_name' => 'Ubuntu',
            'os_version' => $request->string('os_version')->toString() ?: $server->os_version,
            'bootstrapped_at' => now(),
            'last_seen_at' => now(),
            'observed_state' => array_merge($server->observed_state ?? [], $request->only(['hostname', 'panel'])),
        ]);

        $activity->record('bootstrap.callback', $server->team, $bootstrapToken->creator, $server, $request->all());

        return response()->noContent();
    }
}
