<?php
require_once "validador_acesso.php";
require_once "../../ursinhos_cimabd/config.php";
include_once './css/header.php';

$id = (int) ($_GET['id'] ?? 0);
$sql = "SELECT * FROM usuarios WHERE id_usuario = {$id}";
$res = $conexao->query($sql);
$row = $res->fetch_object();
?>

<div class="container">
  <div class="card card-form">
    <div class="card-header">Editar Cadastro de Usuário #<?= $row->id_usuario ?></div>
    <div class="card-body">
      <form action="conf_edit_usuario.php" method="POST">
        <input name="id_usuario" type="hidden" value="<?= $row->id_usuario ?>" required>

        <div class="form-group">
          <label>Código do Usuário</label>
          <input type="text" class="form-control" value="<?= $row->id_usuario ?>" disabled>
        </div>

        <div class="form-group">
          <label>Nome Completo ou Razão Social</label>
          <input name="nome" type="text" class="form-control" value="<?= htmlspecialchars($row->nome) ?>" required autofocus>
        </div>

        <div class="form-group">
          <label>E-mail de Acesso</label>
          <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($row->email) ?>" required>
        </div>

        <div class="form-group">
          <label>Nível de Permissão (Perfil)</label>
          <select name="perfil" class="form-control" required>
            <option value="<?= htmlspecialchars($row->perfil) ?>" selected><?= htmlspecialchars($row->perfil) ?> (Atual)</option>
            <option value="Usuario">Usuario (Cliente / Casa de Festas)</option>
            <option value="Tec">Tec (Engenheiro / Técnico)</option>
            <option value="Adm">Adm (Administrador)</option>
          </select>
        </div>

        <div class="row-botoes">
          <div class="col-6">
            <a class="btn-secondary btn-block" href="usuarios.php">Cancelar</a>
          </div>
          <div class="col-6">
            <button class="btn-primary" type="submit">Salvar Alterações</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include_once './css/footer.php'; ?>
