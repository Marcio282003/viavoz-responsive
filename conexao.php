<?php
// Dados de conexão com o banco
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "viavoz_db";

// Criar a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verificar se deu erro
if ($conexao->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conexao->connect_error);
}

// Forçar charset UTF-8 para acentuação funcionar
$conexao->set_charset("utf8");
?>
