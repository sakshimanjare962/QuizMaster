<?php
error_reporting(E_ALL);
ini_set("display_errors", "1");

require_once "db.php";

$username = "Sakshiii";
$password = "sakshi@123";

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
    "INSERT INTO admins (username, password) VALUES (?, ?)"
);

$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    echo "Admin account created successfully!";
} else {
    echo "Could not create admin account: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>