-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/07/2025 às 21:52
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `hero`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin2', '$2y$12$kZ6ugJKpKwh21iC9rVrDqe.G0DbxMsTA9dyquczfFpagPqfV0R7AO'),
(3, 'teste2', '$2y$10$oSxkNvNNHMiGFybsoLs8YuwjXP/k/RKfZdZH2TjS9zptlNqHbUy7O');

-- --------------------------------------------------------

--
-- Estrutura para tabela `badges`
--

CREATE TABLE `badges` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `icon` varchar(50) NOT NULL COMMENT 'Ex: ?'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `badges`
--

INSERT INTO `badges` (`id`, `name`, `description`, `icon`) VALUES
(1, 'Pé-de-meia', 'Atingiu um saldo positivo de R$ 100 pela primeira vez.', 'fa-piggy-bank'),
(2, 'Investidor', 'Atingiu a impressionante marca de R$ 1.000 de saldo.', 'fa-chart-pie'),
(3, 'Rei do Cofre', 'Entrou para o Top 10 de utilizadores mais lucrativos da plataforma.', 'fa-crown'),
(4, 'Consistente', 'Registou transações em 7 dias seguidos.', 'fa-calendar-check');

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogadas_premios`
--

CREATE TABLE `jogadas_premios` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo_jogo` varchar(50) NOT NULL DEFAULT 'caixa',
  `data_jogada` datetime DEFAULT current_timestamp(),
  `ganhou` tinyint(1) NOT NULL DEFAULT 0,
  `premio_valor` int(11) DEFAULT NULL,
  `premio_tipo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `jogadas_premios`
--

INSERT INTO `jogadas_premios` (`id`, `usuario_id`, `tipo_jogo`, `data_jogada`, `ganhou`, `premio_valor`, `premio_tipo`) VALUES
(1, 4, 'caixa', '2025-07-30 07:35:10', 0, 0, 'nada'),
(2, 4, 'caixa', '2025-07-30 07:35:14', 0, 0, 'nada'),
(3, 4, 'caixa', '2025-07-30 07:35:17', 1, 50, 'moeda_normal'),
(4, 4, 'caixa', '2025-07-30 07:35:25', 1, 50, 'moeda_normal'),
(5, 4, 'caixa', '2025-07-30 07:39:56', 1, 50, 'moeda_normal'),
(6, 4, 'caixa', '2025-07-30 07:40:02', 1, 50, 'moeda_normal'),
(7, 4, 'caixa', '2025-07-30 07:40:04', 0, 0, 'nada'),
(8, 4, 'caixa', '2025-07-30 07:40:07', 0, 0, 'nada'),
(9, 4, 'caixa', '2025-07-30 07:40:10', 0, 0, 'nada'),
(10, 4, 'caixa', '2025-07-30 07:40:13', 1, 5, 'moeda_raspadinha'),
(11, 4, 'caixa', '2025-07-30 07:40:19', 0, 0, 'nada'),
(12, 4, 'caixa', '2025-07-30 07:40:21', 1, 10, 'moeda_normal'),
(13, 4, 'caixa', '2025-07-30 07:40:23', 0, 0, 'nada'),
(14, 4, 'caixa', '2025-07-30 07:40:25', 1, 5, 'moeda_raspadinha'),
(15, 4, 'caixa', '2025-07-30 07:40:27', 0, 0, 'nada'),
(16, 4, 'caixa', '2025-07-30 07:44:17', 1, 50, 'moeda_normal');

-- --------------------------------------------------------

--
-- Estrutura para tabela `notificacoes`
--

CREATE TABLE `notificacoes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `imagem_url` varchar(500) DEFAULT NULL,
  `link_url` varchar(500) DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `notificacoes`
--

