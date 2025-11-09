<?php
$wallet = $_POST['wallet'] ?? '';
$task_id = $_POST['task_id'] ?? '';
$caption = $_POST['caption'] ?? '';
$target = $_POST['target'] ?? '';
$image = $_FILES['proof'] ?? null;

if (!$wallet || !$task_id || !$image) {
    die("Missing data.");
}

$uploadDir = 'uploads/';
$filename = uniqid() . '_' . basename($image['name']);
$uploadPath = $uploadDir . $filename;

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (move_uploaded_file($image['tmp_name'], $uploadPath)) {
    // Save to database
    $db = new mysqli('localhost', 'konofweb3_cyphcoin_db_user', '_0_0$r5Io=F;^0_9', 'cyphcoin_custom_db');
    if ($db->connect_error) {
        die("DB error: " . $db->connect_error);
    }

    $stmt = $db->prepare("INSERT INTO submissions (wallet, task_id, caption, target, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $wallet, $task_id, $caption, $target, $uploadPath);
    $stmt->execute();
    $stmt->close();
    $db->close();

    echo "Proof submitted successfully!";
} else {
    echo "Upload failed.";
}
?>
