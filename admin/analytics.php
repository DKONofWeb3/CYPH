<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



$taskCount = $conn->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$submissionCount = $conn->query("SELECT COUNT(*) FROM submissions")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Analytics</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f0f2f] text-white p-10">
  <h1 class="text-3xl mb-6 font-bold text-center text-cyan-400">📊 Platform Analytics</h1>
  <div class="max-w-2xl mx-auto">
    <canvas id="statsChart"></canvas>
    <p class="mt-6 text-center">The chart above gives a quick overview of how many users have signed up, tasks created, and submissions made on the platform. Use this to monitor platform growth 🚀</p>
  </div>
  <script>
    const ctx = document.getElementById('statsChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Users', 'Tasks', 'Submissions'],
        datasets: [{
          label: 'Count',
          data: [<?= $userCount ?>, <?= $taskCount ?>, <?= $submissionCount ?>],
          backgroundColor: ['#0ff', '#ff0', '#f0f']
        }]
      }
    });
  </script>
</body>
</html>
