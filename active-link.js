(function () {
  // Normaliza o caminho atual (ignora query/hash)
  var here = location.pathname.split('/').pop().toLowerCase() || 'index.php';

  // Mapeia equivalências .html/.php
  // (ajuste os nomes conforme seus arquivos reais)
  var aliases = {
    'index.html': 'index.php',
    'quemsomos.html': 'quemsomos.php',
    'prioridades.html': 'prioridades.php',
    'tarefas.html': 'tarefas.php'
  };
  if (aliases[here]) here = aliases[here];

  // Seleciona todos os links do menu e compara o href “seco”
  document.querySelectorAll('.nav a').forEach(function (a) {
    var href = (a.getAttribute('href') || '').split('?')[0].split('#')[0].toLowerCase();
    if (!href) return;
    // Normaliza também os hrefs dos links
    if (aliases[href]) href = aliases[href];

    // Marca ativo quando corresponde
    if (href === here) {
      a.classList.add('active');
      a.setAttribute('aria-current', 'page'); // acessibilidade + nosso CSS usa isso também
    } else {
      a.classList.remove('active');
      a.removeAttribute('aria-current');
    }
  });
})();
