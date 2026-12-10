<?php
  require_once "validador_acesso.php";
  require "../../ursinhos_cimabd/config.php";
  include_once './css/header.php';
?>

<?php if(isset($_GET['delete']) && $_GET['delete'] === 'sucesso') { ?>
  <script>alert('Ordem de Serviço excluída com sucesso!');</script>
<?php } ?>

<?php if(isset($_GET['edicao']) && $_GET['edicao'] === 'sucesso') { ?>
  <script>alert('Ordem de Serviço atualizada com sucesso!');</script>
<?php } ?>

<div class="container">
  <div class="card card-table">
    <div class="card-header">Gerenciamento Técnico de Ordens de Serviço</div>
    <div class="card-body">
      <?php
        $sql = "SELECT * FROM chamados ORDER BY id_chamado DESC";
        $res = $conexao->query($sql);

        $sql = "SELECT * FROM usuarios";
        $resusuarios = $conexao->query($sql);

        if($res->num_rows > 0){
      ?>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>OS</th>
                <th>Unidade / Falha</th>
                <th class="hide-on-small">Subsistema</th>
                <th class="hide-on-small">Relato do Cliente</th>
                <th class="hide-on-small">Parecer Técnico</th>
                <th>Status</th>
                <th class="hide-on-small">Orçamento</th>
                <th class="hide-on-small">Cliente</th>
                <th>Editar</th>
                <th>Excluir</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $res->fetch_object()){ ?>
                <tr>
                  <td>#<?= str_pad($row->id_chamado, 4, '0', STR_PAD_LEFT) ?></td>
                  <td><?= htmlspecialchars($row->titulo) ?></td>
                  <td class="hide-on-small"><?= htmlspecialchars($row->categoria) ?></td>
                  <td class="hide-on-small"><?= htmlspecialchars($row->descricao) ?></td>
                  <td class="hide-on-small"><?= htmlspecialchars($row->descricao_tecnico ?? '') ?></td>
                  <td><strong><?= htmlspecialchars($row->status_chamado ?? 'Aberto') ?></strong></td>                    
                  <td class="hide-on-small">
                    <?= !empty($row->valor) ? 'R$ ' . number_format($row->valor, 2, ',', '.') : '-' ?>
                  </td>                    
                  <?php
                    $idusuario = $row->id_usuario;
                    $resusuarios->data_seek(0);
                    $nome_usuario = '';
                    while ($user = $resusuarios->fetch_object()){
                        if ($user->id_usuario == $idusuario){
                            $nome_usuario = $user->nome;
                            break;
                        }
                    }
                  ?>
                  <td class="hide-on-small"><?= htmlspecialchars($nome_usuario) ?></td>
                  <td>
                    <button class="btn-sm" onclick="location.href='edit_chamado.php?id=<?= $row->id_chamado ?>';">Editar</button>
                  </td>
                  <td>
                    <button class="btn-sm" style="background-color: #DC2626;" onclick="confirmDeletion(<?= $row->id_chamado ?>);">Excluir</button>
                  </td>
                </tr>        
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } else { ?>
        <p class="subtitulo-oficina">Nenhuma ordem de serviço registrada no sistema.</p>
      <?php } ?>
      
      <div style="margin-top: 20px;">
        <a class="btn-secondary" href="home.php">Voltar ao Painel</a>
      </div>
    </div>
  </div>
</div>

<script>
  function confirmDeletion(id) {
      if (confirm("Você realmente deseja excluir esta Ordem de Serviço?")) {
          window.location.href = 'deletar_chamado.php?id=' + id;
      }
  }
</script>

<?php include_once './css/footer.php'; ?>
