<?php
// session_boot.php — inicia sessão de forma segura e com duração
if (session_status() === PHP_SESSION_NONE) {
  // 24h (ajuste se quiser)
  session_set_cookie_params([
    'lifetime' => 60*60*24, // 1 dia; troque para 0 se quiser expirar ao fechar o navegador
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
    // 'secure' => true, // ative quando usar HTTPS
  ]);
  session_start();
}