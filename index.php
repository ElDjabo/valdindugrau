<?php
session_start();
// Se o utilizador já estiver logado, redireciona para o painel principal
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: painel.php");
    exit;
}

// --- LIGAÇÃO À BASE DE DADOS PARA BUSCAR O CONTEÚDO ---
require_once "config.php";
$result = $conexao->query("SELECT section_key, content_value FROM landing_page_content");
$content = [];
while($row = $result->fetch_assoc()) {
    // Cria um array associativo com os textos (ex: $content['hero_title'])
    $content[$row['section_key']] = $row['content_value'];
}
$conexao->close();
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
            <a href="#"><img src="https://i.imgur.com/6HTHCxL.png" alt="Logo Hero Métodos"></a>
        </div>
        <nav class="nav-buttons">
            <a href="login.php" class="button button-secondary">Login</a>
            <a href="cadastro.php" class="button button-primary">Criar Conta</a>
        </nav>
    </header>

    <main>
        <section class="hero-section container">
            <div class="hero-text">
                <h1><?php echo htmlspecialchars($content['hero_title'] ?? 'Controle Suas Finanças, Domine o Jogo.'); ?></h1>
                <p class="subtitle">
                    <?php echo htmlspecialchars($content['hero_subtitle'] ?? 'A Hero Métodos é a plataforma definitiva para gerir as suas finanças...'); ?>
                </p>
                <div class="hero-buttons">
                    <a href="cadastro.php" class="button cta-button">Comece Agora</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://i.ibb.co/hx57tjNV/hero.png" alt="Dashboard da Hero Métodos">
            </div>
        </section>

        <section class="stats-section fade-in-section">
            <div class="container stats-grid">
                <div class="stat-item">
                    <h3>+5.000</h3>
                    <p>Heróis Financeiros</p>
                </div>
                <div class="stat-item">
                    <h3>+100.000</h3>
                    <p>Transações Registadas</p>
                </div>
                <div class="stat-item">
                    <h3>4.9/5</h3>
                    <p>Avaliação Média</p>
                </div>
                <div class="stat-item">
                    <h3>+R$ 1M</h3>
                    <p>Geridos na Plataforma</p>
                </div>
            </div>
        </section>

        <section id="features" class="features-section container fade-in-section">
            <h2 class="section-title">Tudo o que Precisa num Só Lugar</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-wallet"></i></div>
                    <h3><?php echo htmlspecialchars($content['feature_1_title'] ?? 'Gestão Financeira Completa'); ?></h3>
                    <p><?php echo htmlspecialchars($content['feature_1_text'] ?? 'Registe as suas entradas e saídas...'); ?></p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-calculator"></i></div>
                    <h3><?php echo htmlspecialchars($content['feature_2_title'] ?? 'Ferramentas Estratégicas'); ?></h3>
                    <p><?php echo htmlspecialchars($content['feature_2_text'] ?? 'Utilize as nossas calculadoras avançadas...'); ?></p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-store"></i></div>
                    <h3><?php echo htmlspecialchars($content['feature_3_title'] ?? 'Loja e Mercado'); ?></h3>
                    <p><?php echo htmlspecialchars($content['feature_3_text'] ?? 'Ganhe Hero Coins, compre itens...'); ?></p>
                </div>
            </div>
        </section>

        <section id="faq" class="faq-section container fade-in-section">
            <h2 class="section-title">Perguntas Frequentes</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">A Hero Métodos é gratuita?</div>
                    <div class="faq-answer">
                        <p>Sim! O registo e as funcionalidades principais de gestão financeira são totalmente gratuitos. Oferecemos a compra de Hero Coins para aceder a ferramentas avançadas e itens na loja, mas o núcleo da plataforma é grátis para sempre.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Os meus dados financeiros estão seguros?</div>
                    <div class="faq-answer">
                        <p>A segurança dos seus dados é a nossa maior prioridade. Utilizamos as melhores práticas de encriptação e segurança para garantir que as suas informações financeiras estão protegidas e são confidenciais.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">O que são Hero Coins?</div>
                    <div class="faq-answer">
                        <p>Hero Coins são a moeda virtual da nossa plataforma. Você pode ganhá-las através de bónus, jogos e conquistas, ou comprá-las. Elas são usadas para aceder às nossas calculadoras estratégicas, comprar itens na loja e participar no mercado de utilizadores.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="final-cta-section container fade-in-section">
            <h2>Pronto para se Tornar um Herói Financeiro?</h2>
            <p>Junte-se a milhares de utilizadores que estão a transformar as suas vidas financeiras.</p>
            <a href="cadastro.php" class="button cta-button">Criar Conta Grátis</a>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
        </div>
    </footer>
    
    <div id="activity-toast-container"></div>
    
    <script src="./js/landing.js"></script>

</body>
</html>