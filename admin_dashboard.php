<?php
require_once 'require_admin.php';
require_once 'conexao.php';

// Contagens simples (opcional)
$usuariosTotal = $conexao->query("SELECT COUNT(*) AS t FROM usuarios")->fetch_assoc()['t'] ?? 0;
$tarefasTotal  = $conexao->query("SELECT COUNT(*) AS t FROM tarefas")->fetch_assoc()['t'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Admin • VIAVOZ</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.html"><img src="Imagens/logo.png" class="brand-logo" alt="VIAVOZ"></a>
    <nav class="nav">
      <a href="admin_dashboard.php" class="nav-link active">Painel</a>
      <a href="logout.php" class="nav-btn">Sair</a>
    </nav>
  </div>
</header>

<main class="container section">
  <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?> 👋</h1>

  <div class="grid-2">
    <article class="card">
      <h2>Usuários</h2>
      <p>Total: <strong><?php echo (int)$usuariosTotal; ?></strong></p>
      <a class="btn btn-primary" href="cadastrar_usuario.php">+ Criar novo usuário</a>
    </article>

    <article class="card">
      <h2>Tarefas</h2>
      <p>Total: <strong><?php echo (int)$tarefasTotal; ?></strong></p>
      <a class="btn btn-outline" href="prioridades.php">Ver prioridades</a>
      <a class="btn btn-outline" href="index.php">VIAVOZ</a>
    </article>
  </div>
</main>

<footer class="site-footer">
  <div class="container"><p>© <?php echo date('Y'); ?> VIAVOZ Projetos LTDA</p></div>
</footer>

</body>
</html>
