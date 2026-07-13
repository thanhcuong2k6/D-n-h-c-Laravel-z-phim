<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;

$movies = Movie::all();
echo "TỔNG SỐ PHIM: " . count($movies) . "\n\n";

$titles = [];
foreach ($movies as $m) {
    if (!isset($titles[$m->title])) {
        $titles[$m->title] = 0;
    }
    $titles[$m->title]++;
}

foreach ($titles as $title => $count) {
    echo "$title: $count bản\n";
}
