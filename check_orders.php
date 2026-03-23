<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "Orders table columns:\n";
$columns = Schema::getColumnListing('orders');
file_put_contents('orders_schema.txt', implode("\n", $columns));
echo "Schema written to orders_schema.txt\n";
