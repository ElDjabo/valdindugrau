<?php
// Ativa a exibição de erros para que possamos ver se algo está errado
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Não autenticado.']);
    exit;
}

$user_id = $_SESSION['id'];
$response = ['success' => true, 'data' => []];

try {
    // --- DADOS PARA O GRÁFICO DE BALANÇO MENSAL (ÚLTIMOS 6 MESES) ---
    $monthly_data = [];
    // Configura o formatador de data moderno para o Português do Brasil
    $formatter = new IntlDateFormatter('pt_BR', IntlDateFormatter.NONE, IntlDateFormatter.NONE, 'America/Sao_Paulo', IntlDateFormatter::GREGORIAN, 'MMMM');

    for ($i = 5; $i >= 0; $i--) {
        $date = new DateTime("first day of -$i months");
        $year = $date->format('Y');
        $month = $date->format('m');
        
        $sql_month = "SELECT 
                        COALESCE(SUM(CASE WHEN valor > 0 THEN valor ELSE 0 END), 0) as income,
                        COALESCE(SUM(CASE WHEN valor < 0 THEN valor ELSE 0 END), 0) as expense
                      FROM transacoes 
                      WHERE usuario_id = ? AND YEAR(data) = ? AND MONTH(data) = ?";
        
        $stmt = $conexao->prepare($sql_month);
        if ($stmt === false) {
            throw new Exception("Falha ao preparar a consulta SQL: " . $conexao->error);
        }
        
        $stmt->bind_param("iii", $user_id, $year, $month);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        $monthly_data[] = [
            'month' => ucfirst($formatter->format($date)), // ### CORREÇÃO APLICADA AQUI ###
            'income' => (float)$result['income'],
            'expense' => (float)abs($result['expense']),
            'balance' => (float)($result['income'] + $result['expense'])
        ];
        $stmt->close();
    }
    $response['data']['monthly_summary'] = $monthly_data;

} catch (Exception $e) {
    http_response_code(500);
    $response = ['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()];
}

echo json_encode($response);
$conexao->close();
?>