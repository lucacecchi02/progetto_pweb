-- Progettazione Web 
DROP DATABASE if exists cecchi_636085; 
CREATE DATABASE cecchi_636085; 
USE cecchi_636085; 
-- MySQL dump 10.13  Distrib 5.7.28, for Win64 (x86_64)
--
-- Host: localhost    Database: cecchi_636085
-- ------------------------------------------------------
-- Server version	5.7.28

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `campi`
--

DROP TABLE IF EXISTS `campi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campi` (
  `campo` varchar(255) NOT NULL,
  `disponibile` tinyint(1) NOT NULL,
  PRIMARY KEY (`campo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campi`
--

LOCK TABLES `campi` WRITE;
/*!40000 ALTER TABLE `campi` DISABLE KEYS */;
INSERT INTO `campi` VALUES ('Campo da calcetto a 5',1),('Campo da calcetto a 5 coperto',1),('Campo da calcio a 7',1);
/*!40000 ALTER TABLE `campi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `giocatori`
--

DROP TABLE IF EXISTS `giocatori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `giocatori` (
  `codiceFiscale` varchar(16) NOT NULL,
  `squadra` varchar(255) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `cognome` varchar(255) NOT NULL,
  `capitano` tinyint(1) NOT NULL,
  PRIMARY KEY (`codiceFiscale`),
  KEY `fk_squadra_giocatore` (`squadra`),
  CONSTRAINT `fk_squadra_giocatore` FOREIGN KEY (`squadra`) REFERENCES `squadre` (`squadra`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `giocatori`
--

LOCK TABLES `giocatori` WRITE;
/*!40000 ALTER TABLE `giocatori` DISABLE KEYS */;
INSERT INTO `giocatori` VALUES ('BLUGIO80A01H506V','Le Tigri del Gol','Giovanna','Blu',1),('BNCALE80A01H511A','Gli Orsi Bianchi','Alessandro','Bianchi',1),('BNCPLO80A01H503S','Le Pantere Nere','Paolo','Bianchi',1),('CCCALC01G29H635E','Fc Unipi','Leonardo','Lentini',0),('CCCALC01G29H635W','Gli Arditi','Alessio','Cecchi',0),('CCCAND01G29H635W','Gli Arditi','Andrea','Cecchi',0),('CCCLCU02H19G843F','Fc Unipi','Elia','Tonci',1),('CCCLCU02H19G843P','Fc Unipi','Andrea','Doni',0),('CCCLCU02H19G843S','Fc Unipi','Dario','Falaschi',0),('CCCLCU02H19G843T','Fc Unipi','Lorenzo','Bernardini',0),('CCCLCU02H19G843W','Gli Arditi','Luca','Cecchi',1),('GLGLUI80A01H505U','I Falchi Bianchi','Luigi','Gialli',1),('GLLSAR80A01H516F','Le Locomotive','Sara','Gialli',1),('GLLSIM80A01H510Z','Le Aquile Veloce','Simona','Gialli',1),('MRRCAR80A01H508X','Gli Squali','Carla','Marroni',1),('NRILAU80A01H514D','I Cobra','Laura','Neri',1),('NRNANN80A01H504T','Gli Scorpioni','Anna','Neri',1),('RSICHI80A01H518H','I Guerrieri del Gol','Chiara','Rosa',1),('RSOMAR80A01H509Y','I Leoni della Rete','Marco','Rosa',1),('RSSMRA80A01H501Q','Fulmini Rossi','Mario','Rossi',1),('VRDALB80A01H517G','Gli Elefanti Rosa','Alberto','Verdi',1),('VRDGPP80A01H502R','I Lupi del Goal','Giuseppe','Verdi',1);
/*!40000 ALTER TABLE `giocatori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `giocatoriiscritti`
--

DROP TABLE IF EXISTS `giocatoriiscritti`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `giocatoriiscritti` (
  `codiceFiscale` varchar(16) NOT NULL,
  `username` varchar(255) NOT NULL,
  PRIMARY KEY (`codiceFiscale`,`username`),
  KEY `fk_username` (`username`),
  KEY `fk_CF` (`codiceFiscale`),
  CONSTRAINT `fk_CF` FOREIGN KEY (`codiceFiscale`) REFERENCES `giocatori` (`codiceFiscale`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_username` FOREIGN KEY (`username`) REFERENCES `iscritti` (`username`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `giocatoriiscritti`
--

LOCK TABLES `giocatoriiscritti` WRITE;
/*!40000 ALTER TABLE `giocatoriiscritti` DISABLE KEYS */;
INSERT INTO `giocatoriiscritti` VALUES ('BLUGIO80A01H506V','giovanna'),('BNCALE80A01H511A','alessandro'),('BNCPLO80A01H503S','paolo'),('CCCLCU02H19G843F','elinator2002'),('CCCLCU02H19G843W','luchino02'),('GLGLUI80A01H505U','luigi'),('GLLSAR80A01H516F','sara'),('GLLSIM80A01H510Z','simona'),('MRRCAR80A01H508X','carla'),('NRILAU80A01H514D','laura'),('NRNANN80A01H504T','anna'),('RSICHI80A01H518H','chiara'),('RSOMAR80A01H509Y','marco'),('RSSMRA80A01H501Q','mario'),('VRDALB80A01H517G','alberto'),('VRDGPP80A01H502R','giuseppe');
/*!40000 ALTER TABLE `giocatoriiscritti` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `iscritti`
--

DROP TABLE IF EXISTS `iscritti`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `iscritti` (
  `nome` varchar(255) NOT NULL,
  `cognome` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `hash` varchar(255) NOT NULL,
  `telefono` varchar(10) NOT NULL,
  `codiceFiscale` varchar(16) NOT NULL,
  PRIMARY KEY (`username`),
  UNIQUE KEY `UQ_codiceFiscale` (`codiceFiscale`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `telefono` (`telefono`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `iscritti`
--

LOCK TABLES `iscritti` WRITE;
/*!40000 ALTER TABLE `iscritti` DISABLE KEYS */;
INSERT INTO `iscritti` VALUES ('Luca','Cecchi','admin','admin@admin.com','$2y$10$gYWmg1a75ImhTqtHbaYjw.5//Tr2Mz/ZsxDfXBjYuqRAoCAQCAJOi','3331112222','CCPLCU02H19G843W'),('Alberto','Verdi','alberto','alberto.verdi@gmail.com','$2y$10$dNSnkU.k0N.Mp.HUlr22U.smsrOFAn4hlDix11IJsypHxS9Tiic.O','3337890123','VRDALB80A01H517G'),('Alessandro','Bianchi','alessandro','alessandro.bianchi@gmail.com','$2y$10$MbkIbASD/.Ct1rILeLXKweTy5PmG3tNKydc/5JvlUDj8WLs.Vt3yO','3330234567','BNCALE80A01H511A'),('Anna','Neri','anna','anna.neri@gmail.com','$2y$10$vDZt.SnzZP0fVZjN8m.fWuHEmT3.FypvYat9z1eG0HvZEj9h6geIq','3334567890','NRNANN80A01H504T'),('Carla','Marroni','carla','carla.marroni@gmail.com','$2y$10$Dt83t1HJaJkiEfyk0FDWbO0ppezpGBMIMOzBpUSwQw25CfZlW8omy','3338901234','MRRCAR80A01H508X'),('Chiara','Rosa','chiara','chiara.rosa@gmail.com','$2y$10$DcyXHosrGcaWUX3eJqmAOee98UkQScp0QHk7i4eamqZttQdnOGzxS','3330901234','RSICHI80A01H518H'),('Elia','Tonci','elinator2002','elia.tonci@gmail.com','$2y$10$VUwIx59d9K1h/eVn84Ly7OHrMmeCFabPqLPDeuJdMsQ7VOQO7Yhbq','3333333333','CCCLCU02H19G843F'),('Giovanna','Blu','giovanna','giovanna.blu@gmail.com','$2y$10$8RJM/Tbb1CRxH4tkuExyGOswpaYE.PcEGcyhBtSHdWvhTQwHFhm/y','3336789012','BLUGIO80A01H506V'),('Giuseppe','Verdi','giuseppe','giuseppe.verdi@gmail.com','$2y$10$eha2sdC6mtgKSB9tDhKvG.cso65AadYNzQR/GDSto3vXwucOpFA3e','3332345678','VRDGPP80A01H502R'),('Laura','Neri','laura','laura.neri@gmail.com','$2y$10$xcwYh0Xym1Pgec55OH8SAuwdlwwfW2pj5Ji9bsSxPIOJyL/itjNQK','3338567890','NRILAU80A01H514D'),('Luca','Cecchi','luchino02','lucacecchi02@gmail.com','$2y$10$okh5vXB8peE0/OYJ.Unmze6d3/5DUwUJ9WLHj5/TPxCAHBNfBThjK','3669742896','CCCLCU02H19G843W'),('Luigi','Gialli','luigi','luigi.gialli@gmail.com','$2y$10$GuHhXavDN3gRq8tmxSPfc.JYEDRyrzoL3hxdghW8oEwZg8CH2Fpiu','3335678901','GLGLUI80A01H505U'),('Marco','Rosa','marco','marco.rosa@gmail.com','$2y$10$pfZTQb6Gr70zEuAoWbvizOZiIjeg1AO72Brv7K7/ouduc8xOMxpgi','3339012345','RSOMAR80A01H509Y'),('Mario','Rossi','mario','mario.rossi@gmail.com','$2y$10$5/jA.hhffj9h3wHMTR/xwu2D5x3YQsgn9lE./7D6zjY8fIEfNnjuK','3331234567','RSSMRA80A01H501Q'),('Paolo','Bianchi','paolo','paolo.bianchi@gmail.com','$2y$10$YJyti50X8uw2brWgOnzuH.PC6Hrn3XIWFykk6TEYMLKWxxXjoA3Mm','3333456789','BNCPLO80A01H503S'),('Sara','Gialli','sara','sara.gialli@gmail.com','$2y$10$CjLYzEX7U3PLQLnJTwE5e.qCjwEH9iZ7JAm03n/t37veugHzTSrpu','3336789018','GLLSAR80A01H516F'),('Simona','Gialli','simona','simona.gialli@gmail.com','$2y$10$jRkHkq1QwOZKjvfJKz9SW.eNW.B1lhZk7ttMXHwuOVNi/qi8i9hC6','3330123456','GLLSIM80A01H510Z');
/*!40000 ALTER TABLE `iscritti` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partecipazione`
--

DROP TABLE IF EXISTS `partecipazione`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `partecipazione` (
  `squadra` varchar(255) NOT NULL,
  `torneo` varchar(255) NOT NULL,
  `girone` char(1) NOT NULL,
  `punti` int(11) NOT NULL DEFAULT '0',
  `DataIscrizione` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`squadra`,`torneo`),
  KEY `fk_torneo` (`torneo`),
  KEY `fk_squadra` (`squadra`),
  CONSTRAINT `fk_squadra` FOREIGN KEY (`squadra`) REFERENCES `squadre` (`squadra`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_torneo` FOREIGN KEY (`torneo`) REFERENCES `tornei` (`torneo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partecipazione`
--

LOCK TABLES `partecipazione` WRITE;
/*!40000 ALTER TABLE `partecipazione` DISABLE KEYS */;
INSERT INTO `partecipazione` VALUES ('Fc Unipi','campionato calcetto','A',3,'2023-12-01 20:42:50'),('Fc Unipi','estivo a 7','A',0,'2024-04-15 12:41:23'),('Fulmini Rossi','campionato calcetto','A',4,'2023-12-05 20:42:50'),('Gli Arditi','campionato calcetto','A',4,'2023-12-02 20:42:50'),('Gli Arditi','estivo a 7','A',0,'2024-04-13 19:42:50'),('Gli Elefanti Rosa','campionato calcetto','D',0,'2023-12-14 20:42:50'),('Gli Orsi Bianchi','campionato calcetto','C',0,'2023-12-10 20:42:50'),('Gli Scorpioni','campionato calcetto','B',1,'2023-12-05 23:00:00'),('Gli Squali','campionato calcetto','C',1,'2023-12-04 20:42:50'),('I Cobra','campionato calcetto','D',0,'2023-12-03 20:42:50'),('I Falchi Bianchi','campionato calcetto','B',3,'2023-12-11 20:42:50'),('I Guerrieri del Gol','campionato calcetto','D',0,'2023-12-16 20:42:50'),('I Leoni della Rete','campionato calcetto','C',1,'2023-12-15 20:42:50'),('I Lupi del Goal','campionato calcetto','A',0,'2023-12-08 20:42:50'),('Le Aquile Veloce','campionato calcetto','C',0,'2023-12-12 20:42:50'),('Le Locomotive','campionato calcetto','D',0,'2023-12-07 20:42:50'),('Le Pantere Nere','campionato calcetto','B',0,'2023-12-09 20:42:50'),('Le Tigri del Gol','campionato calcetto','B',1,'2023-12-13 20:42:50');
/*!40000 ALTER TABLE `partecipazione` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partite`
--

DROP TABLE IF EXISTS `partite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `partite` (
  `squadra1` varchar(255) NOT NULL,
  `squadra2` varchar(255) NOT NULL,
  `goal1` int(11) NOT NULL,
  `goal2` int(11) NOT NULL,
  `torneo` varchar(255) NOT NULL,
  PRIMARY KEY (`squadra1`,`squadra2`),
  KEY `fk_torneo2` (`torneo`),
  KEY `fk_squadra1` (`squadra1`),
  KEY `fk_squadra1_torneo` (`squadra1`,`torneo`),
  KEY `fk_squadra2_torneo` (`squadra2`,`torneo`),
  CONSTRAINT `fk_squadra1` FOREIGN KEY (`squadra1`) REFERENCES `squadre` (`squadra`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_squadra1_torneo` FOREIGN KEY (`squadra1`, `torneo`) REFERENCES `partecipazione` (`squadra`, `torneo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_squadra2` FOREIGN KEY (`squadra2`) REFERENCES `squadre` (`squadra`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_squadra2_torneo` FOREIGN KEY (`squadra2`, `torneo`) REFERENCES `partecipazione` (`squadra`, `torneo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_torneo2` FOREIGN KEY (`torneo`) REFERENCES `tornei` (`torneo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partite`
--

LOCK TABLES `partite` WRITE;
/*!40000 ALTER TABLE `partite` DISABLE KEYS */;
INSERT INTO `partite` VALUES ('Fc Unipi','Gli Arditi',1,2,'campionato calcetto'),('Fc Unipi','I Lupi del Goal',1,0,'campionato calcetto'),('Fulmini Rossi','I Lupi del Goal',2,1,'campionato calcetto'),('Gli Arditi','Fulmini Rossi',1,1,'campionato calcetto'),('Gli Scorpioni','Le Tigri del Gol',1,1,'campionato calcetto'),('Gli Squali','I Leoni della Rete',1,1,'campionato calcetto'),('Le Pantere Nere','I Falchi Bianchi',1,2,'campionato calcetto');
/*!40000 ALTER TABLE `partite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prenotazioni`
--

DROP TABLE IF EXISTS `prenotazioni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prenotazioni` (
  `username` varchar(255) NOT NULL,
  `campo` varchar(255) NOT NULL,
  `orario` float NOT NULL,
  `dataP` date NOT NULL,
  `numeroOre` float NOT NULL,
  PRIMARY KEY (`campo`,`orario`,`dataP`),
  KEY `fk_username2` (`username`),
  CONSTRAINT `fk_campo` FOREIGN KEY (`campo`) REFERENCES `campi` (`campo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_username_p` FOREIGN KEY (`username`) REFERENCES `iscritti` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prenotazioni`
--

LOCK TABLES `prenotazioni` WRITE;
/*!40000 ALTER TABLE `prenotazioni` DISABLE KEYS */;
INSERT INTO `prenotazioni` VALUES ('luchino02','Campo da calcetto a 5',10,'2024-02-08',1),('luchino02','Campo da calcetto a 5',10.5,'2024-03-28',1),('luchino02','Campo da calcetto a 5',11,'2024-02-08',1),('luchino02','Campo da calcetto a 5',11,'2024-02-15',1),('luchino02','Campo da calcetto a 5',11,'2024-03-30',1),('luchino02','Campo da calcetto a 5',11.5,'2024-02-09',1),('luchino02','Campo da calcetto a 5',11.5,'2024-02-16',1.5),('luchino02','Campo da calcetto a 5',11.5,'2024-03-27',1),('luchino02','Campo da calcetto a 5',12,'2024-02-07',1),('luchino02','Campo da calcetto a 5',12,'2024-02-08',1.5),('luchino02','Campo da calcetto a 5',12,'2024-02-14',1),('luchino02','Campo da calcetto a 5',12,'2024-02-15',1.5),('luchino02','Campo da calcetto a 5',12,'2024-02-21',1),('luchino02','Campo da calcetto a 5',12,'2024-02-22',1),('luchino02','Campo da calcetto a 5',12,'2024-04-25',1),('luchino02','Campo da calcetto a 5',12.5,'2024-02-06',1),('luchino02','Campo da calcetto a 5',12.5,'2024-03-29',1),('luchino02','Campo da calcetto a 5',12.5,'2024-03-30',1),('luchino02','Campo da calcetto a 5',12.5,'2024-04-27',1),('luchino02','Campo da calcetto a 5',13,'2024-02-07',1),('luchino02','Campo da calcetto a 5',13,'2024-04-25',1),('luchino02','Campo da calcetto a 5',13,'2024-04-26',1),('luchino02','Campo da calcetto a 5',13.5,'2024-02-15',1),('luchino02','Campo da calcetto a 5',13.5,'2024-03-23',1),('luchino02','Campo da calcetto a 5',13.5,'2024-03-28',1.5),('luchino02','Campo da calcetto a 5',13.5,'2024-03-30',1),('luchino02','Campo da calcetto a 5',14,'2024-02-08',1),('luchino02','Campo da calcetto a 5',14,'2024-02-14',1),('luchino02','Campo da calcetto a 5',14,'2024-02-16',1),('luchino02','Campo da calcetto a 5',14,'2024-04-25',1),('luchino02','Campo da calcetto a 5',14,'2024-04-27',1),('luchino02','Campo da calcetto a 5',14.5,'2024-02-07',1),('luchino02','Campo da calcetto a 5',14.5,'2024-02-09',1.5),('luchino02','Campo da calcetto a 5',14.5,'2024-02-23',1),('luchino02','Campo da calcetto a 5',14.5,'2024-03-23',1),('luchino02','Campo da calcetto a 5',14.5,'2024-03-29',1),('luchino02','Campo da calcetto a 5',14.5,'2024-03-30',1),('luchino02','Campo da calcetto a 5',15,'2024-03-31',1),('luchino02','Campo da calcetto a 5',15,'2024-05-09',1),('luchino02','Campo da calcetto a 5',15.5,'2024-02-22',1.5),('luchino02','Campo da calcetto a 5',15.5,'2024-03-28',1),('luchino02','Campo da calcetto a 5',15.5,'2024-04-25',1),('luchino02','Campo da calcetto a 5',16,'2024-02-01',1),('luchino02','Campo da calcetto a 5',16,'2024-02-08',1),('luchino02','Campo da calcetto a 5',16,'2024-02-09',1),('luchino02','Campo da calcetto a 5',16,'2024-02-24',1),('luchino02','Campo da calcetto a 5',16,'2024-03-30',1),('luchino02','Campo da calcetto a 5',16,'2024-04-26',1),('luchino02','Campo da calcetto a 5',16,'2024-05-04',1),('luchino02','Campo da calcetto a 5',16.5,'2024-02-15',1),('luchino02','Campo da calcetto a 5',16.5,'2024-02-16',2),('luchino02','Campo da calcetto a 5',16.5,'2024-02-17',1),('luchino02','Campo da calcetto a 5',16.5,'2024-02-28',1),('elinator2002','Campo da calcetto a 5',16.5,'2024-03-29',1),('luchino02','Campo da calcetto a 5',16.5,'2024-04-18',1),('elinator2002','Campo da calcetto a 5',16.5,'2024-04-25',1.5),('elinator2002','Campo da calcetto a 5',16.5,'2024-05-10',1.5),('luchino02','Campo da calcetto a 5',17,'2024-02-09',1),('luchino02','Campo da calcetto a 5',17,'2024-02-14',1),('luchino02','Campo da calcetto a 5',17,'2024-02-21',1),('luchino02','Campo da calcetto a 5',17,'2024-02-22',1),('luchino02','Campo da calcetto a 5',17,'2024-03-28',1),('luchino02','Campo da calcetto a 5',17,'2024-04-03',1),('luchino02','Campo da calcetto a 5',17,'2024-04-26',1),('luchino02','Campo da calcetto a 5',17,'2024-04-27',1),('luchino02','Campo da calcetto a 5',17.5,'2024-02-01',1),('luchino02','Campo da calcetto a 5',17.5,'2024-02-08',1),('luchino02','Campo da calcetto a 5',17.5,'2024-02-23',2),('luchino02','Campo da calcetto a 5',17.5,'2024-03-23',1),('luchino02','Campo da calcetto a 5',17.5,'2024-03-30',1),('luchino02','Campo da calcetto a 5',17.5,'2024-05-04',1),('luchino02','Campo da calcetto a 5',18,'2024-02-07',2),('luchino02','Campo da calcetto a 5',18,'2024-02-09',1),('luchino02','Campo da calcetto a 5',18,'2024-02-10',1.5),('luchino02','Campo da calcetto a 5',18,'2024-02-14',1),('luchino02','Campo da calcetto a 5',18,'2024-02-15',1),('luchino02','Campo da calcetto a 5',18,'2024-02-22',1),('elinator2002','Campo da calcetto a 5',18,'2024-03-17',1),('luchino02','Campo da calcetto a 5',18,'2024-04-26',1),('luchino02','Campo da calcetto a 5',18,'2024-05-02',1),('luchino02','Campo da calcetto a 5',18.5,'2024-02-03',1.5),('luchino02','Campo da calcetto a 5',18.5,'2024-02-08',1),('luchino02','Campo da calcetto a 5',18.5,'2024-02-12',1),('luchino02','Campo da calcetto a 5',18.5,'2024-02-16',1),('luchino02','Campo da calcetto a 5',18.5,'2024-03-15',1),('luchino02','Campo da calcetto a 5',18.5,'2024-03-27',1),('luchino02','Campo da calcetto a 5',18.5,'2024-03-28',1),('luchino02','Campo da calcetto a 5',18.5,'2024-03-29',1),('luchino02','Campo da calcetto a 5',18.5,'2024-03-30',1),('luchino02','Campo da calcetto a 5',18.5,'2024-03-31',1),('luchino02','Campo da calcetto a 5',18.5,'2024-04-19',1),('luchino02','Campo da calcetto a 5',18.5,'2024-04-25',1),('luchino02','Campo da calcetto a 5',18.5,'2024-05-04',1.5),('luchino02','Campo da calcetto a 5',19,'2024-02-09',1.5),('luchino02','Campo da calcetto a 5',19,'2024-02-15',2),('elinator2002','Campo da calcetto a 5',19,'2024-03-21',1.5),('luchino02','Campo da calcetto a 5',19,'2024-04-17',1.5),('elinator2002','Campo da calcetto a 5',19,'2024-04-27',1),('luchino02','Campo da calcetto a 5',19.5,'2024-02-08',1),('luchino02','Campo da calcetto a 5',19.5,'2024-02-16',1.5),('luchino02','Campo da calcetto a 5',19.5,'2024-02-22',1),('luchino02','Campo da calcetto a 5',19.5,'2024-02-29',1.5),('elinator2002','Campo da calcetto a 5',19.5,'2024-03-16',1),('luchino02','Campo da calcetto a 5',19.5,'2024-03-22',1),('luchino02','Campo da calcetto a 5',20,'2024-03-23',1),('luchino02','Campo da calcetto a 5',20,'2024-03-27',1),('luchino02','Campo da calcetto a 5',20,'2024-03-28',1),('luchino02','Campo da calcetto a 5',20,'2024-03-29',1),('elinator2002','Campo da calcetto a 5',20,'2024-03-30',1),('luchino02','Campo da calcetto a 5',21,'2024-04-25',1),('luchino02','Campo da calcetto a 5',21.5,'2024-02-08',1),('luchino02','Campo da calcetto a 5',22.5,'2024-02-07',1),('elinator2002','Campo da calcetto a 5 coperto',10,'2024-03-29',1),('luchino02','Campo da calcetto a 5 coperto',12.5,'2024-03-29',1.5),('luchino02','Campo da calcetto a 5 coperto',13,'2024-02-08',1.5),('luchino02','Campo da calcetto a 5 coperto',14,'2024-03-29',1),('luchino02','Campo da calcetto a 5 coperto',14,'2024-04-26',1),('luchino02','Campo da calcetto a 5 coperto',14.5,'2024-02-14',1),('luchino02','Campo da calcetto a 5 coperto',14.5,'2024-02-17',1),('luchino02','Campo da calcetto a 5 coperto',15,'2024-02-10',1),('elinator2002','Campo da calcetto a 5 coperto',15.5,'2024-03-29',1),('luchino02','Campo da calcetto a 5 coperto',16.5,'2024-02-15',1.5),('luchino02','Campo da calcetto a 5 coperto',16.5,'2024-02-21',1),('luchino02','Campo da calcetto a 5 coperto',17,'2024-03-29',1),('luchino02','Campo da calcetto a 5 coperto',17.5,'2024-02-21',1),('luchino02','Campo da calcetto a 5 coperto',18,'2024-02-17',1),('luchino02','Campo da calcetto a 5 coperto',18,'2024-03-01',1.5),('luchino02','Campo da calcetto a 5 coperto',18,'2024-03-31',1),('luchino02','Campo da calcetto a 5 coperto',18,'2024-04-28',1),('luchino02','Campo da calcetto a 5 coperto',18.5,'2024-02-21',1),('luchino02','Campo da calcetto a 5 coperto',18.5,'2024-03-29',1),('luchino02','Campo da calcetto a 5 coperto',19,'2024-02-16',1),('luchino02','Campo da calcetto a 5 coperto',19,'2024-03-30',1),('luchino02','Campo da calcetto a 5 coperto',19.5,'2024-02-22',2),('luchino02','Campo da calcetto a 5 coperto',19.5,'2024-03-29',1),('elinator2002','Campo da calcio a 7',17,'2024-04-05',1),('luchino02','Campo da calcio a 7',18,'2024-02-21',1),('elinator2002','Campo da calcio a 7',18.5,'2024-04-27',1),('luchino02','Campo da calcio a 7',18.5,'2024-05-02',1.5);
/*!40000 ALTER TABLE `prenotazioni` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sfide`
--

DROP TABLE IF EXISTS `sfide`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sfide` (
  `username` varchar(255) NOT NULL,
  `campo` varchar(255) NOT NULL,
  `orario` float NOT NULL,
  `dataP` date NOT NULL,
  `numeroOre` float NOT NULL,
  PRIMARY KEY (`campo`,`orario`,`dataP`),
  KEY `fk_username1` (`username`),
  CONSTRAINT `fk_campo1` FOREIGN KEY (`campo`) REFERENCES `campi` (`campo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_username1` FOREIGN KEY (`username`) REFERENCES `iscritti` (`username`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sfide`
--

LOCK TABLES `sfide` WRITE;
/*!40000 ALTER TABLE `sfide` DISABLE KEYS */;
INSERT INTO `sfide` VALUES ('luchino02','Campo da calcetto a 5 coperto',16.5,'2024-04-26',1);
/*!40000 ALTER TABLE `sfide` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `squadre`
--

DROP TABLE IF EXISTS `squadre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `squadre` (
  `squadra` varchar(255) NOT NULL,
  PRIMARY KEY (`squadra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `squadre`
--

LOCK TABLES `squadre` WRITE;
/*!40000 ALTER TABLE `squadre` DISABLE KEYS */;
INSERT INTO `squadre` VALUES ('Fc Unipi'),('Fulmini Rossi'),('Gli Arditi'),('Gli Elefanti Rosa'),('Gli Orsi Bianchi'),('Gli Scorpioni'),('Gli Squali'),('I Cobra'),('I Falchi Bianchi'),('I Guerrieri del Gol'),('I Leoni della Rete'),('I Lupi del Goal'),('Le Aquile Veloce'),('Le Locomotive'),('Le Pantere Nere'),('Le Tigri del Gol');
/*!40000 ALTER TABLE `squadre` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tornei`
--

DROP TABLE IF EXISTS `tornei`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tornei` (
  `torneo` varchar(255) NOT NULL,
  `numeroSquadre` int(2) NOT NULL,
  `dataInizio` date NOT NULL,
  PRIMARY KEY (`torneo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tornei`
--

LOCK TABLES `tornei` WRITE;
/*!40000 ALTER TABLE `tornei` DISABLE KEYS */;
INSERT INTO `tornei` VALUES ('campionato a 7',16,'2024-01-10'),('campionato calcetto',16,'2024-01-10'),('estivo a 7',16,'2024-06-10'),('estivo calcetto',16,'2024-06-10');
/*!40000 ALTER TABLE `tornei` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-04-16 22:45:07