INSERT INTO `notificacoes` (`id`, `titulo`, `mensagem`, `imagem_url`, `link_url`, `data_criacao`, `ativo`) VALUES
(1, 'teste', 'gfdghdfhgfd', NULL, NULL, '2025-07-30 18:03:35', 1),
(2, 'NOVA CASA DE APOSTAS', 'testando essa porra testando essa porra testando essa porra testando essa porra', 'https://i.imgur.com/6HTHCxL.png', NULL, '2025-07-30 18:04:16', 1),
(3, 'teste', 'teste', 'https://i.imgur.com/6HTHCxL.png', NULL, '2025-07-30 18:07:21', 1),
(4, 'teste', 'teste', NULL, NULL, '2025-07-30 18:33:53', 1),
(5, 'teste', 'tewste', NULL, NULL, '2025-07-30 18:36:31', 1),
(6, 'teste', 'trste', 'https://i.imgur.com/6HTHCxL.png', NULL, '2025-07-30 18:38:50', 1),
(7, 'minha pomba roxa', 'minha pomba roxa', NULL, NULL, '2025-07-30 18:39:10', 1),
(8, 'teste', 'teste', 'teste', NULL, '2025-07-30 18:39:31', 1),
(10, 'NOVA CASA DE APOSTAS', 'teste teste teste teste teste teste', 'https://i.imgur.com/6HTHCxL.png', 'https://www.google.com/search?q=3+segundos+em+milissegundos&ie=UTF-8', '2025-07-30 18:46:10', 1),
(11, 'teste', 'teste', 'https://i.imgur.com/6HTHCxL.png', 'https://www.google.com/search?q=3+segundos+em+milissegundos&ie=UTF-8', '2025-07-30 18:51:07', 1),
(12, 'teste', 'teste', 'https://i.imgur.com/6HTHCxL.png', 'https://www.google.com/search?q=3+segundos+em+milissegundos&ie=UTF-8', '2025-07-30 18:55:01', 1),
(13, 'teste', 'tet', 'https://i.imgur.com/6HTHCxL.png', 'https://www.google.com/search?q=3+segundos+em+milissegundos&ie=UTF-8', '2025-07-30 18:57:30', 1),
(14, 'TOMA DUDU', 'TOMA YAGO', 'https://m.media-amazon.com/images/I/41hfx6Fp9tL._UF1000,1000_QL80_.jpg', NULL, '2025-07-30 18:58:17', 1),
(15, 'TOMA YAG', 'TOMA', 'https://m.media-amazon.com/images/I/41hfx6Fp9tL._UF1000,1000_QL80_.jpg', NULL, '2025-07-30 18:59:28', 1),
(16, 'HFGHFGHFG', 'GFFDYHDF', 'https://i.imgur.com/6HTHCxL.png', 'https://www.google.com/search?q=3+segundos+em+milissegundos&ie=UTF-8', '2025-07-30 19:13:51', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `created_at`) VALUES
(23, 4, 'aa', '2025-07-29 14:19:43'),
(24, 4, 'aadsfdsg', '2025-07-29 14:19:45'),
(25, 4, 'aa', '2025-07-29 14:25:30');

-- --------------------------------------------------------

--
-- Estrutura para tabela `transacoes`
--

CREATE TABLE `transacoes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `descricao` varchar(255) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data` date NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `transacoes`
--

INSERT INTO `transacoes` (`id`, `usuario_id`, `categoria_id`, `descricao`, `valor`, `data`, `data_criacao`) VALUES
(12, 6, NULL, 'mês passado', 1900.00, '2025-06-30', '2025-07-28 23:02:34'),
(15, 6, NULL, 'métodos esse mês  ', 1019.82, '2025-07-28', '2025-07-28 23:03:34'),
(23, 6, NULL, 'betão', 27.46, '2025-07-28', '2025-07-28 23:54:55'),
(31, 6, NULL, 'esportes da sorte ', 5.50, '2025-07-29', '2025-07-29 12:55:54'),
(32, 7, NULL, 'Betao vegas', 35.78, '2025-07-29', '2025-07-29 13:19:37'),
(33, 7, NULL, 'Betao vegas', 5.39, '2025-07-29', '2025-07-29 13:29:51'),
(53, 9, NULL, '22', 1000.00, '2025-07-29', '2025-07-29 22:33:37'),
(54, 9, NULL, '22', 999.00, '2025-07-28', '2025-07-29 22:34:48'),
(270, 7, NULL, 'Admin: Adição de 10 Hero Coins. Saldo: 0 -> 10 (Motivo: estorno)', 10.00, '2025-07-30', '2025-07-30 14:51:15'),
(271, 7, NULL, 'Admin: Remoção de 5 Hero Coins. Saldo: 10 -> 5 (Motivo: estorno)', 5.00, '2025-07-30', '2025-07-30 14:51:22'),
(287, 4, NULL, 'BET', 102.00, '2025-07-30', '2025-07-30 19:41:05'),
(288, 4, NULL, 'Mensalidade', 1000.00, '2025-07-30', '2025-07-30 19:44:39');

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_badges`
--

CREATE TABLE `user_badges` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `badge_id` int(11) NOT NULL,
  `date_earned` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `user_badges`
--

INSERT INTO `user_badges` (`id`, `user_id`, `badge_id`, `date_earned`) VALUES
(1, 4, 1, '2025-07-30 19:41:05'),
(2, 4, 3, '2025-07-30 19:41:05'),
(3, 4, 2, '2025-07-30 19:44:39');

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_notificacoes_vistas`
--

