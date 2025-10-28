<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;

$user = App\Models\User::find(1);
if (!$user) {
    echo "User not found\n";
    exit(1);
}

$user->password = Hash::make('password');
$user->role = 'admin';
$user->save();

echo "Updated user id: {$user->id}\n";
echo "email: {$user->email}\n";
echo "role: {$user->role}\n";
echo "password check: " . (Hash::check('password', $user->password) ? 'OK' : 'FAIL') . "\n";
