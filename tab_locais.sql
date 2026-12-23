-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 11/12/2026 às 20:53
-- Versão do servidor: 5.7.44-48
-- Versão do PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `printiew_shefarol`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tab_locais`
--

CREATE TABLE `tab_locais` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) COLLATE utf8_swedish_ci NOT NULL,
  `descricao` varchar(255) COLLATE utf8_swedish_ci DEFAULT NULL,
  `endereco` varchar(200) COLLATE utf8_swedish_ci DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `ativo` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_swedish_ci;

--
-- Despejando dados para a tabela `tab_locais`
--

INSERT INTO `tab_locais` (`id`, `nome`, `descricao`, `endereco`, `latitude`, `longitude`, `ativo`) VALUES
(1, 'Local A', 'Ponto de atendimento A', 'Avenida Paulista, São Paulo', -23.5614140, -46.6558810, 1),
(2, 'Local B', 'Ponto de atendimento B', 'Região da Avenida Paulista, São Paulo', -23.5632100, -46.6528000, 1),
(3, 'Local C', 'Ponto de atendimento C', 'Região da Avenida Paulista, São Paulo', -23.5589000, -46.6600000, 1),
(4, 'Local D', 'Ponto de atendimento D', 'Região da Avenida Paulista, São Paulo', -23.5700000, -46.6500000, 1),
(5, 'Local E', 'Ponto de atendimento E', 'R. Fidélis Papini, 280 - Vila Prudente', -23.5815208, -46.5821627, 1),
(6, 'Local F', 'Ponto de atendimento F', 'Rua Ibitirama, 60 - Vila Prudente', -23.5824282, -46.5846442, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tab_locais`
--
ALTER TABLE `tab_locais`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tab_locais`
--
ALTER TABLE `tab_locais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
