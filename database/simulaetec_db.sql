-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 19-Out-2025 às 21:40
-- Versão do servidor: 5.7.36
-- versão do PHP: 8.1.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `simulaetec_db`
--
-- --------------------------------------------------------
--
-- Estrutura da tabela `tb_usuarios`
--

CREATE TABLE `tb_usuarios` (
  `cd_usuario` int(11) NOT NULL,
  `nm_usuario` varchar(100) NOT NULL,
  `ds_email` varchar(100) NOT NULL,
  `ds_senha` varchar(255) NOT NULL,
  `dt_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_desempenho_provas`
--

CREATE TABLE `tb_desempenho_provas` (
  `cd_usuario` int(11) NOT NULL,
  `nm_usuario` varchar(100) NOT NULL,
  `ds_prova` varchar(50) NOT NULL,
  `nr_acertos` int(11) NOT NULL,
  `nr_erros` int(11) NOT NULL,
  `tmp_gasto` int(11) NOT NULL,
  `nr_pontuacao` int(11) NOT NULL,
  `dt_execucao` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_questao`
--

CREATE TABLE `tb_questao` (
  `cd_questao` int(11) NOT NULL,
  `id_simulado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------
--
--
-- Estrutura da tabela `tb_alternativa`
--

CREATE TABLE `tb_alternativa` (
  `cd_alternativa` int(11) NOT NULL,
  `altern_correta` tinyint(1) NOT NULL,
  `id_questao` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Estrutura da tabela `tb_resultado`
--

CREATE TABLE `tb_resultado` (
  `cd_resultado` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_simulado` int(11) NOT NULL,
  `vl_resultado` int(11) NOT NULL,
  `dt_realizacao` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_simulado`
--

CREATE TABLE `tb_simulado` (
  `cd_simulado` int(11) NOT NULL,
  `dt_criacao` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------





--
-- Índices para tabela `tb_alternativa`
--
ALTER TABLE `tb_alternativa`
  ADD PRIMARY KEY (`cd_alternativa`),
  ADD KEY `id_questao` (`id_questao`);

--
-- Índices para tabela `tb_desempenho_provas`
--
ALTER TABLE `tb_desempenho_provas`
  ADD PRIMARY KEY (`cd_usuario`);

--
-- Índices para tabela `tb_questao`
--
ALTER TABLE `tb_questao`
  ADD PRIMARY KEY (`cd_questao`),
  ADD KEY `id_simulado` (`id_simulado`);

--
-- Índices para tabela `tb_resultado`
--
ALTER TABLE `tb_resultado`
  ADD PRIMARY KEY (`cd_resultado`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_simulado` (`id_simulado`);

--
-- Índices para tabela `tb_simulado`
--
ALTER TABLE `tb_simulado`
  ADD PRIMARY KEY (`cd_simulado`);

--
-- Índices para tabela `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  ADD PRIMARY KEY (`cd_usuario`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_alternativa`
--
ALTER TABLE `tb_alternativa`
  MODIFY `cd_alternativa` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_questao`
--
ALTER TABLE `tb_questao`
  MODIFY `cd_questao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_resultado`
--
ALTER TABLE `tb_resultado`
  MODIFY `cd_resultado` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_simulado`
--
ALTER TABLE `tb_simulado`
  MODIFY `cd_simulado` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  MODIFY `cd_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `tb_alternativa`
--
ALTER TABLE `tb_alternativa`
  ADD CONSTRAINT `tb_alternativa_ibfk_1` FOREIGN KEY (`id_questao`) REFERENCES `questao` (`cd_questao`);

--
-- Limitadores para a tabela `tb_questao`
--
ALTER TABLE `tb_questao`
  ADD CONSTRAINT `tb_questao_ibfk_1` FOREIGN KEY (`id_simulado`) REFERENCES `simulado` (`cd_simulado`);

--
-- Limitadores para a tabela `tb_resultado`
--
ALTER TABLE `tb_resultado`
  ADD CONSTRAINT `tb_resultado_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`cd_usuario`),
  ADD CONSTRAINT `tb_resultado_ibfk_2` FOREIGN KEY (`id_simulado`) REFERENCES `simulado` (`cd_simulado`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
