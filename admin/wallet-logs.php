<?php
session_start();
include 'db.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$wallet = $_GET['wallet'] ?? '';
$action = $_GET['action'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

$where = [];
$params = [];

if (!empty($wallet)) {
    $where[] = "wallet LIKE ?";
    $params[] = "%$wallet%";
}
if (!empty($action)) {
    $where[] = "action = ?";
    $params[] = $action;
}
if (!empty($from)) {
    $where[] = "created_at >= ?";
    $params[] = $from . ' 00:00:00';
}
if (!empty($to)) {
    $where[] = "created_at <= ?";
    $params[] = $to . ' 23:59:59';
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

$stmt = $conn->prepare("SELECT * FROM wallet_logs $whereSQL ORDER BY created_at DESC LIMIT 100");
$stmt->execute($params);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Wallet Logs</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f0f2f] text-white p-10 font-sans">

  <h1 class="text-3xl font-bold text-center mb-8 text-cyan-400">📜 Wallet Logs</h1>

  <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 max-w-5xl mx-auto">
    <input type="text" name="wallet" placeholder="Wallet Address" value="<?= htmlspecialchars($wallet) ?>" class="px-4 py-2 bg-gray-800 border border-gray-600 rounded">
    <select name="action" class="px-4 py-2 bg-gray-800 border border-gray-600 rounded">
      <option value="">All Actions</option>
      <option value="credit" <?= $action === 'credit' ? 'selected' : '' ?>>Credit</option>
      <option value="debit" <?= $action === 'debit' ? 'selected' : '' ?>>Debit</option>
    </select>
    <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="px-4 py-2 bg-gray-800 border border-gray-600 rounded">
    <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="px-4 py-2 bg-gray-800 border border-gray-600 rounded">
    <button type="submit" class="col-span-1 md:col-span-4 bg-green-600 hover:bg-green-700 py-2 rounded text-white font-semibold">🔍 Filter</button>
  </form>

  <div class="overflow-x-auto max-w-6xl mx-auto bg-[#1e1e40] p-6 rounded-lg shadow">
    <table class="min-w-full text-sm table-auto">
      <thead>
        <tr class="text-left border-b border-gray-700">
          <th class="pb-2">Wallet</th>
          <th class="pb-2">Action</th>
          <th class="pb-2">Amount</th>
          <th class="pb-2">Note</th>
          <th class="pb-2">Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr class="border-b border-gray-800">
            <td class="py-2"><?= htmlspecialchars($log['wallet']) ?></td>
            <td class="py-2"><?= ucfirst($log['action']) ?></td>
            <td class="py-2"><?= $log['amount'] ?> CYPH</td>
            <td class="py-2"><?= htmlspecialchars($log['note'] ?? '-') ?></td>
            <td class="py-2"><?= date('Y-m-d H:i', strtotime($log['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($logs)): ?>
          <tr><td colspan="5" class="py-4 text-center text-gray-400">No logs found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
