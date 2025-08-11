<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401); 
    exit;
}

$user_id = $_SESSION["id"];
$newly_earned_badges = [];

// Função auxiliar para verificar se o utilizador já tem uma conquista
function has_badge($user_id, $badge_id, $conexao) {
    $stmt = $conexao->prepare("SELECT id FROM user_badges WHERE user_id = ? AND badge_id = ?");
    $stmt->bind_param("ii", $user_id, $badge_id);
    $stmt->execute();
    $stmt->store_result();
    $has = $stmt->num_rows > 0;
    $stmt->close();
    return $has;
}

// Função auxiliar para dar uma conquista ao utilizador
function award_badge($user_id, $badge_id, $conexao, &$newly_earned_badges) {
    if (!has_badge($user_id, $badge_id, $conexao)) {
        $stmt = $conexao->prepare("INSERT INTO user_badges (user_id, badge_id, date_earned) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $user_id, $badge_id);
        
        if ($stmt->execute()) {
            // Adiciona a conquista à lista de recém-ganhas para notificar o utilizador
            $badge_info_stmt = $conexao->prepare("SELECT name, description, icon FROM badges WHERE id = ?");
            $badge_info_stmt->bind_param("i", $badge_id);
            $badge_info_stmt->execute();
            $result = $badge_info_stmt->get_result();
            if ($badge_info = $result->fetch_assoc()) {
                $newly_earned_badges[] = $badge_info;
            }
            $badge_info_stmt->close();
        }
        $stmt->close();
    }
}

// --- LÓGICA DE VERIFICAÇÃO DE TODAS AS CONQUISTAS ---

// Conquistas Antigas (Saldo e Ranking)
$saldo_stmt = $conexao->prepare("SELECT SUM(valor) as total FROM transacoes WHERE usuario_id = ?");
$saldo_stmt->bind_param("i", $user_id);
$saldo_stmt->execute();
$saldo_result = $saldo_stmt->get_result()->fetch_assoc();
$saldo_total = $saldo_result['total'] ?? 0;
if ($saldo_total >= 100) award_badge($user_id, 1, $conexao, $newly_earned_badges);
if ($saldo_total >= 1000) award_badge($user_id, 2, $conexao, $newly_earned_badges);
$saldo_stmt->close();

$ranking_sql = "SELECT usuario_id FROM (SELECT usuario_id, SUM(valor) as total_balance FROM transacoes GROUP BY usuario_id ORDER BY total_balance DESC LIMIT 10) as top_ten";
$ranking_result = $conexao->query($ranking_sql);
$top_10_users = [];
while($row = $ranking_result->fetch_assoc()) { $top_10_users[] = $row['usuario_id']; }
if (in_array($user_id, $top_10_users)) award_badge($user_id, 3, $conexao, $newly_earned_badges);

$consistency_stmt = $conexao->prepare("SELECT COUNT(DISTINCT DATE(data)) FROM transacoes WHERE usuario_id = ? AND data >= CURDATE() - INTERVAL 6 DAY");
$consistency_stmt->bind_param("i", $user_id);
$consistency_stmt->execute();
$consistency_stmt->bind_result($distinct_days);
$consistency_stmt->fetch();
if ($distinct_days >= 7) award_badge($user_id, 4, $conexao, $newly_earned_badges);
$consistency_stmt->close();


// --- NOVAS CONQUISTAS ---

// 5. Mestre das Finanças (10 transações)
$trans_count_stmt = $conexao->prepare("SELECT COUNT(id) FROM transacoes WHERE usuario_id = ?");
$trans_count_stmt->bind_param("i", $user_id);
$trans_count_stmt->execute();
$trans_count_stmt->bind_result($transaction_count);
$trans_count_stmt->fetch();
if ($transaction_count >= 10) award_badge($user_id, 5, $conexao, $newly_earned_badges);
$trans_count_stmt->close();

// 6. Iniciado em Compras (primeira compra na loja)
$purchase_stmt = $conexao->prepare("SELECT (SELECT COUNT(id) FROM user_inventario WHERE usuario_id = ?) + (SELECT COUNT(id) FROM user_badges_inventory WHERE usuario_id = ?) as total_purchases");
$purchase_stmt->bind_param("ii", $user_id, $user_id);
$purchase_stmt->execute();
$purchase_stmt->bind_result($total_purchases);
$purchase_stmt->fetch();
if ($total_purchases > 0) award_badge($user_id, 6, $conexao, $newly_earned_badges);
$purchase_stmt->close();

// 7. Estrategista (usou uma calculadora)
// A forma mais simples de verificar isso é contar as transações que não são prémios de jogos
$calc_use_stmt = $conexao->prepare("SELECT COUNT(id) FROM transacoes WHERE usuario_id = ? AND descricao NOT LIKE 'Prêmio%'");
$calc_use_stmt->bind_param("i", $user_id);
$calc_use_stmt->execute();
$calc_use_stmt->bind_result($calc_uses);
$calc_use_stmt->fetch();
if ($calc_uses > 0) award_badge($user_id, 7, $conexao, $newly_earned_badges);
$calc_use_stmt->close();

// 8. Com Estilo (equipou um emblema)
$equipped_stmt = $conexao->prepare("SELECT equipped_badge_id FROM usuarios WHERE id = ?");
$equipped_stmt->bind_param("i", $user_id);
$equipped_stmt->execute();
$equipped_stmt->bind_result($equipped_badge);
$equipped_stmt->fetch();
if ($equipped_badge !== null) award_badge($user_id, 8, $conexao, $newly_earned_badges);
$equipped_stmt->close();

// 9. Sortudo (ganhou num jogo)
$win_stmt = $conexao->prepare("SELECT COUNT(id) FROM jogadas_premios WHERE usuario_id = ? AND ganhou = 1");
$win_stmt->bind_param("i", $user_id);
$win_stmt->execute();
$win_stmt->bind_result($win_count);
$win_stmt->fetch();
if ($win_count > 0) award_badge($user_id, 9, $conexao, $newly_earned_badges);
$win_stmt->close();


// Envia a resposta com as novas conquistas para o frontend
header('Content-Type: application/json');
echo json_encode($newly_earned_badges);
$conexao->close();
?>