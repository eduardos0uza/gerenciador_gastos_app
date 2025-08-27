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

-- Copiando estrutura para tabela gerenciador_gastos.gastos
CREATE TABLE IF NOT EXISTS `gastos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data` date NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `gastos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela gerenciador_gastos.gastos: ~13 rows (aproximadamente)
INSERT INTO `gastos` (`id`, `usuario_id`, `categoria`, `valor`, `data`, `descricao`) VALUES
	(1, 1, 'Alimentação', 100.00, '2025-08-23', 'Mercado'),
	(4, 1, 'Alimentação', 50.00, '2025-08-23', 'Mercado'),
	(5, 1, 'Saúde', 50.00, '2025-08-20', 'Paracetamol'),
	(7, 1, 'Moradia', 800.00, '2025-08-18', 'Aluguel'),
	(8, 1, 'Outros', 200.00, '2025-08-05', 'Cartão Santader'),
	(10, 1, 'Alimentação', 50.00, '2025-05-20', 'Mercado'),
	(19, 1, 'Saúde', 350.00, '0000-00-00', 'Remedio'),
	(20, 1, 'Lazer', 800.00, '0000-00-00', 'Viagem'),
	(21, 5, 'Alimentação', 0.00, '2025-08-24', ''),
	(22, 5, 'Transporte', 0.00, '2025-08-24', ''),
	(23, 5, 'Lazer', 0.00, '2025-08-24', ''),
	(24, 5, 'Saúde', 0.00, '2025-08-24', ''),
	(25, 5, 'Outros', 0.00, '2025-08-24', '');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
