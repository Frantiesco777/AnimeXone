-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 15/05/2026 às 14:18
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
-- Banco de dados: `animexone`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `animes_geral`
--

CREATE TABLE `animes_geral` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `genero` varchar(255) DEFAULT NULL,
  `ordem` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `animes_lancamentos`
--

CREATE TABLE `animes_lancamentos` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `imagem` varchar(500) NOT NULL,
  `genero` varchar(255) DEFAULT NULL,
  `temporada` varchar(255) DEFAULT NULL,
  `subgeneros` varchar(255) DEFAULT NULL,
  `estudio` varchar(255) DEFAULT NULL,
  `fonte` varchar(255) DEFAULT NULL,
  `sinopse` text DEFAULT NULL,
  `diretor` varchar(255) DEFAULT NULL,
  `ano_lancamento` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `capitulos`
--

CREATE TABLE `capitulos` (
  `id` int(11) NOT NULL,
  `manga_id` int(11) NOT NULL,
  `numero` varchar(50) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `arquivo_pdf` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `capitulos`
--

INSERT INTO `capitulos` (`id`, `manga_id`, `numero`, `titulo`, `arquivo_pdf`, `criado_em`) VALUES
(1, 2, '1', 'Capítulo 1', 'uploads/mangas/pdfs/6a070e3dacae2_Iruma 01-07.pdf', '2026-05-15 12:14:53');

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentarios_ep`
--

CREATE TABLE `comentarios_ep` (
  `id` int(11) NOT NULL,
  `ep_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `data_comentario` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `comentarios_ep`
--

INSERT INTO `comentarios_ep` (`id`, `ep_id`, `usuario_id`, `comentario`, `data_comentario`, `data_criacao`, `parent_id`) VALUES
(4, 980, 22, 'booa', '2026-05-11 15:41:17', '2026-05-11 15:41:17', NULL),
(5, 980, 22, 'isso ai', '2026-05-11 15:41:28', '2026-05-11 15:41:28', 4),
(6, 980, 23, 'opa', '2026-05-11 16:17:00', '2026-05-11 16:17:00', NULL),
(7, 980, 23, 'isso ai', '2026-05-11 16:17:38', '2026-05-11 16:17:38', 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentarios_filme`
--

CREATE TABLE `comentarios_filme` (
  `id` int(11) NOT NULL,
  `filme_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `comentarios_filme`
--

INSERT INTO `comentarios_filme` (`id`, `filme_id`, `usuario_id`, `comentario`, `parent_id`, `data_criacao`) VALUES
(1, 7, 22, 'sdsd', NULL, '2026-05-14 23:40:44');

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentario_filme_reacoes`
--

CREATE TABLE `comentario_filme_reacoes` (
  `id` int(11) NOT NULL,
  `comentario_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` enum('like','dislike') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentario_reacoes`
--

CREATE TABLE `comentario_reacoes` (
  `id` int(11) NOT NULL,
  `comentario_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` enum('like','dislike') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `comentario_reacoes`
--

INSERT INTO `comentario_reacoes` (`id`, `comentario_id`, `usuario_id`, `tipo`) VALUES
(1, 4, 22, 'like');

-- --------------------------------------------------------

--
-- Estrutura para tabela `episodios`
--

CREATE TABLE `episodios` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `numero` int(11) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `conteudo` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `episodios`
--

INSERT INTO `episodios` (`id`, `temporada_id`, `numero`, `link`, `conteudo`) VALUES
(299, 12, 1, NULL, ''),
(300, 12, 2, NULL, ''),
(301, 12, 3, NULL, ''),
(302, 12, 4, NULL, ''),
(303, 12, 5, NULL, ''),
(304, 12, 6, NULL, ''),
(305, 12, 7, NULL, ''),
(306, 12, 8, NULL, ''),
(307, 12, 9, NULL, ''),
(308, 12, 10, NULL, ''),
(309, 12, 11, NULL, ''),
(310, 12, 12, NULL, ''),
(311, 12, 13, NULL, ''),
(312, 12, 14, NULL, ''),
(313, 12, 15, NULL, ''),
(314, 12, 16, NULL, ''),
(315, 12, 17, NULL, ''),
(316, 12, 18, NULL, ''),
(317, 12, 19, NULL, ''),
(318, 12, 20, NULL, ''),
(319, 12, 21, NULL, ''),
(320, 12, 22, NULL, ''),
(321, 12, 23, NULL, ''),
(322, 12, 24, NULL, ''),
(323, 12, 25, NULL, ''),
(324, 12, 26, NULL, ''),
(325, 13, 1, NULL, ''),
(326, 13, 2, NULL, ''),
(327, 13, 3, NULL, ''),
(328, 13, 4, NULL, ''),
(329, 13, 5, NULL, ''),
(330, 13, 6, NULL, ''),
(331, 13, 7, NULL, ''),
(332, 14, 1, NULL, ''),
(333, 14, 2, NULL, ''),
(334, 14, 3, NULL, ''),
(335, 14, 4, NULL, ''),
(336, 14, 5, NULL, ''),
(337, 14, 6, NULL, ''),
(338, 14, 7, NULL, ''),
(339, 14, 8, NULL, ''),
(340, 14, 9, NULL, ''),
(341, 14, 10, NULL, ''),
(342, 14, 11, NULL, ''),
(343, 15, 1, NULL, ''),
(344, 15, 2, NULL, ''),
(345, 15, 3, NULL, ''),
(346, 15, 4, NULL, ''),
(347, 15, 5, NULL, ''),
(348, 15, 6, NULL, ''),
(349, 15, 7, NULL, ''),
(350, 15, 8, NULL, ''),
(351, 15, 9, NULL, ''),
(352, 15, 10, NULL, ''),
(353, 15, 11, NULL, ''),
(354, 16, 1, NULL, ''),
(355, 16, 2, NULL, ''),
(356, 16, 3, NULL, ''),
(357, 16, 4, NULL, ''),
(358, 16, 5, NULL, ''),
(359, 16, 6, NULL, ''),
(360, 16, 7, NULL, ''),
(361, 16, 8, NULL, ''),
(408, 21, 1, NULL, 'Vídeo padrão'),
(409, 21, 2, NULL, 'Vídeo padrão'),
(410, 21, 3, NULL, 'Vídeo padrão'),
(411, 21, 4, NULL, 'Vídeo padrão'),
(412, 21, 5, NULL, 'Vídeo padrão'),
(413, 21, 6, NULL, 'Vídeo padrão'),
(414, 21, 7, NULL, 'Vídeo padrão'),
(415, 21, 8, NULL, 'Vídeo padrão'),
(416, 21, 9, NULL, 'Vídeo padrão'),
(417, 21, 10, NULL, 'Vídeo padrão'),
(418, 21, 11, NULL, 'Vídeo padrão'),
(419, 21, 12, NULL, 'Vídeo padrão'),
(420, 21, 13, NULL, 'Vídeo padrão'),
(421, 21, 14, NULL, 'Vídeo padrão'),
(422, 21, 15, NULL, 'Vídeo padrão'),
(423, 21, 16, NULL, 'Vídeo padrão'),
(424, 21, 17, NULL, 'Vídeo padrão'),
(425, 21, 18, NULL, 'Vídeo padrão'),
(426, 21, 19, NULL, 'Vídeo padrão'),
(427, 21, 20, NULL, 'Vídeo padrão'),
(428, 21, 21, NULL, 'Vídeo padrão'),
(429, 21, 22, NULL, 'Vídeo padrão'),
(430, 21, 23, NULL, 'Vídeo padrão'),
(431, 21, 24, NULL, 'Vídeo padrão'),
(944, 41, 1, NULL, 'Vídeo padrão'),
(945, 41, 2, NULL, 'Vídeo padrão'),
(946, 41, 3, NULL, 'Vídeo padrão'),
(947, 41, 4, NULL, 'Vídeo padrão'),
(948, 41, 5, NULL, 'Vídeo padrão'),
(949, 41, 6, NULL, 'Vídeo padrão'),
(950, 41, 7, NULL, 'Vídeo padrão'),
(951, 41, 8, NULL, 'Vídeo padrão'),
(952, 41, 9, NULL, 'Vídeo padrão'),
(953, 41, 10, NULL, 'Vídeo padrão'),
(954, 41, 11, NULL, 'Vídeo padrão'),
(955, 41, 12, NULL, 'Vídeo padrão'),
(956, 42, 1, NULL, 'Vídeo padrão'),
(957, 42, 2, NULL, 'Vídeo padrão'),
(958, 42, 3, NULL, 'Vídeo padrão'),
(959, 42, 4, NULL, 'Vídeo padrão'),
(960, 42, 5, NULL, 'Vídeo padrão'),
(961, 42, 6, NULL, 'Vídeo padrão'),
(962, 42, 7, NULL, 'Vídeo padrão'),
(963, 42, 8, NULL, 'Vídeo padrão'),
(964, 42, 9, NULL, 'Vídeo padrão'),
(965, 42, 10, NULL, 'Vídeo padrão'),
(966, 42, 11, NULL, 'Vídeo padrão'),
(967, 42, 12, NULL, 'Vídeo padrão'),
(968, 42, 13, NULL, 'Vídeo padrão'),
(969, 42, 14, NULL, 'Vídeo padrão'),
(970, 42, 15, NULL, 'Vídeo padrão'),
(971, 42, 16, NULL, 'Vídeo padrão'),
(972, 42, 17, NULL, 'Vídeo padrão'),
(973, 42, 18, NULL, 'Vídeo padrão'),
(974, 42, 19, NULL, 'Vídeo padrão'),
(975, 42, 20, NULL, 'Vídeo padrão'),
(976, 42, 21, NULL, 'Vídeo padrão'),
(977, 42, 22, NULL, 'Vídeo padrão'),
(978, 42, 23, NULL, 'Vídeo padrão'),
(979, 42, 24, NULL, 'Vídeo padrão');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ep_reacoes`
--

CREATE TABLE `ep_reacoes` (
  `id` int(11) NOT NULL,
  `ep_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` enum('like','dislike') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ep_reacoes`
--

INSERT INTO `ep_reacoes` (`id`, `ep_id`, `usuario_id`, `tipo`) VALUES
(1, 980, 22, 'like'),
(2, 980, 23, 'like');

-- --------------------------------------------------------

--
-- Estrutura para tabela `filmes`
--

CREATE TABLE `filmes` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `imagem` varchar(500) NOT NULL,
  `formato` varchar(100) NOT NULL,
  `estudio` varchar(255) DEFAULT NULL,
  `diretor` varchar(255) DEFAULT NULL,
  `ano_lancamento` year(4) DEFAULT NULL,
  `subgeneros` varchar(255) DEFAULT NULL,
  `fonte` varchar(255) DEFAULT NULL,
  `sinopse` text DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `genero` varchar(255) NOT NULL,
  `temporada` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `filmes`
--

INSERT INTO `filmes` (`id`, `nome`, `imagem`, `formato`, `estudio`, `diretor`, `ano_lancamento`, `subgeneros`, `fonte`, `sinopse`, `criado_em`, `genero`, `temporada`) VALUES
(7, 'Akami Ga Kill', 'uploads/6a065d67b34fc.jpg', '', 'MAPPA', 'Makoto Shinkai', '2022', 'Ação, Aventura, Fantasia', 'Mangá', 'sdfsdf', '2026-05-14 23:40:23', 'Isekai', 'Verão');

-- --------------------------------------------------------

--
-- Estrutura para tabela `filme_reacoes`
--

CREATE TABLE `filme_reacoes` (
  `id` int(11) NOT NULL,
  `filme_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` enum('like','dislike') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `informacoes`
--

CREATE TABLE `informacoes` (
  `id` int(11) NOT NULL,
  `anime_id` int(11) NOT NULL,
  `estudio` varchar(255) DEFAULT NULL,
  `subgeneros` varchar(255) DEFAULT NULL,
  `fonte` varchar(255) DEFAULT NULL,
  `episodios` int(11) DEFAULT NULL,
  `sinopse` text DEFAULT NULL,
  `temporada` varchar(255) DEFAULT NULL,
  `formato` varchar(100) NOT NULL,
  `diretor` varchar(255) DEFAULT NULL,
  `ano_lancamento` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `mangas`
--

CREATE TABLE `mangas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `capa` varchar(255) DEFAULT NULL,
  `genero` varchar(255) DEFAULT NULL,
  `autor` varchar(255) DEFAULT NULL,
  `tipo` varchar(100) DEFAULT NULL,
  `sinopse` text DEFAULT NULL,
  `arquivo_pdf` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `mangas`
--

INSERT INTO `mangas` (`id`, `titulo`, `capa`, `genero`, `autor`, `tipo`, `sinopse`, `arquivo_pdf`, `criado_em`) VALUES
(2, 'Iruma kun', 'uploads/mangas/capas/6a070e3dac6ec_5e216e195bd0c-min.jpg', 'Seinein', 'Tatsuki Fujimoto', 'Mangá', 'sdfsad', NULL, '2026-05-15 12:14:53');

-- --------------------------------------------------------

--
-- Estrutura para tabela `temporadas_animes`
--

CREATE TABLE `temporadas_animes` (
  `id` int(11) NOT NULL,
  `anime_id` int(11) NOT NULL,
  `numero` int(11) DEFAULT NULL,
  `nome` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `temporadas_animes`
--

INSERT INTO `temporadas_animes` (`id`, `anime_id`, `numero`, `nome`) VALUES
(1, 50, 1, 'Temporada 1'),
(2, 51, 1, 'Temporada 1'),
(3, 51, 2, 'Temporada 2'),
(4, 52, 1, 'Temporada 1'),
(5, 52, 2, 'Temporada 2'),
(6, 52, 3, 'Temporada 3'),
(7, 52, 4, 'Temporada 4'),
(8, 52, 5, 'Temporada 5'),
(12, 55, 1, 'Temporada 1'),
(13, 55, 2, 'Temporada 2'),
(14, 55, 3, 'Temporada 3'),
(15, 55, 4, 'Temporada 4'),
(16, 55, 5, 'Temporada 5'),
(21, 58, 1, 'Temporada 1'),
(41, 81, 1, 'Temporada 1'),
(42, 82, 1, 'Temporada 1');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `imagem_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `imagen`, `criado_em`, `imagem_perfil`) VALUES
(15, 'ADM', 'admin@admin.com', '$2y$10$scVV7YVGmnnvgYC6PCq.EOnjE/trmAKQ.m5jn47omhyFSvDS4M9ze', NULL, '2026-04-07 23:56:12', 'uploads/perfil_6899355e4d25b6.07439263.jpg'),
(22, 'EvilLucifer', 'evil@gmail.com', '$2y$10$a5.QvNGyjXM9CHW4dDxp.OTsz8j/mjsfUrGyEKRS4lnVXmDYz3jAW', NULL, '2026-05-09 19:11:35', 'uploads/perfis/perfil_69ff86e7cfd77.jpg'),
(23, 'Francisco', 'francisco.cardoso.teixeira777@gmail.com', '$2y$10$cn2xvA.AtxAqxi0AWKiyqO7UfpQs4NlgztrRCjUp0SeUgbubaaTNS', NULL, '2026-05-11 16:20:43', 'uploads/perfis/perfil_6a0201db1fbc1.png');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `animes_geral`
--
ALTER TABLE `animes_geral`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `animes_lancamentos`
--
ALTER TABLE `animes_lancamentos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `capitulos`
--
ALTER TABLE `capitulos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `comentarios_ep`
--
ALTER TABLE `comentarios_ep`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `comentarios_filme`
--
ALTER TABLE `comentarios_filme`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `comentario_filme_reacoes`
--
ALTER TABLE `comentario_filme_reacoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `comentario_reacoes`
--
ALTER TABLE `comentario_reacoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `comentario_id` (`comentario_id`,`usuario_id`);

--
-- Índices de tabela `episodios`
--
ALTER TABLE `episodios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `ep_reacoes`
--
ALTER TABLE `ep_reacoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ep_id` (`ep_id`,`usuario_id`),
  ADD UNIQUE KEY `unico_ep_usuario` (`ep_id`,`usuario_id`);

--
-- Índices de tabela `filmes`
--
ALTER TABLE `filmes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `filme_reacoes`
--
ALTER TABLE `filme_reacoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `informacoes`
--
ALTER TABLE `informacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anime_id` (`anime_id`);

--
-- Índices de tabela `mangas`
--
ALTER TABLE `mangas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `temporadas_animes`
--
ALTER TABLE `temporadas_animes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `animes_geral`
--
ALTER TABLE `animes_geral`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT de tabela `animes_lancamentos`
--
ALTER TABLE `animes_lancamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `capitulos`
--
ALTER TABLE `capitulos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `comentarios_ep`
--
ALTER TABLE `comentarios_ep`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `comentarios_filme`
--
ALTER TABLE `comentarios_filme`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `comentario_filme_reacoes`
--
ALTER TABLE `comentario_filme_reacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `comentario_reacoes`
--
ALTER TABLE `comentario_reacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `episodios`
--
ALTER TABLE `episodios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=992;

--
-- AUTO_INCREMENT de tabela `ep_reacoes`
--
ALTER TABLE `ep_reacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `filmes`
--
ALTER TABLE `filmes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `filme_reacoes`
--
ALTER TABLE `filme_reacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `informacoes`
--
ALTER TABLE `informacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT de tabela `mangas`
--
ALTER TABLE `mangas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `temporadas_animes`
--
ALTER TABLE `temporadas_animes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `informacoes`
--
ALTER TABLE `informacoes`
  ADD CONSTRAINT `informacoes_ibfk_1` FOREIGN KEY (`anime_id`) REFERENCES `animes_geral` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
