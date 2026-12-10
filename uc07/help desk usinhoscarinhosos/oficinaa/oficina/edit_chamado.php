<?php
require_once "validador_acesso.php";
require_once "../../ursinhos_cimabd/config.php";
include_once './css/header.php';

$id = (int) ($_GET['id'] ?? 0);
$sql = "SELECT * FROM chamados WHERE id_chamado = {$id}";
$res = $conexao->query($sql);
$row = $res->fetch_object();
?>

<div class="container">
  <div class="card card-form">
    <div class="card-header">Ordem de Serviço #<?= str_pad($row->id_chamado, 4, '0', STR_PAD_LEFT) ?></div>
    <div class="card-body">
      <form action="conf_edit_chamado.php" method="POST">
        <input name="id_chamado" type="hidden" value="<?= $row->id_chamado ?>" required>

        <div class="form-group">
          <label>Identificação da Unidade e Falha</label>
          <input name="titulo" type="text" class="form-control" value="<?= htmlspecialchars($row->titulo) ?>" required autofocus>
        </div>

        <div class="row-dupla form-group">
          <div class="col-6">
            <label>Subsistema Técnico</label>
            <select name="categoria" class="form-control" required>
              <option value="<?= htmlspecialchars($row->categoria) ?>" selected><?= htmlspecialchars($row->categoria) ?></option>
              <option>Mecânica e Servomotores (Articulações)</option>
              <option>Sistema Eletroacústico e Módulo de Voz</option>
              <option>Painel de LED e Iluminação Frontal</option>
              <option>Revestimento Externo e Estrutura Interna</option>
              <option>Placa Controladora, Sensores e Alimentação</option>
            </select>
          </div>

          <div class="col-6">
            <label>Status da Manutenção</label>
            <select name="status" class="form-control" required>
              <option value="<?= htmlspecialchars($row->status_chamado ?? 'Aberto') ?>" selected>
                <?= htmlspecialchars($row->status_chamado ?? 'Aberto') ?> (Atual)
              </option>
              <option value="Aberto">Aberto</option>
              <option value="Andamento">Em andamento</option>
              <option value="Finalizado">Finalizado</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>Relato do Cliente</label>
          <textarea name="descricao" class="form-control" rows="3" disabled><?= htmlspecialchars(trim($row->descricao)) ?></textarea>
        </div>

        <div class="form-group">
          <label>Parecer Técnico da Engenharia</label>
          <textarea name="descricaotecnico" class="form-control" rows="3" required><?= htmlspecialchars(trim($row->descricao_tecnico ?? '')) ?></textarea>
        </div>

        <div class="form-group">
          <label>Orçamento / Valor do Reparo (R$)</label>
          <input name="valor" type="text" class="form-control" value="<?= htmlspecialchars($row->valor ?? '') ?>" placeholder="Ex: 350.00" required>
        </div>

        <div class="row-botoes">
          <div class="col-6">
            <a class="btn-secondary btn-block" href="editar_chamado.php">Cancelar</a>
          </div>
          <div class="col-6">
            <button class="btn-primary" type="submit">Salvar Atualização</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include_once './css/footer.php'; ?>
