<?php
session_start();
if (isset($_POST['wallet'])) {
  $_SESSION['wallet'] = $_POST['wallet'];
  echo "Wallet session set";
} else {
  echo "No wallet provided";
}
