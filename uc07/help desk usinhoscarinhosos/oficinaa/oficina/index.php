<?php 
session_start(); 
include_once './css/header.php'; 
?>

<div class="container container-login">
  <div class="card card-login">
    <div class="card-header">Acesso ao Sistema Técnico</div>
    <div class="card-body">
      <p class="subtitulo-oficina">Divisão de Manutenção e Robótica — Linha Ursinhos Carinhosos para Eventos Infantis</p>
      <form action="valida_login.php" method="POST">
        <div class="form-group">
          <input name="email" type="email" class="form-control" placeholder="E-mail corporativo ou cliente" required autofocus>
        </div>
        <div class="form-group">
          <input name="senha" type="password" class="form-control" placeholder="Senha de acesso" required>
          <div style="text-align: right; margin-top: 8px;">
            <a href="cadastro.php" style="color: #2563EB; font-size: 0.88rem; font-weight: 600; text-decoration: none;">Novo cliente ou técnico? Cadastre-se</a>
          </div>
        </div>

        <?php if (isset($_GET['usuario']) && $_GET['usuario'] === 'sucesso') { ?>
          <script>alert('Cadastro realizado com sucesso! Faça login para acessar.');</script>
        <?php } ?>
        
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

<?php include_once './css/footer.php'; ?>
