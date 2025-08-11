<?php
require_once __DIR__.'/auth.php';          // precisa estar logado
require_once __DIR__.'/conexao.php';
require_once __DIR__.'/session_boot.php';  // sessão/flash

// CSRF simples
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$flash = function(string $msg, bool $ok=true){
  $_SESSION['flash'] = ['msg'=>$msg,'ok'=>$ok];
  header('Location: tarefas.php');
  exit;
};

// Carregar registro para edição (GET ?edit=ID)
$edit = null;
if (!empty($_GET['edit'])) {
  $id = (int)$_GET['edit'];
  $st = $conexao->prepare("SELECT * FROM tarefas WHERE id=?");
  $st->bind_param('i',$id);
  $st->execute();
  $edit = $st->get_result()->fetch_assoc() ?: null;
  $st->close();
}

// Ações (create/update/delete)
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $csrf = $_POST['csrf'] ?? '';
  if (empty($csrf) || !hash_equals($_SESSION['csrf'], $csrf)) {
    $flash('CSRF inválido. Atualize a página e tente de novo.', false);
  }

  $acao        = $_POST['__action'] ?? '';
  $titulo      = trim($_POST['titulo'] ?? '');
  $responsavel = trim($_POST['responsavel'] ?? '');
  $prazo       = trim($_POST['prazo'] ?? '');
  $hora        = trim($_POST['hora'] ?? '');
  $prioridade  = strtolower(trim($_POST['prioridade'] ?? 'media'));
  $status      = strtolower(str_replace(' ', '_', trim($_POST['status'] ?? 'em_andamento')));
  $descricao   = trim($_POST['descricao'] ?? '');

  // validações mínimas
  $prioridadesValidas = ['sinval','alta','media','baixa'];
  $statusValidos      = ['em_andamento','finalizado','aguardando_confirmacao'];

  if ($acao !== 'delete' && ($titulo==='' || $responsavel==='' || $prazo==='' || !in_array($prioridade,$prioridadesValidas,true) || !in_array($status,$statusValidos,true))) {
    $flash('Preencha os campos obrigatórios corretamente.', false);
  }

  if ($acao==='create') {
    $sql = "INSERT INTO tarefas (titulo, descricao, prazo, hora, prioridade, responsavel, status)
            VALUES (?,?,?,?,?,?,?)";
    $st = $conexao->prepare($sql);
    $st->bind_param('sssssss', $titulo,$descricao,$prazo,$hora,$prioridade,$responsavel,$status);
    $ok = $st->execute();
    $st->close();
    $flash($ok?'Tarefa criada com sucesso.':'Erro ao criar tarefa.', $ok);

  } elseif ($acao==='update') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id<=0) $flash('ID inválido.', false);
    $sql = "UPDATE tarefas SET titulo=?,descricao=?,prazo=?,hora=?,prioridade=?,responsavel=?,status=? WHERE id=?";
    $st = $conexao->prepare($sql);
    $st->bind_param('sssssssi', $titulo,$descricao,$prazo,$hora,$prioridade,$responsavel,$status,$id);
    $ok = $st->execute();
    $st->close();
    $flash($ok?'Tarefa atualizada.':'Erro ao atualizar tarefa.', $ok);

  } elseif ($acao==='delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id<=0) $flash('ID inválido.', false);
    $st = $conexao->prepare("DELETE FROM tarefas WHERE id=?");
    $st->bind_param('i',$id);
    $ok = $st->execute();
    $st->close();
    $flash($ok?'Tarefa excluída.':'Erro ao excluir tarefa.', $ok);

  } else {
    $flash('Ação inválida.', false);
  }
}

// listar tarefas (ordenadas por prazo/hora)
$lista = $conexao->query("SELECT * FROM tarefas ORDER BY prazo IS NULL, prazo, hora IS NULL, hora")->fetch_all(MYSQLI_ASSOC);

