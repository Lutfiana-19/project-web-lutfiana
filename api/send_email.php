<?php
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

// Get form data
$name = htmlspecialchars($_POST['name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$message = htmlspecialchars($_POST['message'] ?? '');

// Basic validation
if (empty($name) || empty($email) || empty($message)) {
    $response['message'] = 'Semua kolom harus diisi.';
    echo json_encode($response);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'Format email tidak valid.';
    echo json_encode($response);
    exit();
}

// --- Email sending logic ---
$to = 'ganti_dengan_email_anda@gmail.com'; // GANTI DENGAN ALAMAT EMAIL ANDA YANG SEBENARNYA
$subject = "Pesan dari CV Lutfiana Putri: " . $name;
$body = "Nama: " . $name . "\n";
$body .= "Email: " . $email . "\n";
$body .= "Pesan:\n" . $message;

$headers = "From: " . $name . " <" . $email . ">\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Attempt to send email
if (mail($to, $subject, $body, $headers)) {
    $response['success'] = true;
    $response['message'] = 'Pesan berhasil dikirim!';
} else {
    $response['message'] = 'Gagal mengirim pesan. Silakan coba lagi nanti. (Periksa konfigurasi mail server Anda).';
}

echo json_encode($response);
?>
