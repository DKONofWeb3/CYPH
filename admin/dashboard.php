<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Orbitron', sans-serif; background: #0f0f2f; }
    .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
    .neon-btn { box-shadow: 0 0 10px #0ff, 0 0 20px #0ff; transition: all 0.3s ease; }
    .neon-btn:hover { box-shadow: 0 0 20px #0ff, 0 0 40px #0ff; }
  </style>
</head>
<body class="text-white">
  <div class="p-6 flex justify-between items-center bg-gradient-to-r from-purple-900 via-indigo-800 to-purple-900 shadow-lg">
    <h1 class="text-3xl font-bold">👨‍💻 Admin Dashboard</h1>
    <a href="logout.php" class="text-red-400 hover:text-red-300">Logout</a>
  </div>
  <div class="p-8 flex flex-col items-center gap-6">
    <div class="glass p-6 rounded w-full max-w-md text-center"><a href="post-task.php" class="block neon-btn bg-cyan-500 text-black px-6 py-3 rounded text-lg font-semibold">➕ Post New Task</a></div>
    <div class="glass p-6 rounded w-full max-w-md text-center"><a href="submissions.php" class="block neon-btn bg-yellow-400 text-black px-6 py-3 rounded text-lg font-semibold">📂 View Submissions</a></div>
    <div class="glass p-6 rounded w-full max-w-md text-center"><a href="tasks.php" class="block neon-btn bg-blue-400 text-black px-6 py-3 rounded text-lg font-semibold">🛠️ Manage Tasks</a></div>
    <div class="glass p-6 rounded w-full max-w-md text-center"><a href="wallet-control.php" class="block neon-btn bg-pink-400 text-black px-6 py-3 rounded text-lg font-semibold">💰 CYPH Control</a></div>
    <div class="glass p-6 rounded w-full max-w-md text-center"><a href="analytics.php" class="block neon-btn bg-green-400 text-black px-6 py-3 rounded text-lg font-semibold">📊 Analytics</a></div>
  <div class="glass p-6 rounded w-full max-w-md text-center">
  <a href="wallet-logs.php" class="block neon-btn bg-purple-500 text-black px-6 py-3 rounded text-lg font-semibold">📜 Wallet Logs</a>
</div>

  </div>
</body>
</html>
