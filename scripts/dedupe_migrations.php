<?php
require __DIR__ . '/../vendor/autoload.php';
use Illuminate\Support\Facades\DB;

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// create temporary table to consolidate unique ids; choose first migration and batch
DB::statement('CREATE TABLE tmp_migrations AS SELECT id, MIN(migration) AS migration, MIN(batch) AS batch FROM migrations GROUP BY id');
DB::statement('TRUNCATE TABLE migrations');
DB::statement('INSERT INTO migrations SELECT * FROM tmp_migrations');
DB::statement('DROP TABLE tmp_migrations');

echo "migrations deduped using group-by\n";
