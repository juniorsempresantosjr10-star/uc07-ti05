<?php
require_once "validador_acesso.php";
require_once "../../ursinhos_cimabd/config.php";

$id = (int) ($_GET['id'] ?? 0);
$aut = $_GET['autorizar'] ?? '';

if($aut == 'simA'){
    $conexao->query("UPDATE usuarios SET perfil = 'Adm' WHERE id_usuario = {$id}");
    header('location: autorizar_usuarios.php?usuario=adm');
} else if($aut == 'simT'){
    $conexao->query("UPDATE usuarios SET perfil = 'Tec' WHERE id_usuario = {$id}");
    header('location: autorizar_usuarios.php?usuario=tec');
} else {
    $conexao->query("UPDATE usuarios SET perfil = 'Usuario' WHERE id_usuario = {$id}");
    header('location: autorizar_usuarios.php?usuario=usuario');
}
?>
