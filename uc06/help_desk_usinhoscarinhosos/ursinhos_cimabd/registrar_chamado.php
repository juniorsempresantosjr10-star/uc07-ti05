<?php
require __DIR__ . '/config.php';

$titulo = $conexao->real_escape_string($_POST['titulo'] ?? '');
$categoria = $conexao->real_escape_string($_POST['categoria'] ?? '');
$descricao = $conexao->real_escape_string($_POST['descricao'] ?? '');
$id_usuario = (int) $_SESSION['id'];
$status_chamado = 'Aberto';

$sql = "INSERT INTO chamados(titulo, categoria, descricao, id_usuario, status_chamado) 
        VALUES('{$titulo}', '{$categoria}', '{$descricao}', '{$id_usuario}', '{$status_chamado}')";

$res = $conexao->query($sql);

if ($res == true) {
    header('location: abrir_chamado.php?cadastro=efetuado');
} else {
    header('location: abrir_chamado.php?cadastro=falha');
}
?>
