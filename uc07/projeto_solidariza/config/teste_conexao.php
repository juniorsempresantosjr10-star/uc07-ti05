<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'solidariza';
$charset = 'utf8';

$dns = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dns, $user, $pass, $options);
}catch (PDOException $erro){
    error_log('Erro ao conectar ao banco de dados:  </h2>';
}else{
    echo "<h2>Conexão bem-sucedida!</h2>";
}

require_once 'conexao.php';

$smtp = $pdo -> query('SELECT count(*) as total from campanhas');
$resultado = $smtp -> fetch()

echo '<h2> total de campanhas: <strong>' . $resultado['total'] . '</strong></h2>';
?>