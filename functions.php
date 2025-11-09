<?php
include("admin/db.php");

function userNeedsProfile($wallet) {
  global $conn;

  if (!$wallet) return true;

  $stmt = $conn->prepare("SELECT display_name, age, gender FROM users WHERE wallet = ? LIMIT 1");
  $stmt->execute([$wallet]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  // Return true if profile is incomplete or missing
  return !$user || empty($user['display_name']) || empty($user['age']) || empty($user['gender']);
}
