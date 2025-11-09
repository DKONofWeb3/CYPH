<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';


$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $wallet = trim($_POST['wallet']);
    $amount = floatval($_POST['amount']);
    $action = $_POST['action'];
    $reason = $_POST['reason'] ?? '';

    if ($wallet && $amount > 0 && in_array($action, ['credit', 'debit'])) {
        // Ensure wallet has entry in balances
        $check = $conn->prepare("SELECT balance FROM balances WHERE wallet = ?");
        $check->execute([$wallet]);

        if ($check->rowCount() == 0) {
            $conn->prepare("INSERT INTO balances (wallet, balance) VALUES (?, 0)")->execute([$wallet]);
        }

        if ($action === 'credit') {
            $conn->prepare("UPDATE balances SET balance = balance + ? WHERE wallet = ?")->execute([$amount, $wallet]);
        } else {
            $conn->prepare("UPDATE balances SET balance = balance - ? WHERE wallet = ?")->execute([$amount, $wallet]);
        }

        $conn->prepare("INSERT INTO balance_logs (wallet, amount, action, reason) VALUES (?, ?, ?, ?)")->execute([$wallet, $amount, $action, $reason]);

        $message = "✅ Wallet updated successfully!";
    } else {
        $message = "⚠️ Invalid input.";
    }
}

$walletBalance = null;
if (!empty($_GET['wallet'])) {
    $wallet = $_GET['wallet'];
    $stmt = $conn->prepare("SELECT balance FROM balances WHERE wallet = ?");
    $stmt->execute([$wallet]);
    $walletBalance = $stmt->fetchColumn() ?? 0;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Wallet Control</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f0f2f] text-white p-8">
  <h1 class="text-3xl font-bold mb-6 text-center text-cyan-400">🪙 Wallet Control Panel</h1>

  <div class="max-w-xl mx-auto space-y-6">
    <?php if ($message): ?>
      <div class="bg-green-700 text-white p-3 rounded"><?= $message ?></div>
    <?php endif; ?>

    <form method="GET" class="space-y-4 bg-[#1a1a3d] p-6 rounded">
      <label class="block">Check Balance</label>
      <input type="text" name="wallet" class="w-full p-2 rounded bg-[#0f0f2f] border border-gray-600" placeholder="Enter wallet address">
      <button type="submit" class="bg-blue-500 px-4 py-2 rounded text-black">Check</button>
    </form>

    <?php if ($walletBalance !== null): ?>
      <div class="bg-purple-700 p-4 rounded text-white text-center">
        <strong>Current Balance for <?= htmlspecialchars($_GET['wallet']) ?>:</strong> <?= $walletBalance ?> CYPH
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4 bg-[#1a1a3d] p-6 rounded">
      <label>Wallet Address</label>
      <input type="text" name="wallet" required class="w-full p-2 rounded bg-[#0f0f2f] border border-gray-600">

      <label>Amount</label>
      <input type="number" name="amount" step="0.001" required class="w-full p-2 rounded bg-[#0f0f2f] border border-gray-600">

      <label>Action</label>
      <select name="action" class="w-full p-2 rounded bg-[#0f0f2f] border border-gray-600">
        <option value="credit">Credit</option>
        <option value="debit">Debit</option>
      </select>

      <label>Reason (optional)</label>
      <textarea name="reason" class="w-full p-2 rounded bg-[#0f0f2f] border border-gray-600"></textarea>

      <button type="submit" class="bg-green-500 px-4 py-2 rounded text-black font-bold">✅ Submit</button>
    </form>
  </div>
</body>
</html>
