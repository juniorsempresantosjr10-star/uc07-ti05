<?php 
require_once "validador_acesso.php"; 
include_once './css/header.php';
$modelo_selecionado = isset($_GET['modelo']) ? htmlspecialchars($_GET['modelo']) . ' - ' : '';
?>

<div class="container">
  <div class="card card-form">
    <div class="card-header">
      Abertura de Ordem de Serviço Técnica
      <?php if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'efetuado') { ?>
        <script>alert('Ordem de serviço registrada com sucesso no sistema.')</script>
      <?php } ?>
      <?php if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'falha') { ?>
        <script>alert('Erro ao registrar a ordem de serviço. Tente novamente.')</script>
      <?php } ?>
    </div>
    <div class="card-body">
      <form action="registra_chamado.php" method="POST">
        <div class="form-group">
          <label>Identificação da Unidade e Resumo da Falha</label>
          <input name="titulo" type="text" class="form-control" value="<?= $modelo_selecionado ?>" placeholder="Ex: Ursinha Animadinha (CT-01) - Travamento no eixo do braço direito" required>
        </div>

        <div class="form-group">
          <label>Subsistema Técnico Afetado</label>
          <select name="categoria" class="form-control">
            <option>Mecânica e Servomotores (Articulações)</option>
            <option>Sistema Eletroacústico e Módulo de Voz</option>
            <option>Painel de LED e Iluminação Frontal</option>
            <option>Revestimento Externo e Estrutura Interna</option>
            <option>Placa Controladora, Sensores e Alimentação</option>
          </select>
        </div>

        <div class="form-group">
          <label>Diagnóstico Preliminar e Prazo do Evento</label>
          <textarea name="descricao" class="form-control" rows="4" placeholder="Descreva os sintomas apresentados pelo equipamento e informe a data do próximo evento para definição de prioridade..." required></textarea>
        </div>

        <div class="row-botoes">
          <div class="col-6">
            <a class="btn-secondary btn-block" href="home.php">Cancelar e Voltar</a>
          </div>
          <div class="col-6">
            <button class="btn-primary" type="submit">Emitir Ordem de Serviço</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include_once './css/footer.php'; ?>