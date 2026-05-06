<?php
require __DIR__ . '/../vendor/autoload.php';
use Illuminate\Support\Facades\DB;

// bootstrap laravel
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// remove duplicates by id batch
DB::statement('DELETE m1 FROM migrations m1 JOIN migrations m2 ON m1.id = m2.id AND m1.batch > m2.batch');

// alter column
DB::statement('ALTER TABLE migrations MODIFY id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY');

echo "migrations table fixed\n";
