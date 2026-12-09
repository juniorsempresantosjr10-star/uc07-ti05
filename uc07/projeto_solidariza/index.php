<?php
  require_once 'config/conexao.php';
 $campanhas = [];
 $erroCarregamento = false;

 try{

    $sql = "SELECT id, titulo, descricao, status
            FROM  campanhas
            WHERE status = 'ativa'
            ORDER BY id DESC";


    $stmt = $pdo->query($sql);

    $campanhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
    echo '<pre>';
    print_r($camapanhas);
    echo '</pre>';
    exit;
    */

 }catch(PDOException $erro){
    error_log('Erro ao carregar campanhas: '.$erro->getMessage());
    $erroCarregamento = true;
 }
  include_once 'includes/header.php';
?>

<main class="conteudo-principal">
    <section class="hero-section">
      <div class="hero-textos">
           <h2>A Solidaridade move o mundo, faça parte ciclo</h2>
           <p>conectando quem deseja com as campamhas de arrecadação que mais precisam. doe roupas, móveis, alimentos e tempo</p>

        <div class="hero-botoes">
            <a href="cadastrar.php" class="btn-sustentavel btn-grande">Cadastrar</a>
            <a href="campanhas.php" class="btn-secundario btn-grande">Ver campanhas</a>
        </div>
      </div> 
        <div class="hero-imagem">
            <img src="./assets/img/Solidariza_.png" width="600" height="400" alt="Imagem de solidariedade">
        </div>
    </section>

    <section class="como-funciona">
        <h3>como funciona</h3>
        <div class="cards-passos">
            <div class="card">
                <h4>1. Cadastre-se</h4>
                <p>Crie uma conta informando seu cep, nós organizamos a logistica para voce</p>
            </div>
            <div class="card">
                <h4>2. Faça sua doação</h4>
                <p>doe roupas, móveis, alimentos e tempo para contribuir com as causas que você acredita.</p>
            </div>
            <div class="card">
                <h4>3. acompanhe o impacto</h4>
                <p>Veja como suas doações estão fazendo a diferença e acompanhe o progresso das campanhas que você apoiou.</p>
            </div>

        </div>
        <p>O Projeto Solidariza é uma iniciativa que visa conectar doadores e causas sociais, promovendo a solidariedade e o apoio mútuo. Acreditamos que pequenas ações podem gerar grandes impactos na vida das pessoas.</p>
    </section>

    <section id= "campanhas" class="vitrine-campanhas">
        <div class="cabecalho-secao">
            <h3>Campanhas Ativas</h3>
            <p>Escolha a causa e faça hoje mesmo</p>
        </div>

        <?php if($erroCarregamento): ?>
            <div class="alerta-erro">
                nao foi possível carregar as campanhas no momento. Por favor, tente novamente mais tarde.
            </div>
        <?php elseif(empty($campanhas)): ?>
            <div class="estado-vazio">
                Nenhuma campanha ativa no momento. Por favor, volte mais tarde.
            </div>
        <?php else: ?>

            <div class="grid-campanhas">

                <?php foreach($campanhas as $campanha): ?>
                    <article class="card-campanha">
                        <span class="bagde-status ativa">

                            <?php echo htmlspecialchars(ucfirst($campanha['status'])); ?>

                        </span>

                        <h4><?php echo htmlspecialchars($campanha['titulo']); ?></h4>
                        <p class="descricao-campanha">
                            <?php echo htmlspecialchars($campanha['descricao']); ?>
                        </p>
                        <div class="rodape-card">

                            <a href="doar.php?campanha_id=<?php echo (int)$campanha['id']; ?>" class="btn-sustentavel btn-bloco">Doar</a>

                        </div>
                    </article>
                <?php endforeach; ?>


            </div>

       <?php endif; ?>     

        
    </section>
</main>

<?php
include 'includes/footer.php';
?>