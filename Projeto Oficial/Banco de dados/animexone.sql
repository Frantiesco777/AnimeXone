-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 11-Ago-2025 às 02:17
-- Versão do servidor: 10.1.38-MariaDB
-- versão do PHP: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `animexone`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `animes_geral`
--

CREATE TABLE `animes_geral` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `genero` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `animes_geral`
--

INSERT INTO `animes_geral` (`id`, `nome`, `imagem`, `criado_em`, `genero`) VALUES
(73, 'Boruto: Naruto Next Generations', 'imagens/boruto.png', '2025-08-10 20:31:44', 'Shounen'),
(74, 'Neon Genesis Evangelion', 'imagens/evangelion.jpg', '2025-08-10 22:17:48', 'Mecha'),
(75, 'Shiki', 'imagens/Shiki.jpg', '2025-08-10 22:26:50', 'Terror'),
(76, 'Mushoku Tensei: Jobless Reincarnation', 'imagens/Mushoku_Tensei.png', '2025-08-10 22:32:02', 'Isekai'),
(77, 'Konosuba', 'imagens/konosuba.jpg', '2025-08-10 22:40:01', 'Comedia'),
(78, 'Chainsaw Man', 'imagens/chainsaw_man.jpg', '2025-08-10 22:49:01', 'Shounen');

-- --------------------------------------------------------

--
-- Estrutura da tabela `animes_lancamentos`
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
  `sinopse` text,
  `diretor` varchar(255) DEFAULT NULL,
  `ano_lancamento` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `animes_lancamentos`
--

INSERT INTO `animes_lancamentos` (`id`, `nome`, `imagem`, `genero`, `temporada`, `subgeneros`, `estudio`, `fonte`, `sinopse`, `diretor`, `ano_lancamento`) VALUES
(1, 'Sakamoto Days', 'imagens/sakamoto.png', 'Shounen', 'Inverno', 'Ação, Comédia', 'TMS Entertainment', 'Mangá', 'O nome Tarou Sakamoto outrora instilava medo em todos os vilões. Nenhum outro assassino profissional se igualava à sua destreza, e seus colegas assassinos o reverenciavam. No entanto, Sakamoto se apaixonou. Em cinco curtos anos, casou-se, tornou-se pai, engordou e trocou suas armas por um avental, tornando-se dono de uma modesta loja de conveniência.\r\n', 'Aketagawa, Jin', 2025),
(2, 'Honey Lemon Soda', 'imagens/lemon.png', 'Romance', 'Inverno', 'Escolar', 'J.C.Staff', 'Mangá', 'A aluna do primeiro ano do ensino médio, Uka Ishimori, quer um novo começo. No ensino fundamental, Uka recebeu o apelido de \"Rocky\" dos colegas, sendo mal interpretada como alguém sem emoções, quando na verdade era tímida e introvertida. Como resultado, Uka sofreu bullying implacável e teve uma vida escolar solitária e isolada. Agora, Uka está determinada a mudar.', 'Nishikiori, Hiroshi', 2025);

-- --------------------------------------------------------

--
-- Estrutura da tabela `episodios`
--

