<?php
require "../../ursinhos_cimabd/config.php";

$email = $conexao->real_escape_string($_POST['email'] ?? '');
$res = $conexao->query("SELECT * FROM usuarios WHERE email = '{$email}'");

if ($res->num_rows > 0) {
    header('location: cadastro.php?email=erro');
    exit();
}

if(($_POST['perfil'] ?? '') === "-- Selecione --") {
    header('location: cadastro.php?validaperfil=erro');
    exit();
}

$nome = $conexao->real_escape_string($_POST['nome'] ?? '');
$senha = md5($_POST['senha'] ?? '');
$perfil = $conexao->real_escape_string($_POST['perfil'] ?? '');

$sql = "INSERT INTO usuarios(nome, email, senha, perfil) VALUES('{$nome}', '{$email}', '{$senha}', '{$perfil}')";
$res = $conexao->query($sql);

if($res == true){
    header('location: index.php?usuario=sucesso');
} else {
    header('location: cadastro.php?usuario=falha');
}
?>
