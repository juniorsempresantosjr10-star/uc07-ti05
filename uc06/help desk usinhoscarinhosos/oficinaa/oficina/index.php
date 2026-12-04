<?php session_start(); 
  include_once './css/header.php'
?>

  <div class="container container-login">
    <div class="card card-login">
      <div class="card-header">Acesso ao Sistema Técnico</div>
      <div class="card-body">
        <p class="subtitulo-oficina">Divisão de Manutenção e Robótica — Linha Ursinhos Carinhosos para Eventos Infantis</p>
        <form action="valida_login.php" method="POST">
          <div class="form-group">
            <input name="email" type="email" class="form-control" placeholder="E-mail corporativo ou cliente" required>
          </div>
          <div class="form-group">
            <input name="senha" type="password" class="form-control" placeholder="Senha de acesso" required>
          </div>
          
          <?php if (isset($_GET['login']) && $_GET['login'] === 'erro') { ?>
            <div class="text-danger">Credenciais inválidas. Verifique seu e-mail e senha.</div>
          <?php } ?>    
          
          <?php if (isset($_GET['login']) && $_GET['login'] === 'erro2') { ?>
            <div class="text-danger">Sessão expirada ou não iniciada. Faça login para continuar.</div>
          <?php } ?>
          
          <button class="btn-primary" type="submit">Acessar Painel</button>
        </form>
      </div>
    </div>
  </div>

<?php include_once './css/footer.php' ?>

