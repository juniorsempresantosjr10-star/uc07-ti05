<?php
  require_once "validador_acesso.php";
  require "../../ursinhos_cimabd/config.php";
  include_once './css/header.php';

  $perfil_consulta = strtolower(trim($_SESSION['perfil'] ?? 'usuario'));

  if ($perfil_consulta === 'usuario' || $perfil_consulta === 'user') {
      $sql = "SELECT * FROM chamados WHERE id_usuario = {$_SESSION['id']} ORDER BY id_chamado DESC";
  } else {
      $sql = "SELECT * FROM chamados ORDER BY id_chamado DESC";
  }

  $res = $conexao->query($sql); 

  $sql = "SELECT * FROM usuarios";
  $resusuarios = $conexao->query($sql); 
?>

<div class="container">    
  <div class="card card-form">
    <div class="card-header">Bancada Técnica — Ordens de Serviço Registradas</div>
    <div class="card-body">
      
      <?php while($chamado = $res->fetch_object()){ ?>
        <div class="chamado-item">
          <div class="chamado-topo">
            <h5 class="chamado-title"><?= htmlspecialchars($chamado->titulo) ?></h5>
            <span class="badge-status"><?= htmlspecialchars($chamado->status_chamado ?? 'Aberto') ?></span>
          </div>
          
          <h6 class="categoria-tag">Subsistema: <?= htmlspecialchars($chamado->categoria) ?></h6>
          <p class="chamado-text"><strong>Relato Técnico:</strong> <?= htmlspecialchars($chamado->descricao) ?></p>

          <?php if (!empty($chamado->descricao_tecnico) || !empty($chamado->valor)) { ?>
            <div class="tecnico-box">
              <?php if (!empty($chamado->descricao_tecnico)) { ?>
                <div><strong>Parecer da Engenharia:</strong> <?= htmlspecialchars($chamado->descricao_tecnico) ?></div>
              <?php } ?>
              <?php if (!empty($chamado->valor)) { ?>
                <div><strong>Orçamento Aprovado:</strong> R$ <?= number_format($chamado->valor, 2, ',', '.') ?></div>
              <?php } ?>
            </div>
          <?php } ?>
          
          <div class="info-direita">
            <div>
              <?php 
              $idusuario = $chamado->id_usuario;
              $resusuarios->data_seek(0); 
              
              while ($usuario = $resusuarios->fetch_object()){ 
                  if ($usuario->id_usuario == $idusuario){ 
                      echo '<span class="user-tag">Solicitante / Cliente: ' . htmlspecialchars($usuario->nome) . '</span>';
                      break; 
                  }
              }
              ?>
            </div>
            <div class="os-tag">OS #<?= str_pad($chamado->id_chamado, 4, '0', STR_PAD_LEFT) ?></div>
          </div>
        </div>
      <?php } ?>
      
      <a class="btn-secondary" href="home.php">Voltar ao Painel</a>
    </div>
  </div>
</div>

<?php include_once './css/footer.php'; ?>
