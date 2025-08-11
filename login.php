<?php
session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.html');
  exit;
}

$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if ($email === '' || $senha === '') {
  exit('E-mail e senha são obrigatórios.');
}

$stmt = $conexao->prepare("SELECT id, nome, email, senha, tipo FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
  exit('Usuário não encontrado.');
}

$u = $res->fetch_assoc();
$hash = $u['senha'];

$ok = false;
// 1) Se a senha estiver com password_hash (moderno)
if (strlen($hash) > 32) {
  $ok = password_verify($senha, $hash);
} else {
  // 2) Compatibilidade com MD5 (provisório para testes)
  $ok = (md5($senha) === $hash);
}

if (!$ok) {
  exit('Senha incorreta.');
}

$_SESSION['usuario_id']   = (int)$u['id'];
$_SESSION['usuario_nome'] = $u['nome'];
$_SESSION['usuario_tipo'] = $u['tipo'];

if ($u['tipo'] === 'admin') {
  header('Location: admin_dashboard.php');
} else {
  header('Location: index.php');
}
exit;
