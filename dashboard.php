<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("admin/db.php");
include("functions.php");

$wallet = $_SESSION['wallet'] ?? null;
if (!$wallet) {
  header("Location: index.php");
  exit();
}

// Get user info
$stmt = $conn->prepare("SELECT display_name, interests FROM users WHERE wallet = ? LIMIT 1");
$stmt->execute([$wallet]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || empty($user['display_name']) || empty($user['interests'])) {
  header("Location: profile-setup.php");
  exit();
}

$displayName = $user['display_name'];
$interests = array_map('trim', explode(',', $user['interests']));

// Get CYPH balance from balances table
$balanceStmt = $conn->prepare("SELECT balance FROM balances WHERE wallet = ? LIMIT 1");
$balanceStmt->execute([$wallet]);
$balance = $balanceStmt->fetchColumn() ?? 0;

// Fetch submitted task IDs
$submittedStmt = $conn->prepare("SELECT task_id FROM submissions WHERE wallet = ? AND status != 'rejected'");
$submittedStmt->execute([$wallet]);
$submittedIds = array_column($submittedStmt->fetchAll(PDO::FETCH_ASSOC), 'task_id');

// Fetch tasks
$onboardingTasks = $conn->query("SELECT * FROM tasks WHERE onboarding = 1 AND status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
$systemTasks = $conn->query("SELECT * FROM tasks WHERE type IN ('system', 'volatile') AND status = 'active'")->fetchAll(PDO::FETCH_ASSOC);

$dailyTasks = [];
if (count($interests)) {
  $placeholders = rtrim(str_repeat('?,', count($interests)), ',');
  $dailyStmt = $conn->prepare("SELECT * FROM tasks WHERE category IN ($placeholders) AND type = 'daily' AND status = 'active'");
  $dailyStmt->execute($interests);
  $dailyTasks = $dailyStmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CyphCoin | Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700&display=swap" rel="stylesheet"/>
  <style>
    body {
      background-color: #060818;
      font-family: 'Orbitron', sans-serif;
      color: #ffffff;
    }
    .section-box {
      background: rgba(34, 34, 58, 0.75);
      border: 1px solid rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      border-radius: 1rem;
    }
    .glow {
      box-shadow: 0 0 12px #00f7ff88, 0 0 40px #00f7ff33;
    }
  </style>
</head>
<body class="min-h-screen px-6 py-10">
  <div class="max-w-6xl mx-auto space-y-12">

    <header class="text-center mb-10">
      <h1 class="text-4xl md:text-5xl font-bold text-cyan-400 glow">🚀 Welcome back, <?= htmlspecialchars($displayName) ?>!</h1>
      <p class="text-gray-400 mt-2">Your on-chain missions await</p>
      <p class="text-green-400 text-xl mt-2">💰 Your Balance: <span class="font-bold"><?= $balance ?> CYPH</span></p>
    </header>

    <!-- Onboarding -->
    <section class="section-box p-6">
      <h2 class="text-2xl font-bold text-pink-400 mb-4">🎯 Onboarding Tasks</h2>
      <ul class="space-y-3">
        <?php foreach ($onboardingTasks as $task): ?>
          <?php if (!in_array($task['id'], $submittedIds)): ?>
            <li class="flex justify-between items-center">
              <span><?= htmlspecialchars($task['title']) ?></span>
              <a href="submit-proof.php?task=<?= $task['id'] ?>" class="bg-yellow-400 text-black px-3 py-1 rounded-full text-sm">Do Task</a>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </section>

    <!-- Daily Tasks -->
    <section class="section-box p-6">
      <h2 class="text-2xl font-bold text-green-300 mb-4">📅 Your Dailies</h2>
      <?php if (count($dailyTasks)): ?>
        <ul class="space-y-3">
          <?php foreach ($dailyTasks as $task): ?>
            <?php if (!in_array($task['id'], $submittedIds)): ?>
              <li class="flex justify-between items-center">
                <span><?= htmlspecialchars($task['title']) ?> (<?= $task['category'] ?>)</span>
                <a href="submit-proof.php?task=<?= $task['id'] ?>" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded-full">Submit Proof</a>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-gray-400">No dailies for your interests. Try rerolling below.</p>
      <?php endif; ?>
    </section>

    <!-- System Tasks -->
    <section class="section-box p-6">
      <h2 class="text-2xl font-bold text-orange-300 mb-4">🧠 System Tasks</h2>
      <ul class="space-y-3">
        <?php foreach ($systemTasks as $task): ?>
          <?php if (!in_array($task['id'], $submittedIds)): ?>
            <li class="flex justify-between items-center">
              <span><?= htmlspecialchars($task['title']) ?></span>
              <a href="submit-proof.php?task=<?= $task['id'] ?>" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded-full">Submit Proof</a>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </section>

    <!-- Reroll Button -->
    <form method="POST" action="reroll-dailies.php" onsubmit="return confirm('This will cost 1 CYPH. Proceed?')">
      <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded mt-4">
        ♻️ Reroll Dailies
      </button>
    </form>

  </div>
</body>
</html>
