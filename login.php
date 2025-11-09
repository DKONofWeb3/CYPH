<?php
session_start(); // Needed for session-based login
include("db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  try {
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = :username AND password = :password");
    $stmt->execute([
      ':username' => $username,
      ':password' => $password
    ]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
      $_SESSION["admin"] = true;
      header("Location: dashboard.php");
      exit;
    } else {
      $error = "Invalid credentials";
    }
  } catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-color: #1a1a2e;
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="flex items-center justify-center h-screen text-white">

  <form method="POST" class="bg-[#22223a] p-8 rounded shadow w-full max-w-sm">
    <h2 class="text-2xl font-bold mb-6">🔐 Admin Login</h2>

    <?php if (!empty($error)): ?>
      <p class="text-red-400 mb-4"><?php echo $error; ?></p>
    <?php endif; ?>

    <label class="block mb-2">Username</label>
    <input name="username" class="w-full mb-4 px-3 py-2 rounded bg-gray-800 text-white" required>

    <label class="block mb-2">Password</label>
    <input name="password" type="password" class="w-full mb-6 px-3 py-2 rounded bg-gray-800 text-white" required>

    <button class="bg-blue-600 hover:bg-blue-700 w-full py-2 rounded">Login</button>
  </form>

</body>
</html>
