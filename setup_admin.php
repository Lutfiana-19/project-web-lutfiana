<?php
include 'koneksi.php';

// Hash the password
$username = 'admin';
$password = 'password123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';

// Check if the user already exists
$sql_check = "SELECT id FROM users WHERE username = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $username);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    // User exists, update the password
    $sql_update = "UPDATE users SET password = ?, role = ? WHERE username = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sss", $hashed_password, $role, $username);
    if ($stmt_update->execute()) {
        echo "Password for user 'admin' has been updated to 'password123'.";
    } else {
        echo "Error updating password: " . $conn->error;
    }
    $stmt_update->close();
} else {
    // User does not exist, insert new user
    $sql_insert = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("sss", $username, $hashed_password, $role);
    if ($stmt_insert->execute()) {
        echo "Admin user created successfully.<br>";
        echo "Username: admin<br>";
        echo "Password: password123<br>";
    } else {
        echo "Error creating admin user: " . $conn->error;
    }
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();
?>
