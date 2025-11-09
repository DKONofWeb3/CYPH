<?php
session_start();
include 'admin/db.php';
include 'functions.php';

$wallet = $_SESSION['wallet'] ?? null;

if (!$wallet || userNeedsProfile($wallet)) {
    header("Location: profile-setup.php");
    exit();
}

// Get user interests
$userStmt = $conn->prepare("SELECT interests FROM users WHERE wallet = ?");
$userStmt->execute([$wallet]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);
$userInterests = explode(',', $user['interests'] ?? '');

// Get submissions so we can hide completed ones
$completedStmt = $conn->prepare("SELECT task_id FROM submissions WHERE wallet = ?");
$completedStmt->execute([$wallet]);
$completed = $completedStmt->fetchAll(PDO::FETCH_COLUMN);

function fetchTasksByCategory($conn, $category, $userInterests, $completed) {
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE category = ? AND status = 'active'");
    $stmt->execute([$category]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $filtered = [];
    foreach ($tasks as $task) {
        if (!in_array($task['id'], $completed)) {
            // Daily tasks get filtered by interests
            if ($category === 'daily') {
                foreach ($userInterests as $interest) {
                    if (stripos($task['title'], trim($interest)) !== false || stripos($task['description'], trim($interest)) !== false) {
                        $filtered[] = $task;
                        break;
                    }
                }
            } else {
                $filtered[] = $task;
            }
        }
    }
    return $filtered;
}

$onboardingTasks = fetchTasksByCategory($conn, 'onboarding', $userInterests, $completed);
$systemTasks     = fetchTasksByCategory($conn, 'system', $userInterests, $completed);
$dailyTasks      = fetchTasksByCategory($conn, 'daily', $userInterests, $completed);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Start Tasks</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-6">

<h2 class="text-3xl mb-4">🚀 Onboarding Tasks</h2>
<?php if (count($onboardingTasks) === 0): ?>
  <p>No onboarding tasks left 🎉</p>
<?php else: ?>
  <div class="grid md:grid-cols-2 gap-4">
    <?php foreach ($onboardingTasks as $task): ?>
      <?php include 'task-card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<h2 class="text-3xl mt-10 mb-4">⚙️ System Tasks</h2>
<?php if (count($systemTasks) === 0): ?>
  <p>No system tasks available.</p>
<?php else: ?>
  <div class="grid md:grid-cols-2 gap-4">
    <?php foreach ($systemTasks as $task): ?>
      <?php include 'task-card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<h2 class="text-3xl mt-10 mb-4">📅 Daily Tasks</h2>
<?php if (count($dailyTasks) === 0): ?>
  <p>No personalized daily tasks available right now.</p>
<?php else: ?>
  <div class="grid md:grid-cols-2 gap-4">
    <?php foreach ($dailyTasks as $task): ?>
      <?php include 'task-card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

</body>
</html>
