<?php
session_start();
// Se o utilizador já estiver logado, redireciona para o painel
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: painel.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo à Hero Métodos - Controle Suas Finanças, Domine o Jogo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/landing.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <header class="landing-header container">
        <div class="logo">
            <a href="landing.php"><img src="https://i.imgur.com/6HTHCxL.png" alt="Logo Hero Métodos"></a>
        </div>
        <nav class="nav-buttons">
            <a href="index.php" class="button button-secondary">Login</a>
            <a href="cadastro.php" class="button">Criar Conta</a>
        </nav>
    </header>

    <main>
        <section class="hero-section container">
            <h1>Controle Suas Finanças, Domine o Jogo.</h1>
            <p>
                A Hero Métodos é a plataforma definitiva para gerir as suas finanças pessoais de forma inteligente, enquanto se diverte com um sistema de jogo, emblemas e um mercado vibrante.
            </p>
            <a href="cadastro.php" class="button cta-button">Crie sua Conta Grátis</a>
        </section>

        <section class="features-section container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-wallet"></i></div>
                    <h3>Gestão Financeira Completa</h3>
                    <p>Registe as suas entradas e saídas, analise os seus gastos com gráficos e exporte os seus dados. Assuma o controlo total do seu dinheiro.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-calculator"></i></div>
                    <h3>Ferramentas Estratégicas</h3>
                    <p>Utilize as nossas calculadoras avançadas de Dutching, Lay, Surebet e mais para tomar decisões mais inteligentes nas suas apostas.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-store"></i></div>
                    <h3>Loja e Mercado de Utilizadores</h3>
                    <p>Ganhe Hero Coins, compre itens e emblemas exclusivos na nossa loja e negoceie com outros utilizadores no nosso mercado dinâmico.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 🐀𷀼/p>
        </div>
    </footer>

</body>
</html>