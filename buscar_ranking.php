<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401); 
    echo json_encode([]); 
    exit;
}

// Filtro de período
$period = $_GET['period'] ?? 'all';
$where_clause = '';

if ($period === 'daily') {
    $where_clause = "WHERE DATE(T.data) = CURDATE()";
} elseif ($period === 'week') {
    $where_clause = "WHERE YEARWEEK(T.data, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($period === 'month') {
    $where_clause = "WHERE MONTH(T.data) = MONTH(CURDATE()) AND YEAR(T.data) = YEAR(CURDATE())";
}

$limit = filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT);
$limit_clause = $limit ? "LIMIT " . $limit : "";

// ### QUERY ATUALIZADA PARA INCLUIR A VERIFICAÇÃO DE PRIVACIDADE ###
$sql = "SELECT 
            U.id,
            U.nome,
            U.foto_perfil,
            U.is_profile_public, -- Adicionado para verificar a privacidade
            COALESCE(SUM(T.valor), 0) as total_balance,
            PB.icone_classe as badge_icon
        FROM 
            usuarios U
        LEFT JOIN 
            transacoes T ON U.id = T.usuario_id
        LEFT JOIN
            profile_badges PB ON U.equipped_badge_id = PB.id
        $where_clause
        GROUP BY 
            U.id
        HAVING
            total_balance <> 0
        ORDER BY 
            total_balance DESC
        $limit_clause";

$ranking = [];
$resultado = $conexao->query($sql);
    
while ($linha = $resultado->fetch_assoc()) {
    $nome_a_exibir = htmlspecialchars($linha['nome']);
    
    // ### LÓGICA PARA ANONIMIZAR O NOME ###
    if ($linha['is_profile_public'] == 0) {
        $primeira_letra = mb_substr($nome_a_exibir, 0, 1);
        $nome_a_exibir = $primeira_letra . '*****';
    }
    // #####################################

    $ranking[] = [
        'id' => (int)$linha['id'],
        'nome' => $nome_a_exibir,
        'foto_perfil' => $linha['foto_perfil'],
        'total_balance' => (float)$linha['total_balance'],
        'badge_icon' => $linha['badge_icon']
    ];
}

echo json_encode($ranking);
$conexao->close();
?>