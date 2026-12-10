<?php
require_once "validador_acesso.php";
require "../../ursinhos_cimabd/config.php";

$id = (int) ($_GET['id'] ?? 0);
$sql = "DELETE FROM chamados WHERE id_chamado = {$id}";
$conexao->query($sql);

header('location: editar_chamado.php?delete=sucesso');
?>
