<?php
declare(strict_types=1);

session_start();

function require_login(): void {
  if (empty($_SESSION['admin_id'])) {
    header('Location: /dashboard/login.php');
    exit;
  }
}