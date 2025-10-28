<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::find(1);
if (!$user) {
    echo "User not found\n";
    exit(1);
}

echo "id: {$user->id}\n";
echo "email: {$user->email}\n";
echo "role: " . ($user->role ?? 'NULL') . "\n";
