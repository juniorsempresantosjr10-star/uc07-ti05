<?php 
session_start(); 
include_once './css/header.php'; 
?>

<div class="container container-login">
  <div class="card card-login">
    <div class="card-header">Cadastro de Novo Acesso</div>
    <div class="card-body">
      <p class="subtitulo-oficina">Preencha seus dados para solicitar acesso ao portal da CarinhoTech.</p>
      <form action="valida_cadastro.php" method="POST">
        <div class="form-group">
          <input name="nome" type="text" class="form-control" placeholder="Nome completo ou empresa" required autofocus>
        </div>              
        <div class="form-group">
          <input name="email" type="email" class="form-control" placeholder="E-mail corporativo" required>
        </div>
        <div class="form-group">
          <input name="senha" type="password" class="form-control" placeholder="Crie uma senha" required>
        </div>
        <div class="form-group">
          <select name="perfil" class="form-control">
            <option value="-- Selecione --">-- Selecione o Tipo de Conta --</option>
            <option value="Usuario">Cliente / Casa de Festas</option>
            <option value="Tecnico">Técnico de Manutenção</option>
            <option value="Administrador">Administrador</option>
          </select>

          <?php if(isset($_GET['email']) && $_GET['email'] === 'erro') { ?>
            <div class="text-danger" style="margin-top: 10px;">Este e-mail já está cadastrado no sistema.</div>
          <?php } ?>

          <?php if(isset($_GET['validaperfil']) && $_GET['validaperfil'] === 'erro') { ?>
            <div class="text-danger" style="margin-top: 10px;">Selecione um tipo de conta válido.</div>
          <?php } ?>

          <?php if(isset($_GET['usuario']) && $_GET['usuario'] === 'falha') { ?>
            <script>alert('Erro ao cadastrar usuário. Tente novamente.');</script>
          <?php } ?>
        </div>

        <button class="btn-primary" type="submit">Concluir Cadastro</button>
        <div style="text-align: center; margin-top: 14px;">
          <a href="index.php" style="color: #475569; font-size: 0.88rem; text-decoration: none;">Voltar para o Login</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include_once './css/footer.php'; ?>
