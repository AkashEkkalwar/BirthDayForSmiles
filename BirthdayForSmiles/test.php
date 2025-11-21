<?php
// Include database connection
include 'db.php';

// Test 1: Connection
echo "<h3>Database Connection Test:</h3>";
if($conn){
    echo "✅ Connected to database successfully!<br>";
} else {
    echo "❌ Connection failed!";
}



?>
