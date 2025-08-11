<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";
$produtos = $conexao->query("SELECT id, nome, descricao, preco FROM loja_produtos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Loja - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 style="margin: 0;">Gerir Produtos da Loja</h2>
                    <a href="adicionar_produto.php" class="button">
                        <i class="fas fa-plus" style="margin-right: 0.5rem;"></i> Adicionar Produto
                    </a>
                </div>
                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Nome</th><th>Preço (Hero Coins)</th><th>Ações</th></tr></thead>
                        <tbody>
                            <?php while($prod = $produtos->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prod['nome']); ?></td>
                                <td><i class="fas fa-coins"></i> <?php echo htmlspecialchars($prod['preco']); ?></td>
                                <td class="actions">
                                   <a href="editar_produto.php?id=<?php echo $prod['id']; ?>" title="Editar"><i class="fas fa-edit"></i></a>
                                   <a href="excluir_produto.php?id=<?php echo $prod['id']; ?>" onclick="return confirm('Tem certeza?');" title="Excluir"><i class="fas fa-trash-can"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>