<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "clothing_site";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add username column
$sql = "ALTER TABLE users ADD COLUMN username VARCHAR(50) NOT NULL UNIQUE AFTER name";
if ($conn->query($sql) === TRUE) {
    echo "Column 'username' added successfully.<br>";
} else {
    echo "Error: " . $conn->error . "<br>";
}

echo "<a href='index.php'>Go to Website</a>";
$conn->close();
?>
