<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Duplicate movie records by title
$dupMovies = DB::table('movies')
    ->select('title', DB::raw('COUNT(*) as count'))
    ->groupBy('title')
    ->having('count', '>', 1)
    ->get();

foreach ($dupMovies as $dup) {
    echo "Movie title '{$dup->title}' has {$dup->count} rows\n";
}

echo "\nDuplicate movie_genre pairs:\n";
$dupGenre = DB::table('movie_genre')
    ->select('movie_id', 'genre_id', DB::raw('COUNT(*) as count'))
    ->groupBy('movie_id', 'genre_id')
    ->having('count', '>', 1)
    ->get();

foreach ($dupGenre as $dup) {
    echo "movie_id={$dup->movie_id} genre_id={$dup->genre_id} count={$dup->count}\n";
}
