<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }

$usuario_id_logado = $_SESSION['id'];
$usuario_id_para_ver = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: $usuario_id_logado;

$response = ['success' => false];

$sql_check = "SELECT id, nome, username, foto_perfil, is_profile_public FROM usuarios WHERE id = ?";
if ($stmt_check = $conexao->prepare($sql_check)) {
    $stmt_check->bind_param("i", $usuario_id_para_ver);
    $stmt_check->execute();
    $user_basic_data = $stmt_check->get_result()->fetch_assoc();
    $stmt_check->close();

    if ($user_basic_data) {
        $is_owner = ($usuario_id_logado == $usuario_id_para_ver);
        $is_public = ($user_basic_data['is_profile_public'] == 1);

        if (!$is_owner && !$is_public) {
            $response['is_private'] = true;
            $response['success'] = true;
            $response['user'] = [ 'nome' => $user_basic_data['nome'], 'foto_perfil' => $user_basic_data['foto_perfil'] ];
        } else {
            $response['is_private'] = false;
            
            $sql_full = "SELECT u.id, u.nome, u.username, u.sobre_mim, u.foto_perfil, u.data_registo, 
                                u.telegram_id, u.telegram_link_code, u.is_profile_public,
                                u.equipped_badge_id,
                                pb.nome as badge_name, pb.icone_classe as badge_icon, pb.imagem_url as badge_image
                         FROM usuarios u
                         LEFT JOIN profile_badges pb ON u.equipped_badge_id = pb.id
                         WHERE u.id = ?";
            
            $stmt_full = $conexao->prepare($sql_full);
            $stmt_full->bind_param("i", $usuario_id_para_ver);
            $stmt_full->execute();
            $user_data = $stmt_full->get_result()->fetch_assoc();
            $stmt_full->close();
            
            if ($is_owner && empty($user_data['telegram_id']) && empty($user_data['telegram_link_code'])) {
                $user_data['telegram_link_code'] = 'hero_' . bin2hex(random_bytes(16));
                $conexao->query("UPDATE usuarios SET telegram_link_code = '" . $user_data['telegram_link_code'] . "' WHERE id = " . $usuario_id_logado);
            }
            
            $user_data['own_id'] = $usuario_id_logado;
            $response['user'] = $user_data;
            
            $stmt_stats = $conexao->prepare("SELECT COALESCE(SUM(valor), 0) as total_balance, COUNT(id) as transaction_count FROM transacoes WHERE usuario_id = ?");
            $stmt_stats->bind_param("i", $usuario_id_para_ver);
            $stmt_stats->execute();
            $response['stats'] = $stmt_stats->get_result()->fetch_assoc();
            $stmt_stats->close();
            
            $rank_query = "SELECT COUNT(*) + 1 as geral_rank FROM (SELECT usuario_id, SUM(valor) as total_balance FROM transacoes GROUP BY usuario_id) as user_balances WHERE total_balance > (SELECT COALESCE(SUM(valor), 0) FROM transacoes WHERE usuario_id = ?)";
            $stmt_rank = $conexao->prepare($rank_query);
            $stmt_rank->bind_param("i", $usuario_id_para_ver);
            $stmt_rank->execute();
            $response['stats']['geral_rank'] = $stmt_rank->get_result()->fetch_assoc()['geral_rank'] ?? 1;
            $stmt_rank->close();

            $response['subscription'] = null;
            if ($is_owner) {
                $sql_sub = "SELECT s.status, s.expiration_date, p.name as plan_name FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.user_id = ? ORDER BY s.start_date DESC LIMIT 1";
                $stmt_sub = $conexao->prepare($sql_sub);
                $stmt_sub->bind_param("i", $usuario_id_logado);
                $stmt_sub->execute();
                $response['subscription'] = $stmt_sub->get_result()->fetch_assoc();
                $stmt_sub->close();
            }
            
            $response['my_badges'] = [];
            $sql_badges = "SELECT b.id, b.nome, b.descricao, b.icone_classe, b.imagem_url FROM user_badges_inventory i JOIN profile_badges b ON i.badge_id = b.id WHERE i.usuario_id = ? ORDER BY i.data_compra DESC";
            $stmt_badges = $conexao->prepare($sql_badges);
            $stmt_badges->bind_param("i", $usuario_id_para_ver);
            $stmt_badges->execute();
            $response['my_badges'] = $stmt_badges->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt_badges->close();
            
            $response['success'] = true;
        }
    }
}

echo json_encode($response);
$conexao->close();
?>