CREATE TABLE `episodios` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `numero` int(11) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `conteudo` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `episodios`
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
(438, 24, 1, NULL, 'VÃ­deo padrÃ£o'),
(439, 24, 2, NULL, 'VÃ­deo padrÃ£o'),
(440, 24, 3, NULL, 'VÃ­deo padrÃ£o'),
(441, 24, 4, NULL, 'VÃ­deo padrÃ£o'),
(442, 24, 5, NULL, 'VÃ­deo padrÃ£o'),
(443, 24, 6, NULL, 'VÃ­deo padrÃ£o'),
(444, 24, 7, NULL, 'VÃ­deo padrÃ£o'),
(445, 24, 8, NULL, 'VÃ­deo padrÃ£o'),
(446, 24, 9, NULL, 'VÃ­deo padrÃ£o'),
(447, 24, 10, NULL, 'VÃ­deo padrÃ£o'),
(448, 24, 11, NULL, 'VÃ­deo padrÃ£o'),
(449, 24, 12, NULL, 'VÃ­deo padrÃ£o'),
(450, 24, 13, NULL, 'VÃ­deo padrÃ£o'),
(451, 24, 14, NULL, 'VÃ­deo padrÃ£o'),
(452, 24, 15, NULL, 'VÃ­deo padrÃ£o'),
(453, 24, 16, NULL, 'VÃ­deo padrÃ£o'),
(454, 24, 17, NULL, 'VÃ­deo padrÃ£o'),
(455, 24, 18, NULL, 'VÃ­deo padrÃ£o'),
(456, 24, 19, NULL, 'VÃ­deo padrÃ£o'),
(457, 24, 20, NULL, 'VÃ­deo padrÃ£o'),
(458, 24, 21, NULL, 'VÃ­deo padrÃ£o'),
(459, 24, 22, NULL, 'VÃ­deo padrÃ£o'),
(460, 24, 23, NULL, 'VÃ­deo padrÃ£o'),
(461, 24, 24, NULL, 'VÃ­deo padrÃ£o'),
(462, 24, 25, NULL, 'VÃ­deo padrÃ£o'),
(463, 24, 26, NULL, 'VÃ­deo padrÃ£o'),
(464, 24, 27, NULL, 'VÃ­deo padrÃ£o'),
(465, 24, 28, NULL, 'VÃ­deo padrÃ£o'),
(466, 24, 29, NULL, 'VÃ­deo padrÃ£o'),
(467, 24, 30, NULL, 'VÃ­deo padrÃ£o'),
(468, 24, 31, NULL, 'VÃ­deo padrÃ£o'),
(469, 24, 32, NULL, 'VÃ­deo padrÃ£o'),
(470, 24, 33, NULL, 'VÃ­deo padrÃ£o'),
(471, 24, 34, NULL, 'VÃ­deo padrÃ£o'),
(472, 24, 35, NULL, 'VÃ­deo padrÃ£o'),
(473, 24, 36, NULL, 'VÃ­deo padrÃ£o'),
(474, 24, 37, NULL, 'VÃ­deo padrÃ£o'),
(475, 24, 38, NULL, 'VÃ­deo padrÃ£o'),
(476, 24, 39, NULL, 'VÃ­deo padrÃ£o'),
(477, 24, 40, NULL, 'VÃ­deo padrÃ£o'),
(478, 24, 41, NULL, 'VÃ­deo padrÃ£o'),
(479, 24, 42, NULL, 'VÃ­deo padrÃ£o'),
(480, 24, 43, NULL, 'VÃ­deo padrÃ£o'),
(481, 24, 44, NULL, 'VÃ­deo padrÃ£o'),
(482, 24, 45, NULL, 'VÃ­deo padrÃ£o'),
(483, 24, 46, NULL, 'VÃ­deo padrÃ£o'),
(484, 24, 47, NULL, 'VÃ­deo padrÃ£o'),
(485, 24, 48, NULL, 'VÃ­deo padrÃ£o'),
(486, 24, 49, NULL, 'VÃ­deo padrÃ£o'),
(487, 24, 50, NULL, 'VÃ­deo padrÃ£o'),
(488, 24, 51, NULL, 'VÃ­deo padrÃ£o'),
(489, 24, 52, NULL, 'VÃ­deo padrÃ£o'),
(490, 24, 53, NULL, 'VÃ­deo padrÃ£o'),
(491, 24, 54, NULL, 'VÃ­deo padrÃ£o'),
(492, 24, 55, NULL, 'VÃ­deo padrÃ£o'),
(493, 24, 56, NULL, 'VÃ­deo padrÃ£o'),
(494, 24, 57, NULL, 'VÃ­deo padrÃ£o'),
(495, 24, 58, NULL, 'VÃ­deo padrÃ£o'),
(496, 24, 59, NULL, 'VÃ­deo padrÃ£o'),
(497, 24, 60, NULL, 'VÃ­deo padrÃ£o'),
(498, 24, 61, NULL, 'VÃ­deo padrÃ£o'),
(499, 24, 62, NULL, 'VÃ­deo padrÃ£o'),
(500, 24, 63, NULL, 'VÃ­deo padrÃ£o'),
(501, 24, 64, NULL, 'VÃ­deo padrÃ£o'),
(502, 24, 65, NULL, 'VÃ­deo padrÃ£o'),
(503, 24, 66, NULL, 'VÃ­deo padrÃ£o'),
(504, 24, 67, NULL, 'VÃ­deo padrÃ£o'),
(505, 24, 68, NULL, 'VÃ­deo padrÃ£o'),
(506, 24, 69, NULL, 'VÃ­deo padrÃ£o'),
(507, 24, 70, NULL, 'VÃ­deo padrÃ£o'),
(508, 24, 71, NULL, 'VÃ­deo padrÃ£o'),
(509, 24, 72, NULL, 'VÃ­deo padrÃ£o'),
(510, 24, 73, NULL, 'VÃ­deo padrÃ£o'),
(511, 24, 74, NULL, 'VÃ­deo padrÃ£o'),
(512, 24, 75, NULL, 'VÃ­deo padrÃ£o'),
(513, 24, 76, NULL, 'VÃ­deo padrÃ£o'),
(514, 24, 77, NULL, 'VÃ­deo padrÃ£o'),
(515, 24, 78, NULL, 'VÃ­deo padrÃ£o'),
(516, 24, 79, NULL, 'VÃ­deo padrÃ£o'),
(517, 24, 80, NULL, 'VÃ­deo padrÃ£o'),
(518, 24, 81, NULL, 'VÃ­deo padrÃ£o'),
(519, 24, 82, NULL, 'VÃ­deo padrÃ£o'),
(520, 24, 83, NULL, 'VÃ­deo padrÃ£o'),
(521, 24, 84, NULL, 'VÃ­deo padrÃ£o'),
(522, 24, 85, NULL, 'VÃ­deo padrÃ£o'),
(523, 24, 86, NULL, 'VÃ­deo padrÃ£o'),
(524, 24, 87, NULL, 'VÃ­deo padrÃ£o'),
(525, 24, 88, NULL, 'VÃ­deo padrÃ£o'),
(526, 24, 89, NULL, 'VÃ­deo padrÃ£o'),
(527, 24, 90, NULL, 'VÃ­deo padrÃ£o'),
(528, 24, 91, NULL, 'VÃ­deo padrÃ£o'),
(529, 24, 92, NULL, 'VÃ­deo padrÃ£o'),
(530, 24, 93, NULL, 'VÃ­deo padrÃ£o'),
(531, 24, 94, NULL, 'VÃ­deo padrÃ£o'),
(532, 24, 95, NULL, 'VÃ­deo padrÃ£o'),
(533, 24, 96, NULL, 'VÃ­deo padrÃ£o'),
(534, 24, 97, NULL, 'VÃ­deo padrÃ£o'),
(535, 24, 98, NULL, 'VÃ­deo padrÃ£o'),
(536, 24, 99, NULL, 'VÃ­deo padrÃ£o'),
(537, 24, 100, NULL, 'VÃ­deo padrÃ£o'),
(538, 24, 101, NULL, 'VÃ­deo padrÃ£o'),
(539, 24, 102, NULL, 'VÃ­deo padrÃ£o'),
(540, 24, 103, NULL, 'VÃ­deo padrÃ£o'),
(541, 24, 104, NULL, 'VÃ­deo padrÃ£o'),
(542, 24, 105, NULL, 'VÃ­deo padrÃ£o'),
(543, 24, 106, NULL, 'VÃ­deo padrÃ£o'),
(544, 24, 107, NULL, 'VÃ­deo padrÃ£o'),
(545, 24, 108, NULL, 'VÃ­deo padrÃ£o'),
(546, 24, 109, NULL, 'VÃ­deo padrÃ£o'),
(547, 24, 110, NULL, 'VÃ­deo padrÃ£o'),
(548, 24, 111, NULL, 'VÃ­deo padrÃ£o'),
(549, 24, 112, NULL, 'VÃ­deo padrÃ£o'),
(550, 24, 113, NULL, 'VÃ­deo padrÃ£o'),
(551, 24, 114, NULL, 'VÃ­deo padrÃ£o'),
(552, 24, 115, NULL, 'VÃ­deo padrÃ£o'),
(553, 24, 116, NULL, 'VÃ­deo padrÃ£o'),
(554, 24, 117, NULL, 'VÃ­deo padrÃ£o'),
(555, 24, 118, NULL, 'VÃ­deo padrÃ£o'),
(556, 24, 119, NULL, 'VÃ­deo padrÃ£o'),
(557, 24, 120, NULL, 'VÃ­deo padrÃ£o'),
(558, 24, 121, NULL, 'VÃ­deo padrÃ£o'),
(559, 24, 122, NULL, 'VÃ­deo padrÃ£o'),
(560, 24, 123, NULL, 'VÃ­deo padrÃ£o'),
(561, 24, 124, NULL, 'VÃ­deo padrÃ£o'),
(562, 24, 125, NULL, 'VÃ­deo padrÃ£o'),
(563, 24, 126, NULL, 'VÃ­deo padrÃ£o'),
(564, 24, 127, NULL, 'VÃ­deo padrÃ£o'),
(565, 24, 128, NULL, 'VÃ­deo padrÃ£o'),
(566, 24, 129, NULL, 'VÃ­deo padrÃ£o'),
(567, 24, 130, NULL, 'VÃ­deo padrÃ£o'),
(568, 24, 131, NULL, 'VÃ­deo padrÃ£o'),
(569, 24, 132, NULL, 'VÃ­deo padrÃ£o'),
(570, 24, 133, NULL, 'VÃ­deo padrÃ£o'),
(571, 24, 134, NULL, 'VÃ­deo padrÃ£o'),
(572, 24, 135, NULL, 'VÃ­deo padrÃ£o'),
(573, 24, 136, NULL, 'VÃ­deo padrÃ£o'),
(574, 24, 137, NULL, 'VÃ­deo padrÃ£o'),
(575, 24, 138, NULL, 'VÃ­deo padrÃ£o'),
(576, 24, 139, NULL, 'VÃ­deo padrÃ£o'),
(577, 24, 140, NULL, 'VÃ­deo padrÃ£o'),
(578, 24, 141, NULL, 'VÃ­deo padrÃ£o'),
(579, 24, 142, NULL, 'VÃ­deo padrÃ£o'),
(580, 24, 143, NULL, 'VÃ­deo padrÃ£o'),
(581, 24, 144, NULL, 'VÃ­deo padrÃ£o'),
(582, 24, 145, NULL, 'VÃ­deo padrÃ£o'),
(583, 24, 146, NULL, 'VÃ­deo padrÃ£o'),
(584, 24, 147, NULL, 'VÃ­deo padrÃ£o'),
(585, 24, 148, NULL, 'VÃ­deo padrÃ£o'),
(586, 24, 149, NULL, 'VÃ­deo padrÃ£o'),
(587, 24, 150, NULL, 'VÃ­deo padrÃ£o'),
(588, 24, 151, NULL, 'VÃ­deo padrÃ£o'),
(589, 24, 152, NULL, 'VÃ­deo padrÃ£o'),
(590, 24, 153, NULL, 'VÃ­deo padrÃ£o'),
(591, 24, 154, NULL, 'VÃ­deo padrÃ£o'),
(592, 24, 155, NULL, 'VÃ­deo padrÃ£o'),
(593, 24, 156, NULL, 'VÃ­deo padrÃ£o'),
(594, 24, 157, NULL, 'VÃ­deo padrÃ£o'),
(595, 24, 158, NULL, 'VÃ­deo padrÃ£o'),
(596, 24, 159, NULL, 'VÃ­deo padrÃ£o'),
(597, 24, 160, NULL, 'VÃ­deo padrÃ£o'),
(598, 24, 161, NULL, 'VÃ­deo padrÃ£o'),
(599, 24, 162, NULL, 'VÃ­deo padrÃ£o'),
(600, 24, 163, NULL, 'VÃ­deo padrÃ£o'),
(601, 24, 164, NULL, 'VÃ­deo padrÃ£o'),
(602, 24, 165, NULL, 'VÃ­deo padrÃ£o'),
(603, 24, 166, NULL, 'VÃ­deo padrÃ£o'),
(604, 24, 167, NULL, 'VÃ­deo padrÃ£o'),
(605, 24, 168, NULL, 'VÃ­deo padrÃ£o'),
(606, 24, 169, NULL, 'VÃ­deo padrÃ£o'),
(607, 24, 170, NULL, 'VÃ­deo padrÃ£o'),
(608, 24, 171, NULL, 'VÃ­deo padrÃ£o'),
(609, 24, 172, NULL, 'VÃ­deo padrÃ£o'),
(610, 24, 173, NULL, 'VÃ­deo padrÃ£o'),
(611, 24, 174, NULL, 'VÃ­deo padrÃ£o'),
(612, 24, 175, NULL, 'VÃ­deo padrÃ£o'),
(613, 24, 176, NULL, 'VÃ­deo padrÃ£o'),
(614, 24, 177, NULL, 'VÃ­deo padrÃ£o'),
(615, 24, 178, NULL, 'VÃ­deo padrÃ£o'),
(616, 24, 179, NULL, 'VÃ­deo padrÃ£o'),
(617, 24, 180, NULL, 'VÃ­deo padrÃ£o'),
(618, 24, 181, NULL, 'VÃ­deo padrÃ£o'),
(619, 24, 182, NULL, 'VÃ­deo padrÃ£o'),
(620, 24, 183, NULL, 'VÃ­deo padrÃ£o'),
(621, 24, 184, NULL, 'VÃ­deo padrÃ£o'),
(622, 24, 185, NULL, 'VÃ­deo padrÃ£o'),
(623, 24, 186, NULL, 'VÃ­deo padrÃ£o'),
(624, 24, 187, NULL, 'VÃ­deo padrÃ£o'),
(625, 24, 188, NULL, 'VÃ­deo padrÃ£o'),
(626, 24, 189, NULL, 'VÃ­deo padrÃ£o'),
(627, 24, 190, NULL, 'VÃ­deo padrÃ£o'),
(628, 24, 191, NULL, 'VÃ­deo padrÃ£o'),
(629, 24, 192, NULL, 'VÃ­deo padrÃ£o'),
(630, 24, 193, NULL, 'VÃ­deo padrÃ£o'),
(631, 24, 194, NULL, 'VÃ­deo padrÃ£o'),
(632, 24, 195, NULL, 'VÃ­deo padrÃ£o'),
(633, 24, 196, NULL, 'VÃ­deo padrÃ£o'),
(634, 24, 197, NULL, 'VÃ­deo padrÃ£o'),
(635, 24, 198, NULL, 'VÃ­deo padrÃ£o'),
(636, 24, 199, NULL, 'VÃ­deo padrÃ£o'),
(637, 24, 200, NULL, 'VÃ­deo padrÃ£o'),
(638, 24, 201, NULL, 'VÃ­deo padrÃ£o'),
(639, 24, 202, NULL, 'VÃ­deo padrÃ£o'),
(640, 24, 203, NULL, 'VÃ­deo padrÃ£o'),
(641, 24, 204, NULL, 'VÃ­deo padrÃ£o'),
(642, 24, 205, NULL, 'VÃ­deo padrÃ£o'),
(643, 24, 206, NULL, 'VÃ­deo padrÃ£o'),
(644, 24, 207, NULL, 'VÃ­deo padrÃ£o'),
(645, 24, 208, NULL, 'VÃ­deo padrÃ£o'),
(646, 24, 209, NULL, 'VÃ­deo padrÃ£o'),
(647, 24, 210, NULL, 'VÃ­deo padrÃ£o'),
(648, 24, 211, NULL, 'VÃ­deo padrÃ£o'),
(649, 24, 212, NULL, 'VÃ­deo padrÃ£o'),
(650, 24, 213, NULL, 'VÃ­deo padrÃ£o'),
(651, 24, 214, NULL, 'VÃ­deo padrÃ£o'),
(652, 24, 215, NULL, 'VÃ­deo padrÃ£o'),
(653, 24, 216, NULL, 'VÃ­deo padrÃ£o'),
(654, 24, 217, NULL, 'VÃ­deo padrÃ£o'),
(655, 24, 218, NULL, 'VÃ­deo padrÃ£o'),
(656, 24, 219, NULL, 'VÃ­deo padrÃ£o'),
(657, 24, 220, NULL, 'VÃ­deo padrÃ£o'),
(658, 24, 221, NULL, 'VÃ­deo padrÃ£o'),
(659, 24, 222, NULL, 'VÃ­deo padrÃ£o'),
(660, 24, 223, NULL, 'VÃ­deo padrÃ£o'),
(661, 24, 224, NULL, 'VÃ­deo padrÃ£o'),
(662, 24, 225, NULL, 'VÃ­deo padrÃ£o'),
(663, 24, 226, NULL, 'VÃ­deo padrÃ£o'),
(664, 24, 227, NULL, 'VÃ­deo padrÃ£o'),
(665, 24, 228, NULL, 'VÃ­deo padrÃ£o'),
(666, 24, 229, NULL, 'VÃ­deo padrÃ£o'),
(667, 24, 230, NULL, 'VÃ­deo padrÃ£o'),
(668, 24, 231, NULL, 'VÃ­deo padrÃ£o'),
(669, 24, 232, NULL, 'VÃ­deo padrÃ£o'),
(670, 24, 233, NULL, 'VÃ­deo padrÃ£o'),
(671, 24, 234, NULL, 'VÃ­deo padrÃ£o'),
(672, 24, 235, NULL, 'VÃ­deo padrÃ£o'),
(673, 24, 236, NULL, 'VÃ­deo padrÃ£o'),
(674, 24, 237, NULL, 'VÃ­deo padrÃ£o'),
(675, 24, 238, NULL, 'VÃ­deo padrÃ£o'),
(676, 24, 239, NULL, 'VÃ­deo padrÃ£o'),
(677, 24, 240, NULL, 'VÃ­deo padrÃ£o'),
(678, 24, 241, NULL, 'VÃ­deo padrÃ£o'),
(679, 24, 242, NULL, 'VÃ­deo padrÃ£o'),
(680, 24, 243, NULL, 'VÃ­deo padrÃ£o'),
(681, 24, 244, NULL, 'VÃ­deo padrÃ£o'),
(682, 24, 245, NULL, 'VÃ­deo padrÃ£o'),
(683, 24, 246, NULL, 'VÃ­deo padrÃ£o'),
(684, 24, 247, NULL, 'VÃ­deo padrÃ£o'),
(685, 24, 248, NULL, 'VÃ­deo padrÃ£o'),
(686, 24, 249, NULL, 'VÃ­deo padrÃ£o'),
(687, 24, 250, NULL, 'VÃ­deo padrÃ£o'),
(688, 24, 251, NULL, 'VÃ­deo padrÃ£o'),
(689, 24, 252, NULL, 'VÃ­deo padrÃ£o'),
(690, 24, 253, NULL, 'VÃ­deo padrÃ£o'),
(691, 24, 254, NULL, 'VÃ­deo padrÃ£o'),
(692, 24, 255, NULL, 'VÃ­deo padrÃ£o'),
(693, 24, 256, NULL, 'VÃ­deo padrÃ£o'),
(694, 24, 257, NULL, 'VÃ­deo padrÃ£o'),
(695, 24, 258, NULL, 'VÃ­deo padrÃ£o'),
(696, 24, 259, NULL, 'VÃ­deo padrÃ£o'),
(697, 24, 260, NULL, 'VÃ­deo padrÃ£o'),
(698, 24, 261, NULL, 'VÃ­deo padrÃ£o'),
(699, 24, 262, NULL, 'VÃ­deo padrÃ£o'),
(700, 24, 263, NULL, 'VÃ­deo padrÃ£o'),
(701, 24, 264, NULL, 'VÃ­deo padrÃ£o'),
(702, 24, 265, NULL, 'VÃ­deo padrÃ£o'),
(703, 24, 266, NULL, 'VÃ­deo padrÃ£o'),
(704, 24, 267, NULL, 'VÃ­deo padrÃ£o'),
(705, 24, 268, NULL, 'VÃ­deo padrÃ£o'),
(706, 24, 269, NULL, 'VÃ­deo padrÃ£o'),
(707, 24, 270, NULL, 'VÃ­deo padrÃ£o'),
(708, 24, 271, NULL, 'VÃ­deo padrÃ£o'),
(709, 24, 272, NULL, 'VÃ­deo padrÃ£o'),
(710, 24, 273, NULL, 'VÃ­deo padrÃ£o'),
(711, 24, 274, NULL, 'VÃ­deo padrÃ£o'),
(712, 24, 275, NULL, 'VÃ­deo padrÃ£o'),
(713, 24, 276, NULL, 'VÃ­deo padrÃ£o'),
(714, 24, 277, NULL, 'VÃ­deo padrÃ£o'),
(715, 24, 278, NULL, 'VÃ­deo padrÃ£o'),
(716, 24, 279, NULL, 'VÃ­deo padrÃ£o'),
(717, 24, 280, NULL, 'VÃ­deo padrÃ£o'),
(718, 24, 281, NULL, 'VÃ­deo padrÃ£o'),
(719, 24, 282, NULL, 'VÃ­deo padrÃ£o'),
(720, 24, 283, NULL, 'VÃ­deo padrÃ£o'),
(721, 24, 284, NULL, 'VÃ­deo padrÃ£o'),
(722, 24, 285, NULL, 'VÃ­deo padrÃ£o'),
(723, 24, 286, NULL, 'VÃ­deo padrÃ£o'),
(724, 24, 287, NULL, 'VÃ­deo padrÃ£o'),
(725, 24, 288, NULL, 'VÃ­deo padrÃ£o'),
(726, 24, 289, NULL, 'VÃ­deo padrÃ£o'),
(727, 24, 290, NULL, 'VÃ­deo padrÃ£o'),
(728, 24, 291, NULL, 'VÃ­deo padrÃ£o'),
(729, 24, 292, NULL, 'VÃ­deo padrÃ£o'),
(730, 24, 293, NULL, 'VÃ­deo padrÃ£o'),
(731, 25, 1, NULL, 'VÃ­deo padrÃ£o'),
(732, 25, 2, NULL, 'VÃ­deo padrÃ£o'),
(733, 25, 3, NULL, 'VÃ­deo padrÃ£o'),
(734, 25, 4, NULL, 'VÃ­deo padrÃ£o'),
(735, 25, 5, NULL, 'VÃ­deo padrÃ£o'),
(736, 25, 6, NULL, 'VÃ­deo padrÃ£o'),
(737, 25, 7, NULL, 'VÃ­deo padrÃ£o'),
(738, 25, 8, NULL, 'VÃ­deo padrÃ£o'),
(739, 25, 9, NULL, 'VÃ­deo padrÃ£o'),
(740, 25, 10, NULL, 'VÃ­deo padrÃ£o'),
(741, 25, 11, NULL, 'VÃ­deo padrÃ£o'),
(742, 25, 12, NULL, 'VÃ­deo padrÃ£o'),
(743, 26, 1, NULL, 'VÃ­deo padrÃ£o'),
(744, 26, 2, NULL, 'VÃ­deo padrÃ£o'),
(745, 26, 3, NULL, 'VÃ­deo padrÃ£o'),
(746, 26, 4, NULL, 'VÃ­deo padrÃ£o'),
(747, 26, 5, NULL, 'VÃ­deo padrÃ£o'),
(748, 26, 6, NULL, 'VÃ­deo padrÃ£o'),
(749, 26, 7, NULL, 'VÃ­deo padrÃ£o'),
(750, 26, 8, NULL, 'VÃ­deo padrÃ£o'),
(751, 26, 9, NULL, 'VÃ­deo padrÃ£o'),
(752, 26, 10, NULL, 'VÃ­deo padrÃ£o'),
(753, 26, 11, NULL, 'VÃ­deo padrÃ£o'),
(754, 27, 1, NULL, 'VÃ­deo padrÃ£o'),
(755, 27, 2, NULL, 'VÃ­deo padrÃ£o'),
(756, 27, 3, NULL, 'VÃ­deo padrÃ£o'),
(757, 27, 4, NULL, 'VÃ­deo padrÃ£o'),
(758, 27, 5, NULL, 'VÃ­deo padrÃ£o'),
(759, 27, 6, NULL, 'VÃ­deo padrÃ£o'),
(760, 27, 7, NULL, 'VÃ­deo padrÃ£o'),
(761, 27, 8, NULL, 'VÃ­deo padrÃ£o'),
(762, 27, 9, NULL, 'VÃ­deo padrÃ£o'),
(763, 27, 10, NULL, 'VÃ­deo padrÃ£o'),
(764, 27, 11, NULL, 'VÃ­deo padrÃ£o'),
(765, 27, 12, NULL, 'VÃ­deo padrÃ£o'),
(766, 27, 13, NULL, 'VÃ­deo padrÃ£o'),
(767, 27, 14, NULL, 'VÃ­deo padrÃ£o'),
(768, 27, 15, NULL, 'VÃ­deo padrÃ£o'),
(769, 27, 16, NULL, 'VÃ­deo padrÃ£o'),
(770, 27, 17, NULL, 'VÃ­deo padrÃ£o'),
(771, 27, 18, NULL, 'VÃ­deo padrÃ£o'),
(772, 27, 19, NULL, 'VÃ­deo padrÃ£o'),
(773, 27, 20, NULL, 'VÃ­deo padrÃ£o'),
(774, 27, 21, NULL, 'VÃ­deo padrÃ£o'),
(775, 27, 22, NULL, 'VÃ­deo padrÃ£o'),
(776, 27, 23, NULL, 'VÃ­deo padrÃ£o'),
(777, 27, 24, NULL, 'VÃ­deo padrÃ£o'),
(778, 27, 25, NULL, 'VÃ­deo padrÃ£o'),
(779, 27, 26, NULL, 'VÃ­deo padrÃ£o'),
(780, 28, 1, NULL, 'VÃ­deo padrÃ£o'),
(781, 28, 2, NULL, 'VÃ­deo padrÃ£o'),
(782, 28, 3, NULL, 'VÃ­deo padrÃ£o'),
(783, 28, 4, NULL, 'VÃ­deo padrÃ£o'),
(784, 28, 5, NULL, 'VÃ­deo padrÃ£o'),
(785, 28, 6, NULL, 'VÃ­deo padrÃ£o'),
(786, 28, 7, NULL, 'VÃ­deo padrÃ£o'),
(787, 28, 8, NULL, 'VÃ­deo padrÃ£o'),
(788, 28, 9, NULL, 'VÃ­deo padrÃ£o'),
(789, 28, 10, NULL, 'VÃ­deo padrÃ£o'),
(790, 28, 11, NULL, 'VÃ­deo padrÃ£o'),
(791, 28, 12, NULL, 'VÃ­deo padrÃ£o'),
(792, 28, 13, NULL, 'VÃ­deo padrÃ£o'),
(793, 28, 14, NULL, 'VÃ­deo padrÃ£o'),
(794, 28, 15, NULL, 'VÃ­deo padrÃ£o'),
(795, 28, 16, NULL, 'VÃ­deo padrÃ£o'),
(796, 28, 17, NULL, 'VÃ­deo padrÃ£o'),
(797, 28, 18, NULL, 'VÃ­deo padrÃ£o'),
(798, 28, 19, NULL, 'VÃ­deo padrÃ£o'),
(799, 28, 20, NULL, 'VÃ­deo padrÃ£o'),
(800, 28, 21, NULL, 'VÃ­deo padrÃ£o'),
(801, 28, 22, NULL, 'VÃ­deo padrÃ£o'),
(802, 29, 1, NULL, 'VÃ­deo padrÃ£o'),
(803, 29, 2, NULL, 'VÃ­deo padrÃ£o'),
(804, 29, 3, NULL, 'VÃ­deo padrÃ£o'),
(805, 29, 4, NULL, 'VÃ­deo padrÃ£o'),
(806, 29, 5, NULL, 'VÃ­deo padrÃ£o'),
(807, 29, 6, NULL, 'VÃ­deo padrÃ£o'),
(808, 29, 7, NULL, 'VÃ­deo padrÃ£o'),
(809, 29, 8, NULL, 'VÃ­deo padrÃ£o'),
(810, 29, 9, NULL, 'VÃ­deo padrÃ£o'),
(811, 29, 10, NULL, 'VÃ­deo padrÃ£o'),
(812, 29, 11, NULL, 'VÃ­deo padrÃ£o'),
(813, 29, 12, NULL, 'VÃ­deo padrÃ£o'),
(814, 29, 13, NULL, 'VÃ­deo padrÃ£o'),
(815, 29, 14, NULL, 'VÃ­deo padrÃ£o'),
(816, 29, 15, NULL, 'VÃ­deo padrÃ£o'),
(817, 29, 16, NULL, 'VÃ­deo padrÃ£o'),
(818, 29, 17, NULL, 'VÃ­deo padrÃ£o'),
(819, 29, 18, NULL, 'VÃ­deo padrÃ£o'),
(820, 29, 19, NULL, 'VÃ­deo padrÃ£o'),
(821, 29, 20, NULL, 'VÃ­deo padrÃ£o'),
(822, 29, 21, NULL, 'VÃ­deo padrÃ£o'),
(823, 29, 22, NULL, 'VÃ­deo padrÃ£o'),
(824, 29, 23, NULL, 'VÃ­deo padrÃ£o'),
(825, 30, 1, NULL, 'VÃ­deo padrÃ£o'),
(826, 30, 2, NULL, 'VÃ­deo padrÃ£o'),
(827, 30, 3, NULL, 'VÃ­deo padrÃ£o'),
(828, 30, 4, NULL, 'VÃ­deo padrÃ£o'),
(829, 30, 5, NULL, 'VÃ­deo padrÃ£o'),
(830, 30, 6, NULL, 'VÃ­deo padrÃ£o'),
(831, 30, 7, NULL, 'VÃ­deo padrÃ£o'),
(832, 30, 8, NULL, 'VÃ­deo padrÃ£o'),
(833, 30, 9, NULL, 'VÃ­deo padrÃ£o'),
(834, 30, 10, NULL, 'VÃ­deo padrÃ£o'),
(835, 30, 11, NULL, 'VÃ­deo padrÃ£o'),
(836, 30, 12, NULL, 'VÃ­deo padrÃ£o'),
(837, 30, 13, NULL, 'VÃ­deo padrÃ£o'),
(838, 30, 14, NULL, 'VÃ­deo padrÃ£o'),
(839, 30, 15, NULL, 'VÃ­deo padrÃ£o'),
(840, 30, 16, NULL, 'VÃ­deo padrÃ£o'),
(841, 30, 17, NULL, 'VÃ­deo padrÃ£o'),
(842, 30, 18, NULL, 'VÃ­deo padrÃ£o'),
(843, 30, 19, NULL, 'VÃ­deo padrÃ£o'),
(844, 30, 20, NULL, 'VÃ­deo padrÃ£o'),
(845, 30, 21, NULL, 'VÃ­deo padrÃ£o'),
(846, 30, 22, NULL, 'VÃ­deo padrÃ£o'),
(847, 30, 23, NULL, 'VÃ­deo padrÃ£o'),
(848, 30, 24, NULL, 'VÃ­deo padrÃ£o'),
(849, 30, 25, NULL, 'VÃ­deo padrÃ£o'),
(850, 31, 1, NULL, 'VÃ­deo padrÃ£o'),
(851, 31, 2, NULL, 'VÃ­deo padrÃ£o'),
(852, 31, 3, NULL, 'VÃ­deo padrÃ£o'),
(853, 31, 4, NULL, 'VÃ­deo padrÃ£o'),
(854, 31, 5, NULL, 'VÃ­deo padrÃ£o'),
(855, 31, 6, NULL, 'VÃ­deo padrÃ£o'),
(856, 31, 7, NULL, 'VÃ­deo padrÃ£o'),
(857, 31, 8, NULL, 'VÃ­deo padrÃ£o'),
(858, 31, 9, NULL, 'VÃ­deo padrÃ£o'),
(859, 31, 10, NULL, 'VÃ­deo padrÃ£o'),
(860, 32, 1, NULL, 'VÃ­deo padrÃ£o'),
(861, 32, 2, NULL, 'VÃ­deo padrÃ£o'),
(862, 32, 3, NULL, 'VÃ­deo padrÃ£o'),
(863, 32, 4, NULL, 'VÃ­deo padrÃ£o'),
(864, 32, 5, NULL, 'VÃ­deo padrÃ£o'),
(865, 32, 6, NULL, 'VÃ­deo padrÃ£o'),
(866, 32, 7, NULL, 'VÃ­deo padrÃ£o'),
(867, 32, 8, NULL, 'VÃ­deo padrÃ£o'),
(868, 32, 9, NULL, 'VÃ­deo padrÃ£o'),
(869, 32, 10, NULL, 'VÃ­deo padrÃ£o'),
(870, 33, 1, NULL, 'VÃ­deo padrÃ£o'),
(871, 33, 2, NULL, 'VÃ­deo padrÃ£o'),
(872, 33, 3, NULL, 'VÃ­deo padrÃ£o'),
(873, 33, 4, NULL, 'VÃ­deo padrÃ£o'),
(874, 33, 5, NULL, 'VÃ­deo padrÃ£o'),
(875, 33, 6, NULL, 'VÃ­deo padrÃ£o'),
(876, 33, 7, NULL, 'VÃ­deo padrÃ£o'),
(877, 33, 8, NULL, 'VÃ­deo padrÃ£o'),
(878, 33, 9, NULL, 'VÃ­deo padrÃ£o'),
(879, 33, 10, NULL, 'VÃ­deo padrÃ£o'),
(880, 33, 11, NULL, 'VÃ­deo padrÃ£o'),
(881, 34, 1, NULL, 'VÃ­deo padrÃ£o'),
(882, 34, 2, NULL, 'VÃ­deo padrÃ£o'),
(883, 34, 3, NULL, 'VÃ­deo padrÃ£o'),
(884, 34, 4, NULL, 'VÃ­deo padrÃ£o'),
(885, 34, 5, NULL, 'VÃ­deo padrÃ£o'),
(886, 34, 6, NULL, 'VÃ­deo padrÃ£o'),
(887, 34, 7, NULL, 'VÃ­deo padrÃ£o'),
(888, 34, 8, NULL, 'VÃ­deo padrÃ£o'),
(889, 34, 9, NULL, 'VÃ­deo padrÃ£o'),
(890, 34, 10, NULL, 'VÃ­deo padrÃ£o'),
(891, 34, 11, NULL, 'VÃ­deo padrÃ£o'),
(892, 34, 12, NULL, 'VÃ­deo padrÃ£o');

