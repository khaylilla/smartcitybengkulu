<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = App\Models\Layanan::all()->map(function($l){
    return ['id'=>$l->id,'nama'=>$l->nama,'img'=>$l->img];
});

echo json_encode($rows, JSON_PRETTY_PRINT);
