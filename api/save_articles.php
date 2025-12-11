<?php
header('Content-Type: application/json');

// Define the base directory for uploads and ensure it exists
$upload_dir = __DIR__ . '/../upload/';
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        echo json_encode(['success' => false, 'message' => 'Gagal membuat direktori upload.']);
        exit();
    }
}

$response = ['success' => false, 'message' => ''];

// Get data from POST request
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$image_filename = null;

if (empty($title) || empty($content)) {
    $response['message'] = 'Judul dan konten tidak boleh kosong.';
    echo json_encode($response);
    exit();
}

// --- Handle File Upload ---
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_name = basename($_FILES['image']['name']);
    
    // Create a unique filename to prevent overwriting
    $unique_image_name = uniqid() . '_' . preg_replace('/[^A-Za-z0-9._-]/", '', $image_name);
    $target_path = $upload_dir . $unique_image_name;

    // Move the file to the target directory
    if (move_uploaded_file($image_tmp_name, $target_path)) {
        $image_filename = $unique_image_name;
    } else {
        $response['message'] = 'Gagal memindahkan file yang diunggah. Periksa izin folder.';
        echo json_encode($response);
        exit();
    }
}

// --- Save to JSON file ---
$articles_file = __DIR__ . '/articles.json';

// Read existing articles
$articles = [];
if (file_exists($articles_file)) {
    $articles_json = file_get_contents($articles_file);
    $articles = json_decode($articles_json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $articles = []; // Reset if JSON is malformed
    }
}

// Generate new ID
$new_id = 1;
if (!empty($articles)) {
    $articles = array_values($articles); // Re-index array
    $last_article = end($articles);
    $new_id = isset($last_article['id']) ? $last_article['id'] + 1 : 1;
}

// Create new article object
$new_article = [
    'id' => $new_id,
    'title' => htmlspecialchars($title),
    'content' => $content, // Content from TinyMCE is HTML
    'image' => $image_filename, // Add image filename
    'timestamp' => date('c') // ISO 8601 format
];

// Add new article to the beginning of the array (newest first)
array_unshift($articles, $new_article);

// Save updated articles back to file
if (file_put_contents($articles_file, json_encode($articles, JSON_PRETTY_PRINT))) {
    $response['success'] = true;
    $response['message'] = 'Artikel berhasil disimpan.';
} else {
    $response['message'] = 'Gagal menyimpan artikel ke file.';
}

echo json_encode($response);
?>