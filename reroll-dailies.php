<?php
session_start();
include("admin/db.php");

$wallet = $_SESSION['wallet'] ?? null;
if (!$wallet) {
  die("No wallet connected.");
}

// Simulate expiration of previous dailies
$conn->prepare("UPDATE user_dailies SET status='expired' WHERE wallet=? AND status='pending'")
     ->execute([$wallet]);

// Get profile data
$stmt = $conn->prepare("SELECT * FROM users WHERE wallet = ?");
$stmt->execute([$wallet]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profile) {
  die("Profile not set.");
}

// Simulate daily generation
$interests = explode(",", strtolower($profile['interests']));
shuffle($interests);

$dailies = array_slice($interests, 0, 3);
foreach ($dailies as $interest) {
  $title = "Explore: " . ucfirst(trim($interest));
  $desc = "Complete a task related to " . ucfirst(trim($interest));
  $stmt = $conn->prepare("INSERT INTO user_dailies (wallet, daily_title, daily_description) VALUES (?, ?, ?)");
  $stmt->execute([$wallet, $title, $desc]);
}

header("Location: dashboard.php?reroll=success");
exit();
?>
