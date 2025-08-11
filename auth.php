<?php
// auth.php — inicializa sessão e garante login
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['usuario_id'])) {
  header('Location: login.html');
  exit;
}
