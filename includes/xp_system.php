<?php
// includes/xp_system.php

/**
 * Concede uma quantidade de XP a um utilizador e verifica se ele subiu de nível.
 *
 * @param int $userId O ID do utilizador que vai receber o XP.
 * @param int $xpAmount A quantidade de XP a ser concedida.
 * @param mysqli $conexao A conexão com a base de dados.
 * @return bool Retorna true se o utilizador subiu de nível, false caso contrário.
 */
function awardXp($userId, $xpAmount, $conexao) {
    if ($xpAmount <= 0) {
        return false;
    }

    // 1. Adiciona o XP ao utilizador e obtém os seus dados atuais
    $conexao->query("UPDATE usuarios SET xp = xp + $xpAmount WHERE id = $userId");
    
    $stmt_user = $conexao->prepare("SELECT level, xp FROM usuarios WHERE id = ?");
    $stmt_user->bind_param("i", $userId);
    $stmt_user->execute();
    $user = $stmt_user->get_result()->fetch_assoc();
    $stmt_user->close();

    if (!$user) {
        return false;
    }

    $currentLevel = $user['level'];
    $currentXp = $user['xp'];
    
    // 2. Procura qual o próximo nível que o utilizador pode alcançar com o seu XP atual
    $stmt_level = $conexao->prepare("SELECT level, xp_required FROM levels WHERE xp_required <= ? ORDER BY level DESC LIMIT 1");
    $stmt_level->bind_param("i", $currentXp);
    $stmt_level->execute();
    $nextLevelData = $stmt_level->get_result()->fetch_assoc();
    $stmt_level->close();

    if ($nextLevelData) {
        $newLevel = $nextLevelData['level'];
        
        // 3. Se o novo nível for maior que o atual, o utilizador subiu de nível!
        if ($newLevel > $currentLevel) {
            $stmt_update_level = $conexao->prepare("UPDATE usuarios SET level = ? WHERE id = ?");
            $stmt_update_level->bind_param("ii", $newLevel, $userId);
            $stmt_update_level->execute();
            $stmt_update_level->close();
            
            return true; // Retorna true para indicar que houve um level up
        }
    }
    
    return false; // Não houve level up
}
?>