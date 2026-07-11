<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;

$movies = Movie::limit(10)->get();
foreach ($movies as $m) {
    echo "ID: {$m->id}\n";
    echo "Title: {$m->title}\n";
    echo "poster (db): {$m->poster}\n";
    echo "poster_url (attr): {$m->poster_url}\n";
    echo "\n";
}
