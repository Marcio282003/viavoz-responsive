<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quem Somos — VIAVOZ Projetos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
</head>
<body>

    <?php require_once __DIR__.'/header.php'; ?>

  <main class="main-content">
    <div class="container">
      <section class="container section">
        <h1>Quem Somos</h1>
        <p class="lead">A VIAVOZ Projetos LTDA atua com foco em projetos BIM e engenharia, integrando orçamentação, planejamento e compatibilização multidisciplinar.</p>

        <div class="grid-2 mt-16">
          <article class="card">
            <h2>Nossa Missão</h2>
            <p>Entregar projetos com excelência técnica e previsibilidade de custos, utilizando BIM 5D e processos colaborativos.</p>
          </article>

          <article class="card">
            <h2>Nossos Valores</h2>
            <ul class="checks">
              <li>Excelência técnica e inovação</li>
              <li>Integridade e transparência</li>
              <li>Colaboração e melhoria contínua</li>
              <li>Sustentabilidade e responsabilidade</li>
            </ul>
          </article>
        </div>

        <h2 class="mt-24">Equipe</h2>
        <div class="team-grid">
          <!-- Card 1 -->
          <div class="team-card">
            <img src="/Imagens/marcin.png"  alt="Membro da equipe" class="team-avatar" onerror="this.style.border='2px solid red'; this.alt='Imagem não encontrada: /viavoz_site/Imagens/marcin.png'">
            <div class="team-name">Nome 1</div>
            <div class="team-role">Coordenação de Projetos</div>
          </div>

          <div class="team-card">
            <img src="/viavoz_site/Imagens/arthur.png"  alt="Membro da equipe" class="team-avatar" onerror="this.style.border='2px solid red'; this.alt='Imagem não encontrada: /viavoz_site/Imagens/arthur.png'">
            <div class="team-name">Nome 2</div>
            <div class="team-role">Modelagem BIM</div>
          </div>

          <div class="team-card">
            <img src="/viavoz_site/Imagens/membro3.jpg" alt="Membro da equipe" class="team-avatar" onerror="this.style.border='2px solid red'; this.alt='Imagem não encontrada: /viavoz_site/Imagens/membro3.jpg'">
            <div class="team-name">Nome 3</div>
            <div class="team-role">Orçamentação 5D</div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container"><p>© <span id="year"></span> VIAVOZ Projetos LTDA</p></div>
  </footer>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
    const here = location.pathname.split('/').pop() || 'quemsomos.html';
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