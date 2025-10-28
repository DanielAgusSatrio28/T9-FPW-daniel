<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Collection;

$sample = collect([
    (object)[ 'id' => 1, 'product_name' => 'A', 'unit' => 'pcs', 'type' => 't1', 'information'=>'info','qty'=>10,'producer'=>'X' ],
    (object)[ 'id' => 2, 'product_name' => 'B', 'unit' => 'kg', 'type' => 't2', 'information'=>'info2','qty'=>5,'producer'=>'Y' ],
]);

try {
    echo view('master-data.product-master.index-product', ['data' => $sample])->render();
} catch (Throwable $e) {
    echo "Exception: " . get_class($e) . " - " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
