<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";
$user_id = $_SESSION['id'];

// Busca a assinatura ativa do utilizador, se houver
$user_plan_id = null;
$sub_query = $conexao->prepare("SELECT plan_id FROM subscriptions WHERE user_id = ? AND status = 'active' AND expiration_date > NOW()");
$sub_query->bind_param("i", $user_id);
$sub_query->execute();
$sub_result = $sub_query->get_result()->fetch_assoc();
if ($sub_result) {
    $user_plan_id = $sub_result['plan_id'];
}
$sub_query->close();

// Busca todos os métodos, juntamente com o nome do plano necessário
$metodos_query = $conexao->query("
    SELECT m.id, m.titulo, m.resumo, p.name as plan_name, p.id as plan_id
    FROM metodos m
    JOIN plans p ON m.plan_id_necessario = p.id
    ORDER BY m.data_publicacao DESC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Métodos Exclusivos - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .methods-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .method-card { background: var(--card-dark); border-radius: 0.75rem; padding: 2rem; display: flex; flex-direction: column; border-left: 4px solid var(--primary-color); transition: all 0.3s ease; }
        .method-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
        .method-card h3 { margin-top: 0; font-size: 1.4rem; color: var(--text-light); }
        .method-card .required-plan { font-size: 0.9rem; font-weight: bold; color: var(--primary-color-light); margin-bottom: 1rem; }
        .method-card p { color: var(--text-secondary); flex-grow: 1; margin-bottom: 1.5rem; }
        .method-card .button { width: 100%; }
        .method-card.locked { border-left-color: #6c757d; opacity: 0.8; }
        .method-card.locked h3 { color: var(--text-secondary); }
        .method-card.locked .button { background-color: var(--gold); color: var(--background-dark); font-weight: bold; }
        .method-card.locked:hover { opacity: 1; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <h2 style="text-align: center; font-size: 2.5rem;"><i class="fas fa-book-reader"></i> Biblioteca de Métodos</h2>
        <p style="text-align: center; color: var(--text-secondary); margin-top: -1rem; margin-bottom: 3rem;">
            Aceda a guias e estratégias exclusivas para assinantes.
        </p>

        <div class="methods-grid">
            <?php if ($metodos_query->num_rows > 0): ?>
                <?php while($metodo = $metodos_query->fetch_assoc()): 
                    $has_access = ($user_plan_id !== null && $user_plan_id >= $metodo['plan_id']);
                ?>
                    <div class="method-card <?php echo !$has_access ? 'locked' : ''; ?>">
                        <h3>
                            <?php if (!$has_access): ?>
                                <i class="fas fa-lock" style="font-size: 1.2rem; opacity: 0.7; margin-right: 0.5rem;"></i>
                            <?php endif; ?>
                            <?php echo htmlspecialchars($metodo['titulo']); ?>
                        </h3>
                        <div class="required-plan">Exclusivo para: <?php echo htmlspecialchars($metodo['plan_name']); ?></div>
                        <p><?php echo htmlspecialchars($metodo['resumo']); ?></p>
                        
                        <?php if ($has_access): ?>
                            <a href="ver_metodo.php?id=<?php echo $metodo['id']; ?>" class="button">Ler o Método Completo</a>
                        <?php else: ?>
                            <a href="planos.php" class="button">Assine para Desbloquear</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; color: var(--text-secondary);">Nenhum método foi publicado ainda.</p>
            <?php endif; ?>
        </div>
    </main>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    
    <script src="./js/menu.js"></script>
    </body>
</html>