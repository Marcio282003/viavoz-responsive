<?php require_once __DIR__.'/session_boot.php'; ?>
<header class="site-header">
  <header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="VIAVOZ Home">
      <img src="Imagens/logo.png" alt="Logo VIAVOZ" class="brand-logo" />
    </a>

    <nav class="nav">
      <a href="index.php" class="nav-link">Início</a>
      <a href="quemsomos.php" class="nav-link">Quem Somos</a>
      <a href="prioridades.php" class="nav-link">Prioridades</a>
      <a href="tarefas.php" class="nav-link">Tarefas</a>

      <?php if (!empty($_SESSION['usuario_id'])): ?>
        <span class="nav-link" style="opacity:.8;">Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
        <a href="logout.php" class="nav-btn">Sair</a>
      <?php else: ?>
        <a href="login.html" class="nav-btn">Entrar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

</header>
