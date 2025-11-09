<?php
session_start();
include("admin/db.php");
include("functions.php");

$wallet = $_SESSION['wallet'] ?? null;

if ($wallet) {
  $stmt = $conn->prepare("SELECT display_name, age, gender FROM users WHERE wallet = ? LIMIT 1");
  $stmt->execute([$wallet]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  $incompleteProfile = !$user || empty($user['display_name']) || empty($user['age']) || empty($user['gender']);

  if ($incompleteProfile) {
    header("Location: profile-setup.php");
    exit();
  }
} else {
  header("Location: index.php");
  exit();
}


$submissions = [];

if ($wallet) {
  $stmt = $conn->prepare("
    SELECT t.title AS task_title, s.status, s.created_at 
    FROM submissions s
    JOIN tasks t ON s.task_id = t.id
    WHERE s.wallet = ?
    ORDER BY s.created_at DESC
  ");
  $stmt->execute([$wallet]);
  $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CyphCoin | Corvette Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      background-color: #060818;
      font-family: 'Orbitron', sans-serif;
      color: #ffffff;
    }
    .dash-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1rem;
    }
    @media(min-width: 768px) {
      .dash-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    .glow {
      box-shadow: 0 0 12px #00f7ff88, 0 0 40px #00f7ff33;
    }
  </style>
</head>
<body class="min-h-screen px-4 py-10">

  <!-- Top HUD Bar -->
  <div class="flex justify-between items-center mb-8 px-4">
    <h1 class="text-3xl md:text-4xl font-bold text-cyan-400">CYPH DASH</h1>
    <p class="text-yellow-300">Wallet: <span id="walletAddress">Not connected</span></p>
  </div>

  <!-- Quick Access Buttons -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-10 px-4">
    <a href="task.php" class="text-center bg-[#121935] hover:bg-[#1d2a6a] transition rounded-lg p-6 glow">
      <p class="text-sm text-gray-400 mb-2">Enter</p>
      <h2 class="text-xl font-bold text-pink-400">🚀 Missions</h2>
    </a>
    <a href="submit-proof.php" class="text-center bg-[#121935] hover:bg-[#1d2a6a] transition rounded-lg p-6 glow">
      <p class="text-sm text-gray-400 mb-2">Confirm</p>
      <h2 class="text-xl font-bold text-green-400">📤 Upload Proof</h2>
    </a>
    <a href="profile-setup.php" class="text-center bg-[#121935] hover:bg-[#1d2a6a] transition rounded-lg p-6 glow">
      <p class="text-sm text-gray-400 mb-2">Tune</p>
      <h2 class="text-xl font-bold text-blue-300">🧬 Profile Setup</h2>
    </a>
  </div>

  <!-- MISSION LOG -->
  <div class="max-w-5xl mx-auto px-4">
    <h2 class="text-2xl font-semibold text-pink-400 mb-4">📝 MISSION LOG</h2>

    <?php if (empty($submissions)): ?>
      <p class="text-gray-400">No tasks submitted yet.</p>
    <?php else: ?>
      <table class="w-full border border-gray-700 bg-[#0e132d] text-sm md:text-base">
        <thead class="bg-[#1c1f3f] text-white">
          <tr>
            <th class="p-3 text-left border-b border-gray-600">Mission</th>
            <th class="p-3 text-left border-b border-gray-600">Status</th>
            <th class="p-3 text-left border-b border-gray-600">Timestamp</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($submissions as $sub): ?>
            <tr class="hover:bg-[#181d3b]">
              <td class="p-3 border-b border-gray-700"><?= htmlspecialchars($sub['task_title']) ?></td>
              <td class="p-3 text-yellow-400 border-b border-gray-700"><?= ucfirst($sub['status']) ?></td>
              <td class="p-3 border-b border-gray-700"><?= date('M j, Y g:i A', strtotime($sub['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <!-- Phantom Connect Script -->
  <script>
    const walletDisplay = document.getElementById("walletAddress");
    const walletSession = localStorage.getItem("cyph_wallet");
    if (walletSession) {
      walletDisplay.textContent = walletSession;
    }
  </script>

</body>
</html>
