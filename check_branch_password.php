<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Checking branch@gmail.com password ===\n\n";

$branch = DB::table('users')->where('email', 'branch@gmail.com')->first();
if ($branch) {
    echo "Password Hash: " . $branch->password . "\n";
    echo "Status: " . $branch->status . "\n";
    echo "User Type: " . $branch->user_type . "\n\n";
} else {
    echo "branch@gmail.com not found in local DB\n\n";
}

echo "=== Checking nexamovelogistic@gmail.com ===\n\n";
$nexa = DB::table('users')->where('email', 'nexamovelogistic@gmail.com')->first();
if ($nexa) {
    echo "ID: " . $nexa->id . "\n";
    echo "Name: " . $nexa->name . "\n";
    echo "Password Hash: " . $nexa->password . "\n";
    echo "Status: " . $nexa->status . "\n";
    echo "User Type: " . $nexa->user_type . "\n\n";
    
    // Check if passwords match
    if ($branch && $nexa->password === $branch->password) {
        echo "✓ Passwords are SAME\n";
    } else {
        echo "✗ Passwords are DIFFERENT\n";
    }
} else {
    echo "nexamovelogistic@gmail.com not found\n";
}
?>
