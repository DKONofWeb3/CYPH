<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
include("db.php");

// Approve or Reject
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
  $id = $_POST["id"];
  $status = $_POST["action"] === "approve" ? "approved" : "rejected";

  $stmt = $conn->prepare("UPDATE submissions SET status = :status WHERE id = :id");
  $stmt->execute([':status' => $status, ':id' => $id]);
}

$stmt = $conn->query("SELECT * FROM submissions ORDER BY created_at DESC");
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Task Submissions</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen">

  <div class="p-6 bg-gray-800 flex justify-between items-center">
    <h1 class="text-2xl font-bold">📂 Task Submissions</h1>
    <a href="dashboard.php" class="text-blue-400 hover:underline">← Back to Dashboard</a>
  </div>

  <div class="p-6 overflow-x-auto">
    <?php if (empty($submissions)): ?>
      <p class="text-gray-400 text-center mt-20">No submissions yet.</p>
    <?php else: ?>
      <table class="w-full border border-gray-700 text-left mt-4">
        <thead>
          <tr class="bg-gray-800 text-gray-300">
            <th class="py-2 px-4 border-b border-gray-700">ID</th>
            <th class="py-2 px-4 border-b border-gray-700">Wallet</th>
            <th class="py-2 px-4 border-b border-gray-700">Description</th>
            <th class="py-2 px-4 border-b border-gray-700">Proof File</th>
            <th class="py-2 px-4 border-b border-gray-700">Task ID</th>
            <th class="py-2 px-4 border-b border-gray-700">Status</th>
            <th class="py-2 px-4 border-b border-gray-700">Date</th>
            <th class="py-2 px-4 border-b border-gray-700">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($submissions as $sub): ?>
            <tr class="hover:bg-gray-800">
              <td class="py-2 px-4 border-b border-gray-700"><?= $sub['id']; ?></td>
              <td class="py-2 px-4 border-b border-gray-700"><?= htmlspecialchars($sub['wallet']); ?></td>
              <td class="py-2 px-4 border-b border-gray-700"><?= htmlspecialchars($sub['description']); ?></td>
              <td class="py-2 px-4 border-b border-gray-700">
                <?php if (!empty($sub['file_path'])): ?>
                  <a href="<?= htmlspecialchars($sub['file_path']); ?>" class="text-blue-400 underline" target="_blank">View Proof</a>
                <?php else: ?>
                  <span class="text-gray-500 italic">No file</span>
                <?php endif; ?>
              </td>
              <td class="py-2 px-4 border-b border-gray-700"><?= $sub['task_id']; ?></td>
              <td class="py-2 px-4 border-b border-gray-700">
                <span class="<?=
                  $sub['status'] === 'approved' ? 'text-green-400' :
                  ($sub['status'] === 'rejected' ? 'text-red-400' : 'text-yellow-400');
                ?>">
                  <?= ucfirst($sub['status']); ?>
                </span>
              </td>
              <td class="py-2 px-4 border-b border-gray-700"><?= $sub['created_at']; ?></td>
              <td class="py-2 px-4 border-b border-gray-700">
                <?php if ($sub['status'] === 'pending'): ?>
                  <form method="POST" class="inline">
                    <input type="hidden" name="id" value="<?= $sub['id']; ?>">
                    <button name="action" value="approve" class="bg-green-600 px-3 py-1 text-sm rounded hover:bg-green-700">Approve</button>
                  </form>
                  <form method="POST" class="inline ml-2">
                    <input type="hidden" name="id" value="<?= $sub['id']; ?>">
                    <button name="action" value="reject" class="bg-red-600 px-3 py-1 text-sm rounded hover:bg-red-700">Reject</button>
                  </form>
                <?php else: ?>
                  <span class="text-sm italic text-gray-400">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</body>
</html>
