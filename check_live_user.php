<?php
// Diagnostic script to check NEXA MOVE LOGISTIC user on LIVE database
// Upload this file to your cPanel public_html folder and access it via browser

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "<h2>Live Database User Check - NEXA MOVE LOGISTIC</h2>";
echo "<hr>";

try {
    // Check users with nexamovelogistic email
    $users = DB::table('users')
        ->where('email', 'nexamovelogistic@gmail.com')
        ->get();
    
    echo "<h3>Users with email: nexamovelogistic@gmail.com</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>User Type</th><th>Hub ID</th></tr>";
    
    if ($users->count() > 0) {
        foreach ($users as $user) {
            $statusColor = $user->status == 1 ? 'green' : 'red';
            echo "<tr>";
            echo "<td>{$user->id}</td>";
            echo "<td>{$user->name}</td>";
            echo "<td>{$user->email}</td>";
            echo "<td style='color: {$statusColor}; font-weight: bold;'>{$user->status}</td>";
            echo "<td>{$user->user_type}</td>";
            echo "<td>{$user->hub_id}</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='color: red;'>NO USER FOUND!</td></tr>";
    }
    echo "</table><br>";
    
    // Check NEXA MOVE hub
    $hub = DB::table('hubs')
        ->where('company_name', 'LIKE', '%NEXA MOVE%')
        ->first();
    
    echo "<h3>NEXA MOVE Hub Details</h3>";
    if ($hub) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Hub ID</th><th>Company Name</th><th>User ID</th><th>Status</th><th>Email</th></tr>";
        echo "<tr>";
        echo "<td>{$hub->id}</td>";
        echo "<td>{$hub->company_name}</td>";
        echo "<td>" . ($hub->user_id ?? 'NULL') . "</td>";
        echo "<td>{$hub->status}</td>";
        echo "<td>{$hub->email}</td>";
        echo "</tr>";
        echo "</table><br>";
    } else {
        echo "<p style='color: red;'>Hub not found!</p>";
    }
    
    // SQL Fix queries - COPY THESE IF ISSUES FOUND
    echo "<hr>";
    echo "<h3>SQL Fix Queries (Run in cPanel phpMyAdmin if issues found)</h3>";
    echo "<pre style='background: #f5f5f5; padding: 15px; border: 1px solid #ccc;'>";
    echo "-- Fix duplicate emails\n";
    echo "UPDATE users SET email = 'devjha@weparcel.in' WHERE id = 173;\n\n";
    
    echo "-- Reset password to '12345678'\n";
    echo "UPDATE users \n";
    echo "SET password = '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',\n";
    echo "    status = 1\n";
    echo "WHERE email = 'nexamovelogistic@gmail.com';\n\n";
    
    if ($hub) {
        echo "-- Link hub to correct user\n";
        echo "UPDATE hubs SET user_id = (SELECT id FROM users WHERE email = 'nexamovelogistic@gmail.com' LIMIT 1) WHERE id = {$hub->id};\n";
    }
    echo "</pre>";
    
    echo "<hr>";
    echo "<p><strong>Database:</strong> " . config('database.connections.mysql.database') . "</p>";
    echo "<p><strong>Host:</strong> " . config('database.connections.mysql.host') . "</p>";
    
} catch (\Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p style='color: red;'><strong>IMPORTANT:</strong> Delete this file after checking!</p>";
?>