// flash de retorno
$mensagem = '';
$classeMsg = '';
if (!empty($_SESSION['flash'])) {
  $mensagem = $_SESSION['flash']['msg'];
  $classeMsg = $_SESSION['flash']['ok'] ? 'alert alert-ok' : 'alert alert-error';
  unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Tarefas • VIAVOZ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php require_once __DIR__.'/header.php'; ?>

<main class="container section">
  <header class="section-head">
    <h1 style="margin:0 0 10px;">Gerenciamento de Tarefas</h1>
    <p>Crie, edite e exclua tarefas. Campos obrigatórios: título, responsável, prazo, prioridade e status.</p>
  </header>

  <?php if ($mensagem): ?>
    <div class="<?= $classeMsg; ?>"><?= htmlspecialchars($mensagem) ?></div>
  <?php endif; ?>

  <!-- FORM - criar/editar -->
  <div class="card" style="margin-bottom:20px;">
    <h2 style="margin-top:0;"><?= $edit?'Editar tarefa':'Nova tarefa' ?></h2>
    <form method="POST" class="task-form" autocomplete="off">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
      <input type="hidden" name="__action" value="<?= $edit?'update':'create' ?>">
      <?php if($edit): ?>
        <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
      <?php endif; ?>

      <div class="form-group">
        <label for="titulo">Título*</label>
        <input id="titulo" name="titulo" type="text" required
               value="<?= htmlspecialchars($edit['titulo'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="responsavel">Responsável*</label>
        <input id="responsavel" name="responsavel" type="text" required
               placeholder="Digite o nome do responsável"
               value="<?= htmlspecialchars($edit['responsavel'] ?? '') ?>">
      </div>

      <div class="form-group" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label for="prazo">Prazo*</label>
          <input id="prazo" name="prazo" type="date" required
                 value="<?= htmlspecialchars($edit['prazo'] ?? '') ?>">
        </div>
        <div>
          <label for="hora">Hora</label>
          <input id="hora" name="hora" type="time"
                 value="<?= htmlspecialchars($edit['hora'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label for="prioridade">Prioridade*</label>
          <?php $p = strtolower($edit['prioridade'] ?? 'media'); ?>
          <select id="prioridade" name="prioridade" required>
            <option value="sinval" <?= $p==='sinval'?'selected':''; ?>>Sinval</option>
            <option value="alta"   <?= $p==='alta'?'selected':''; ?>>Alta</option>
            <option value="media"  <?= $p==='media'?'selected':''; ?>>Média</option>
            <option value="baixa"  <?= $p==='baixa'?'selected':''; ?>>Baixa</option>
          </select>
        </div>
        <div>
          <label for="status">Status*</label>
          <?php $s = strtolower($edit['status'] ?? 'em_andamento'); ?>
          <select id="status" name="status" required>
            <option value="em_andamento"           <?= $s==='em_andamento'?'selected':''; ?>>Em andamento</option>
            <option value="finalizado"             <?= $s==='finalizado'?'selected':''; ?>>Finalizado</option>
            <option value="aguardando_confirmacao" <?= $s==='aguardando_confirmacao'?'selected':''; ?>>Aguardando confirmação</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="3"
                  placeholder="Detalhes relevantes"><?= htmlspecialchars($edit['descricao'] ?? '') ?></textarea>
      </div>

      <button class="btn btn-primary" type="submit"><?= $edit?'Salvar alterações':'Salvar tarefa' ?></button>
      <?php if($edit): ?>
        <a class="btn btn-outline" href="tarefas.php">Cancelar</a>
      <?php endif; ?>
    </form>
  </div>

  <!-- LISTA -->
  <div class="card" style="margin-top:16px;">
  <h2 style="margin:0 0 8px;">Gestão das tarefas</h2>
  <p>Depois de salvar, gerencie e visualize as tarefas na aba <strong>Prioridades</strong>.</p>
  <a class="btn btn-outline" href="prioridades.php">Ir para Prioridades</a>
</div>
</main>

<footer class="site-footer">
  <div class="container"><p>© <?= date('Y'); ?> VIAVOZ Projetos LTDA</p></div>
</footer>

<script>
  // micro ripple na posição do mouse para .btn
  document.addEventListener('pointermove', (e)=>{
    document.querySelectorAll('.btn').forEach(b=>{
      const r = b.getBoundingClientRect();
      b.style.setProperty('--x', `${e.clientX - r.left}px`);
      b.style.setProperty('--y', `${e.clientY - r.top}px`);
    });
  });

  // reveal on scroll
  const onScreen = new IntersectionObserver((entries)=>{
    entries.forEach(el=>{
      if(el.isIntersecting){ el.target.classList.add('is-visible'); onScreen.unobserve(el.target); }
    });
  }, {threshold:.12});
  document.querySelectorAll('.card, .feature-row, .team-card').forEach(el=>{
    el.classList.add('reveal'); onScreen.observe(el);
  });
</script>

<script src="/viavoz_site/assets/js/active-link.js"></script>

</body>
</html>
