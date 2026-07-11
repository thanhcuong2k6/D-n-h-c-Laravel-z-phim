<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;

$movies = Movie::all();

foreach ($movies as $m) {
    $poster = $m->poster;
    $posterUrl = $m->poster_url;
    echo "ID {$m->id} - {$m->title}\n";
    echo "  poster (db): " . ($poster === null ? '(null)' : $poster) . "\n";
    echo "  poster_url (attr): " . ($posterUrl === null ? '(null)' : $posterUrl) . "\n";

    if ($posterUrl && preg_match('#^https?://#i', $posterUrl)) {
        // check remote headers
        $headers = @get_headers($posterUrl);
        if ($headers === false) {
            echo "  HTTP: unreachable or failed to fetch headers\n";
        } else {
            // extract response code
            $status = $headers[0] ?? '';
            echo "  HTTP: $status\n";
        }
    } else {
        // check local file in storage/app/public
        $local = __DIR__ . '/../storage/app/public/' . ltrim($poster, '/');
        $public = __DIR__ . '/../public/storage/' . ltrim($poster, '/');
        echo "  local-db-path: $local\n";
        echo "  public-path: $public\n";
        echo "  local exists: " . (file_exists($local) ? 'yes' : 'no') . "\n";
        echo "  public exists: " . (file_exists($public) ? 'yes' : 'no') . "\n";
    }
    echo "\n";
}
