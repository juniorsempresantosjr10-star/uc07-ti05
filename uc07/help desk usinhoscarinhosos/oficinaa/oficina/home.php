<?php 
require_once "validador_acesso.php"; 
include_once './css/header.php'; 
?>

<main class="container container-wide">
  <section class="welcome">
    <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['nome']) ?></h1>
    <p>Central de Assistência Técnica Especializada em Manutenção de Animatrônicos (Linha Ursinhos Carinhosos) para Casas de Festas e Eventos Infantis.</p>
  </section>

  <div class="section-title">Unidades Homologadas para Manutenção</div>

  <section class="cards-grid">
    <div class="card-modelo">
      <div>
        <span class="badge-modelo">Modelo CT-01 | Palco Principal</span>
        <h2>Ursinha Animadinha</h2>
        <p>Revisão completa de movimentos de dança, troca de engrenagens dos braços, reparo no sistema de som e painel luminoso.</p>
      </div>
      <a href="abrir_chamado.php?modelo=Ursinha Animadinha (CT-01)" class="btn-dark">Solicitar Manutenção</a>
    </div>

    <div class="card-modelo">
      <div>
        <span class="badge-modelo">Modelo CT-02 | Recepção</span>
        <h2>Urso Amigo</h2>
        <p>Ajuste nos motores de articulação dos braços, manutenção nos sensores de presença e revisão da fiação interna.</p>
      </div>
      <a href="abrir_chamado.php?modelo=Urso Amigo (CT-02)" class="btn-dark">Solicitar Manutenção</a>
    </div>

    <div class="card-modelo">
      <div>
        <span class="badge-modelo">Modelo CT-03 | Interativo</span>
        <h2>Urso Divertido</h2>
        <p>Diagnóstico da placa eletrônica principal, substituição de baterias recarregáveis e reparo nos refletores frontais.</p>
      </div>
      <a href="abrir_chamado.php?modelo=Urso Divertido (CT-03)" class="btn-dark">Solicitar Manutenção</a>
    </div>

    <div class="card-modelo">
      <div>
        <span class="badge-modelo">Modelo CT-04 | Cenário</span>
        <h2>Urso da Sorte</h2>
        <p>Higienização e restauro da pelúcia externa, lubrificação das articulações do rosto e alinhamento mecânico geral.</p>
      </div>
      <a href="abrir_chamado.php?modelo=Urso da Sorte (CT-04)" class="btn-dark">Solicitar Manutenção</a>
    </div>
  </section>
</main>

<?php include_once './css/footer.php'; ?>