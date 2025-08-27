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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.gastos: ~0 rows (aproximadamente)
INSERT INTO `gastos` (`id`, `usuario_id`, `descricao`, `categoria`, `valor`, `data`) VALUES
	(6, 1, 'Cartão Santader', 'Catão', 500.00, '2025-08-24 05:57:15'),
	(7, 1, 'mercado', 'alimento', 5000.00, '2025-08-24 06:00:01'),
	(8, 1, 'Onibus', 'Transporte', 500.00, '2025-08-24 06:07:04'),
	(9, 1, 'Onibus', 'Transporte', 500.00, '2025-08-24 06:08:07'),
	(10, 1, 'Onibus', 'Transporte', 500.00, '2025-08-24 06:08:49'),
	(11, 1, 'Onibus', 'Transporte', 500.00, '2025-08-24 06:09:23'),
	(12, 2, 'Onibus', 'Transporte', 50.00, '2025-08-24 06:21:42');

-- Copiando estrutura para tabela gerenciador_gastos.lembretes
CREATE TABLE IF NOT EXISTS `lembretes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descricao` varchar(255) NOT NULL,
  `data` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.lembretes: ~5 rows (aproximadamente)
INSERT INTO `lembretes` (`id`, `descricao`, `data`) VALUES
	(1, 'Mercado', '2025-08-26 09:12:00'),
	(2, 'Aluguel', '2025-09-05 09:00:00'),
	(3, 'mercado', '2025-08-24 07:33:00'),
	(4, 'Onibus', '2025-08-19 06:35:00'),
	(5, 'Cartão Santader', '2025-08-22 08:37:00');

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
  `criado_em` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.usuarios: ~3 rows (aproximadamente)
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `criado_em`) VALUES
	(1, 'Eduardo Silva', 'eduardodd123@gmail.com', '$2y$10$NJVW2DPwm5WJLSF2hv9tF.djYLfJHJbGotfNXKSuJuc0dtm8Yt.W2', '2025-08-24 05:38:00'),
	(2, 'Fabiana b.silva', 'eduardodd321@gmail.com', '$2y$10$ldJSSnjNbgG2TByIKZOou.3Xuzgn5dsX8Tj6SfyZLcRO4Fwwfg7KO', '2025-08-24 05:38:49'),
	(3, 'admin', 'eduardodd537@gmail.com', '$2y$10$W1u.bIe4nhweVeREfhClOOtlSV7FNu2dPiuu5dWrUrYfQXYOdD0Qu', '2025-08-24 05:46:26');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
