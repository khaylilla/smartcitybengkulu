<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Models\Layanan;

// Args: id img_url
$id = isset($argv[1]) ? (int)$argv[1] : null;
$imgUrl = isset($argv[2]) ? $argv[2] : 'https://via.placeholder.com/400x200.png?text=placeholder';

if (! $id) {
    echo "Usage: php scripts/edit_layanan_set_img_url.php <layanan_id> [img_url]\n";
    exit(1);
}

$lay = Layanan::find($id);
if (! $lay) {
    echo "Layanan id={$id} not found\n";
    exit(1);
}

// Build request payload using existing fields to satisfy validation
$payload = [
    'id' => $lay->id,
    'nama' => $lay->nama,
    'deskripsi' => $lay->deskripsi,
    'dimensi' => $lay->dimensi,
    'opd' => $lay->opd,
    'url' => $lay->url ?? 'https://example.test',
    'status' => $lay->status ?? 'aktif',
    'img_url' => $imgUrl,
];

$req = Request::create('/admin/layanan/store', 'POST', $payload);

$controller = new App\Http\Controllers\LayananController();
$res = $controller->store($req);

// If controller returns JSON response, print it
if (method_exists($res, 'getContent')) {
    echo "Response: " . $res->getContent() . "\n";
}

// Show updated layanan
$lay2 = Layanan::find($id);
echo "Updated layanan id={$lay2->id}, img={$lay2->img}\n";
