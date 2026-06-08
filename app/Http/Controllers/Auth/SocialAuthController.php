<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected array $allowed = ['google', 'facebook'];

    public function redirect(string $provider)
    {
        if (!in_array($provider, $this->allowed, true)) {
            abort(404);
        }

        // store intended url briefly in session (optional)
        session(['url.intended' => url()->previous()]);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        if (!in_array($provider, $this->allowed, true)) {
            abort(404);
        }

        try {
            // use session-based flow (do not use stateless())
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            // Socialite failed — redirect back with error indicator
            return redirect('/')->with('social_error', 'login_failed');
        }


        $providerId = $socialUser->getId();
        $email = $socialUser->getEmail();

        // Determine or generate a unique username (DB uses `username` not `name`)
        $username = $this->generateUniqueUsername($socialUser, $provider, $providerId, $email);

        // 1) Try find by provider + provider_id
        $user = User::where('provider', $provider)
            ->where('provider_id', $providerId)
            ->first();

        // 2) If not found, try by email (if available)
        if (! $user && $email) {
            $user = User::where('email', $email)->first();
        }

        if ($user) {
            $updated = false;
            if (empty($user->provider)) {
                $user->provider = $provider;
                $updated = true;
            }
            if (empty($user->provider_id)) {
                $user->provider_id = $providerId;
                $updated = true;
            }
            if (empty($user->username)) {
                $user->username = $username;
                $updated = true;
            }
            if ($email && empty($user->email)) {
                $user->email = $email;
                $updated = true;
            }
            if ($updated) {
                $user->save();
            }
        } else {
            // Create new user. Ensure password (random) because DB requires it.
            $user = User::create([
                'username' => $username,
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
                'provider' => $provider,
                'provider_id' => $providerId,
            ]);
        }

        Auth::login($user, true);

        return redirect('/?chatbot=open');
    }

    protected function generateFallbackEmail(string $provider, string $providerId): string
    {
        $base = sprintf('%s_%s@local.dev', $provider, $providerId);
        if (!User::where('email', $base)->exists()) {
            return $base;
        }

        // ensure uniqueness
        do {
            $candidate = sprintf('%s_%s@local.dev', $provider, Str::random(6));
        } while (User::where('email', $candidate)->exists());

        return $candidate;
    }

    protected function generateUniqueUsername($socialUser, string $provider, string $providerId, ?string $email): string
    {
        // Prefer nickname, then email local-part, then provider+id
        $base = null;
        $nick = $socialUser->getNickname();
        $name = $socialUser->getName();
        if ($nick) $base = $nick;
        elseif ($email) $base = strstr($email, '@', true) ?: $email;
        elseif ($name) $base = $name;
        else $base = $provider . '_' . $providerId;

        // sanitize: keep alnum and underscore
        $base = strtolower($base);
        $base = preg_replace('/[^a-z0-9_]/', '_', $base);
        $base = trim($base, '_');
        $base = substr($base, 0, 28);
        if ($base === '') {
            $base = $provider . '_' . substr($providerId, 0, 8);
        }

        $candidate = $base;
        $i = 0;
        while (User::where('username', $candidate)->exists()) {
            $i++;
            $suffix = (string) $i;
            $candidate = substr($base, 0, 28 - strlen($suffix)) . $suffix;
        }

        return $candidate;
    }
}
