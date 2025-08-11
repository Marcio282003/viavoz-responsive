<?php
require_once __DIR__.'/auth.php';
require_once __DIR__.'/conexao.php';
require_once __DIR__.'/session_boot.php';

function pr_order($p){ return ['sinval'=>0,'alta'=>1,'media'=>2,'baixa'=>3][strtolower($p)] ?? 9; }

$q = $conexao->query("SELECT * FROM tarefas");
$all = [];
while($r = $q->fetch_assoc()){
  $r['__pr_order'] = pr_order($r['prioridade']);
  $all[] = $r;
}
usort($all, function($a,$b){
  return [$a['__pr_order'],$a['prazo'],$a['hora']] <=> [$b['__pr_order'],$b['prazo'],$b['hora']];
});

// KPIs
$kpi = ['sinval'=>0,'alta'=>0,'media'=>0,'baixa'=>0,'hoje'=>0,'atrasadas'=>0];
$hoje = date('Y-m-d');
foreach($all as $t){
  $p = strtolower($t['prioridade']);
  if(isset($kpi[$p])) $kpi[$p]++;
  if($t['prazo'] === $hoje) $kpi['hoje']++;
  // atrasada se prazo passou e não finalizada
  if(!empty($t['prazo']) && $t['prazo'] < $hoje && strtolower($t['status'])!=='finalizado'){
    $kpi['atrasadas']++;
  }
}

function badge($p){
  $map = ['sinval'=>'badge-prio-sinval','alta'=>'badge-high','media'=>'badge-medium','baixa'=>'badge-low'];
  return $map[strtolower($p)] ?? 'badge-medium';
}
function status_chip($s){
  $s = strtolower($s);
  $lbl = ['em_andamento'=>'Em andamento','finalizado'=>'Finalizado','aguardando_confirmacao'=>'Aguardando confirmação'][$s] ?? 'Em andamento';
  $cls = ['em_andamento'=>'status-em_andamento','finalizado'=>'status-finalizado','aguardando_confirmacao'=>'status-aguardando_confirmacao'][$s] ?? 'status-em_andamento';
  return '<span class="status-chip '.$cls.'">'.$lbl.'</span>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Prioridades • VIAVOZ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php require_once __DIR__.'/header.php'; ?>

<main class="container section">
  <header class="section-head">
    <h1 style="margin:0 0 12px;">Gestão de Prioridades</h1>
    <p>Visão por prioridade, com KPIs e acesso rápido para editar as tarefas.</p>
  </header>

  <!-- KPIs -->
  <div class="kpis">
    <div class="kpi-card"><span>Sinval</span><strong><?= (int)$kpi['sinval'] ?></strong></div>
    <div class="kpi-card"><span>Alta</span><strong><?= (int)$kpi['alta'] ?></strong></div>
    <div class="kpi-card"><span>Média</span><strong><?= (int)$kpi['media'] ?></strong></div>
    <div class="kpi-card"><span>Baixa</span><strong><?= (int)$kpi['baixa'] ?></strong></div>
    <div class="kpi-card pill"><span>Vencem hoje</span><strong><?= (int)$kpi['hoje'] ?></strong></div>
    <div class="kpi-card pill-danger"><span>Atrasadas</span><strong><?= (int)$kpi['atrasadas'] ?></strong></div>
  </div>

  <div class="actions-bar">
    <a class="btn btn-primary" href="tarefas.php">+ Nova tarefa</a>
  </div>

  <?php
    $grupos = ['sinval'=>'Sinval','alta'=>'Alta','media'=>'Média','baixa'=>'Baixa'];
    foreach($grupos as $key=>$title):
      $itens = array_values(array_filter($all, fn($t)=>strtolower($t['prioridade'])===$key));
  ?>
    <section class="prio-group">
      <h2 class="group-title"><?= $title ?> <span class="badge <?= badge($key) ?>"><?= count($itens) ?></span></h2>

      <?php if(!$itens): ?>
        <div class="card">Sem tarefas nessa prioridade.</div>
      <?php else: ?>
        <div class="prio-grid">
          <?php foreach($itens as $t): ?>
            <article class="prio-card">
              <div class="prio-head">
                <strong><?= htmlspecialchars($t['titulo']) ?></strong>
                <span class="badge <?= badge($t['prioridade']) ?>"><?= ucfirst(strtolower($t['prioridade'])) ?></span>
              </div>
              <div class="meta">
                <span><strong>Resp.:</strong> <?= htmlspecialchars($t['responsavel'] ?: '—') ?></span>
                <span><strong>Prazo:</strong> <?= htmlspecialchars($t['prazo'] ?: '—') ?></span>
                <?php if(!empty($t['hora'])): ?><span><strong>Hora:</strong> <?= htmlspecialchars(substr($t['hora'],0,5)) ?></span><?php endif; ?>
                <?= status_chip($t['status']) ?>
              </div>
              <?php if(!empty($t['descricao'])): ?>
                <p class="desc"><?= nl2br(htmlspecialchars($t['descricao'])) ?></p>
              <?php endif; ?>
              <div class="actions">
                <a class="btn btn-outline" href="tarefas.php?edit=<?= (int)$t['id'] ?>">Editar</a>
                <form method="POST" action="tarefas.php" style="display:inline" onsubmit="return confirm('Excluir esta tarefa?')">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? ($_SESSION['csrf']=bin2hex(random_bytes(16)))) ?>">
                  <input type="hidden" name="__action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                  <button class="btn btn-danger" type="submit">Excluir</button>
                </form>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>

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
