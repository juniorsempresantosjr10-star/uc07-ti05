<?php
session_start();
require __DIR__ . '/config.php';

$usuarioAutenticado = false;

$emailUsuario = $_POST['email'] ?? '';
$senhaUsuario = md5($_POST['senha'] ?? '');

$emailSeguro = $conexao->real_escape_string($emailUsuario);

$sql = "SELECT * FROM usuarios WHERE email = '{$emailSeguro}'";
$res = $conexao->query($sql);

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_object();

    if ($emailUsuario == $row->email && $senhaUsuario == $row->senha) {
        $usuarioAutenticado = true;
        $_SESSION['id'] = $row->id_usuario;
        $_SESSION['perfil'] = $row->perfil;
        $_SESSION['nome'] = $row->nome;
    }
}

if ($usuarioAutenticado) {
    $_SESSION['autenticado'] = 'sim';
    header('location: home.php');
} else {
    $_SESSION['autenticado'] = 'nao';
    header('location: index.php?login=erro');
}
?>
