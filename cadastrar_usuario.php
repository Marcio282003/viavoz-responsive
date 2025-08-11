<?php
require_once __DIR__.'/require_admin.php';
require_once __DIR__.'/conexao.php';

/* --- CSRF token (para formulários de ação rápida) --- */
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

/* --- Mensagens flash de redirecionamentos --- */
$mensagem  = '';
$classeMsg = '';
if (!empty($_SESSION['flash'])) {
  $mensagem  = $_SESSION['flash']['text'] ?? '';
  $classeMsg = ($_SESSION['flash']['ok'] ?? false) ? 'alert alert-ok' : 'alert alert-error';
  unset($_SESSION['flash']);
}

/* --- Tratamento de criação de usuário --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['__form'] ?? '') === 'novo_usuario') {
  $nome  = trim($_POST['nome']  ?? '');
  $email = trim($_POST['email'] ?? '');
  $tipo  = trim($_POST['tipo']  ?? 'colaborador');
  $senha = trim($_POST['senha'] ?? '');
  $conf  = trim($_POST['confirmar'] ?? '');

  if ($nome === '' || $email === '' || $senha === '' || $conf === '') {
    $mensagem = 'Preencha todos os campos.';
    $classeMsg = 'alert alert-error';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $mensagem = 'E-mail inválido.';
    $classeMsg = 'alert alert-error';
  } elseif ($senha !== $conf) {
    $mensagem = 'As senhas não conferem.';
    $classeMsg = 'alert alert-error';
  } elseif (!in_array($tipo, ['admin','colaborador'], true)) {
    $mensagem = 'Tipo de usuário inválido.';
    $classeMsg = 'alert alert-error';
  } else {
    // verifica se email já existe
    $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $jaExiste = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if ($jaExiste) {
      $mensagem = 'Já existe um usuário com esse e-mail.';
      $classeMsg = 'alert alert-error';
    } else {
      $hash = password_hash($senha, PASSWORD_DEFAULT);
      $ins = $conexao->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
      $ins->bind_param('ssss', $nome, $email, $hash, $tipo);
      if ($ins->execute()) {
        $mensagem = 'Usuário criado com sucesso!';
        $classeMsg = 'alert alert-ok';
        $_POST = []; // limpa o form
      } else {
        $mensagem = 'Erro ao criar usuário. Tente novamente.';
        $classeMsg = 'alert alert-error';
      }
      $ins->close();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Criar Usuário • Admin • VIAVOZ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php require_once __DIR__.'/header.php'; ?>

<main class="container section">
  <h1 style="margin-bottom:16px;">Criar novo usuário</h1>

  <?php if ($mensagem): ?>
    <div class="<?= $classeMsg; ?>"><?= htmlspecialchars($mensagem); ?></div>
  <?php endif; ?>

  <div class="card" style="max-width:640px;">
    <form method="POST" autocomplete="off">
      <input type="hidden" name="__form" value="novo_usuario">
      <div class="form-row">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" type="text" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
      </div>

      <div class="form-row">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <div class="form-row">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
          <?php $sel = $_POST['tipo'] ?? 'colaborador'; ?>
          <option value="colaborador" <?= $sel==='colaborador'?'selected':''; ?>>Colaborador</option>
          <option value="admin" <?= $sel==='admin'?'selected':''; ?>>Administrador</option>
        </select>
      </div>

      <div class="form-row">
        <label for="senha">Senha</label>
        <input id="senha" name="senha" type="password" required>
      </div>

      <div class="form-row">
        <label for="confirmar">Confirmar senha</label>
        <input id="confirmar" name="confirmar" type="password" required>
      </div>

      <div class="login-actions" style="margin-top:16px;">
        <button class="btn btn-primary" type="submit">Salvar</button>
        <a class="btn btn-outline" href="admin_dashboard.php">Voltar ao painel</a>
      </div>
    </form>
  </div>

  <!-- Lista com AÇÕES -->
  <div class="card" style="margin-top:20px;">
    <h2 style="margin-bottom:10px;">Usuários cadastrados</h2>
    <div class="table-container">
      <table class="tasks-table" style="width:100%;">
        <thead>
          <tr>
            <th>Nome</th><th>E-mail</th><th>Tipo</th><th>Criado em</th><th style="width:170px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $res = $conexao->query("SELECT id,nome,email,tipo,criado_em FROM usuarios ORDER BY id DESC LIMIT 100");
            if ($res && $res->num_rows) {
              while ($row = $res->fetch_assoc()){
                $id = (int)$row['id'];
                echo '<tr>';
                echo '<td>'.htmlspecialchars($row['nome']).'</td>';
                echo '<td>'.htmlspecialchars($row['email']).'</td>';
                echo '<td>'.htmlspecialchars($row['tipo']).'</td>';
                echo '<td>'.htmlspecialchars($row['criado_em']).'</td>';
                echo '<td>';
                // (Opcional) link para editar_usuario.php
                // echo '<a class="btn btn-outline" href="editar_usuario.php?id='.$id.'">Editar</a> ';

                // Botão excluir (POST + CSRF + confirmação)
                echo '<form method="POST" action="excluir_usuario.php" style="display:inline" onsubmit="return confirm(\'Excluir este usuário?\')">';
                echo '<input type="hidden" name="id" value="'.$id.'">';
                echo '<input type="hidden" name="csrf" value="'.htmlspecialchars($_SESSION['csrf']).'">';
                echo '<button type="submit" class="btn btn-danger">Excluir</button>';
                echo '</form>';

                echo '</td>';
                echo '</tr>';
              }
            } else {
              echo '<tr><td colspan="5">Nenhum usuário encontrado.</td></tr>';
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<footer class="site-footer">
  <div class="container"><p>© <?= date('Y'); ?> VIAVOZ Projetos LTDA</p></div>
</footer>
</body>
</html>
