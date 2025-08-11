<?php
require_once __DIR__.'/auth.php';       // exige estar logado (qualquer tipo)
require_once __DIR__.'/session_boot.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Meu Painel • Colaborador • VIAVOZ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php require_once __DIR__.'/header.php'; ?>

<main class="container section">
  <h1>Olá, <?= htmlspecialchars($_SESSION['usuario_nome']); ?> 👋</h1>

  <div class="grid-2">
    <article class="card">
      <h2>Atalhos</h2>
      <div class="features">
        <div class="feature">
          <div class="feature-icon">⚡</div>
          <div>
            <h3>Ver Prioridades</h3>
            <p>Acompanhe suas tarefas por urgência.</p>
            <a class="btn btn-primary" href="prioridades.php">Abrir prioridades</a>
          </div>
        </div>
        <div class="feature">
          <div class="feature-icon">📝</div>
          <div>
            <h3>Nova Tarefa (em breve)</h3>
            <p>Criação de tarefas pelo colaborador (próxima etapa).</p>
          </div>
        </div>
      </div>
    </article>

    <article class="card">
      <h2>Resumo</h2>
      <p>Este é um painel simples para colaboradores. Podemos listar aqui as tarefas atribuídas a você, filtros e status.</p>
      <a class="btn btn-outline" href="index.php">Voltar ao início</a>
    </article>
  </div>
</main>

<footer class="site-footer">
  <div class="container"><p>© <?= date('Y'); ?> VIAVOZ Projetos LTDA</p></div>
</footer>
</body>
</html>
