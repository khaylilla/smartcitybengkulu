<?php

// Skrip ini memanggil ChatbotController::handle secara langsung untuk pengujian.
// Jalankan: php scripts/test_chatbot.php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\ChatbotController;

try {
    $request = Request::create('/api/chatbot', 'POST', ['message' => 'kesehatan']);
    $controller = new ChatbotController();
    $response = $controller->handle($request);

    if (is_object($response) && method_exists($response, 'getContent')) {
        echo $response->getContent() . PHP_EOL;
    } else {
        // If controller returned array or string
        echo json_encode($response) . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}

return 0;
