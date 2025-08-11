<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $content_to_update = [
        'hero_title' => $_POST['hero_title'],
        'hero_subtitle' => $_POST['hero_subtitle'],
        'feature_1_title' => $_POST['feature_1_title'],
        'feature_1_text' => $_POST['feature_1_text'],
        'feature_2_title' => $_POST['feature_2_title'],
        'feature_2_text' => $_POST['feature_2_text'],
        'feature_3_title' => $_POST['feature_3_title'],
        'feature_3_text' => $_POST['feature_3_text'],
    ];

    // Esta query usa "ON DUPLICATE KEY UPDATE", que é uma forma eficiente de inserir um
    // novo registo se ele não existir, ou de o atualizar se a 'section_key' já existir.
    $sql = "INSERT INTO landing_page_content (section_key, content_value) VALUES (?, ?)
            ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)";
    
    $stmt = $conexao->prepare($sql);

    // Itera sobre todos os campos do formulário e guarda-os um a um
    foreach ($content_to_update as $key => $value) {
        $stmt->bind_param("ss", $key, $value);
        $stmt->execute();
    }
    $stmt->close();
}

// Redireciona de volta para a página de gestão com uma mensagem de sucesso
header("location: gerenciar_landing.php?success=1");
exit;
?>