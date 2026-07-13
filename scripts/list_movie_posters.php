<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;

$movies = Movie::all();
$counts = [];

foreach ($movies as $movie) {
    $key = $movie->title . ' | ' . $movie->poster;
    if (!isset($counts[$key])) {
        $counts[$key] = 0;
    }
    $counts[$key]++;
}

foreach ($counts as $key => $count) {
    echo "$count x $key\n";
}

echo 'Total rows: ' . count($movies) . "\n";
