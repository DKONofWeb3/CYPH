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

  // Fetch file path before status change 
  $stmt = $conn->prepare("SELECT file_path FROM submissions WHERE id = ?");
  $stmt->execute([$id]);
  $submission = $stmt->fetch(PDO::FETCH_ASSOC);

  // Update status
  $update = $conn->prepare("UPDATE submissions SET status = ? WHERE id = ?");
  $update->execute([$status, $id]);

  // If approved, optionally delete file
  if ($status === 'approved' && !empty($submission['file_path']) && file_exists("../" . $submission['file_path'])) {
    unlink("../" . $submission['file_path']);
  }
}

// Fetch submissions with task title
$stmt = $conn->query("
  SELECT s.*, t.title AS task_title, t.description AS task_description, t.reward, t.platform, t.task_type 
  FROM submissions s 
  LEFT JOIN tasks t ON s.task_id = t.id 
  ORDER BY s.created_at DESC
");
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
                  <a href="../uploads/<?= htmlspecialchars($sub['file_path']); ?>" class="text-blue-400 underline" target="_blank">View Proof</a>
                <?php else: ?>
                  <span class="text-gray-500 italic">No file</span>
                <?php endif; ?>
              </td>
              <td class="py-2 px-4 border-b border-gray-700"><?= htmlspecialchars($sub['task_title'] ?? 'Unknown Task'); ?> </td>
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
                  <!-- Add a "View Task" button -->
                  <form method="GET" class="inline ml-2">
                    <input type="hidden" name="task_id" value="<?= $sub['task_id']; ?>">
                    <button name="view_task" class="bg-blue-600 px-3 py-1 text-sm rounded hover:bg-blue-700">View Task</button>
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

  <!-- Modal for task details -->
  <?php if (isset($_GET['view_task'])): ?>
    <?php
    $task_id = $_GET['task_id'];
    $task_stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
    $task_stmt->execute([$task_id]);
    $task = $task_stmt->fetch(PDO::FETCH_ASSOC);
    ?>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-gray-900 p-8 rounded-xl max-w-lg text-white">
        <h2 class="text-2xl font-bold mb-4">Task Details</h2>
        <p><strong>Title:</strong> <?= htmlspecialchars($task['title']); ?></p>
        <p><strong>Description:</strong> <?= htmlspecialchars($task['description']); ?></p>
        <p><strong>Reward:</strong> <?= htmlspecialchars($task['reward']); ?> CYPH</p>
        <p><strong>Platform:</strong> <?= ucfirst($task['platform']); ?></p>
        <p><strong>Type:</strong> <?= ucfirst($task['task_type']); ?></p>
        <button onclick="window.location.href='submissions.php'" class="mt-4 bg-blue-600 px-4 py-2 rounded-full">Close</button>
      </div>
    </div>
  <?php endif; ?>

</body>
</html>
