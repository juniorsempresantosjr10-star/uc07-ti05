<?php
require_once "validador_acesso.php";
require "../../ursinhos_cimabd/config.php";

$id = (int) ($_GET['id'] ?? 0);
$conexao->query("DELETE FROM usuarios WHERE id_usuario = {$id}");

header('location: usuarios.php?delete=sucesso');
?>
