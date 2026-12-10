<?php
  require_once "validador_acesso.php";
  require "../../ursinhos_cimabd/config.php";
  include_once './css/header.php';
?>

<div class="container">
  <div class="card card-table">
    <div class="card-header">Aprovação de Perfis Técnicos e Administrativos</div>
    <div class="card-body">
      <?php
        if(isset($_GET['usuario']) && $_GET['usuario'] == 'adm') echo "<script>alert('Usuário aprovado como Administrador.');</script>";
        if(isset($_GET['usuario']) && $_GET['usuario'] == 'tec') echo "<script>alert('Usuário aprovado como Técnico.');</script>";
        if(isset($_GET['usuario']) && $_GET['usuario'] == 'usuario') echo "<script>alert('Usuário definido como Cliente padrão.');</script>";

        $sql = "SELECT * FROM usuarios WHERE perfil = 'Administrador' OR perfil = 'Tecnico'";
        $res = $conexao->query($sql);

        if($res->num_rows > 0){
      ?>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Perfil Solicitado</th>
                <th>Decisão</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $res->fetch_object()){ ?>
                <tr>
                  <td><?= $row->id_usuario ?></td>
                  <td><?= htmlspecialchars($row->nome) ?></td>
                  <td><?= htmlspecialchars($row->email) ?></td>
                  <td><?= htmlspecialchars($row->perfil) ?></td>
                  <td>
                    <?php $tipo = ($row->perfil == 'Administrador') ? 'simA' : 'simT'; ?>
                    <button class="btn-sm" onclick="location.href='autorizacao.php?id=<?= $row->id_usuario ?>&autorizar=<?= $tipo ?>';">Aprovar</button>
                    <button class="btn-sm" style="background-color: #DC2626;" onclick="location.href='autorizacao.php?id=<?= $row->id_usuario ?>&autorizar=nao';">Recusar</button>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } else { ?>
        <p class="subtitulo-oficina">Nenhuma solicitação pendente de aprovação.</p>
      <?php } ?>

      <div style="margin-top: 20px;">
        <a class="btn-secondary" href="home.php">Voltar ao Painel</a>
      </div>
    </div>
  </div>
</div>

<?php include_once './css/footer.php'; ?>
