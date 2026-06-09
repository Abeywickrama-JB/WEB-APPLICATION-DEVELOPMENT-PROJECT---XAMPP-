<?php
// Test database connection
require_once 'db/config.php';

echo "<h2>Database Connection Test</h2>";

// Test connection
if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Connection Failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>✅ Connected to database successfully!</p>";
}

// Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Users table exists</p>";
    
    // Check if there are any users
    $userResult = $conn->query("SELECT COUNT(*) as count FROM users");
    $row = $userResult->fetch_assoc();
    echo "<p>📊 Number of users in database: <strong>" . $row['count'] . "</strong></p>";
    
    // Show all users (without passwords)
    $allUsers = $conn->query("SELECT id, username FROM users");
    if ($allUsers->num_rows > 0) {
        echo "<h3>Users List:</h3><ul>";
        while($user = $allUsers->fetch_assoc()) {
            echo "<li>ID: " . $user['id'] . " - Username: " . $user['username'] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>⚠️ No users found in the table. Please insert a user!</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Users table does not exist!</p>";
}

// Check if students table exists
$result = $conn->query("SHOW TABLES LIKE 'students'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Students table exists</p>";
} else {
    echo "<p style='color: red;'>❌ Students table does not exist!</p>";
}

$conn->close();
?>

