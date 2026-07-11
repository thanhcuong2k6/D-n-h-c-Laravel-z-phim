<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$updated = DB::update("UPDATE movies SET poster = 'https://via.placeholder.com/600x900?text=Poster' WHERE poster IS NULL OR poster = ''");
echo "Updated $updated rows\n";
