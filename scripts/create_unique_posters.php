<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;
use Illuminate\Support\Facades\Storage;

$posterDir = storage_path('app/public/posters');

// Tạo SVG placeholder cho mỗi phim
$movies = Movie::all();
echo "Tạo ảnh placeholder cho mỗi phim...\n\n";

$colors = [
    '#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8',
    '#F7DC6F', '#BB8FCE', '#85C1E2', '#F8B88B', '#AED6F1',
    '#F5B7B1', '#A9DFBF', '#FAD7A0', '#D7BDE2', '#ABEBC6'
];

foreach ($movies as $index => $movie) {
    $movieId = $movie->id;
    $color = $colors[$index % count($colors)];
    $title = htmlspecialchars($movie->title);

    // Tạo SVG placeholder
    $svg = <<<SVG
<svg width="600" height="900" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="grad-$movieId" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:$color;stop-opacity:1" />
            <stop offset="100%" style="stop-color:{$color}cc;stop-opacity:1" />
        </linearGradient>
    </defs>
    <rect width="600" height="900" fill="url(#grad-$movieId)"/>
    <text x="300" y="420" font-size="32" font-weight="bold" fill="white" text-anchor="middle" font-family="Arial">
        <tspan x="300" dy="0">$title</tspan>
        <tspan x="300" dy="50" font-size="24" fill="#ffffff99">ID: $movieId</tspan>
    </text>
</svg>
SVG;

    $filename = "movie-$movieId.svg";
    $path = "posters/$filename";
    Storage::disk('public')->put($path, $svg);

    // Update database
    $movie->poster = $path;
    $movie->save();

    echo "✓ Movie $movieId: $title -> $path\n";
}

echo "\n✅ Hoàn tất! Đã tạo " . count($movies) . " ảnh placeholder khác nhau.\n";
