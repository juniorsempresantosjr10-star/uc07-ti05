<?php
require_once 'includes/protege_rota.php';
include 'includes/header.php';
?>

<main class="conteudo-principal" style="padding: 50px 20px; mini-height: 75vh;">
    <section class="conteudo-principal" style="max-width: 900px; margin: 0 auto;">
        <div class="cabecalho-form" style="text-align: left;">
            <h2>bem-vindo(a), <?php echo $_SESSION['usuario_nome']; ?>!</h2>
            <p>Você esta autenticado como:
                <strong><?php echo htmlspecialchars($_SESSION['usuario_email']); ?></strong>
            </p>
        </div>
        <div class= "alerta alerta-sucesso" style="text-align: left;">
            sessão ativa, com sucesso! esta pagina esta protegida. <br> <code>includes/protege_rota.php</code> <br> <code>includes/header.php</code>
        </div>
        <div style="display: flex; gap: 15px; flex-wrap; margin-top: 20px;">
            <a href="index.php#campanhas" class="btn-sustentavel">Campanhas ativas</a>
            <a href="action/auth_logout.php" class="link-entrar" style="padding: 12px 20px;">Sair da conta</a>
        </div>
    </section>
</main>

<?php
include_once 'includes/footer.php';
?>