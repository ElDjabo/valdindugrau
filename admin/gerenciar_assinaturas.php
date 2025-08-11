<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// --- LÓGICA DE FILTROS, PESQUISA E PAGINAÇÃO ---
$registos_por_pagina = 15;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

$where_clauses = [];
$params = [];
$param_types = '';
$query_string = ''; 

// Filtro por status
$status_filter = $_GET['status'] ?? '';
if (!empty($status_filter) && in_array($status_filter, ['active', 'expired', 'pending', 'canceled'])) {
    $where_clauses[] = "s.status = ?";
    $params[] = $status_filter;
    $param_types .= 's';
    $query_string .= '&status=' . urlencode($status_filter);
}

// Pesquisa por nome de utilizador
$search_query = $_GET['search'] ?? '';
if (!empty($search_query)) {
    $where_clauses[] = "u.username LIKE ?";
    $search_param = "%" . $search_query . "%";
    $params[] = $search_param;
    $param_types .= 's';
    $query_string .= '&search=' . urlencode($search_query);
}

$sql_where = count($where_clauses) > 0 ? "WHERE " . implode(' AND ', $where_clauses) : "";

// Conta o total de registos com os filtros
$sql_count = "SELECT COUNT(s.id) as total FROM subscriptions s JOIN usuarios u ON s.user_id = u.id $sql_where";
$stmt_count = $conexao->prepare($sql_count);
if (!empty($params)) {
    $stmt_count->bind_param($param_types, ...$params);
}
$stmt_count->execute();
$total_registos = $stmt_count->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);
$stmt_count->close();

// Busca as assinaturas da página atual
$sql = "SELECT s.id, s.status, s.start_date, s.expiration_date, u.username as user_name, p.name as plan_name 
        FROM subscriptions s
        JOIN usuarios u ON s.user_id = u.id
        JOIN plans p ON s.plan_id = p.id
        $sql_where ORDER BY s.start_date DESC LIMIT ? OFFSET ?";

$params_with_pagination = $params;
$params_with_pagination[] = $registos_por_pagina;
$params_with_pagination[] = $offset;
$param_types_with_pagination = $param_types . 'ii';

$stmt = $conexao->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($param_types_with_pagination, ...$params_with_pagination);
} else {
    $stmt->bind_param("ii", $registos_por_pagina, $offset);
}
$stmt->execute();
$assinaturas = $stmt->get_result();

// Busca utilizadores e planos para os formulários
$all_users = $conexao->query("SELECT id, username FROM usuarios ORDER BY username ASC");
$all_plans = $conexao->query("SELECT id, name FROM plans WHERE active = 1 ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Gerir Assinantes - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-user-check"></i> Gerir Assinantes</h2>
                
                <div class="form-wrapper" style="max-width: none; margin-bottom: 2rem;">
                    <h3>Adicionar Assinatura Manualmente</h3>
                    <form action="processa_assinatura.php?action=add_subscription" method="post" class="login-form" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                        <div class="input-group" style="flex: 1 1 200px; margin: 0;">
                            <label>Utilizador</label>
                            <select name="user_id" required>
                                <option value="">Selecione um utilizador</option>
                                <?php while($user = $all_users->fetch_assoc()): ?>
                                    <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="input-group" style="flex: 1 1 200px; margin: 0;">
                            <label>Plano</label>
                            <select name="plan_id" required>
                                <option value="">Selecione um plano</option>
                                <?php while($plan = $all_plans->fetch_assoc()): ?>
                                    <option value="<?php echo $plan['id']; ?>"><?php echo htmlspecialchars($plan['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="actions" style="margin-top: 1.5rem; flex-basis: 100%;">
                            <button type="submit" class="button">Adicionar Assinatura</button>
                        </div>
                    </form>
                </div>

                <div class="form-wrapper" style="max-width: none; margin-bottom: 2rem;">
                    <h3>Filtrar Assinantes</h3>
                    <form action="gerenciar_assinaturas.php" method="get" class="login-form" style="display: flex; gap: 1rem; align-items: center;">
                        <div class="input-group" style="flex-grow: 1; margin: 0;"><input type="text" name="search" placeholder="Pesquisar por nome de utilizador..." value="<?php echo htmlspecialchars($search_query); ?>"></div>
                        <div class="input-group" style="flex-grow: 1; margin: 0;">
                            <select name="status">
                                <option value="">Todos os Status</option>
                                <option value="active" <?php if($status_filter == 'active') echo 'selected'; ?>>Ativas</option>
                                <option value="pending" <?php if($status_filter == 'pending') echo 'selected'; ?>>Pendentes</option>
                                <option value="expired" <?php if($status_filter == 'expired') echo 'selected'; ?>>Expiradas</option>
                                <option value="canceled" <?php if($status_filter == 'canceled') echo 'selected'; ?>>Canceladas</option>
                            </select>
                        </div>
                        <div class="actions" style="margin: 0;"><button type="submit" class="button">Filtrar</button><a href="gerenciar_assinaturas.php" class="button cancel">Limpar</a></div>
                    </form>
                </div>

                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Utilizador</th><th>Plano</th><th>Início</th><th>Expira em</th><th>Status</th><th>Ações</th></tr></thead>
                        <tbody>
                            <?php if ($assinaturas->num_rows > 0): ?>
                                <?php while($sub = $assinaturas->fetch_assoc()): 
                                    $status_class = '';
                                    switch($sub['status']){
                                        case 'active': $status_class = 'income'; break;
                                        case 'expired': case 'canceled': $status_class = 'expense'; break;
                                    }
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($sub['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['plan_name']); ?></td>
                                    <td><?php echo date("d/m/Y", strtotime($sub['start_date'])); ?></td>
                                    <td><?php echo date("d/m/Y", strtotime($sub['expiration_date'])); ?></td>
                                    <td class="<?php echo $status_class; ?>"><?php echo ucfirst($sub['status']); ?></td>
                                    <td class="actions">
                                        <?php if ($sub['status'] === 'pending'): ?><a href="processa_assinatura.php?action=activate&id=<?php echo $sub['id']; ?>" onclick="return confirm('Ativar esta assinatura manualmente?')" title="Ativar"><i class="fas fa-check-circle"></i></a><?php endif; ?>
                                        <?php if ($sub['status'] === 'active'): ?><a href="processa_assinatura.php?action=add_days&id=<?php echo $sub['id']; ?>&days=7" onclick="return confirm('Adicionar 7 dias a esta assinatura?')" title="Adicionar 7 Dias"><i class="fas fa-plus-circle"></i></a><a href="processa_assinatura.php?action=cancel&id=<?php echo $sub['id']; ?>" onclick="return confirm('Cancelar esta assinatura?')" title="Cancelar"><i class="fas fa-times-circle"></i></a><?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align: center;">Nenhuma assinatura encontrada com os filtros atuais.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    <?php if ($total_paginas > 1): ?>
                        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo $query_string; ?>" class="<?php echo ($i == $pagina_atual) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
</body>
</html>