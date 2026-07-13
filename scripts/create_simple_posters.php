<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;
use Illuminate\Support\Facades\Storage;

// Định nghĩa màu sắc cho mỗi phim
$movieStyles = [
    'Dune: Part Two' => [
        'title' => 'DUNE: PART TWO',
        'color1' => '#D4A574',
        'color2' => '#8B4513',
        'accent' => '#FFD700',
    ],
    'Oppenheimer' => [
        'title' => 'OPPENHEIMER',
        'color1' => '#FF6B35',
        'color2' => '#004E89',
        'accent' => '#FFD700',
    ],
    'Interstellar' => [
        'title' => 'INTERSTELLAR',
        'color1' => '#1a1a2e',
        'color2' => '#0f3460',
        'accent' => '#0099FF',
    ],
    'The Dark Knight' => [
        'title' => 'THE DARK KNIGHT',
        'color1' => '#1a1a1a',
        'color2' => '#404040',
        'accent' => '#FFD700',
    ],
    'Spider-Man: Across the Spider-Verse' => [
        'title' => 'SPIDER-MAN',
        'color1' => '#FF0000',
        'color2' => '#000000',
        'accent' => '#00FF00',
    ],
    'Avatar: The Way of Water' => [
        'title' => 'AVATAR',
        'color1' => '#0099CC',
        'color2' => '#006699',
        'accent' => '#00CCFF',
    ],
    'Inception' => [
        'title' => 'INCEPTION',
        'color1' => '#2C3E50',
        'color2' => '#34495E',
        'accent' => '#00FF00',
    ],
    'The Shawshank Redemption' => [
        'title' => 'THE SHAWSHANK',
        'color1' => '#8B7355',
        'color2' => '#654321',
        'accent' => '#FFD700',
    ],
    'Ready Player One' => [
        'title' => 'READY PLAYER ONE',
        'color1' => '#00FF00',
        'color2' => '#000000',
        'accent' => '#0088FF',
    ]
];

$movies = Movie::all();
echo "Tạo poster đơn giản với gradient màu...\n\n";

foreach ($movies as $movie) {
    $movieTitle = $movie->title;
    $style = $movieStyles[$movieTitle] ?? null;

    if (!$style) {
        echo "⚠ Không tìm thấy style cho: $movieTitle\n";
        continue;
    }

    $title = htmlspecialchars($style['title']);
    $color1 = $style['color1'];
    $color2 = $style['color2'];
    $accent = $style['accent'];
    $movieId = $movie->id;

    // Tạo poster đơn giản với gradient
    $svg = <<<SVG
<svg width="600" height="900" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="grad-$movieId" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:$color1;stop-opacity:1" />
            <stop offset="50%" style="stop-color:$color2;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#000000;stop-opacity:0.95" />
        </linearGradient>
        <filter id="shadow-$movieId">
            <feDropShadow dx="3" dy="3" stdDeviation="4" flood-opacity="0.6"/>
        </filter>
    </defs>

    <!-- Background gradient -->
    <rect width="600" height="900" fill="url(#grad-$movieId)"/>

    <!-- Decorative circles -->
    <circle cx="50" cy="80" r="80" fill="$accent" opacity="0.08"/>
    <circle cx="550" cy="820" r="120" fill="$accent" opacity="0.08"/>

    <!-- Top accent line -->
    <line x1="80" y1="200" x2="520" y2="200" stroke="$accent" stroke-width="3" opacity="0.5"/>

    <!-- Main title -->
    <text x="300" y="420" font-size="56" font-weight="bold" fill="#FFFFFF" text-anchor="middle" font-family="Arial, sans-serif" filter="url(#shadow-$movieId)">
        <tspan x="300" dy="0">$title</tspan>
    </text>

    <!-- Bottom accent line -->
    <line x1="80" y1="520" x2="520" y2="520" stroke="$accent" stroke-width="3" opacity="0.5"/>

    <!-- Movie ID info -->
    <text x="300" y="600" font-size="18" fill="$accent" text-anchor="middle" font-family="Arial, sans-serif" opacity="0.9">
        Z-PHIM Cinema
    </text>
    <text x="300" y="640" font-size="16" fill="#CCCCCC" text-anchor="middle" font-family="Arial, sans-serif">
        Movie ID: $movieId
    </text>

    <!-- Corner decorations -->
    <rect x="30" y="30" width="50" height="3" fill="$accent" opacity="0.7"/>
    <rect x="30" y="30" width="3" height="50" fill="$accent" opacity="0.7"/>
    <rect x="520" y="840" width="50" height="3" fill="$accent" opacity="0.7"/>
    <rect x="520" y="840" width="3" height="50" fill="$accent" opacity="0.7"/>
</svg>
SVG;

    $filename = "movie-$movieId.svg";
    $path = "posters/$filename";
    Storage::disk('public')->put($path, $svg);

    // Update database
    $movie->poster = $path;
    $movie->save();

    echo "✓ ID $movieId: $title\n";
}

echo "\n✅ Hoàn tất! Đã tạo " . count($movies) . " poster đơn giản.\n";
