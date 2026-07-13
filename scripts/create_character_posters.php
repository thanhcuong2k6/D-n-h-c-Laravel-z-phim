<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;
use Illuminate\Support\Facades\Storage;

$posterDir = storage_path('app/public/posters');

// Định nghĩa poster cho mỗi tên phim
$moviePosters = [
    'Dune: Part Two' => [
        'title' => 'DUNE: PART TWO',
        'character' => 'Paul Atreides',
        'color1' => '#D4A574',
        'color2' => '#8B4513',
        'icon' => '⚔️',
        'description' => 'Desert Warrior'
    ],
    'Oppenheimer' => [
        'title' => 'OPPENHEIMER',
        'character' => 'J. Robert Oppenheimer',
        'color1' => '#FF6B35',
        'color2' => '#004E89',
        'icon' => '💣',
        'description' => 'The Atomic Age'
    ],
    'Interstellar' => [
        'title' => 'INTERSTELLAR',
        'character' => 'Cooper',
        'color1' => '#1a1a2e',
        'color2' => '#0f3460',
        'icon' => '🚀',
        'description' => 'Beyond the Stars'
    ],
    'The Dark Knight' => [
        'title' => 'THE DARK KNIGHT',
        'character' => 'Batman',
        'color1' => '#1a1a1a',
        'color2' => '#404040',
        'icon' => '🦇',
        'description' => 'Hero of Gotham'
    ],
    'Spider-Man: Across the Spider-Verse' => [
        'title' => 'SPIDER-MAN',
        'character' => 'Miles Morales',
        'color1' => '#FF0000',
        'color2' => '#000000',
        'icon' => '🕷️',
        'description' => 'The Multiverse'
    ],
    'Avatar: The Way of Water' => [
        'title' => 'AVATAR',
        'character' => 'Jake Sully',
        'color1' => '#0099CC',
        'color2' => '#006699',
        'icon' => '🌊',
        'description' => 'Pandora Awaits'
    ],
    'Inception' => [
        'title' => 'INCEPTION',
        'character' => 'Cobb',
        'color1' => '#2C3E50',
        'color2' => '#34495E',
        'icon' => '💤',
        'description' => 'Enter the Dream'
    ],
    'The Shawshank Redemption' => [
        'title' => 'THE SHAWSHANK',
        'character' => 'Andy Dufresne',
        'color1' => '#8B7355',
        'color2' => '#654321',
        'icon' => '🪟',
        'description' => 'Hope is Real'
    ],
    'Ready Player One' => [
        'title' => 'READY PLAYER ONE',
        'character' => 'Wade Watts',
        'color1' => '#00FF00',
        'color2' => '#000000',
        'icon' => '🎮',
        'description' => 'The OASIS'
    ]
];

$movies = Movie::all();
echo "Tạo ảnh poster với nhân vật phim...\n\n";

foreach ($movies as $movie) {
    $movieTitle = $movie->title;
    $posterData = $moviePosters[$movieTitle] ?? null;

    if (!$posterData) {
        echo "⚠ Không tìm thấy dữ liệu cho: $movieTitle\n";
        continue;
    }

    $color1 = $posterData['color1'];
    $color2 = $posterData['color2'];
    $icon = $posterData['icon'];
    $title = htmlspecialchars($posterData['title']);
    $character = htmlspecialchars($posterData['character']);
    $description = htmlspecialchars($posterData['description']);
    $movieId = $movie->id;

    // Tạo SVG poster với design chuyên nghiệp hơn
    $svg = <<<SVG
<svg width="600" height="900" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="grad1-$movieId" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:$color1;stop-opacity:1" />
            <stop offset="50%" style="stop-color:$color2;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#000000;stop-opacity:0.8" />
        </linearGradient>
        <filter id="glow-$movieId">
            <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
            <feMerge>
                <feMergeNode in="coloredBlur"/>
                <feMergeNode in="SourceGraphic"/>
            </feMerge>
        </filter>
    </defs>

    <!-- Background -->
    <rect width="600" height="900" fill="url(#grad1-$movieId)"/>

    <!-- Decorative patterns -->
    <circle cx="100" cy="100" r="80" fill="$color1" opacity="0.1"/>
    <circle cx="500" cy="800" r="150" fill="$color1" opacity="0.1"/>

    <!-- Top section with icon -->
    <text x="300" y="150" font-size="80" text-anchor="middle" font-family="Arial" filter="url(#glow-$movieId)">
        $icon
    </text>

    <!-- Title -->
    <text x="300" y="280" font-size="48" font-weight="bold" fill="white" text-anchor="middle" font-family="Arial, sans-serif">
        <tspan x="300" dy="0">$title</tspan>
    </text>

    <!-- Character name -->
    <text x="300" y="380" font-size="28" fill="#FFD700" text-anchor="middle" font-family="Arial, sans-serif" font-style="italic">
        $character
    </text>

    <!-- Separator line -->
    <line x1="80" y1="420" x2="520" y2="420" stroke="$color1" stroke-width="2" opacity="0.6"/>

    <!-- Description -->
    <text x="300" y="500" font-size="24" fill="white" text-anchor="middle" font-family="Arial, sans-serif">
        $description
    </text>

    <!-- Bottom info -->
    <text x="300" y="800" font-size="16" fill="#CCCCCC" text-anchor="middle" font-family="Arial, sans-serif">
        Movie ID: $movieId
    </text>
    <text x="300" y="830" font-size="14" fill="#999999" text-anchor="middle" font-family="Arial, sans-serif">
        © 2024 Z-PHIM Cinema
    </text>

    <!-- Corner decorations -->
    <rect x="30" y="30" width="40" height="3" fill="$color1" opacity="0.7"/>
    <rect x="30" y="30" width="3" height="40" fill="$color1" opacity="0.7"/>
    <rect x="530" y="840" width="40" height="3" fill="$color1" opacity="0.7"/>
    <rect x="530" y="840" width="3" height="40" fill="$color1" opacity="0.7"/>
</svg>
SVG;

    $filename = "movie-$movieId.svg";
    $path = "posters/$filename";
    Storage::disk('public')->put($path, $svg);

    // Update database
    $movie->poster = $path;
    $movie->save();

    echo "✓ Movie $movieId: $title | $character\n";
}

echo "\n✅ Hoàn tất! Đã tạo " . count($movies) . " ảnh poster với nhân vật phim.\n";
