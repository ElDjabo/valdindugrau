<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";
// Seleciona também a nova coluna imagem_url
$emblemas = $conexao->query("SELECT id, nome, icone_classe, imagem_url, preco FROM profile_badges ORDER BY preco ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Emblemas - Admin</title>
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
                    <h2 style="margin: 0;">Gerir Emblemas de Perfil</h2>
                    <a href="adicionar_emblema.php" class="button">
                        <i class="fas fa-plus" style="margin-right: 0.5rem;"></i> Adicionar Emblema
                    </a>
                </div>
                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Preview</th><th>Nome</th><th>Preço (Hero Coins)</th><th>Ações</th></tr></thead>
                        <tbody>
                            <?php while($badge = $emblemas->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($badge['imagem_url'])): ?>
                                        <img src="../<?php echo htmlspecialchars($badge['imagem_url']); ?>" alt="Emblema" style="width: 40px; height: 40px; border-radius: 5px;">
                                    <?php elseif (!empty($badge['icone_classe'])): ?>
                                        <i class="<?php echo htmlspecialchars($badge['icone_classe']); ?>" style="font-size: 1.5rem;"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($badge['nome']); ?></td>
                                <td><i class="fas fa-coins"></i> <?php echo htmlspecialchars($badge['preco']); ?></td>
                                <td class="actions">
                                   <a href="editar_emblema.php?id=<?php echo $badge['id']; ?>" title="Editar"><i class="fas fa-edit"></i></a>
                                   <a href="excluir_emblema.php?id=<?php echo $badge['id']; ?>" onclick="return confirm('Tem certeza?');" title="Excluir"><i class="fas fa-trash-can"></i></a>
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