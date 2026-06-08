<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';

// Boot the HTTP kernel so services (DB, config) are fully available
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// create a request with no keyword (live all sources)
$request = Illuminate\Http\Request::create('/admin/berita/trending/refresh', 'POST', []);

$response = $kernel->handle($request);

// Kernel handle may enforce CSRF/session; call controller directly now that app is booted
$result = app()->call('App\\Http\\Controllers\\SocialMonitorController@refresh', ['request' => $request]);

if (is_object($result) && method_exists($result, 'getData')) {
	echo json_encode($result->getData(), JSON_PRETTY_PRINT);
} else {
	echo json_encode($result);
}

$kernel->terminate($request, $response);
