<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: index.php"); exit; }

$config_success = $_SESSION['config_success'] ?? null;
$password_error = $_SESSION['password_error'] ?? null;
unset($_SESSION['config_success'], $_SESSION['password_error']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" /> <title>Meu Perfil - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#8A2BE2">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/perfil.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container profile-page">
        <nav class="profile-tabs">
            <a href="#overview" class="tab-link active" data-tab="overview"><i class="fas fa-user-circle"></i> Visão Geral</a>
            <a href="#badges" class="tab-link" data-tab="badges"><i class="fas fa-ribbon"></i> Meus Emblemas</a>
            <a href="#achievements" class="tab-link" data-tab="achievements"><i class="fas fa-trophy"></i> Conquistas</a>
            <a href="#settings" class="tab-link" data-tab="settings"><i class="fas fa-sliders-h"></i> Configurações</a>
        </nav>

        <div class="tab-content">
            <div id="overview" class="tab-pane active">
                <section class="profile-section" id="subscription-info-container" style="margin-bottom: 1.5rem; display: none;"></section>
                <section class="profile-section" id="profile-overview-container"></section>
            </div>
            
            <div id="badges" class="tab-pane">
                <section class="profile-section">
                    <h2 class="section-header"><i class="fas fa-award"></i> Meus Emblemas</h2>
                    <p class="section-subtitle">Selecione um emblema para exibir ao lado do seu nome.</p>
                    <div class="badges-grid" id="my-badges-grid"></div>
                </section>
            </div>

            <div id="achievements" class="tab-pane">
                <section class="profile-section">
                    <h2 class="section-header"><i class="fas fa-trophy"></i> Mural de Conquistas</h2>
                    <p class="section-subtitle">Todas as medalhas que você já ganhou. Parabéns!</p>
                    <div class="achievements-grid" id="my-achievements-grid"></div>
                </section>
            </div>

            <div id="settings" class="tab-pane">
                <section class="profile-section">
                    <h2 class="section-header"><i class="fas fa-cogs"></i> Configurações da Conta</h2>
                    <div class="settings-container">
                        <form action="processa_configuracoes.php" method="post" class="settings-form" enctype="multipart/form-data">
                            <input type="hidden" id="foto_antiga" name="foto_antiga" value="">
                            
                            <h3><i class="fas fa-camera"></i> Foto de Perfil</h3>
                            <div class="input-group">
                                <label for="foto_perfil">Alterar Foto (Opcional, máx 2MB)</label>
                                <div id="avatar-preview-container"><img id="avatar-preview" src="" alt="Pré-visualização"></div>
                                <input type="file" id="foto_perfil" name="foto_perfil" accept="image/png, image/jpeg, image/gif">
                            </div>
                            
                            <hr class="form-divider">
                            <h3><i class="fas fa-user-edit"></i> Editar Perfil</h3>
                            <div class="input-group"><label for="nome">Nome Completo</label><input type="text" id="nome" name="nome" required></div>
                            <div class="input-group"><label for="username">Nome de Utilizador</label><input type="text" id="username" name="username" required></div>
                            <div class="input-group"><label for="sobre_mim">Biografia (opcional)</label><textarea id="sobre_mim" name="sobre_mim" rows="4"></textarea></div>
                            
                            <hr class="form-divider">
                            <h3><i class="fas fa-user-secret"></i> Privacidade do Perfil</h3>
                            <div class="input-group">
                                <label>Visibilidade do seu perfil</label>
                                <div class="radio-group" style="display: flex; align-items: center; gap: 10px; margin-top: 0.5rem;">
                                    <input type="radio" id="profile_public" name="is_profile_public" value="1">
                                    <label for="profile_public" style="font-weight: normal;">Público (Todos podem ver o seu perfil)</label>
                                </div>
                                <div class="radio-group" style="display: flex; align-items: center; gap: 10px; margin-top: 0.5rem;">
                                    <input type="radio" id="profile_private" name="is_profile_public" value="0">
                                    <label for="profile_private" style="font-weight: normal;">Privado (Apenas você pode ver os detalhes)</label>
                                </div>
                            </div>
                            <h3><i class="fas fa-bell"></i> Notificações Push</h3>
                            <div class="input-group">
                                <label>Receber notificações no navegador</label>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: -0.5rem;">Receba alertas sobre novidades e atualizações importantes diretamente no seu dispositivo.</p>
                                <div class="actions" style="margin-top: 1rem;">
                                    <button type="button" id="enable-push-btn" class="button">Ativar Notificações</button>
                                </div>
                            
                            <hr class="form-divider">
                            <h3><i class="fas fa-key"></i> Alterar Senha</h3>
                            <div class="input-group"><label for="current_password">Senha Atual</label><input type="password" id="current_password" name="current_password"></div>
                            <div class="input-group"><label for="new_password">Nova Senha</label><input type="password" id="new_password" name="new_password"></div>
                            <div class="input-group"><label for="confirm_new_password">Confirmar Nova Senha</label><input type="password" id="confirm_new_password" name="confirm_new_password"></div>
                            
                            <div class="input-group actions"><button type="submit" class="button"><i class="fas fa-save"></i> Salvar Alterações</button></div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>
    <div id="toast-container"></div>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/menu.js"></script>
    <script src="./js/perfil.js"></script>
    <script src="./js/pwa-installer.js"></script>
    </body>
</html>