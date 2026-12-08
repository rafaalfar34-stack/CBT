<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

$user = User::where('email', 'admin@pramuka.smp')->first();
if (!$user) {
    echo "USER NOT FOUND in " . config('database.default') . PHP_EOL;
    exit;
}

echo "Found user: " . $user->name . " (email: " . $user->email . ")" . PHP_EOL;
echo "Hash check for 'password': " . (Hash::check('password', $user->password) ? 'MATCH' : 'FAILED') . PHP_EOL;

$attempt = Auth::attempt(['email' => 'admin@pramuka.smp', 'password' => 'password']);
echo "Auth::attempt result: " . ($attempt ? 'SUCCESS' : 'FAILED') . PHP_EOL;
