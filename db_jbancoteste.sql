-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/06/2026 às 18:54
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
-- Banco de dados: `db_jbancoteste`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `clienteid` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `endereco` varchar(100) DEFAULT NULL,
  `cidade` varchar(50) DEFAULT NULL,
  `cep` char(9) DEFAULT NULL,
  `pais` varchar(50) DEFAULT NULL,
  `email` char(30) DEFAULT NULL,
  `Ativo` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`clienteid`, `nome`, `endereco`, `cidade`, `cep`, `pais`, `email`, `Ativo`) VALUES
(3, 'João Gabriel Lopes Girardi de Paiva Lacerda', 'Rua Jose Furtado Nunes, 130', 'sao paulo', '38060320', 'Brasil', 'joaogabrielgplacerda@gmail.com', 1),
(10, 'João Gabriel Lopes Girardi de Paiva Lacerda', 'Rua Jose Furtado Nunes, 130', 'laranja', '38060320', 'Brasil', 'joaogabrielgplacerda@gmail.com', 1),
(11, 'João Gabriel Lopes Girardi de Paiva Lacerda', 'Rua Jose Furtado Nunes, 130', 'Uberaba', '38060320', 'Brasil', 'joaogabrielgplacerda@gmail.com', 1),
(12, 'João Gabriel Lopes Girardi de Paiva Lacerda', 'Rua Jose Furtado Nunes, 130', 'Uberaba', '38060320', 'Brasil', 'joaogabrielgplacerda@gmail.com', 0),
(13, 'Maria', 'Rua Jose Furtado Nunes, 130', 'Uberaba', '38060320', 'Brasil', 'joaogabrielgplacerda@gmail.com', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`clienteid`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `clienteid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
