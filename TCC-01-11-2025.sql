CREATE DATABASE  IF NOT EXISTS `flexpoint_2025` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `flexpoint_2025`;
-- MySQL dump 10.13  Distrib 8.0.36, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: flexpoint_2025
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `biblioteca_exercicios`
--

DROP TABLE IF EXISTS `biblioteca_exercicios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `biblioteca_exercicios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fisioterapeuta_id` int(11) NOT NULL,
  `titulo_exercicio` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `url_midia` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fisioterapeuta_id` (`fisioterapeuta_id`),
  CONSTRAINT `biblioteca_exercicios_ibfk_1` FOREIGN KEY (`fisioterapeuta_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `biblioteca_exercicios`
--

LOCK TABLES `biblioteca_exercicios` WRITE;
/*!40000 ALTER TABLE `biblioteca_exercicios` DISABLE KEYS */;
INSERT INTO `biblioteca_exercicios` VALUES (1,1,'Exercícios para Coluna Lombar','3 séries 4 repetições','https://youtu.be/59XEhb5nWiE?feature=shared'),(2,1,'asdad teste','sadasdsa','https://img.freepik.com/vetores-gratis/ilustracao-de-fisioterapia-esportiva_23-2150076877.jpg');
/*!40000 ALTER TABLE `biblioteca_exercicios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consultas`
--

DROP TABLE IF EXISTS `consultas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consultas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `paciente_id` int(11) NOT NULL,
  `fisioterapeuta_id` int(11) NOT NULL,
  `data_hora` datetime NOT NULL,
  `status` enum('agendada','realizada','cancelada','pendente') DEFAULT 'pendente',
  `observacoes_consulta` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `paciente_id` (`paciente_id`),
  KEY `fisioterapeuta_id` (`fisioterapeuta_id`),
  CONSTRAINT `consultas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `consultas_ibfk_2` FOREIGN KEY (`fisioterapeuta_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consultas`
--

LOCK TABLES `consultas` WRITE;
/*!40000 ALTER TABLE `consultas` DISABLE KEYS */;
INSERT INTO `consultas` VALUES (1,3,1,'2025-07-30 22:32:41','realizada','Sessão 1/3'),(2,3,1,'2025-07-30 22:33:18','realizada','Sessão 2/3'),(3,3,1,'2025-07-30 22:33:43','realizada','Sessão 3/3'),(4,3,1,'2025-07-04 14:00:00','agendada',NULL),(5,3,1,'2025-07-02 14:00:00','agendada',NULL),(6,3,1,'2025-07-10 14:00:00','agendada',NULL),(7,3,1,'2025-07-06 09:00:00','agendada',NULL),(8,3,1,'2025-07-12 14:00:00','agendada',NULL),(9,3,1,'2025-07-31 10:00:00','agendada',NULL),(10,3,1,'2025-07-31 15:00:00','agendada',NULL),(11,3,1,'2025-08-06 14:00:00','agendada',NULL),(12,5,1,'2025-09-14 12:52:30','realizada',''),(13,5,1,'2025-10-23 12:00:00','agendada',NULL),(16,3,1,'2025-10-21 00:03:51','realizada','21321'),(17,6,1,'2025-10-21 00:04:44','realizada',''),(18,4,1,'2025-10-21 00:05:33','realizada','');
/*!40000 ALTER TABLE `consultas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dados_pacientes`
--

DROP TABLE IF EXISTS `dados_pacientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dados_pacientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `cep` varchar(9) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `estado` varchar(2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_id` (`usuario_id`),
  UNIQUE KEY `cpf` (`cpf`),
  CONSTRAINT `dados_pacientes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dados_pacientes`
--

LOCK TABLES `dados_pacientes` WRITE;
/*!40000 ALTER TABLE `dados_pacientes` DISABLE KEYS */;
INSERT INTO `dados_pacientes` VALUES (1,3,'162.175.567-31','(21) 96599-4303','Santana de Parnaíba','06502-250','Rua Dinamarca','Jardim São Luís','SP'),(2,4,'721.726.712-67','(21) 31321-3213','Maricá','24921-640','Rua Seis','Cordeirinho (Ponta Negra)','RJ'),(4,5,'019.223.828-88','(21) 96599-4303','Maricá','24921-644','Rua Bernardo Pereira Machado','Cordeirinho (Ponta Negra)','RJ');
/*!40000 ALTER TABLE `dados_pacientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `disponibilidade`
--

DROP TABLE IF EXISTS `disponibilidade`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `disponibilidade` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fisioterapeuta_id` int(11) NOT NULL,
  `dia_semana` int(11) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fim` time NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fisioterapeuta_id` (`fisioterapeuta_id`),
  CONSTRAINT `disponibilidade_ibfk_1` FOREIGN KEY (`fisioterapeuta_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `disponibilidade`
--

LOCK TABLES `disponibilidade` WRITE;
/*!40000 ALTER TABLE `disponibilidade` DISABLE KEYS */;
INSERT INTO `disponibilidade` VALUES (43,1,1,'09:00:00','18:00:00'),(44,1,2,'09:00:00','18:00:00'),(45,1,3,'09:00:00','18:00:00'),(46,1,4,'09:00:00','18:00:00'),(47,1,5,'09:00:00','18:00:00');
/*!40000 ALTER TABLE `disponibilidade` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fisioterapeuta_paciente_vinculo`
--

DROP TABLE IF EXISTS `fisioterapeuta_paciente_vinculo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fisioterapeuta_paciente_vinculo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fisioterapeuta_id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fisioterapeuta_id` (`fisioterapeuta_id`),
  KEY `paciente_id` (`paciente_id`),
  CONSTRAINT `fisioterapeuta_paciente_vinculo_ibfk_1` FOREIGN KEY (`fisioterapeuta_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fisioterapeuta_paciente_vinculo_ibfk_2` FOREIGN KEY (`paciente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fisioterapeuta_paciente_vinculo`
--

LOCK TABLES `fisioterapeuta_paciente_vinculo` WRITE;
/*!40000 ALTER TABLE `fisioterapeuta_paciente_vinculo` DISABLE KEYS */;
INSERT INTO `fisioterapeuta_paciente_vinculo` VALUES (1,1,3),(2,1,4),(3,1,5),(4,1,6);
/*!40000 ALTER TABLE `fisioterapeuta_paciente_vinculo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medicoes_adm`
--

DROP TABLE IF EXISTS `medicoes_adm`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicoes_adm` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `consulta_id` int(11) NOT NULL,
  `articulacao` enum('cotovelo','joelho') NOT NULL,
  `grau_maximo` decimal(5,2) NOT NULL,
  `grau_minimo` decimal(5,2) DEFAULT NULL,
  `timestamp_medicao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `consulta_id` (`consulta_id`),
  CONSTRAINT `medicoes_adm_ibfk_1` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medicoes_adm`
--

LOCK TABLES `medicoes_adm` WRITE;
/*!40000 ALTER TABLE `medicoes_adm` DISABLE KEYS */;
INSERT INTO `medicoes_adm` VALUES (1,1,'cotovelo',120.00,80.00,'2025-07-31 01:32:41'),(2,2,'cotovelo',132.00,90.00,'2025-07-31 01:33:18'),(3,3,'cotovelo',145.00,90.00,'2025-07-31 01:33:43'),(4,11,'cotovelo',150.00,30.00,'2025-08-06 02:00:38'),(5,11,'cotovelo',138.00,76.50,'2025-08-06 03:09:33'),(6,11,'cotovelo',150.00,114.00,'2025-08-06 03:09:38'),(7,11,'cotovelo',123.00,145.00,'2025-08-06 03:14:27'),(8,12,'cotovelo',103.50,90.00,'2025-09-14 15:52:30'),(9,12,'cotovelo',88.50,72.00,'2025-09-14 15:52:36'),(10,12,'cotovelo',111.00,84.00,'2025-09-14 15:52:48'),(11,16,'cotovelo',180.00,90.00,'2025-10-21 03:03:51'),(12,16,'cotovelo',160.00,90.00,'2025-10-21 03:04:02'),(13,16,'cotovelo',180.00,120.00,'2025-10-21 03:04:18'),(14,17,'joelho',189.00,110.00,'2025-10-21 03:04:44'),(15,17,'joelho',169.00,128.00,'2025-10-21 03:04:53'),(16,17,'cotovelo',180.00,90.00,'2025-10-21 03:05:05'),(17,18,'cotovelo',190.00,111.00,'2025-10-21 03:05:33'),(18,18,'cotovelo',180.00,110.00,'2025-10-21 03:07:22');
/*!40000 ALTER TABLE `medicoes_adm` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensagens_chat`
--

DROP TABLE IF EXISTS `mensagens_chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mensagens_chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `remetente_id` int(11) NOT NULL,
  `destinatario_id` int(11) NOT NULL,
  `conteudo_mensagem` text NOT NULL,
  `timestamp_envio` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_leitura` enum('lida','nao_lida') DEFAULT 'nao_lida',
  PRIMARY KEY (`id`),
  KEY `remetente_id` (`remetente_id`),
  KEY `destinatario_id` (`destinatario_id`),
  CONSTRAINT `mensagens_chat_ibfk_1` FOREIGN KEY (`remetente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mensagens_chat_ibfk_2` FOREIGN KEY (`destinatario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensagens_chat`
--

LOCK TABLES `mensagens_chat` WRITE;
/*!40000 ALTER TABLE `mensagens_chat` DISABLE KEYS */;
INSERT INTO `mensagens_chat` VALUES (1,1,3,'Olá Arthur','2025-07-31 02:50:45','lida'),(2,3,1,'Olá Doutor, como vai?','2025-07-31 02:51:37','lida'),(3,3,1,'oi','2025-08-06 01:15:52','lida'),(4,3,1,'a','2025-08-06 01:25:03','lida'),(5,5,1,'Oi doutor','2025-09-14 15:56:50','lida'),(6,1,3,'Teste pra ver se funciona essa bosta aqui','2025-10-07 11:26:19','lida'),(7,1,3,'ola','2025-10-21 02:08:02','lida'),(8,1,6,'ola carlos cabresto','2025-10-21 02:13:28','nao_lida'),(9,1,3,'testando aqui','2025-11-01 15:47:01','lida');
/*!40000 ALTER TABLE `mensagens_chat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plano_exercicios_paciente`
--

DROP TABLE IF EXISTS `plano_exercicios_paciente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plano_exercicios_paciente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `paciente_id` int(11) NOT NULL,
  `exercicio_id` int(11) NOT NULL,
  `observacoes_fisioterapeuta` text DEFAULT NULL,
  `data_atribuicao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `paciente_id` (`paciente_id`),
  KEY `exercicio_id` (`exercicio_id`),
  CONSTRAINT `plano_exercicios_paciente_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `plano_exercicios_paciente_ibfk_2` FOREIGN KEY (`exercicio_id`) REFERENCES `biblioteca_exercicios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plano_exercicios_paciente`
--

LOCK TABLES `plano_exercicios_paciente` WRITE;
/*!40000 ALTER TABLE `plano_exercicios_paciente` DISABLE KEYS */;
INSERT INTO `plano_exercicios_paciente` VALUES (1,3,1,'Fazer 2x Semana','2025-07-31 01:56:17'),(2,3,2,'4t534trwer','2025-08-06 00:36:52'),(3,3,1,'1,2,3','2025-09-13 17:17:30'),(4,5,1,'2x por mes','2025-09-14 15:55:46');
/*!40000 ALTER TABLE `plano_exercicios_paciente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nome_completo` varchar(255) NOT NULL,
  `tipo_usuario` enum('fisioterapeuta','paciente') NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'jose.fisio@flexpoint.com','$2a$10$1Cwn/oG3KRY9aiezSg04Iu.k1KOD103L88W/sLICNkVNYqFJzMgcO','Dr. José Almeida','fisioterapeuta','2025-07-31 00:39:34'),(2,'ana.silva@email.com','$2y$10$sCSDxoSbYHAKh3RgbQipWeuBudkt9TavHMNzf4eyIAcPZf6ka5bIe','Ana Silva','paciente','2025-07-31 00:39:34'),(3,'ateniobravo@gmail.com','$2y$10$xCys4oOAlMauVN4Tf.OLwuTJ4bhehTH9cNRnOvz4aRFe.UyNWWHru','Arthur Medeiros dos Santos','paciente','2025-07-31 01:05:09'),(4,'teste@gmail.com','$2y$10$SFDaVt74Odr3Esr4wY5RMOfFKAts/9w6EtgysYH4VUZ/f7ezvhNB.','usernovo','paciente','2025-08-06 00:21:43'),(5,'testenovo@gmail.com','$2y$10$gNJkTsipo.h.3udaIJZCUe7yeJPdiBuEAv3pZF6uhsSlcK5LZnLiG','testenovo','paciente','2025-09-14 15:36:49'),(6,'carloscabresto@gmail.com','$2y$10$CKE4fMIsoTVAh4m45YjrfugovFZATNE75NzuPepG8rukcsd4i7I0y','Carlos Cabresto','paciente','2025-10-07 11:28:42');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'flexpoint_2025'
--

--
-- Dumping routines for database 'flexpoint_2025'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-01 13:06:32
