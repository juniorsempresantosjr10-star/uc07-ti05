<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CarinhoTech | Engenharia de Animatrônicos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <nav class="navbar">
    <a href="<?= isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === 'sim' ? 'home.php' : 'index.php' ?>" class="navbar-brand">
      Carinho<span>Tech</span> | Engenharia de Animatrônicos
    </a>

    <?php if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === 'sim') { ?>
      <div class="nav-links">
        <a href="home.php">Painel Inicial</a>
        <a href="abrir_chamado.php">Nova Ordem de Serviço</a>
        <a href="consultar_chamado.php">Bancada Técnica</a>
        
        <?php if (strtolower($_SESSION['perfil'] ?? '') === 'adm') { ?>
          <a href="editar_chamado.php">Gerenciar OS</a>
        <?php } ?>
        
        <a href="logoff.php" class="btn-sair">Encerrar Sessão</a>
      </div>
    <?php } ?>
  </nav>


