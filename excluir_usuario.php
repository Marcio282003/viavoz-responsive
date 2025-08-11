<?php
require_once __DIR__.'/require_admin.php';
require_once __DIR__.'/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: cadastrar_usuario.php');
  exit;
}

$csrf = $_POST['csrf'] ?? '';
if (empty($csrf) || !hash_equals($_SESSION['csrf'] ?? '', $csrf)) {
  $_SESSION['flash'] = ['ok'=>false,'text'=>'CSRF inválido. Atualize a página e tente novamente.'];
  header('Location: cadastrar_usuario.php');
  exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
  $_SESSION['flash'] = ['ok'=>false,'text'=>'ID inválido.'];
  header('Location: cadastrar_usuario.php');
  exit;
}

// Não permitir remover a si mesmo
if ($id === (int)($_SESSION['usuario_id'] ?? 0)) {
  $_SESSION['flash'] = ['ok'=>false,'text'=>'Você não pode excluir a si mesmo.'];
  header('Location: cadastrar_usuario.php');
  exit;
}

// Verifica se usuário existe
$stmt = $conexao->prepare("SELECT id, tipo FROM usuarios WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$usr = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usr) {
  $_SESSION['flash'] = ['ok'=>false,'text'=>'Usuário não encontrado.'];
  header('Location: cadastrar_usuario.php');
  exit;
}

// Se for admin, não deixar excluir o último admin
if ($usr['tipo'] === 'admin') {
  $cnt = $conexao->query("SELECT COUNT(*) AS total FROM usuarios WHERE tipo = 'admin'")->fetch_assoc();
  $totalAdmins = (int)($cnt['total'] ?? 0);
  if ($totalAdmins <= 1) {
    $_SESSION['flash'] = ['ok'=>false,'text'=>'Não é possível excluir o último administrador.'];
    header('Location: cadastrar_usuario.php');
    exit;
  }
}

// Exclui
$del = $conexao->prepare("DELETE FROM usuarios WHERE id = ?");
$del->bind_param('i', $id);
if ($del->execute()) {
  $_SESSION['flash'] = ['ok'=>true,'text'=>'Usuário excluído com sucesso.'];
} else {
  $_SESSION['flash'] = ['ok'=>false,'text'=>'Erro ao excluir usuário.'];
}
$del->close();

header('Location: cadastrar_usuario.php');
exit;
