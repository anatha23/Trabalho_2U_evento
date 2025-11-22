-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06/11/2025 às 12:11
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `eventos`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `area_tematica`
--

CREATE TABLE `area_tematica` (
  `Id_Area` int(11) NOT NULL,
  `Nome_Area` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `palestra`
--

CREATE TABLE `palestra` (
  `Id_Palestra` int(11) NOT NULL,
  `Titulo` varchar(20) DEFAULT NULL,
  `Descricao` text DEFAULT NULL,
  `Horario_Inicio` time DEFAULT NULL,
  `Duracao_Minutos` int(11) DEFAULT NULL,
  `Id_Palestrante` int(11) DEFAULT NULL,
  `Id_Area` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `palestrante`
--

CREATE TABLE `palestrante` (
  `Id_Palestrante` int(11) NOT NULL,
  `Nome` varchar(60) NOT NULL,
  `Formacao` varchar(30) NOT NULL,
  `Empresa` varchar(20) DEFAULT NULL,
  `Bio_Resumida` text DEFAULT NULL,
  `Email` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `participante`
--

CREATE TABLE `participante` (
  `Id_Participante` int(11) DEFAULT NULL,
  `Nome` varchar(60) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `Tipo_Ingresso` varchar(11) DEFAULT NULL,
  `Data_Inscricao` date DEFAULT NULL,
  `Id_Palestra` int(11) NOT NULL,
  `CPF_Participante` decimal(11,0) NOT NULL,
  `Data_Registro` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `area_tematica`
--
ALTER TABLE `area_tematica`
  ADD PRIMARY KEY (`Id_Area`);

--
-- Índices de tabela `palestra`
--
ALTER TABLE `palestra`
  ADD PRIMARY KEY (`Id_Palestra`),
  ADD KEY `fk_palestrante` (`Id_Palestrante`),
  ADD KEY `fk_area_tematica` (`Id_Area`);

--
-- Índices de tabela `palestrante`
--
ALTER TABLE `palestrante`
  ADD PRIMARY KEY (`Id_Palestrante`);

--
-- Índices de tabela `participante`
--
ALTER TABLE `participante`
  ADD PRIMARY KEY (`Id_Palestra`,`CPF_Participante`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `area_tematica`
--
ALTER TABLE `area_tematica`
  MODIFY `Id_Area` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `palestra`
--
ALTER TABLE `palestra`
  MODIFY `Id_Palestra` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `palestrante`
--
ALTER TABLE `palestrante`
  MODIFY `Id_Palestrante` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `palestra`
--
ALTER TABLE `palestra`
  ADD CONSTRAINT `fk_area_tematica` FOREIGN KEY (`Id_Area`) REFERENCES `area_tematica` (`Id_Area`),
  ADD CONSTRAINT `fk_palestrante` FOREIGN KEY (`Id_Palestrante`) REFERENCES `palestrante` (`Id_Palestrante`);

--
-- Restrições para tabelas `participante`
--
ALTER TABLE `participante`
  ADD CONSTRAINT `fk_palestra` FOREIGN KEY (`Id_Palestra`) REFERENCES `palestra` (`Id_Palestra`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
