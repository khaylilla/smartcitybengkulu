<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$opds = App\Models\Opd::all()->map(function($o){
    return ['id' => $o->id, 'nama' => $o->nama_opd, 'website' => $o->website, 'layanan_count' => $o->layanan()->count()];
});

echo json_encode($opds, JSON_PRETTY_PRINT);
