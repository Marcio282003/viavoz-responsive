<?php
// require_admin.php — só permite admins
require_once 'auth.php';
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
  // opcional: você pode redirecionar para um dashboard do colaborador
  header('Location: colaborador_dashboard.php');
  exit;
}
