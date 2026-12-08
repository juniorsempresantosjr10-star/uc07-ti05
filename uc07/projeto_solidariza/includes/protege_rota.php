<?php
session_start();

if (session_status() == PHP_SESSION_NOME){
    session_start();
    
}

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=acesso_negado");
    exit();
}

?>