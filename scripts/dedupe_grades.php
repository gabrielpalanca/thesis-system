<?php
require __DIR__ . '/../vendor/autoload.php';
use Illuminate\Support\Facades\DB;

// run inside Laravel context
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

DB::statement("SET @rn=0,@cid=0;");
DB::statement("DELETE FROM grades WHERE id IN (SELECT id FROM (SELECT id, @rn:=IF(@cid=id,@rn+1,1) AS rn, @cid:=id FROM grades ORDER BY id) x WHERE rn>1);");
echo "duplicates removed\n";
