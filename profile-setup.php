<?php
session_start();
include("admin/db.php");

// Enable error display during dev
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// STEP 1: Get wallet from session
$wallet = $_SESSION['wallet'] ?? null;

// If wallet not set, try to recover or redirect
if (!$wallet) {
    if (isset($_GET['wallet'])) {
        $_SESSION['wallet'] = $_GET['wallet'];
        $wallet = $_GET['wallet'];
    } elseif (isset($_POST['wallet'])) {
        $_SESSION['wallet'] = $_POST['wallet'];
        $wallet = $_POST['wallet'];
    } else {
        die("⚠️ Wallet not connected.");
    }
}

// STEP 2: If profile is already complete, skip this page
$stmt = $conn->prepare("SELECT display_name, interests FROM users WHERE wallet = ? LIMIT 1");
$stmt->execute([$wallet]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && !empty($user['display_name']) && !empty($user['interests'])) {
    header("Location: dashboard.php");
    exit();
}

// STEP 3: Handle submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $display_name = $_POST['display_name'] ?? '';
    $age = $_POST['age'] ?? null;
    $gender = $_POST['gender'] ?? '';
    $lifestyle = $_POST['lifestyle'] ?? '';
    $location_type = $_POST['location_type'] ?? '';
    $interestsArray = $_POST['interests'] ?? [];
    $interests = implode(",", $interestsArray);

    // Check if user already exists
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE wallet = ?");
    $stmt->execute([$wallet]);
    $exists = $stmt->fetchColumn();

    if ($exists) {
        // Update existing user
        $stmt = $conn->prepare("UPDATE users SET display_name = ?, age = ?, gender = ?, lifestyle = ?, location_type = ?, interests = ? WHERE wallet = ?");
        $stmt->execute([$display_name, $age, $gender, $lifestyle, $location_type, $interests, $wallet]);
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (wallet, display_name, age, gender, lifestyle, location_type, interests) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$wallet, $display_name, $age, $gender, $lifestyle, $location_type, $interests]);
    }

    header("Location: dashboard.php?profile=done");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Setup Profile | CyphCoin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f0f2e] text-white p-6 font-sans">

  <div class="max-w-2xl mx-auto mt-10 bg-[#1e1e40] p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold text-pink-400 mb-6 text-center">🧬 Set Up Your Profile</h2>

    <form method="POST" class="space-y-5">
      <input type="hidden" name="wallet" value="<?= htmlspecialchars($wallet) ?>">

      <div>
        <label class="block mb-1 text-sm">Display Name</label>
        <input type="text" name="display_name" required class="w-full px-4 py-2 bg-[#0f0f2e] border border-gray-600 rounded">
      </div>

      <div>
        <label class="block mb-1 text-sm">Age</label>
        <input type="number" name="age" required class="w-full px-4 py-2 bg-[#0f0f2e] border border-gray-600 rounded">
      </div>

      <div>
        <label class="block mb-1 text-sm">Gender</label>
        <select name="gender" class="w-full px-4 py-2 bg-[#0f0f2e] border border-gray-600 rounded">
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </div>

      <div>
        <label class="block mb-1 text-sm">Lifestyle</label>
        <select name="lifestyle" class="w-full px-4 py-2 bg-[#0f0f2e] border border-gray-600 rounded">
          <option value="Active">Active</option>
          <option value="Sedentary">Sedentary</option>
          <option value="In-between">In-between</option>
        </select>
      </div>

      <div>
        <label class="block mb-1 text-sm">Location Type</label>
        <select name="location_type" class="w-full px-4 py-2 bg-[#0f0f2e] border border-gray-600 rounded">
          <option value="City">City</option>
          <option value="Rural">Rural</option>
          <option value="Suburban">Suburban</option>
        </select>
      </div>

      <div>
  <label class="block mb-1 text-sm">Select Your Interests</label>
  <div class="grid grid-cols-2 gap-2 text-sm text-white">
    <?php
      $options = ["fitness", "crypto", "art", "gaming", "fashion", "education", "technology", "travel", "sports", "music"];
      foreach ($options as $interest) {
        echo "<label><input type='checkbox' name='interests[]' value='$interest' class='mr-2'>$interest</label>";
      }
    ?>
  </div>
</div>


      <button type="submit" class="w-full bg-green-600 hover:bg-green-700 py-3 rounded-lg font-bold text-white mt-4">🚀 Save Profile</button>
    </form>
  </div>

</body>
</html>
