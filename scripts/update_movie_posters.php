<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;

$placeholder = 'posters/placeholder.svg';

$updated = 0;

foreach (Movie::all() as $movie) {
    $poster = $movie->poster;
    $needsUpdate = false;

    if (! $poster) {
        $needsUpdate = true;
    } elseif (preg_match('#^https?://#i', $poster)) {
        $needsUpdate = true;
    } else {
        $localPath = __DIR__ . '/../storage/app/public/' . ltrim($poster, '/');
        if (! file_exists($localPath)) {
            $needsUpdate = true;
        }
    }

    if ($needsUpdate && $movie->poster !== $placeholder) {
        $movie->poster = $placeholder;
        $movie->save();
        $updated++;
    }
}

echo "Updated $updated movies\n";
