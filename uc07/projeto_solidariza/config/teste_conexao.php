<?php
require_once './conexao.php';
 
$smtp = $PDO->query('SELECT count(*) as total FROM campanhas');
$resultado = $smtp->fetch();
 
echo '<h2>Total de campanhas:<strong> ' . $resultado['total'] . '</Strong></h2>';
?>
 