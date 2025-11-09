<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $title = $_POST["title"];
  $description = $_POST["description"];
  $reward = $_POST["reward"];
  $platform = $_POST["platform"];
  $task_type = $_POST["task_type"];
  $type = $_POST["type"];
  $proof_type = $_POST["proof_type"]; // ✅ collect the value here

  $stmt = $conn->prepare("INSERT INTO tasks (title, description, reward, platform, task_type, status, created_at, type, proof_type) VALUES (?, ?, ?, ?, ?, 'active', NOW(), ?, ?)");

  $stmt->execute([$title, $description, $reward, $platform, $task_type, $type, $proof_type]); // ✅ pass it here

  $success = "✅ Task successfully created!";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Post New Task</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0d1117] text-white min-h-screen flex items-center justify-center p-6">
  <div class="bg-[#161b22] p-8 rounded-2xl shadow-lg w-full max-w-xl">
    <h1 class="text-3xl font-semibold mb-6 flex items-center gap-2">📜 Post a New Task</h1>

    <?php if (isset($success)): ?>
      <div class="mb-4 p-3 bg-green-700 text-white rounded"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">
      <div>
        <label class="block mb-1">Task Title</label>
        <input name="title" placeholder="e.g. Follow Cyph on X" class="w-full px-4 py-3 rounded-xl bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
      </div>

      <div>
        <label class="block mb-1">Description</label>
        <textarea name="description" rows="4" placeholder="Task details..." class="w-full px-4 py-3 rounded-xl bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
      </div>

      <div class="flex gap-4">
        <div class="flex-1">
          <label class="block mb-1">Reward Amount</label>
          <input name="reward" type="number" step="0.001" placeholder="e.g. 0.125" class="w-full px-4 py-3 rounded-xl bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="flex-1">
          <label class="block mb-1">Platform</label>
          <select name="platform" class="w-full px-4 py-3 rounded-xl bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option value="X">X (Twitter)</option>
            <option value="Telegram">Telegram</option>
            <option value="Discord">Discord</option>
            <option value="Website">Website</option>
            <option value="App">App</option>
            <option value="N/A">N/A</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block mb-1">Task Type</label>
        <select name="task_type" class="w-full px-4 py-3 rounded-xl bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500" required>
          <option value="permanent">Permanent (one user once)</option>
          <option value="volatile">Volatile (first come only)</option>
        </select>
      </div>

      <div>
        <label class="block mb-1">Task Category</label>
        <select name="type" class="w-full px-4 py-3 rounded-xl bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
          <option value="daily">Daily</option>
          <option value="onboarding">Onboarding</option>
          <option value="system">System</option>
        </select>
      </div>

<label class="block mb-1" for="proof_type">Proof Type:</label>
<select name="proof_type" class="w-full px-4 py-3 rounded-xl bg-gray-800 text-white border border-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
  <option value="screenshot_only">Screenshot Only</option>
  <option value="text_only">Text Only</option>
  <option value="screenshot_and_text">Screenshot AND Text (both required)</option>
  <option value="screenshot_optional">Text Required, Screenshot Optional</option>
    </select>


      <button class="bg-blue-600 hover:bg-blue-700 w-full py-3 rounded-xl font-semibold transition">🚀 Create Task</button>
    </form>
  </div>
</body>
</html>
