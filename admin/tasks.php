<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
include("db.php");

// Handle Delete
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
  $id = $_POST["delete_id"];
  $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
  $stmt->execute([$id]);
}

// Handle Edit
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit_id"])) {
  $id = $_POST["edit_id"];
  $title = $_POST["title"];
  $description = $_POST["description"];
  $reward = $_POST["reward"];
  $platform = $_POST["platform"];
  $task_type = $_POST["task_type"];
  $category = $_POST["category"];
  $onboarding = isset($_POST["onboarding"]) ? 1 : 0;
  $status = $_POST["status"];

  $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, reward=?, platform=?, task_type=?, category=?, onboarding=?, status=? WHERE id=?");
  $stmt->execute([$title, $description, $reward, $platform, $task_type, $category, $onboarding, $status, $id]);
}

// Fetch all tasks
$stmt = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Tasks</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen p-8">

  <h1 class="text-3xl font-bold mb-6">🛠 Manage Tasks</h1>

  <table class="w-full border border-gray-700 text-sm">
    <thead class="bg-gray-800 text-gray-300">
      <tr>
        <th class="py-2 px-3">ID</th>
        <th class="py-2 px-3">Title</th>
        <th class="py-2 px-3">Description</th>
        <th class="py-2 px-3">Reward</th>
        <th class="py-2 px-3">Platform</th>
        <th class="py-2 px-3">Type</th>
        <th class="py-2 px-3">Category</th>
        <th class="py-2 px-3">Onboarding?</th>
        <th class="py-2 px-3">Status</th>
        <th class="py-2 px-3">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tasks as $task): ?>
        <tr class="border-t border-gray-700">
          <form method="POST">
            <td class="p-2"><?= $task['id']; ?></td>
            <td class="p-2"><input type="text" name="title" value="<?= htmlspecialchars($task['title']); ?>" class="w-full bg-gray-900 border border-gray-700 rounded p-1 text-white"></td>
            <td class="p-2"><textarea name="description" class="w-full bg-gray-900 border border-gray-700 rounded p-1 text-white"><?= htmlspecialchars($task['description']); ?></textarea></td>
            <td class="p-2"><input type="number" step="0.001" name="reward" value="<?= $task['reward']; ?>" class="w-full bg-gray-900 border border-gray-700 rounded p-1 text-white"></td>
            <td class="p-2">
              <select name="platform" class="bg-gray-900 border border-gray-700 text-white p-1 rounded">
                <option value="Twitter" <?= $task['platform'] === 'Twitter' ? 'selected' : '' ?>>Twitter</option>
                <option value="Telegram" <?= $task['platform'] === 'Telegram' ? 'selected' : '' ?>>Telegram</option>
                <option value="Discord" <?= $task['platform'] === 'Discord' ? 'selected' : '' ?>>Discord</option>
                <option value="Website" <?= $task['platform'] === 'Website' ? 'selected' : '' ?>>Website</option>
                <option value="App" <?= $task['platform'] === 'App' ? 'selected' : '' ?>>App</option>
                <option value="N/A" <?= $task['platform'] === 'N/A' ? 'selected' : '' ?>>N/A</option>

              </select>
            </td>
            <td class="p-2">
              <select name="task_type" class="bg-gray-900 border border-gray-700 text-white p-1 rounded">
                <option value="permanent" <?= $task['task_type'] === 'permanent' ? 'selected' : '' ?>>Permanent</option>
                <option value="volatile" <?= $task['task_type'] === 'volatile' ? 'selected' : '' ?>>Volatile</option>
                <option value="daily" <?= $task['task_type'] === 'daily' ? 'selected' : '' ?>>Daily</option>
                <option value="system" <?= $task['task_type'] === 'system' ? 'selected' : '' ?>>System</option>
              </select>
            </td>
            <td class="p-2">
              <input type="text" name="category" value="<?= htmlspecialchars($task['category'] ?? '') ?>" class="w-full bg-gray-900 border border-gray-700 rounded p-1 text-white">
            </td>
            <td class="p-2 text-center">
              <input type="checkbox" name="onboarding" value="1" <?= $task['onboarding'] ? 'checked' : '' ?>>
            </td>
            <td class="p-2">
              <select name="status" class="bg-gray-900 border border-gray-700 text-white p-1 rounded">
                <option value="active" <?= $task['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $task['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
              </select>
            </td>
            <td class="p-2 flex gap-2">
              <input type="hidden" name="edit_id" value="<?= $task['id']; ?>">
              <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded">Save</button>
          </form>
          <form method="POST" onsubmit="return confirm('Are you sure you want to delete this task?')">
            <input type="hidden" name="delete_id" value="<?= $task['id']; ?>">
            <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded">Delete</button>
          </form>
            </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</body>
</html>
