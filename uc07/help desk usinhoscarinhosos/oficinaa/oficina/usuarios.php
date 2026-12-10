<?php
  require_once "validador_acesso.php";
  require "../../ursinhos_cimabd/config.php";
  include_once './css/header.php';
?>

<?php if(isset($_GET['delete']) && $_GET['delete'] === 'sucesso') { ?>
  <script>alert('Usuário excluído com sucesso!');</script>
<?php } ?>

<?php if(isset($_GET['edicao']) && $_GET['edicao'] === 'sucesso') { ?>
  <script>alert('Cadastro de usuário atualizado!');</script>
<?php } ?>

<div class="container">
  <div class="card card-table">
    <div class="card-header">Gerenciamento de Contas e Acessos</div>
    <div class="card-body">
      <?php
        $sql = "SELECT * FROM usuarios ORDER BY id_usuario ASC";
        $res = $conexao->query($sql);

        if($res->num_rows > 0){
      ?>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Nome / Empresa</th>
                <th class="hide-on-small">E-mail</th>
                <th class="hide-on-small">Perfil</th>
                <th>Editar</th>
                <th>Excluir</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $res->fetch_object()){ ?>
                <tr>
                  <td><?= $row->id_usuario ?></td>
                  <td><?= htmlspecialchars($row->nome) ?></td>
                  <td class="hide-on-small"><?= htmlspecialchars($row->email) ?></td>
                  <td class="hide-on-small"><strong><?= htmlspecialchars($row->perfil) ?></strong></td>
                  <td>
                    <button class="btn-sm" onclick="location.href='edit_usuario.php?id=<?= $row->id_usuario ?>';">Editar</button>
                  </td>
                  <td>
                    <button class="btn-sm" style="background-color: #DC2626;" onclick="confirmDeletion(<?= $row->id_usuario ?>);">Excluir</button>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } ?>

      <div style="margin-top: 20px;">
        <a class="btn-secondary" href="home.php">Voltar ao Painel</a>
      </div>
    </div>
  </div>
</div>

<script>
  function confirmDeletion(id) {
      if (confirm("Você realmente deseja excluir este usuário do sistema?")) {
          window.location.href = 'deletar_usuario.php?id=' + id;
      }
  }
</script>

<?php include_once './css/footer.php'; ?>
