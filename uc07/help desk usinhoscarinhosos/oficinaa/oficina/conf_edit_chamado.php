<?php
require_once "validador_acesso.php";
require "../../ursinhos_cimabd/config.php";

$id_chamado = (int) ($_POST['id_chamado'] ?? 0);
$titulo = $conexao->real_escape_string($_POST['titulo'] ?? '');
$categoria = $conexao->real_escape_string($_POST['categoria'] ?? '');
$descricao_tecnico = $conexao->real_escape_string($_POST['descricaotecnico'] ?? '');
$status_chamado = $conexao->real_escape_string($_POST['status'] ?? '');
$valor = str_replace(',', '.', $_POST['valor'] ?? '0');
$valor = (float) $valor;

$sql = "UPDATE chamados SET 
        titulo = '{$titulo}', 
        categoria = '{$categoria}', 
        descricao_tecnico = '{$descricao_tecnico}', 
        status_chamado = '{$status_chamado}', 
        valor = '{$valor}' 
        WHERE id_chamado = {$id_chamado}";

$res = $conexao->query($sql);

if ($res == true) {
    header('location: editar_chamado.php?edicao=sucesso');
} else {
    header('location: editar_chamado.php?edicao=falha');
}
?>
