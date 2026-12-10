<?php
require_once "validador_acesso.php";
require_once "../../ursinhos_cimabd/config.php";
include_once './css/header.php';

$totalAbertos = 0; 
$totalAndamento = 0; 
$totalFinalizados = 0; 

$res = $conexao->query("SELECT status_chamado FROM chamados"); 
if ($res) { 
  while ($row = $res->fetch_assoc()) { 
    switch ($row['status_chamado']) { 
      case 'Aberto': $totalAbertos++; break; 
      case 'Andamento': $totalAndamento++; break; 
      case 'Finalizado': $totalFinalizados++; break; 
    } 
  } 
}
?>

<main class="container container-wide">
  <div class="section-title">Relatórios de Operação — Bancada Técnica</div>

  <section class="cards-grid">
    <div class="card-modelo" style="border-top: 4px solid #DC2626;">
      <div>
        <span class="badge-modelo" style="background-color: #FEF2F2; color: #B91C1C; border-color: #FECACA;">Fila de Entrada</span>
        <h2>Ordens Abertas (<?= $totalAbertos ?>)</h2>
        <p>Equipamentos aguardando triagem inicial e diagnóstico da equipe de engenharia.</p>
      </div>
      <a href="abertos.php" class="btn-dark">Visualizar Lista</a>
    </div>

    <div class="card-modelo" style="border-top: 4px solid #D97706;">
      <div>
        <span class="badge-modelo" style="background-color: #FFFBEB; color: #B45309; border-color: #FDE68A;">Em Bancada</span>
        <h2>Em Andamento (<?= $totalAndamento ?>)</h2>
        <p>Unidades atualmente em processo de reparo mecânico, eletrônico ou testes de bancada.</p>
      </div>
      <a href="andamento.php" class="btn-dark">Visualizar Lista</a>
    </div>

    <div class="card-modelo" style="border-top: 4px solid #15803D;">
      <div>
        <span class="badge-modelo" style="background-color: #F0FDF4; color: #15803D; border-color: #BBF7D0;">Concluídos</span>
        <h2>Finalizados (<?= $totalFinalizados ?>)</h2>
        <p>Ordens de serviço concluídas, testadas e liberadas para devolução aos clientes.</p>
      </div>
      <a href="finalizado.php" class="btn-dark">Visualizar Lista</a>
    </div>
  </section>

  <div style="margin-top: 28px;">
    <a class="btn-secondary" href="home.php">Voltar ao Painel</a>
  </div>
</main>

<?php include_once './css/footer.php'; ?>
