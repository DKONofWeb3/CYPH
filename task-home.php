<?php
session_start();
include("admin/db.php");

$wallet = $_SESSION['wallet'] ?? null;
if (!$wallet) {
  header("Location: index.php");
  exit();
}

// Fetch user profile
$stmt = $conn->prepare("SELECT interests FROM users WHERE wallet = ? LIMIT 1");
$stmt->execute([$wallet]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
  header("Location: profile-setup.php");
  exit();
}

$interests = array_map('trim', explode(',', $user['interests']));

// Fetch onboarding tasks
$onboardingTasks = $conn->query("SELECT * FROM tasks WHERE onboarding = 1")->fetchAll(PDO::FETCH_ASSOC);

// Fetch system tasks
$systemTasks = $conn->query("SELECT * FROM tasks WHERE type IN ('system', 'volatile')")->fetchAll(PDO::FETCH_ASSOC);

// Fetch dailies by matching task categories with user interests
if (count($interests)) {
  $placeholders = rtrim(str_repeat('?,', count($interests)), ',');
  $dailyStmt = $conn->prepare("SELECT * FROM tasks WHERE category IN ($placeholders) AND type = 'daily'");
  $dailyStmt->execute($interests);
  $dailyTasks = $dailyStmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  $dailyTasks = [];
}

// Fetch submitted tasks
$submitted = $conn->prepare("SELECT task_id FROM submissions WHERE wallet = ?");
$submitted->execute([$wallet]);
$submittedTaskIds = array_column($submitted->fetchAll(PDO::FETCH_ASSOC), 'task_id');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CyphCoin Homepage</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Orbitron', sans-serif;
      background-color: #0a011a;
      color: white;
    }
    .section-box {
      background: rgba(34, 34, 58, 0.75);
      border: 1px solid rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      border-radius: 1rem;
    }
    .glow {
      box-shadow: 0 0 12px #00fff7, 0 0 24px #00fff7;
    }
  </style>
</head>
<body class="min-h-screen px-6 py-10">
  <div class="max-w-6xl mx-auto space-y-12">

    <header class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold text-cyan-400 glow">🚀 Welcome to CyphCoin</h1>
      <p class="text-gray-400 mt-2">Your daily dose of on-chain rewards</p>
    </header>

    <!-- Onboarding Tasks -->
    <section class="section-box p-6">
      <h2 class="text-2xl font-bold text-pink-400 mb-4">🎯 Onboarding Tasks</h2>
      <ul class="space-y-3">
        <?php foreach ($onboardingTasks as $task): ?>
          <li class="flex justify-between items-center">
            <span><?= htmlspecialchars($task['title']) ?></span>
            <?php if (in_array($task['id'], $submittedTaskIds)): ?>
              <span class="text-green-400">Completed</span>
            <?php else: ?>
              <a href="submit-proof.php?task=<?= $task['id'] ?>" class="bg-yellow-400 text-black px-3 py-1 rounded-full text-sm">Do Task</a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <!-- Personalized Dailies -->
    <section class="section-box p-6">
      <h2 class="text-2xl font-bold text-green-300 mb-4">📅 Your Dailies</h2>
      <?php if (count($dailyTasks) > 0): ?>
        <ul class="space-y-3">
          <?php foreach ($dailyTasks as $task): ?>
            <li class="flex justify-between items-center">
              <span><?= htmlspecialchars($task['title']) ?> (<?= $task['category'] ?>)</span>
              <?php if (in_array($task['id'], $submittedTaskIds)): ?>
                <span class="text-green-400">Completed</span>
              <?php else: ?>
                <a href="submit-proof.php?task=<?= $task['id'] ?>" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded-full">Submit Proof</a>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-gray-400">No dailies available for your interests. Try rerolling your dailies below.</p>
      <?php endif; ?>
    </section>

    <!-- System Tasks -->
    <section class="section-box p-6">
      <h2 class="text-2xl font-bold text-orange-300 mb-4">🧠 System Tasks</h2>
      <ul class="space-y-3">
        <?php foreach ($systemTasks as $task): ?>
          <li class="flex justify-between items-center">
            <span><?= htmlspecialchars($task['title']) ?></span>
            <?php if (in_array($task['id'], $submittedTaskIds)): ?>
              <span class="text-green-400">Completed</span>
            <?php else: ?>
              <a href="submit-proof.php?task=<?= $task['id'] ?>" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded-full">Submit Proof</a>
            <?php endif; ?>
          </li>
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
