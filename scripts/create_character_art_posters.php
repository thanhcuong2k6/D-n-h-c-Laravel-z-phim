<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;
use Illuminate\Support\Facades\Storage;

// SVG templates cho mỗi nhân vật phim
$movieCharacters = [
    'Dune: Part Two' => [
        'title' => 'DUNE: PART TWO',
        'character' => 'Paul Atreides',
        'tagline' => 'Chosen One of Arrakis',
        'color1' => '#D4A574',
        'color2' => '#8B4513',
        'svg' => <<<'SVG'
<!-- Paul Atreides silhouette with desert elements -->
<g id="character">
    <!-- Head -->
    <circle cx="300" cy="200" r="40" fill="#F4E4C1" stroke="#D4A574" stroke-width="2"/>
    <!-- Eyes glowing blue (spice effect) -->
    <circle cx="290" cy="195" r="4" fill="#0099FF"/>
    <circle cx="310" cy="195" r="4" fill="#0099FF"/>
    <!-- Body/Robe -->
    <path d="M 280 240 L 260 400 L 280 400 L 300 320 L 320 400 L 340 400 L 320 240 Q 300 260 280 240" fill="#8B6F47" stroke="#654321" stroke-width="2"/>
    <!-- Crysknife (sword) -->
    <line x1="340" y1="300" x2="420" y2="200" stroke="#FFD700" stroke-width="8"/>
    <line x1="342" y1="300" x2="422" y2="200" stroke="#FFA500" stroke-width="4"/>
    <!-- Desert sand swirls -->
    <path d="M 100 500 Q 150 450 200 480 T 300 450 T 400 480 T 500 450" stroke="#D4A574" stroke-width="3" fill="none" opacity="0.6"/>
</g>
SVG
    ],
    'Oppenheimer' => [
        'title' => 'OPPENHEIMER',
        'character' => 'J. Robert Oppenheimer',
        'tagline' => 'Father of the Atomic Bomb',
        'color1' => '#FF6B35',
        'color2' => '#004E89',
        'svg' => <<<'SVG'
<!-- Oppenheimer with atomic elements -->
<g id="character">
    <!-- Head -->
    <circle cx="300" cy="180" r="38" fill="#E8D4C4" stroke="#8B4513" stroke-width="2"/>
    <!-- Hair -->
    <path d="M 262 170 Q 280 140 320 140 Q 340 140 338 170" fill="#2C1810" stroke="#1C0F08" stroke-width="1"/>
    <!-- Facial features -->
    <circle cx="290" cy="175" r="3" fill="#333"/>
    <circle cx="310" cy="175" r="3" fill="#333"/>
    <line x1="295" y1="195" x2="305" y2="195" stroke="#8B4513" stroke-width="2"/>
    <!-- Suit -->
    <path d="M 270 220 L 260 450 L 280 450 L 290 320 L 300 330 L 310 320 L 320 450 L 340 450 L 330 220 Q 300 235 270 220" fill="#1a1a1a" stroke="#333" stroke-width="2"/>
    <!-- Shirt and tie -->
    <rect x="290" y="220" width="20" height="60" fill="#FFFFFF" stroke="#333" stroke-width="1"/>
    <line x1="300" y1="220" x2="300" y2="280" stroke="#FF0000" stroke-width="3"/>
    <!-- Atomic symbol background -->
    <circle cx="150" cy="150" r="60" fill="none" stroke="#FF6B35" stroke-width="2" opacity="0.3"/>
    <circle cx="150" cy="150" r="45" fill="none" stroke="#FF6B35" stroke-width="1.5" opacity="0.3" transform="rotate(45 150 150)"/>
    <circle cx="150" cy="150" r="35" fill="none" stroke="#FF6B35" stroke-width="1" opacity="0.3" transform="rotate(90 150 150)"/>
</g>
SVG
    ],
    'Interstellar' => [
        'title' => 'INTERSTELLAR',
        'character' => 'Cooper',
        'tagline' => 'Reaching Across Worlds',
        'color1' => '#1a1a2e',
        'color2' => '#0f3460',
        'svg' => <<<'SVG'
<!-- Cooper astronaut -->
<g id="character">
    <!-- Space suit -->
    <ellipse cx="300" cy="250" rx="50" ry="80" fill="#B0B0B0" stroke="#666" stroke-width="2"/>
    <!-- Helmet -->
    <circle cx="300" cy="140" r="45" fill="#87CEEB" stroke="#4169E1" stroke-width="2" opacity="0.7"/>
    <!-- Helmet reflection -->
    <ellipse cx="280" cy="120" rx="15" ry="20" fill="#FFFFFF" opacity="0.4"/>
    <!-- Face inside helmet -->
    <circle cx="300" cy="140" r="35" fill="#F4E4C1"/>
    <circle cx="290" cy="130" r="3" fill="#333"/>
    <circle cx="310" cy="130" r="3" fill="#333"/>
    <path d="M 295 150 Q 300 155 305 150" stroke="#333" stroke-width="2" fill="none"/>
    <!-- Arms -->
    <line x1="250" y1="280" x2="200" y2="350" stroke="#B0B0B0" stroke-width="18"/>
    <line x1="350" y1="280" x2="400" y2="350" stroke="#B0B0B0" stroke-width="18"/>
    <!-- Gloves -->
    <circle cx="200" cy="350" r="15" fill="#A9A9A9" stroke="#666" stroke-width="1"/>
    <circle cx="400" cy="350" r="15" fill="#A9A9A9" stroke="#666" stroke-width="1"/>
    <!-- Legs -->
    <line x1="270" y1="330" x2="270" y2="430" stroke="#B0B0B0" stroke-width="16"/>
    <line x1="330" y1="330" x2="330" y2="430" stroke="#B0B0B0" stroke-width="16"/>
    <!-- Boots -->
    <ellipse cx="270" cy="435" rx="18" ry="12" fill="#333"/>
    <ellipse cx="330" cy="435" rx="18" ry="12" fill="#333"/>
    <!-- Wormhole background -->
    <circle cx="480" cy="100" r="50" fill="none" stroke="#0099FF" stroke-width="2" opacity="0.5"/>
    <circle cx="480" cy="100" r="40" fill="none" stroke="#0099FF" stroke-width="1.5" opacity="0.4"/>
</g>
SVG
    ],
    'The Dark Knight' => [
        'title' => 'THE DARK KNIGHT',
        'character' => 'Batman',
        'tagline' => 'Hero of Gotham',
        'color1' => '#1a1a1a',
        'color2' => '#404040',
        'svg' => <<<'SVG'
<!-- Batman silhouette with cape -->
<g id="character">
    <!-- Cape -->
    <path d="M 200 280 Q 150 320 120 450 L 280 480 Q 300 400 320 480 L 480 450 Q 450 320 400 280" fill="#000" stroke="#404040" stroke-width="1"/>
    <!-- Head with Bat-symbol -->
    <circle cx="300" cy="160" r="40" fill="#2a2a2a" stroke="#000" stroke-width="2"/>
    <!-- Eyes (glowing) -->
    <circle cx="285" cy="150" r="8" fill="#FFD700" opacity="0.8"/>
    <circle cx="315" cy="150" r="8" fill="#FFD700" opacity="0.8"/>
    <!-- Mask -->
    <path d="M 270 165 L 265 140 L 285 135 L 290 155 L 310 155 L 315 135 L 335 140 L 330 165" fill="#1a1a1a" stroke="#333" stroke-width="1"/>
    <!-- Bat ears -->
    <polygon points="280,120 275,60 290,130" fill="#000" stroke="#333" stroke-width="1"/>
    <polygon points="320,120 325,60 310,130" fill="#000" stroke="#333" stroke-width="1"/>
    <!-- Body armor -->
    <rect x="260" y="200" width="80" height="120" rx="10" fill="#1a1a1a" stroke="#555" stroke-width="2"/>
    <!-- Chest symbol (bat symbol) -->
    <g transform="translate(300, 250)">
        <polygon points="0,-15 -8,-5 -5,8 0,10 5,8 8,-5" fill="#FFD700" opacity="0.6"/>
    </g>
    <!-- Arms -->
    <line x1="260" y1="240" x2="200" y2="320" stroke="#1a1a1a" stroke-width="20"/>
    <line x1="340" y1="240" x2="400" y2="320" stroke="#1a1a1a" stroke-width="20"/>
    <!-- Gadgets on belt -->
    <circle cx="280" cy="305" r="6" fill="#FFD700" opacity="0.6"/>
    <circle cx="300" cy="310" r="6" fill="#FFD700" opacity="0.6"/>
    <circle cx="320" cy="305" r="6" fill="#FFD700" opacity="0.6"/>
</g>
SVG
    ],
    'Spider-Man: Across the Spider-Verse' => [
        'title' => 'SPIDER-MAN',
        'character' => 'Miles Morales',
        'tagline' => 'The Multiverse Awaits',
        'color1' => '#FF0000',
        'color2' => '#000000',
        'svg' => <<<'SVG'
<!-- Miles Morales Spider-Man -->
<g id="character">
    <!-- Body suit -->
    <rect x="250" y="200" width="100" height="180" rx="15" fill="#FF0000" stroke="#000" stroke-width="2"/>
    <!-- Spider web pattern on chest -->
    <circle cx="300" cy="250" r="20" fill="none" stroke="#000" stroke-width="2"/>
    <line x1="300" y1="230" x2="300" y2="270" stroke="#000" stroke-width="1.5"/>
    <line x1="280" y1="250" x2="320" y2="250" stroke="#000" stroke-width="1.5"/>
    <path d="M 285 235 L 315 265" stroke="#000" stroke-width="1"/>
    <path d="M 315 235 L 285 265" stroke="#000" stroke-width="1"/>
    <!-- Head -->
    <circle cx="300" cy="160" r="35" fill="#FF0000" stroke="#000" stroke-width="2"/>
    <!-- Mask eye holes -->
    <ellipse cx="285" cy="155" rx="10" ry="12" fill="#000"/>
    <ellipse cx="315" cy="155" rx="10" ry="12" fill="#000"/>
    <!-- White inner eyes -->
    <ellipse cx="285" cy="155" rx="6" ry="8" fill="#FFFFFF"/>
    <ellipse cx="315" cy="155" rx="6" ry="8" fill="#FFFFFF"/>
    <!-- Nose/mouth area -->
    <path d="M 298 170 L 302 170 L 300 175" fill="#000"/>
    <!-- Arms in action -->
    <line x1="250" y1="250" x2="180" y2="200" stroke="#FF0000" stroke-width="20"/>
    <line x1="350" y1="250" x2="420" y2="200" stroke="#FF0000" stroke-width="20"/>
    <!-- Hands with web shooting -->
    <circle cx="180" cy="200" r="12" fill="#FF0000" stroke="#000" stroke-width="2"/>
    <circle cx="420" cy="200" r="12" fill="#FF0000" stroke="#000" stroke-width="2"/>
    <!-- Web lines -->
    <path d="M 190 210 Q 250 250 300 400" stroke="#00FF00" stroke-width="2" opacity="0.7"/>
    <path d="M 410 210 Q 350 250 300 400" stroke="#00FF00" stroke-width="2" opacity="0.7"/>
</g>
SVG
    ],
    'Avatar: The Way of Water' => [
        'title' => 'AVATAR',
        'character' => 'Jake Sully',
        'tagline' => 'Return to Pandora',
        'color1' => '#0099CC',
        'color2' => '#006699',
        'svg' => <<<'SVG'
<!-- Jake Sully as Na'vi -->
<g id="character">
    <!-- Body (blue Na'vi) -->
    <ellipse cx="300" cy="280" rx="45" ry="70" fill="#0099CC" stroke="#004E99" stroke-width="2"/>
    <!-- Head -->
    <circle cx="300" cy="180" r="45" fill="#0099CC" stroke="#004E99" stroke-width="2"/>
    <!-- Ears (pointed Na'vi ears) -->
    <ellipse cx="265" cy="140" rx="15" ry="35" fill="#0099CC" stroke="#004E99" stroke-width="1.5" transform="rotate(-30 265 140)"/>
    <ellipse cx="335" cy="140" rx="15" ry="35" fill="#0099CC" stroke="#004E99" stroke-width="1.5" transform="rotate(30 335 140)"/>
    <!-- Facial stripes/tattoos -->
    <line x1="280" y1="160" x2="275" y2="175" stroke="#00CCFF" stroke-width="2" opacity="0.8"/>
    <line x1="320" y1="160" x2="325" y2="175" stroke="#00CCFF" stroke-width="2" opacity="0.8"/>
    <!-- Eyes (large, cat-like) -->
    <ellipse cx="285" cy="175" rx="8" ry="12" fill="#FFD700"/>
    <ellipse cx="315" cy="175" rx="8" ry="12" fill="#FFD700"/>
    <!-- Pupils -->
    <ellipse cx="285" cy="177" rx="3" ry="6" fill="#000"/>
    <ellipse cx="315" cy="177" rx="3" ry="6" fill="#000"/>
    <!-- Queue (neural braid) -->
    <path d="M 300 215 Q 310 250 300 320" stroke="#00CCFF" stroke-width="8" opacity="0.7"/>
    <path d="M 300 320 Q 295 350 300 380" stroke="#00CCFF" stroke-width="6" opacity="0.6"/>
    <!-- Tail -->
    <path d="M 345 300 Q 380 320 400 380" stroke="#0099CC" stroke-width="15"/>
    <!-- Arms -->
    <line x1="255" y1="280" x2="180" y2="320" stroke="#0099CC" stroke-width="16"/>
    <line x1="345" y1="280" x2="420" y2="320" stroke="#0099CC" stroke-width="16"/>
    <!-- Weapons/Spear -->
    <line x1="420" y1="320" x2="450" y2="250" stroke="#8B4513" stroke-width="6"/>
    <polygon points="450,250 445,265 455,265" fill="#FFD700"/>
    <!-- Water waves background -->
    <path d="M 80 480 Q 120 460 160 480 T 240 480 T 320 480 T 400 480 T 480 480" stroke="#00CCFF" stroke-width="2" opacity="0.4"/>
</g>
SVG
    ],
    'Inception' => [
        'title' => 'INCEPTION',
        'character' => 'Cobb',
        'tagline' => 'Enter the Dream',
        'color1' => '#2C3E50',
        'color2' => '#34495E',
        'svg' => <<<'SVG'
<!-- Cobb in dream world -->
<g id="character">
    <!-- Business suit -->
    <rect x="260" y="240" width="80" height="120" rx="5" fill="#1a1a1a" stroke="#555" stroke-width="2"/>
    <!-- Shirt and tie -->
    <rect x="280" y="240" width="40" height="80" fill="#FFFFFF"/>
    <rect x="295" y="240" width="10" height="100" fill="#C00000"/>
    <!-- Head -->
    <circle cx="300" cy="170" r="38" fill="#E8D4C4" stroke="#8B4513" stroke-width="2"/>
    <!-- Hair (dark, slicked) -->
    <path d="M 265 160 Q 280 130 335 160" fill="#2C1810" stroke="#1C0F08" stroke-width="1"/>
    <!-- Stubble/shadow -->
    <circle cx="275" cy="185" r="1.5" fill="#666"/>
    <circle cx="285" cy="187" r="1.5" fill="#666"/>
    <circle cx="295" cy="188" r="1.5" fill="#666"/>
    <circle cx="305" cy="187" r="1.5" fill="#666"/>
    <circle cx="315" cy="185" r="1.5" fill="#666"/>
    <circle cx="325" cy="183" r="1.5" fill="#666"/>
    <!-- Eyes - intense gaze -->
    <circle cx="285" cy="165" r="3.5" fill="#333"/>
    <circle cx="315" cy="165" r="3.5" fill="#333"/>
    <!-- Arms -->
    <line x1="260" y1="280" x2="200" y2="340" stroke="#1a1a1a" stroke-width="18"/>
    <line x1="340" y1="280" x2="400" y2="340" stroke="#1a1a1a" stroke-width="18"/>
    <!-- Hands -->
    <circle cx="200" cy="340" r="12" fill="#E8D4C4" stroke="#8B4513" stroke-width="1"/>
    <circle cx="400" cy="340" r="12" fill="#E8D4C4" stroke="#8B4513" stroke-width="1"/>
    <!-- Spinning top (Cobb's totem) -->
    <circle cx="220" cy="380" r="20" fill="none" stroke="#FFD700" stroke-width="2" opacity="0.6"/>
    <ellipse cx="220" cy="380" rx="15" ry="8" fill="none" stroke="#FFD700" stroke-width="1.5" opacity="0.5"/>
    <!-- Dream distortion effect -->
    <circle cx="100" cy="200" r="60" fill="none" stroke="#2C3E50" stroke-width="2" opacity="0.3" stroke-dasharray="5,5"/>
    <circle cx="100" cy="200" r="80" fill="none" stroke="#2C3E50" stroke-width="1" opacity="0.2" stroke-dasharray="5,5"/>
</g>
SVG
    ],
    'The Shawshank Redemption' => [
        'title' => 'THE SHAWSHANK',
        'character' => 'Andy Dufresne',
        'tagline' => 'Hope is Real',
        'color1' => '#8B7355',
        'color2' => '#654321',
        'svg' => <<<'SVG'
<!-- Andy Dufresne in prison -->
<g id="character">
    <!-- Prison uniform -->
    <rect x="265" y="250" width="70" height="100" fill="#A89968" stroke="#6B5D4F" stroke-width="2"/>
    <!-- Number on uniform -->
    <text x="300" y="310" font-size="24" fill="#000" text-anchor="middle" font-family="Arial" font-weight="bold">37254</text>
    <!-- Head -->
    <circle cx="300" cy="180" r="35" fill="#E8D4C4" stroke="#8B4513" stroke-width="2"/>
    <!-- Hair (light brown) -->
    <path d="M 268 170 Q 285 140 332 170" fill="#D2B48C" stroke="#A0826D" stroke-width="1"/>
    <!-- Eyes - hopeful expression -->
    <circle cx="287" cy="172" r="3" fill="#333"/>
    <circle cx="313" cy="172" r="3" fill="#333"/>
    <!-- Eyebrows -->
    <path d="M 283 165 L 291 163" stroke="#8B4513" stroke-width="1.5"/>
    <path d="M 309 163 L 317 165" stroke="#8B4513" stroke-width="1.5"/>
    <!-- Gentle expression mouth -->
    <path d="M 295 185 Q 300 190 305 185" stroke="#8B4513" stroke-width="1.5" fill="none"/>
    <!-- Arms -->
    <line x1="265" y1="290" x2="200" y2="360" stroke="#A89968" stroke-width="15"/>
    <line x1="335" y1="290" x2="400" y2="360" stroke="#A89968" stroke-width="15"/>
    <!-- Hands (lighter skin tone) -->
    <circle cx="200" cy="360" r="10" fill="#E8D4C4" stroke="#8B4513" stroke-width="1"/>
    <circle cx="400" cy="360" r="10" fill="#E8D4C4" stroke="#8B4513" stroke-width="1"/>
    <!-- Prison window bars in background -->
    <line x1="150" y1="100" x2="150" y2="450" stroke="#333" stroke-width="3" opacity="0.4"/>
    <line x1="180" y1="100" x2="180" y2="450" stroke="#333" stroke-width="3" opacity="0.4"/>
    <line x1="420" y1="100" x2="420" y2="450" stroke="#333" stroke-width="3" opacity="0.4"/>
    <line x1="450" y1="100" x2="450" y2="450" stroke="#333" stroke-width="3" opacity="0.4"/>
    <!-- Ray of hope light -->
    <path d="M 300 80 L 300 150" stroke="#FFD700" stroke-width="8" opacity="0.3"/>
</g>
SVG
    ],
    'Ready Player One' => [
        'title' => 'READY PLAYER ONE',
        'character' => 'Wade Watts',
        'tagline' => 'The OASIS Adventure',
        'color1' => '#00FF00',
        'color2' => '#000000',
        'svg' => <<<'SVG'
<!-- Wade Watts / avatar in OASIS -->
<g id="character">
    <!-- Futuristic body suit -->
    <rect x="260" y="240" width="80" height="130" rx="10" fill="#00FF00" stroke="#00AA00" stroke-width="2"/>
    <!-- Neon lines on suit -->
    <line x1="265" y1="250" x2="265" y2="360" stroke="#0088FF" stroke-width="2" opacity="0.7"/>
    <line x1="335" y1="250" x2="335" y2="360" stroke="#0088FF" stroke-width="2" opacity="0.7"/>
    <!-- Chest panel -->
    <rect x="280" y="260" width="40" height="50" fill="#0088FF" stroke="#00FF00" stroke-width="1" opacity="0.7"/>
    <!-- Head -->
    <circle cx="300" cy="170" r="40" fill="#00FF00" stroke="#00AA00" stroke-width="2"/>
    <!-- VR visor/eyes -->
    <ellipse cx="285" cy="165" rx="12" ry="15" fill="#0088FF" stroke="#00FF00" stroke-width="2"/>
    <ellipse cx="315" cy="165" rx="12" ry="15" fill="#0088FF" stroke="#00FF00" stroke-width="2"/>
    <!-- Glowing pupils -->
    <circle cx="285" cy="165" r="5" fill="#00FF00" opacity="0.8"/>
    <circle cx="315" cy="165" r="5" fill="#00FF00" opacity="0.8"/>
    <!-- Nose -->
    <line x1="300" y1="165" x2="300" y2="180" stroke="#00AA00" stroke-width="2"/>
    <!-- Arms with tech -->
    <line x1="260" y1="290" x2="180" y2="340" stroke="#00FF00" stroke-width="18"/>
    <line x1="340" y1="290" x2="420" y2="340" stroke="#00FF00" stroke-width="18"/>
    <!-- Gloved hands -->
    <circle cx="180" cy="340" r="14" fill="#0088FF" stroke="#00FF00" stroke-width="2"/>
    <circle cx="420" cy="340" r="14" fill="#0088FF" stroke="#00FF00" stroke-width="2"/>
    <!-- Tech details on hands -->
    <circle cx="180" cy="340" r="7" fill="#00FF00" opacity="0.6"/>
    <circle cx="420" cy="340" r="7" fill="#00FF00" opacity="0.6"/>
    <!-- Digital grid background -->
    <path d="M 80 300 L 520 300" stroke="#00FF00" stroke-width="1" opacity="0.2" stroke-dasharray="10,5"/>
    <path d="M 80 350 L 520 350" stroke="#00FF00" stroke-width="1" opacity="0.2" stroke-dasharray="10,5"/>
    <path d="M 150 250 L 150 400" stroke="#00FF00" stroke-width="1" opacity="0.2" stroke-dasharray="10,5"/>
    <path d="M 450 250 L 450 400" stroke="#00FF00" stroke-width="1" opacity="0.2" stroke-dasharray="10,5"/>
</g>
SVG
    ]
];

$movies = Movie::all();
echo "Tạo ảnh poster với hình vẽ nhân vật đặc trưng...\n\n";

foreach ($movies as $movie) {
    $movieTitle = $movie->title;
    $data = $movieCharacters[$movieTitle] ?? null;

    if (!$data) {
        echo "⚠ Không tìm thấy dữ liệu cho: $movieTitle\n";
        continue;
    }

    $title = htmlspecialchars($data['title']);
    $character = htmlspecialchars($data['character']);
    $tagline = htmlspecialchars($data['tagline']);
    $color1 = $data['color1'];
    $color2 = $data['color2'];
    $svg_char = $data['svg'];
    $movieId = $movie->id;

    // Tạo poster đầy đủ
    $svg = <<<SVG
<svg width="600" height="900" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="bgGrad-$movieId" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:$color1;stop-opacity:1" />
            <stop offset="50%" style="stop-color:$color2;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#000;stop-opacity:0.9" />
        </linearGradient>
        <filter id="shadow-$movieId">
            <feDropShadow dx="2" dy="2" stdDeviation="3" flood-opacity="0.5"/>
        </filter>
        <filter id="glow-$movieId">
            <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
            <feMerge>
                <feMergeNode in="coloredBlur"/>
                <feMergeNode in="SourceGraphic"/>
            </feMerge>
        </filter>
    </defs>

    <!-- Background -->
    <rect width="600" height="900" fill="url(#bgGrad-$movieId)"/>

    <!-- Character drawing -->
    <g filter="url(#glow-$movieId)">
        $svg_char
    </g>

    <!-- Title -->
    <text x="300" y="700" font-size="44" font-weight="bold" fill="#FFFFFF" text-anchor="middle" font-family="Arial, sans-serif" filter="url(#shadow-$movieId)">
        $title
    </text>

    <!-- Character name -->
    <text x="300" y="760" font-size="26" fill="#FFD700" text-anchor="middle" font-family="Arial, sans-serif" font-style="italic">
        $character
    </text>

    <!-- Tagline -->
    <text x="300" y="810" font-size="18" fill="#CCCCCC" text-anchor="middle" font-family="Arial, sans-serif">
        $tagline
    </text>

    <!-- Movie ID -->
    <text x="300" y="880" font-size="12" fill="#999999" text-anchor="middle" font-family="Arial, sans-serif" opacity="0.7">
        Z-PHIM | Movie ID: $movieId
    </text>
</svg>
SVG;

    $filename = "movie-$movieId.svg";
    $path = "posters/$filename";
    Storage::disk('public')->put($path, $svg);

    // Update database
    $movie->poster = $path;
    $movie->save();

    echo "✓ ID $movieId: $title - $character\n";
}

echo "\n✅ Hoàn tất! Đã tạo " . count($movies) . " poster với hình vẽ nhân vật đặc trưng.\n";
