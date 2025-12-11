<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

if (isset($_POST['submit_article'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $image = null;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "upload/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

        // Allow certain file formats
        $allowed_types = array("jpg", "png", "jpeg", "gif");
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $image_name;
            } else {
                echo "<p style='color: red;'>Maaf, terjadi kesalahan saat mengunggah gambar Anda.</p>";
            }
        } else {
            echo "<p style='color: red;'>Maaf, hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.</p>";
        }
    }

    // Insert article into database
    $sql = "INSERT INTO articles (title, content, image) VALUES ('$title', '$content', '$image')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>Artikel baru berhasil ditambahkan!</p>";
    } else {
        echo "<p style='color: red;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Lutfiana Putri</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.tiny.cloud/1/fer3uv5eq1w023affdv5k3vc3e2hxoyblgrmfec39mj9pbk3/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">Lutfiana Putri</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#pendidikan">Pendidikan</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#pengalaman">Pengalaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#keahlian">Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#kontak">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link active" href="artikel.php">Artikel</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <section id="artikel" class="py-5 mt-5">
            <div class="container">
                <h2 class="text-center mb-4">Artikel</h2>

                <!-- Form Tambah Artikel (Admin Only) -->
                <div class="card mb-5">
                    <div class="card-body">
                        <h3 class="card-title">Tambah Artikel Baru</h3>
                        <form action="artikel.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Artikel:</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Isi Artikel:</label>
                                <textarea id="content" name="content" class="form-control" rows="10"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar (Opsional):</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            </div>
                            <button type="submit" name="submit_article" class="btn btn-dark">Tambah Artikel</button>
                        </form>
                    </div>
                </div>

                <!-- Daftar Artikel -->
                <hr>
                <h3 class="text-center my-4">Artikel Terbaru</h3>
                <div class="row">
                    <?php
                    $sql = "SELECT * FROM articles ORDER BY id DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<div class="col-md-12 mb-4">';
                            echo '<div class="card">';
                            echo '<div class="card-body">';
                            if ($row['image'] && file_exists('upload/' . $row['image'])) {
                                echo '<img src="upload/' . htmlspecialchars($row['image']) . '" class="img-fluid rounded mb-3" alt="' . htmlspecialchars($row['title']) . '">';
                            }
                            echo '<h4 class="card-title">' . htmlspecialchars($row['title']) . '</h4>';
                            echo '<div class="card-text">' . $row['content'] . '</div>'; // TinyMCE content is already HTML
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="col-12"><p class="text-center">Belum ada artikel yang dipublikasikan.</p></div>';
                    }
                    $conn->close();
                    ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <p>&copy; 2025 Lutfiana Putri. Dibuat dengan Bootstrap.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        tinymce.init({
            selector: '#content',
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
        });
    </script>
</body>
</html>