-- --------------------------------------------------------

--
-- Estrutura da tabela `filmes`
--

CREATE TABLE `filmes` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagem` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `formato` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estudio` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diretor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ano_lancamento` year(4) DEFAULT NULL,
  `subgeneros` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fonte` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sinopse` text COLLATE utf8mb4_unicode_ci,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `genero` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `temporada` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `filmes`
--

INSERT INTO `filmes` (`id`, `nome`, `imagem`, `formato`, `estudio`, `diretor`, `ano_lancamento`, `subgeneros`, `fonte`, `sinopse`, `criado_em`, `genero`, `temporada`) VALUES
(4, 'Your Name', 'imagens/your_name.png', '', 'CoMix Wave Films', 'Makoto Shinkai', 2017, 'Premiado, Drama', 'Original', 'Mitsuha Ã© a filha do prefeito de uma pequena cidade, mas sonha em tentar a sorte em TÃ³quio. Taki trabalha em um restaurante em TÃ³quio e deseja largar o seu emprego. Os dois nÃ£o se conhecem, mas estÃ£o conectados pelas imagens de seus sonhos.', '2025-08-10 20:27:39', 'Romance', 'Outono'),
(5, 'Chainsaw Man: Reze Arc', 'imagens/Chainsaw_Man_reze.png', '', 'MAPPA', 'Tatsuya Yoshihara', 2025, 'AÃ§Ã£o, Aventura, Fantasia Sombria, Terror', 'MangÃ¡', 'Denji se tornou o \"Homem-Serra ElÃ©trica\", um garoto com um coraÃ§Ã£o de demÃ´nio , e agora faz parte dos CaÃ§adores de DemÃ´nios da DivisÃ£o Especial 4. ApÃ³s um encontro com Makima , a mulher dos seus sonhos, Denji se abriga da chuva e conhece uma garota chamada Reze . A garota que trabalha em um cafÃ© prÃ³ximo lhe dÃ¡ um sorriso gentil, e eles rapidamente se aproximam. A partir desse encontro, a vida cotidiana de Denji comeÃ§a a mudar.', '2025-08-10 22:46:34', 'Shounen', 'Outono');

-- --------------------------------------------------------

--
-- Estrutura da tabela `informacoes`
--

CREATE TABLE `informacoes` (
  `id` int(11) NOT NULL,
  `anime_id` int(11) NOT NULL,
  `estudio` varchar(255) DEFAULT NULL,
  `subgeneros` varchar(255) DEFAULT NULL,
  `fonte` varchar(255) DEFAULT NULL,
  `episodios` int(11) DEFAULT NULL,
  `sinopse` text,
  `temporada` varchar(255) DEFAULT NULL,
  `formato` varchar(100) NOT NULL,
  `diretor` varchar(255) DEFAULT NULL,
  `ano_lancamento` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `informacoes`
--

INSERT INTO `informacoes` (`id`, `anime_id`, `estudio`, `subgeneros`, `fonte`, `episodios`, `sinopse`, `temporada`, `formato`, `diretor`, `ano_lancamento`) VALUES
(65, 73, 'Pierrot', 'AÃ§Ã£o, Aventura, Fantasia', 'MangÃ¡', NULL, 'ApÃ³s o fim bem-sucedido da Quarta Guerra Mundial Ninja, Konohagakure tem desfrutado de um perÃ­odo de paz, prosperidade e extraordinÃ¡rio avanÃ§o tecnolÃ³gico. Tudo isso graÃ§as aos esforÃ§os das ForÃ§as Aliadas Shinobi e do SÃ©timo Hokage da vila, Naruto Uzumaki. Agora, assemelhando-se a uma metrÃ³pole moderna, Konohagakure mudou, especialmente a vida de um shinobi. Sob o olhar atento de Naruto e seus antigos companheiros, uma nova geraÃ§Ã£o de shinobi se destacou para aprender os costumes dos ninjas.', 'Primavera', '', 'Abe, Noriyuki', 2017),
(66, 74, 'Gainax, Tatsunoko Production', 'AÃ§Ã£o, Vanguarda, Premiado, Drama, FicÃ§Ã£o CientÃ­fica, Suspense', 'Original', NULL, 'Quinze anos apÃ³s um evento cataclÃ­smico conhecido como Segundo Impacto, o mundo enfrenta uma nova ameaÃ§a: monstruosos seres celestiais chamados Anjos invadem TÃ³quio-3 um por um. A humanidade Ã© incapaz de se defender contra os Anjos, apesar de utilizar suas muniÃ§Ãµes e tÃ¡ticas militares mais avanÃ§adas. A Ãºnica esperanÃ§a de salvaÃ§Ã£o humana reside nas mÃ£os da NERV, uma misteriosa organizaÃ§Ã£o liderada pelo frio Gendou Ikari. A NERV opera robÃ´s humanoides gigantes apelidados de \"Evangelions\" para combater os Anjos com armamento avanÃ§ado de Ãºltima geraÃ§Ã£o e barreiras de proteÃ§Ã£o conhecidas como Campos de Terror Absoluto.', 'Outono', '', 'Anno, Hideaki', 1995),
(67, 75, 'Daume', 'MistÃ©rio, Sobrenatural, Suspense', 'MangÃ¡', NULL, 'A vida Ã© idÃ­lica e modesta na pequena cidade de Sotoba, um lugar simples onde todos se conhecem. No entanto, a tragÃ©dia acontece quando Megumi Shimizu, uma jovem com grandes aspiraÃ§Ãµes, morre inesperadamente de uma doenÃ§a sem nome. Durante os tÃ³rridos meses de verÃ£o, Ã  medida que mais mortes inexplicÃ¡veis surgem na vila, o mÃ©dico da cidade â€” Toshio Ozaki â€” comeÃ§a a suspeitar que algo mais sinistro do que uma mera doenÃ§a esteja em jogo.', 'VerÃ£o', '', 'Amino, Tetsurou', 2010),
(68, 76, 'Studio Bind', 'Aventura, Drama, Fantasia, Ecchi', 'Light novel', NULL, 'Apesar de ter sido intimidado, desprezado e oprimido por toda a vida, um recluso de 34 anos ainda encontrou a determinaÃ§Ã£o de tentar algo heroico â€” apenas para terminar em um trÃ¡gico acidente. Mas, por uma reviravolta do destino, ele desperta em outro mundo como Rudeus Greyrat, recomeÃ§ando a vida como um bebÃª nascido de dois pais amorosos. Preservando suas memÃ³rias e conhecimentos de sua vida passada, Rudeus se adapta rapidamente ao novo ambiente. Com a mente de um adulto, ele comeÃ§a a exibir um talento mÃ¡gico que excede todas as expectativas, aprimorando suas habilidades com a ajuda de uma maga chamada Roxy Migurdia. Rudeus aprende esgrima com seu pai, Paul, e conhece Sylphiette, uma garota de sua idade que rapidamente se torna sua melhor amiga.', 'Inverno', '', 'Okamoto, Manabu', 2021),
(69, 77, 'Studio Deen', 'Aventura, Fantasia, Isekai', 'Light novel', NULL, 'ApÃ³s morrer de forma risÃ­vel e patÃ©tica ao voltar de um jogo, o estudante do ensino mÃ©dio e recluso Kazuma Satou se vÃª diante de uma deusa linda, porÃ©m detestÃ¡vel, chamada Aqua. Ela oferece ao NEET duas opÃ§Ãµes: continuar rumo ao cÃ©u ou reencarnar no sonho de todo jogador â€” um mundo de fantasia real! Escolhendo comeÃ§ar uma nova vida, Kazuma recebe rapidamente a tarefa de derrotar um Rei DemÃ´nio que estÃ¡ aterrorizando aldeias. Mas antes de partir, ele pode escolher um item de qualquer tipo para ajudÃ¡-lo em sua busca, e o futuro herÃ³i escolhe Aqua. Mas Kazuma cometeu um erro grave â€” Aqua Ã© completamente inÃºtil!', 'Inverno', '', 'Kanasaki, Takaomi', 2016),
(70, 78, 'MAPPA', 'AÃ§Ã£o, Fantasia', 'MangÃ¡', NULL, 'Denji Ã© privado de uma vida normal de adolescente, restando-lhe apenas a dÃ­vida avassaladora de seu pai caloteiro. Sua Ãºnica companhia Ã© seu animal de estimaÃ§Ã£o, o demÃ´nio da serra elÃ©trica Pochita, com quem ele mata demÃ´nios por dinheiro que inevitavelmente acaba nos bolsos da yakuza. Tudo o que Denji pode fazer Ã© sonhar com uma vida boa e simples: uma com comida deliciosa e uma linda namorada ao seu lado. Mas um ato de ganÃ¢ncia e traiÃ§Ã£o por parte da yakuza leva Ã  morte brutal e prematura de Denji, destruindo toda a esperanÃ§a de que ele alcance a felicidade.', 'Outono', '', 'Nakayama, Ryuu', 2022);

-- --------------------------------------------------------

--
-- Estrutura da tabela `temporadas_animes`
--

CREATE TABLE `temporadas_animes` (
  `id` int(11) NOT NULL,
  `anime_id` int(11) NOT NULL,
  `numero` int(11) DEFAULT NULL,
  `nome` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `temporadas_animes`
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
(24, 73, 1, 'Temporada 1'),
(25, 2, 1, 'Temporada 1'),
(26, 1, 1, 'Temporada 1'),
(27, 74, 1, 'Temporada 1'),
(28, 75, 1, 'Temporada 1'),
(29, 76, 1, 'Temporada 1'),
(30, 76, 2, 'Temporada 2'),
(31, 77, 1, 'Temporada 1'),
(32, 77, 2, 'Temporada 2'),
(33, 77, 3, 'Temporada 3'),
(34, 78, 1, 'Temporada 1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `imagem_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `imagen`, `criado_em`, `imagem_perfil`) VALUES
(14, 'Evil', 'evil@gmail.com', '$2y$10$DunGKSE5R4SEEvGL2LPONuEz5PF0dLcHBdakLXCi.5zyaZZD6SwqC', NULL, '2025-08-01 00:26:02', 'uploads/perfil_688c099a3d1e04.22991686.jpg'),
(15, 'ADM', 'admin@admin.com', '$2y$10$rOXWDXnw0k/lmriG1K1AOuivjFmCbirnAeJh/llvhUS5SWJqgSgsi', NULL, '2025-08-11 00:12:14', 'uploads/perfil_6899355e4d25b6.07439263.jpg'),
(18, 'Fran', 'francisco.cardoso.teixeira777@gmail.com', '$2y$10$NzjMyi1PHIWhoNDOT5EVb.bFRzRFh4A87ONwX5rlnrrppbyxbYTKC', NULL, '2025-08-01 00:57:31', 'uploads/perfil_688c10fbaacb95.58264013.jpg'),
(20, 'Mine977', 'agustinhocarrara@gmail.com', '$2y$10$EikNMrmqEoPlmiq8kB5rjOHp9.2oV/AFCMp.LeaTffsD61ENhhrQS', NULL, '2025-08-01 22:41:38', 'uploads/perfil_688d42a2964126.19335051.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `animes_geral`
--
ALTER TABLE `animes_geral`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `animes_lancamentos`
--
ALTER TABLE `animes_lancamentos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `episodios`
--
ALTER TABLE `episodios`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `filmes`
--
ALTER TABLE `filmes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `informacoes`
--
ALTER TABLE `informacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anime_id` (`anime_id`);

--
-- Indexes for table `temporadas_animes`
--
ALTER TABLE `temporadas_animes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `animes_geral`
--
ALTER TABLE `animes_geral`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `animes_lancamentos`
--
ALTER TABLE `animes_lancamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `episodios`
--
ALTER TABLE `episodios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=893;

--
-- AUTO_INCREMENT for table `filmes`
--
ALTER TABLE `filmes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `informacoes`
--
ALTER TABLE `informacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `temporadas_animes`
--
ALTER TABLE `temporadas_animes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `informacoes`
--
ALTER TABLE `informacoes`
  ADD CONSTRAINT `informacoes_ibfk_1` FOREIGN KEY (`anime_id`) REFERENCES `animes_geral` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
