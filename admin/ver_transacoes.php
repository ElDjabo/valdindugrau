<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

$registos_por_pagina = 25;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

$total_registos_query = $conexao->query("SELECT COUNT(id) as total FROM transacoes");
$total_registos = $total_registos_query->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);

$sql = "SELECT t.id, t.descricao, t.valor, t.data, u.username FROM transacoes t JOIN usuarios u ON t.usuario_id = u.id ORDER BY t.id DESC LIMIT ? OFFSET ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $registos_por_pagina, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ver Transações - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2>Todas as Transações</h2>
                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Utilizador</th>
                                <th>Descrição</th>
                                <th>Valor</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                                <td class="<?php echo $row['valor'] >= 0 ? 'income' : 'expense'; ?>">
                                    <?php echo 'R$ ' . number_format($row['valor'], 2, ',', '.'); ?>
                                </td>
                                <td><?php echo date("d/m/Y", strtotime($row['data'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <?php if ($total_paginas > 1): for ($i = 1; $i <= $total_paginas; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $pagina_atual) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script>
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });
    </script>
</body>
</html>