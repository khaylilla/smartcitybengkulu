<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\ActivityLog;
use Jenssegers\Agent\Agent;

class LogSuccessfulLogin
{
    public function handle(Login $event)
    {
        try {
            $agent = new Agent();
            ActivityLog::create([
                'user_id' => $event->user->id ?? null,
                'ip_address' => request()->ip(),
                'os' => $agent->platform(),
                'browser' => $agent->browser(),
            ]);
        } catch (\Throwable $e) {
            // do not break login flow on logging errors
            logger()->error('LogSuccessfulLogin failed: '.$e->getMessage());
        }
    }
}