CREATE TABLE `user_notificacoes_vistas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `notificacao_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `user_notificacoes_vistas`
--

INSERT INTO `user_notificacoes_vistas` (`id`, `usuario_id`, `notificacao_id`) VALUES
(1, 4, 1),
(2, 4, 2),
(3, 4, 3),
(4, 4, 4),
(5, 4, 5),
(6, 4, 6),
(7, 4, 7),
(8, 4, 8),
(10, 4, 10),
(12, 4, 11),
(14, 4, 12),
(17, 4, 13),
(18, 4, 14),
(20, 4, 15),
(23, 4, 16);

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_notifications_read`
--

CREATE TABLE `user_notifications_read` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `notification_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `creditos` int(11) DEFAULT 0,
  `data_registo` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `username`, `senha`, `data_cadastro`, `creditos`, `data_registo`) VALUES
(4, 'Lehrer', 'Lehrer', '$2y$12$Zg.nRM5LxIVg0.oM61sDq.Yh4Bf.F6WrTqftCAzylyk95tkVIu4i6', '2025-07-28 20:35:43', 15, '2025-07-30 15:21:37'),
(6, 'Yago', 'yago12', '$2y$12$WpIN4cOMSHVA6dCAQO5UKuGpdONQkQ1fWKTHVq2OQPQMUonrwonY6', '2025-07-28 23:00:56', 0, '2025-07-30 15:21:37'),
(7, 'Eduardo', 'eduaardosantosz', '$2y$12$kBD5cg.ZLFgjYWEHsR5J9u4gaDGNa6EE/F2O.9lUfCfykipqR/91y', '2025-07-28 23:38:35', 5, '2025-07-30 15:21:37'),
(8, 'João Paulo', 'thilho', '$2y$12$Xa6voG5hyOvzlwsBCzh/N.ca88/3mT/Ca94ori2qcg6GFedVDTYiq', '2025-07-28 23:58:25', 0, '2025-07-30 15:21:37'),
(9, 'teste', 'testeteste', '$2y$10$9/SC15oy3HVXeoQ6mS6siOEsgxY7YsnnZa.nbrX6JDB5zJNwuPxyC', '2025-07-29 22:33:01', 0, '2025-07-30 15:21:37');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Índices de tabela `badges`
--
ALTER TABLE `badges`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `jogadas_premios`
--
ALTER TABLE `jogadas_premios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `transacoes`
--
ALTER TABLE `transacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Índices de tabela `user_badges`
--
ALTER TABLE `user_badges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `badge_id` (`badge_id`);

--
-- Índices de tabela `user_notificacoes_vistas`
--
ALTER TABLE `user_notificacoes_vistas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_notificacao` (`usuario_id`,`notificacao_id`),
  ADD KEY `notificacao_id` (`notificacao_id`);

--
-- Índices de tabela `user_notifications_read`
--
ALTER TABLE `user_notifications_read`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_notification` (`user_id`,`notification_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `badges`
--
ALTER TABLE `badges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `jogadas_premios`
--
ALTER TABLE `jogadas_premios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de tabela `transacoes`
--
ALTER TABLE `transacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=289;

--
-- AUTO_INCREMENT de tabela `user_badges`
--
ALTER TABLE `user_badges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `user_notificacoes_vistas`
--
ALTER TABLE `user_notificacoes_vistas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `user_notifications_read`
--
ALTER TABLE `user_notifications_read`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `jogadas_premios`
--
ALTER TABLE `jogadas_premios`
  ADD CONSTRAINT `jogadas_premios_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `transacoes`
--
ALTER TABLE `transacoes`
  ADD CONSTRAINT `transacoes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `transacoes_ibfk_2` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `user_badges_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_badges_ibfk_2` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `user_notificacoes_vistas`
--
ALTER TABLE `user_notificacoes_vistas`
  ADD CONSTRAINT `user_notificacoes_vistas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_notificacoes_vistas_ibfk_2` FOREIGN KEY (`notificacao_id`) REFERENCES `notificacoes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
