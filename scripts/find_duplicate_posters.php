<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;

$posters = [];
foreach (Movie::all() as $m) {
    $p = $m->poster;
    if (!$p) $p = 'NULL';
    if (!isset($posters[$p])) {
        $posters[$p] = [];
    }
    $posters[$p][] = $m->id . ' - ' . $m->title;
}

echo "=== DUPLICATE POSTERS ===\n\n";
$hasDuplicates = false;
foreach ($posters as $poster => $movies) {
    if (count($movies) > 1) {
        $hasDuplicates = true;
        echo "POSTER: $poster\n";
        echo "COUNT: " . count($movies) . "\n";
        foreach ($movies as $movie) {
            echo "  - $movie\n";
        }
        echo "\n";
    }
}

if (!$hasDuplicates) {
    echo "Không có phim nào dùng chung ảnh poster!\n";
}
