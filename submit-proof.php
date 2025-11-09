<?php
session_start();
include("admin/db.php");

$wallet = $_SESSION['wallet'] ?? null;
if (!$wallet) {
  header("Location: index.php");
  exit;
}

$taskId = $_GET['task'] ?? null;
$task = null;
$success = null;
$error = null;

if ($taskId) {
  $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
  $stmt->execute([$taskId]);
  $task = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($task) {
  $proofType = $task['proof_type'];
}

// Handle proof submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $taskId = $_POST['task_id'];
  $text_proof = $_POST['text_proof'] ?? null;
  $file_path = null;

  // Handle screenshot upload if needed
  if (!empty($_FILES['image_proof']['name'])) {
    $proof = $_FILES['image_proof'];
    $proofName = time() . "_" . basename($proof["name"]);
    $targetDir = "uploads/";
    $targetFile = $targetDir . $proofName;

    if (move_uploaded_file($proof["tmp_name"], $targetFile)) {
      $file_path = $proofName;
    } else {
      $error = "⚠️ Error uploading image. Try again.";
    }
  }

  // Validation based on proof type
  $valid = true;
  if ($task['proof_type'] === 'text_only' && empty($text_proof)) {
    $valid = false;
    $error = "⚠️ Text explanation is required.";
  } elseif ($task['proof_type'] === 'screenshot_only' && !$file_path) {
    $valid = false;
    $error = "⚠️ Screenshot is required.";
  } elseif ($task['proof_type'] === 'screenshot_and_text' && (empty($text_proof) || !$file_path)) {
    $valid = false;
    $error = "⚠️ Both text and screenshot are required.";
  } elseif ($task['proof_type'] === 'screenshot_optional' && empty($text_proof)) {
    $valid = false;
    $error = "⚠️ Text explanation is required.";
  }

  if ($valid && !$error) {
    $stmt = $conn->prepare("INSERT INTO submissions (wallet, task_id, file_path, text_proof, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([$wallet, $taskId, $file_path, $text_proof]);
    $success = "✅ Proof submitted successfully!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Proof | CYPH</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Orbitron', sans-serif;
      background: #0f0f0f;
      color: white;
    }
    .glass {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
    }
    .neon-text {
      color: #00f0ff;
      text-shadow: 0 0 5px #00f0ff, 0 0 10px #00f0ff, 0 0 20px #00f0ff;
    }
    .neon-btn {
      background: linear-gradient(90deg, #8a2be2, #00ffff);
      box-shadow: 0 0 10px #00ffff, 0 0 20px #8a2be2;
    }
    .spinner {
      border: 4px solid rgba(255,255,255,0.2);
      border-top: 4px solid #00ffff;
      border-radius: 50%;
      width: 24px;
      height: 24px;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

<div class="max-w-xl w-full glass p-6 rounded-2xl shadow-xl border border-purple-700">
  <h1 class="text-3xl neon-text mb-4">Submit Proof</h1>

  <?php if ($task): ?>
    <div class="mb-4">
      <p class="text-xl font-bold">Task: <?= htmlspecialchars($task['title']) ?></p>
      <p class="text-sm text-gray-300 mb-2"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
      <p class="mb-2"><span class="font-semibold">Reward:</span> <?= htmlspecialchars($task['reward'] ?: '1') ?> CYPH</p>
    </div>

    <?php if ($success): ?>
      <div class="bg-green-800 text-green-200 p-3 rounded mb-4"><?= $success ?></div>
    <?php elseif ($error): ?>
      <div class="bg-red-800 text-red-200 p-3 rounded mb-4"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-4" id="proofForm">
      <input type="hidden" name="task_id" value="<?= htmlspecialchars($task['id']) ?>">

      <?php if (in_array($task['proof_type'], ['text_only', 'screenshot_and_text', 'screenshot_optional'])): ?>
        <div>
          <label class="block mb-1">Text Proof</label>
          <textarea name="text_proof" rows="3" class="w-full bg-gray-800 text-white rounded px-4 py-2 border border-gray-600" placeholder="Enter explanation or notes..."></textarea>
        </div>
      <?php endif; ?>

      <?php if ($task['proof_type'] !== 'text_only'): ?>
        <div>
          <label class="block mb-1">Screenshot Upload</label>
          <input type="file" name="image_proof" class="w-full bg-gray-800 text-white rounded px-4 py-2 border border-gray-600"
            <?= ($task['proof_type'] === 'screenshot_only' || $task['proof_type'] === 'screenshot_and_text') ? 'required' : '' ?>>
        </div>
      <?php endif; ?>

      <button id="submitBtn" type="submit" class="neon-btn w-full py-3 rounded-xl font-semibold text-black">📤 Submit Proof</button>
    </form>

    <!-- Loader Section -->
    <div id="loading" class="hidden mt-6 text-center">
      <div class="spinner"></div>
      <p class="mt-2 text-cyan-400">Submitting your proof...</p>
    </div>

  <?php else: ?>
    <p class="text-red-500">Invalid Task</p>
  <?php endif; ?>
</div>

<script>
  const form = document.getElementById("proofForm");
  const loading = document.getElementById("loading");
  const submitBtn = document.getElementById("submitBtn");

  form.addEventListener("submit", () => {
    submitBtn.disabled = true;
    submitBtn.innerText = "Submitting...";
    loading.classList.remove("hidden");
  });
</script>

</body>
</html>
