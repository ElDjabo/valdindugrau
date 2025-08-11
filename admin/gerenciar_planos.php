<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

$feedback_message = '';
$feedback_type = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $plan_id = filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $duration_days = filter_input(INPUT_POST, 'duration_days', FILTER_VALIDATE_INT);
    $telegram_group_id = trim($_POST['telegram_group_id']);

    if ($name && $price && $duration_days && $telegram_group_id) {
        if ($plan_id) { // Editar
            $stmt = $conexao->prepare("UPDATE plans SET name=?, description=?, price=?, duration_days=?, telegram_group_id=? WHERE id=?");
            $stmt->bind_param("ssdisi", $name, $description, $price, $duration_days, $telegram_group_id, $plan_id);
        } else { // Criar
            $stmt = $conexao->prepare("INSERT INTO plans (name, description, price, duration_days, telegram_group_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdis", $name, $description, $price, $duration_days, $telegram_group_id);
        }
        if($stmt->execute()){ $feedback_message = "Plano salvo com sucesso!"; $feedback_type = 'success'; }
        else { $feedback_message = "Erro ao salvar o plano."; $feedback_type = 'error'; }
    } else { $feedback_message = "Por favor, preencha todos os campos obrigatórios."; $feedback_type = 'error'; }
}

if (isset($_GET['toggle_id'])) {
    $toggle_id = filter_input(INPUT_GET, 'toggle_id', FILTER_VALIDATE_INT);
    $current_status = $conexao->query("SELECT active FROM plans WHERE id = $toggle_id")->fetch_assoc()['active'];
    $new_status = $current_status == 1 ? 0 : 1;
    $conexao->query("UPDATE plans SET active = $new_status WHERE id = $toggle_id");
    header("location: gerenciar_planos.php");
    exit;
}

$planos = $conexao->query("SELECT * FROM plans ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Gerir Planos de Assinatura - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-star"></i> Gerir Planos de Assinatura</h2>
                <?php if ($feedback_message): ?>
                    <p class="form-wrapper <?php echo $feedback_type === 'success' ? 'success-message' : 'error-message'; ?>"><?php echo $feedback_message; ?></p>
                <?php endif; ?>
                <div class="form-wrapper">
                    <h3>Adicionar / Editar Plano</h3>
                    <form action="gerenciar_planos.php" method="post" class="login-form">
                        <input type="hidden" name="plan_id" id="plan_id">
                        <div class="input-group"><label>Nome do Plano</label><input type="text" name="name" id="name" required placeholder="Ex: Plano Ouro"></div>
                        <div class="input-group"><label>Descrição</label><textarea name="description" id="description" rows="3" placeholder="O que este plano oferece?"></textarea></div>
                        <div class="input-group"><label>Preço (R$)</label><input type="number" step="0.01" name="price" id="price" required placeholder="Ex: 49.90"></div>
                        <div class="input-group"><label>Duração (em dias)</label><input type="number" name="duration_days" id="duration_days" required placeholder="Ex: 30 para mensal"></div>
                        <div class="input-group"><label>ID do Grupo do Telegram</label><input type="text" name="telegram_group_id" id="telegram_group_id" required placeholder="Ex: -1001234567890"></div>
                        <div class="input-group actions"><button type="submit" class="button">Salvar Plano</button></div>
                    </form>
                </div>
                <h3>Planos Existentes</h3>
                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Nome</th><th>Preço</th><th>Duração</th><th>Status</th><th>Ações</th></tr></thead>
                        <tbody>
                            <?php while($plano = $planos->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($plano['name']); ?></td>
                                <td>R$ <?php echo number_format($plano['price'], 2, ',', '.'); ?></td>
                                <td><?php echo $plano['duration_days']; ?> dias</td>
                                <td><?php echo $plano['active'] ? '<span style="color:var(--green);">Ativo</span>' : '<span style="color:var(--red);">Inativo</span>'; ?></td>
                                <td class="actions">
                                   <a href="#" class="edit-btn" data-plano='<?php echo json_encode($plano, JSON_HEX_APOS); ?>'><i class="fas fa-edit"></i></a>
                                   <a href="?toggle_id=<?php echo $plano['id']; ?>"><i class="fas <?php echo $plano['active'] ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script>
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const plano = JSON.parse(this.dataset.plano);
                document.getElementById('plan_id').value = plano.id;
                document.getElementById('name').value = plano.name;
                document.getElementById('description').value = plano.description;
                document.getElementById('price').value = plano.price;
                document.getElementById('duration_days').value = plano.duration_days;
                document.getElementById('telegram_group_id').value = plano.telegram_group_id;
                window.scrollTo(0, 0);
            });
        });
    </script>
</body>
</html>