<script>
  // ativa link do menu baseado no filename
  (function(){
    const here = (location.pathname.split('/').pop() || 'index.php').toLowerCase();
    document.querySelectorAll('.nav a').forEach(a=>{
      const href = (a.getAttribute('href')||'').toLowerCase();
      if(href && here.endsWith(href)) a.classList.add('active');
    });
  })();
</script>
