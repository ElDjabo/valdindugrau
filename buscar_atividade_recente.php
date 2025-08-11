<?php
header('Content-Type: application/json');

// Listas de dados falsos para criar mensagens aleatórias
$primeiros_nomes = ["Alex", "Beatriz", "Carlos", "Daniela", "Eduardo", "Fernanda", "Gabriel", "Helena", "Igor", "Juliana"];
$ultimos_nomes = [" S.", " M.", " F.", " P.", " L.", " R.", " G.", " A.", " C.", " T."];
$acoes = [
    "acabou de ganhar a conquista 'Mestre das Finanças'!",
    "comprou 'E-book de Estratégia' no mercado!",
    "acabou de se juntar à Hero Métodos!",
    "ganhou 50 Hero Coins na Roleta da Sorte!",
    "equipou o emblema 'Coroa de Ouro'!",
    "atingiu um novo recorde de saldo!"
];

// Gera uma mensagem aleatória
$nome_aleatorio = $primeiros_nomes[array_rand($primeiros_nomes)] . $ultimos_nomes[array_rand($ultimos_nomes)];
$acao_aleatoria = $acoes[array_rand($acoes)];
$mensagem = "$nome_aleatorio $acao_aleatoria";

// Envia a resposta em JSON
echo json_encode(['success' => true, 'message' => $mensagem]);
?>