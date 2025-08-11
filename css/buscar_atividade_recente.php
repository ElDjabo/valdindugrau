<?php
require_once "config.php";
header('Content-Type: application/json');

// Lista de nomes e sobrenomes aleatórios para privacidade
$primeiros_nomes = ["Alex", "Bruno", "Carla", "Daniel", "Eduarda", "Fábio", "Gisele", "Hugo", "Isabela", "João"];
$ultimos_nomes = [" S.", " M.", " F.", " P.", " L.", " R.", " G.", " A.", " C.", " T."];

// Escolhe um nome aleatório
$nome_aleatorio = $primeiros_nomes[array_rand($primeiros_nomes)] . $ultimos_nomes[array_rand($ultimos_nomes)];

// Decide aleatoriamente que tipo de atividade mostrar
$tipo_atividade = rand(1, 3);
$mensagem = "";

switch ($tipo_atividade) {
    // Caso 1: Busca a última conquista ganha
    case 1:
        $sql = "SELECT b.name FROM user_badges ub JOIN badges b ON ub.badge_id = b.id ORDER BY ub.date_earned DESC LIMIT 1";
        $result = $conexao->query($sql);
        if ($result && $result->num_rows > 0) {
            $conquista = $result->fetch_assoc();
            $mensagem = "$nome_aleatorio acabou de ganhar a conquista '" . htmlspecialchars($conquista['name']) . "'!";
        }
        break;

    // Caso 2: Busca a última venda no mercado
    case 2:
        $sql = "SELECT p.nome, h.preco FROM mercado_historico h JOIN loja_produtos p ON h.produto_id = p.id ORDER BY h.data_venda DESC LIMIT 1";
        $result = $conexao->query($sql);
        if ($result && $result->num_rows > 0) {
            $venda = $result->fetch_assoc();
            $mensagem = "$nome_aleatorio acabou de comprar '" . htmlspecialchars($venda['nome']) . "' no mercado por " . $venda['preco'] . " Hero Coins!";
        }
        break;

    // Caso 3: Simula um novo utilizador (sempre possível)
    case 3:
    default:
        $mensagem = "$nome_aleatorio acabou de se juntar à Hero Métodos!";
        break;
}

// Se nenhuma das queries retornou algo, usa a mensagem padrão
if (empty($mensagem)) {
    $mensagem = "$nome_aleatorio acabou de se juntar à Hero Métodos!";
}

echo json_encode(['success' => true, 'message' => $mensagem]);
$conexao->close();
?>