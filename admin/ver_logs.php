<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";

// --- LÓGICA DE FILTROS E PAGINAÇÃO ---
$registos_por_pagina = 20;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

// Filtros
$filtro_admin = filter_input(INPUT_GET, 'admin_username', FILTER_SANITIZE_SPECIAL_CHARS);
$filtro_acao = filter_input(INPUT_GET, 'acao', FILTER_SANITIZE_SPECIAL_CHARS);

$sql_where = "";
$params = [];
$param_types = "";

if (!empty($filtro_admin)) {
    $sql_where .= " WHERE admin_username LIKE ?";
    $params[] = "%" . $filtro_admin . "%";
    $param_types .= "s";
}
if (!empty($filtro_acao)) {
    $sql_where .= (empty($sql_where) ? " WHERE" : " AND") . " acao = ?";
    $params[] = $filtro_acao;
    $param_types .= "s";
}

// Contar total de registos com filtros
$total_registos_query = $conexao->prepare("SELECT COUNT(id) as total FROM admin_logs" . $sql_where);
if (!empty($params)) {
    $total_registos_query->bind_param($param_types, ...$params);
}
$total_registos_query->execute();
$total_registos = $total_registos_query->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);

// Buscar registos da página atual com filtros
$sql = "SELECT admin_username, acao, detalhes, data_hora FROM admin_logs" . $sql_where . " ORDER BY id DESC LIMIT ? OFFSET ?";
$params[] = $registos_por_pagina;
$params[] = $offset;
$param_types .= "ii";

$stmt = $conexao->prepare($sql);
$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$logs = $stmt->get_result();

// Buscar todos os tipos de ações para o dropdown do filtro
$acoes_disponiveis = $conexao->query("SELECT DISTINCT acao FROM admin_logs ORDER BY acao ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atividade dos Admins - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-history"></i> Atividade dos Administradores</h2>

                <div class="form-wrapper" style="max-width: none; margin-bottom: 2rem;">
                    <form method="get" action="ver_logs.php" class="login-form" style="display: flex; gap: 1rem; align-items: flex-end;">
                        <div class="input-group" style="flex: 1;"><label>Filtrar por Admin</label><input type="text" name="admin_username" value="<?php echo htmlspecialchars($filtro_admin ?? ''); ?>"></div>
                        <div class="input-group" style="flex: 1;"><label>Filtrar por Ação</label>
                            <select name="acao">
                                <option value="">Todas as Ações</option>
                                <?php while($acao = $acoes_disponiveis->fetch_assoc()): ?>
                                    <option value="<?php echo $acao['acao']; ?>" <?php if($filtro_acao == $acao['acao']) echo 'selected'; ?>><?php echo str_replace('_', ' ', $acao['acao']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="actions" style="margin: 0;"><button type="submit" class="button" style="height: 50px;">Filtrar</button></div>
                    </form>
                </div>

                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Admin</th><th>Ação</th><th>Detalhes</th><th>Data e Hora</th></tr></thead>
                        <tbody>
                            <?php while($log = $logs->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($log['admin_username']); ?></td>
                                <td><?php echo str_replace('_', ' ', htmlspecialchars($log['acao'])); ?></td>
                                <td><?php echo htmlspecialchars($log['detalhes']); ?></td>
                                <td><?php echo date("d/m/Y H:i:s", strtotime($log['data_hora'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="pagination">
                    <?php if ($total_paginas > 1): for ($i = 1; $i <= $total_paginas; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&admin_username=<?php echo urlencode($filtro_admin); ?>&acao=<?php echo urlencode($filtro_acao); ?>" class="<?php echo ($i == $pagina_atual) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>