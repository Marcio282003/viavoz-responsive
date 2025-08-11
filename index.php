<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>VIAVOZ Projetos — Plataforma</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<?php require_once __DIR__.'/header.php'; ?>


  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-copy">
        <h1>Gerencie suas tarefas com eficiência</h1>
        <p>Controle prazos, responsáveis e prioridades com um fluxo simples e visual — pronto para crescer com sua equipe.</p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="prioridades.php">Ver prioridades</a>
          <a class="btn btn-outline" href="quemsomos.php">Conheça a VIAVOZ</a>
        </div>
      </div>
    </div>
    <div class="hero-bg fx-grid"></div>
  </section>

  <main class="container section">
    <div class="grid-2">
      <!-- Sobre o Sistema -->
      <article class="card">
        <h2>Sobre o Sistema</h2>
        <p>Plataforma pensada para técnicos e gestores: clareza nas atividades, prazos visíveis e comunicação objetiva.</p>
        <ul class="checks">
          <li>Prazos com status visual</li>
          <li>Atribuição clara de responsáveis</li>
          <li>Priorização por cores e etiquetas</li>
        </ul>
      </article>

      <!-- Recursos -->
      <article class="card">
        <h2>Recursos</h2>

        <ul class="feature-list">
          <li class="feature-row">
            <span class="feature-ico">🗓️</span>
            <div>
              <div class="feature-title">Controle de Prazos</div>
              <div class="feature-desc">Datas claras, com destaque para o que é urgente.</div>
            </div>
          </li>

          <li class="feature-row">
            <span class="feature-ico">👤</span>
            <div>
              <div class="feature-title">Gestão de Responsáveis</div>
              <div class="feature-desc">Cada tarefa tem um dono. Sem dúvidas, sem ruído.</div>
            </div>
          </li>

          <li class="feature-row">
            <span class="feature-ico">⚡</span>
            <div>
              <div class="feature-title">Prioridades Claras</div>
              <div class="feature-desc">Etiquetas para Sinval, Alta, Média e Baixa.</div>
            </div>
          </li>
        </ul>
      </article>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>© <span id="year"></span> VIAVOZ Projetos LTDA — Av. Getúlio Vargas, 1710</p>
    </div>
  </footer>

  <script>
    // ano
    document.getElementById('year').textContent = new Date().getFullYear();
    // marca navegação ativa
    const here = location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav a, .nav-link').forEach(a => {
      if (a.getAttribute('href') === here) a.classList.add('active');
    });
  </script>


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