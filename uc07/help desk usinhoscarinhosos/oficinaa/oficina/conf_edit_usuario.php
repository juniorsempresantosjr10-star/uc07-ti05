<?php
require_once "validador_acesso.php";
require "../../ursinhos_cimabd/config.php";

$id_usuario = (int) ($_POST['id_usuario'] ?? 0);
$nome = $conexao->real_escape_string($_POST['nome'] ?? '');
$email = $conexao->real_escape_string($_POST['email'] ?? '');
$perfil = $conexao->real_escape_string($_POST['perfil'] ?? '');

$sql = "UPDATE usuarios SET nome = '{$nome}', email = '{$email}', perfil = '{$perfil}' WHERE id_usuario = {$id_usuario}";
$res = $conexao->query($sql);

if($res == true){
    header('location: usuarios.php?edicao=sucesso');
} else {
    header('location: usuarios.php?edicao=falha');
}
?>
