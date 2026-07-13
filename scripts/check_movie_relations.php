<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;
use Illuminate\Support\Facades\DB;

foreach (Movie::all() as $movie) {
    $showtimes = DB::table('showtimes')->where('movie_id', $movie->id)->count();
    $reviews = DB::table('reviews')->where('movie_id', $movie->id)->count();
    $movieTitle = $movie->title;
    echo "ID {$movie->id} - {$movieTitle} - poster={$movie->poster} - showtimes={$showtimes} - reviews={$reviews}\n";
}
