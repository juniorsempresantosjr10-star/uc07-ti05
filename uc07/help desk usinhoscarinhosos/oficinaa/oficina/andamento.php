<?php
  require_once "validador_acesso.php";
  require "../../ursinhos_cimabd/config.php";
  include_once './css/header.php';

  $res = $conexao->query("SELECT * FROM chamados WHERE status_chamado = 'Andamento' ORDER BY id_chamado DESC");
  $resusuarios = $conexao->query("SELECT * FROM usuarios");
?>
<div class="container">
  <div class="card card-table">
    <div class="card-header" style="border-left: 5px solid #D97706;">Relatório: Ordens de Serviço em Andamento (<?= $res->num_rows ?>)</div>
    <div class="card-body">
      <?php if($res->num_rows > 0){ ?>
        <div class="table-responsive">
          <table>
            <thead>
              <tr><th>OS</th><th>Unidade / Falha</th><th>Subsistema</th><th>Relato</th><th>Cliente</th></tr>
            </thead>
            <tbody>
              <?php while($row = $res->fetch_object()){ ?>
                <tr>
                  <td>#<?= str_pad($row->id_chamado, 4, '0', STR_PAD_LEFT) ?></td>
                  <td><?= htmlspecialchars($row->titulo) ?></td>
                  <td><?= htmlspecialchars($row->categoria) ?></td>
                  <td><?= htmlspecialchars($row->descricao) ?></td>
                  <td>
                    <?php
                      $resusuarios->data_seek(0);
                      while($u = $resusuarios->fetch_object()){
                        if($u->id_usuario == $row->id_usuario){ echo htmlspecialchars($u->nome); break; }
                      }
                    ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } else { echo "<p class='subtitulo-oficina'>Nenhuma ordem de serviço em andamento.</p>"; } ?>
      <div style="margin-top: 20px;"><a class="btn-secondary" href="relatorios.php">Voltar aos Relatórios</a></div>
    </div>
  </div>
</div>
<?php include_once './css/footer.php'; ?>
