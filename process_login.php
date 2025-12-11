<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; // Password will be checked directly for now, but should be hashed

    $sql = "SELECT id, username, password, role FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            if ($user['role'] === 'admin') {
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header('Location: artikel.php');
                exit;
            } else {
                $_SESSION['login_error'] = 'Anda tidak memiliki hak akses admin.';
                header('Location: login.php');
                exit;
            }
        } else {
            $_SESSION['login_error'] = 'Password salah.';
            header('Location: login.php');
            exit;
        }
    } else {
        $_SESSION['login_error'] = 'Username tidak ditemukan.';
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>