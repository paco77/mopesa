<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$tables = DB::select('SHOW TABLES');
foreach ($tables as $table) {
    foreach ($table as $key => $value) {
        echo $value . "\n";
    }
}

echo "\nCheck wips table:\n";
if (Schema::hasTable('wips')) {
    echo "wips table exists\n";
    print_r(Schema::getColumnListing('wips'));
}
else {
    echo "wips table DOES NOT exist\n";
}
