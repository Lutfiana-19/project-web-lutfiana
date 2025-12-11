<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $message_content = $conn->real_escape_string($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message_content)) {
        // Handle error: all fields are required
        header('Location: ../index.html?status=error&message=Semua%20kolom%20harus%20diisi.');
        exit;
    }

    $sql = "INSERT INTO messages (name, email, message, sent_at) VALUES ('$name', '$email', '$message_content', NOW())";

    if ($conn->query($sql) === TRUE) {
        header('Location: ../index.html?status=success&message=Pesan%20berhasil%20dikirim!');
    } else {
        header('Location: ../index.html?status=error&message=Terjadi%20kesalahan:%20' . urlencode($conn->error));
    }
    $conn->close();
} else {
    header('Location: ../index.html');
    exit;
}
?>