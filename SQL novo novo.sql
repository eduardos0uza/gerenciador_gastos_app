-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           10.4.32-MariaDB - mariadb.org binary distribution
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Copiando estrutura do banco de dados para gerenciador_gastos
CREATE DATABASE IF NOT EXISTS `gerenciador_gastos` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `gerenciador_gastos`;

-- Copiando estrutura para tabela gerenciador_gastos.assinaturas
CREATE TABLE IF NOT EXISTS `assinaturas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `plano_id` int(11) NOT NULL,
  `data_inicio` datetime NOT NULL DEFAULT current_timestamp(),
  `data_fim` datetime DEFAULT NULL,
  `status` enum('ativa','expirada','cancelada') DEFAULT 'ativa',
  PRIMARY KEY (`id`),
  KEY `plano_id` (`plano_id`),
  CONSTRAINT `assinaturas_ibfk_1` FOREIGN KEY (`plano_id`) REFERENCES `planos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.assinaturas: ~2 rows (aproximadamente)
INSERT INTO `assinaturas` (`id`, `usuario_id`, `plano_id`, `data_inicio`, `data_fim`, `status`) VALUES
	(1, 1, 1, '2025-08-25 17:59:00', '2025-09-24 22:59:00', 'ativa'),
	(2, 1, 2, '2025-08-25 18:02:03', '2025-09-24 23:02:03', 'ativa');

-- Copiando estrutura para tabela gerenciador_gastos.categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `categorias_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.categorias: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gerenciador_gastos.contatos
CREATE TABLE IF NOT EXISTS `contatos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `mensagem` text DEFAULT NULL,
  `data` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.contatos: ~2 rows (aproximadamente)
INSERT INTO `contatos` (`id`, `nome`, `email`, `telefone`, `mensagem`, `data`) VALUES
	(3, 'Eduardo Silva', 'eduardodd537@gmail.com', '22998960237', 'tasdasdas', '2025-08-24 02:01:37'),
	(4, 'Eduardo Silva', 'eduardodd537@gmail.com', '22998960237', 'dasdas', '2025-08-24 02:02:55');

-- Copiando estrutura para tabela gerenciador_gastos.gastos
CREATE TABLE IF NOT EXISTS `gastos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `descricao` varchar(255) DEFAULT '',
  `categoria` varchar(50) DEFAULT '',
  `valor` decimal(10,2) DEFAULT 0.00,
  `data` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `gastos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.gastos: ~14 rows (aproximadamente)
INSERT INTO `gastos` (`id`, `usuario_id`, `descricao`, `categoria`, `valor`, `data`) VALUES
	(11, 3, 'Mercado', 'Alimentação', 1000.00, '2025-08-24 06:09:23'),
	(12, 2, 'Onibus', 'Transporte', 50.00, '2025-08-24 06:21:42'),
	(14, 4, 'Almoco', 'Alimentação', 30.00, '2025-08-25 13:12:41'),
	(15, 4, 'Uber', 'Transporte', 50.00, '2025-08-25 13:12:58'),
	(17, 3, 'Final de Semana', 'Lazer', 800.00, '2025-08-25 13:54:33'),
	(18, 3, 'Gasolina', 'Transporte', 300.00, '2025-08-25 13:54:55'),
	(19, 3, 'Remedio', 'Saúde', 150.00, '2025-08-25 13:55:21'),
	(20, 3, 'Cartão Santader', 'Outros', 800.00, '2025-08-25 13:55:40'),
	(24, 3, 'Mercado', 'Alimentação', 500.00, '2025-08-25 15:55:15'),
	(25, 3, 'Aluguel', 'Alimentação', 800.00, '2025-08-25 18:39:30'),
	(26, 6, 'iFood', 'Alimentação', 50.00, '2025-08-25 20:53:34'),
	(27, 6, 'Uber', 'Transporte', 30.00, '2025-08-25 20:55:58'),
	(28, 3, 'Gasolina', 'Transporte', 500.00, '2025-08-25 21:23:02'),
	(29, 6, 'Parque', 'Lazer', 100.00, '2025-08-25 21:37:23');

-- Copiando estrutura para tabela gerenciador_gastos.lembretes
CREATE TABLE IF NOT EXISTS `lembretes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descricao` varchar(255) NOT NULL,
  `data` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.lembretes: ~6 rows (aproximadamente)
INSERT INTO `lembretes` (`id`, `descricao`, `data`) VALUES
	(1, 'Mercado', '2025-08-26 09:12:00'),
	(2, 'Aluguel', '2025-09-05 09:00:00'),
	(3, 'mercado', '2025-08-24 07:33:00'),
	(4, 'Onibus', '2025-08-19 06:35:00'),
	(5, 'Cartão Santader', '2025-08-22 08:37:00'),
	(6, 'Lazer', '2025-08-26 09:12:00');

-- Copiando estrutura para tabela gerenciador_gastos.pagamentos
CREATE TABLE IF NOT EXISTS `pagamentos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `plano_id` int(11) NOT NULL,
  `pago` tinyint(1) DEFAULT 0,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.pagamentos: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gerenciador_gastos.planos
CREATE TABLE IF NOT EXISTS `planos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `limite` decimal(10,2) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.planos: ~4 rows (aproximadamente)
INSERT INTO `planos` (`id`, `nome`, `limite`, `preco`) VALUES
	(1, 'Básico', 1000.00, 29.90),
	(2, 'Premium', 5000.00, 59.90),
	(3, 'Master', 10000.00, 99.90),
	(4, 'Full Acesso', 1000000.00, 199.90);

-- Copiando estrutura para tabela gerenciador_gastos.planos_escolhidos
CREATE TABLE IF NOT EXISTS `planos_escolhidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(100) DEFAULT NULL,
  `plano` varchar(50) DEFAULT NULL,
  `data` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.planos_escolhidos: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gerenciador_gastos.saldos
CREATE TABLE IF NOT EXISTS `saldos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `valor` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `saldos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.saldos: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gerenciador_gastos.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `plano_id` int(11) DEFAULT 1,
  `pagamento_aprovado` tinyint(1) DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `plano_id` (`plano_id`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`plano_id`) REFERENCES `planos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.usuarios: ~4 rows (aproximadamente)
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `plano_id`, `pagamento_aprovado`, `criado_em`) VALUES
	(1, 'Eduardo Silva', 'eduardo@email.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 1, '2025-08-25 18:51:15'),
	(2, 'Cliente Teste', 'teste@email.com', 'aa1bf4646de67fd9086cf6c79007026c', 2, 0, '2025-08-25 18:51:15'),
	(3, 'Eduardo Silva', 'eduardodd123@gmail.com', '$2y$10$U671Vs7yJpJglXTDjTtTk.bjUoNS06V/Bw3JvVjwrss6Gn8VS2cKW', 3, 1, '2025-08-25 18:53:50'),
	(6, 'Matheus', 'theeusferreira012@gmail.com', '$2y$10$4PizZ.j..P.D/FTR0LFb/ex2HTMM5Q/A1K2e8QZu5lME4D45cR8oO', 3, 0, '2025-08-25 23:51:45');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
