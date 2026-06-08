<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserActivityLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class UserActivityController extends Controller
{
    public function index()
    {
        $logs = UserActivityLog::latest()->take(100)->get();
        return response()->json($logs);
    }

    public function store(Request $request)
    {
        $data = $request->only(['user_id', 'url', 'activity_type', 'device']);

        // 1. Get IP
        $ip = $request->ip();
        $data['ip_address'] = $ip;

        // 4. Handle localhost explicitly
        if ($ip === '127.0.0.1' || $ip === '::1') {
            $location = 'Localhost';
        } else {
            $location = $request->input('location', 'Unknown');

            // 7. Optional caching to reduce external API calls
            $cacheKey = 'geo_ip_' . $ip;
            if (Cache::has($cacheKey)) {
                $location = Cache::get($cacheKey);
            } else {
                // 6. Wrap external call with try/catch to avoid crashes
                try {
                    // 2. Call external API
                    $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}");

                    // 3. Parse response safely
                    if ($response->successful()) {
                        $resp = $response->json();
                        $city = $resp['city'] ?? null;
                        $country = $resp['country'] ?? null;
                        $joined = trim(implode(', ', array_filter([$city, $country])), ', ');
                        $location = $joined ?: 'Unknown';

                        // Cache for 7 days
                        try {
                            Cache::put($cacheKey, $location, now()->addDays(7));
                        } catch (\Exception $e) {
                            // ignore cache failures
                        }
                    } else {
                        $location = $location ?? 'Unknown';
                    }
                } catch (\Exception $e) {
                    $location = $location ?? 'Unknown';
                }
            }
        }

        $data['location'] = $location;

        $log = UserActivityLog::create($data);

        return response()->json(['success' => true, 'data' => $log], 201);
    }
}
