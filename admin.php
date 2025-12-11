
<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
include 'koneksi.php'; // Include koneksi.php to use $conn for messages

// Fetch messages from the database
$messages = [];
$sql_messages = "SELECT * FROM messages ORDER BY sent_at DESC";
$result_messages = $conn->query($sql_messages);
if ($result_messages && $result_messages->num_rows > 0) {
    while($row = $result_messages->fetch_assoc()) {
        $messages[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Lutfiana Putri</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/fer3uv5eq1w023affdv5k3vc3e2hxoyblgrmfec39mj9pbk3/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body>

    <div class="container mt-5">
        <h2 class="mb-4">Admin Panel</h2>
        <!-- Nav Tabs -->
        <ul class="nav nav-tabs" id="adminTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="articles-tab" data-bs-toggle="tab" data-bs-target="#articles-content" type="button" role="tab" aria-controls="articles-content" aria-selected="true">Artikel</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="messages-tab" data-bs-toggle="tab" data-bs-target="#messages-content" type="button" role="tab" aria-controls="messages-content" aria-selected="false">Pesan Masuk</button>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="adminTabContent">
            <!-- Articles Tab -->
            <div class="tab-pane fade show active" id="articles-content" role="tabpanel" aria-labelledby="articles-tab">
                <h2 class="my-4">Tambah Artikel Baru</h2>
                <form action="artikel.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="articleTitle" class="form-label">Judul Artikel</label>
                        <input type="text" class="form-control" id="articleTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="articleImage" class="form-label">Gambar Artikel</label>
                        <input type="file" class="form-control" id="articleImage" name="image" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="articleContent" class="form-label">Konten Artikel</label>
                        <textarea class="form-control" id="articleContent" name="content"></textarea>
                    </div>
                    <button type="submit" name="submit_article" class="btn btn-success">Simpan Artikel</button>
                </form>
                <div id="form-status" class="mt-3"></div>

                <h3 class="mt-5">Daftar Artikel (Lihat di <a href="artikel.php">Halaman Artikel</a>)</h3>
            </div>

            <!-- Messages Tab -->
            <div class="tab-pane fade" id="messages-content" role="tabpanel" aria-labelledby="messages-tab">
                <h2 class="my-4">Pesan Masuk</h2>
                <div id="messagesList" class="list-group">
                    <?php if (empty($messages)): ?>
                        <p>Tidak ada pesan masuk.</p>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="list-group-item">
                                <h5 class="mb-1"><?= htmlspecialchars($msg['name']) ?> (<?= htmlspecialchars($msg['email']) ?>)</h5>
                                <p class="mb-1"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                                <small>Dikirim pada: <?= htmlspecialchars($msg['sent_at']) ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        tinymce.init({
            selector: '#articleContent',
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
        });
    </script>
</body>
