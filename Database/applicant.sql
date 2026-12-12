/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 11.5.2-MariaDB : Database - applicant
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`applicant` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `applicant`;

/*Table structure for table `alsubject` */

DROP TABLE IF EXISTS `alsubject`;

CREATE TABLE `alsubject` (
  `ALSubject_id` int(11) NOT NULL,
  `ALSubject` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `alsubject` */

insert  into `alsubject`(`ALSubject_id`,`ALSubject`) values 
(1,'Combined Mathematics'),
(2,'Physics'),
(3,'Chemistry'),
(4,'Biology'),
(7,'Information and Communication Technology (ICT)'),
(8,'Agricultural science'),
(9,'Business Studies'),
(10,'Accounting'),
(11,'Economics'),
(12,'Business Statistics'),
(13,'Engineering Technology'),
(14,'Bio-system Technology'),
(15,'Science for Technology'),
(16,'Buddhism'),
(17,'Hinduism'),
(18,'Islam'),
(19,'Christianity'),
(20,'Buddhist Civilization'),
(21,'Hindu Civilization'),
(22,'Islam Civilization'),
(23,'Christian Civilization'),
(24,'Greek and Roman Civilization'),
(25,'Sinhala'),
(26,'Tamil'),
(27,'English'),
(28,'Pali'),
(29,'Sanskrit'),
(30,'Arabic'),
(31,'Hindi'),
(32,'Japanese'),
(33,'Chinese'),
(34,'Korean'),
(35,'Malay'),
(36,'French'),
(37,'German'),
(38,'Russian'),
(39,'Economics'),
(40,'Political Science'),
(41,'Sri Lankan History'),
(42,'Indian History'),
(43,'European History'),
(44,'Modern world History'),
(45,'Geography'),
(46,'Logic and Scientific Method'),
(47,'Mass Media and Communication Studies'),
(48,'Dancing(Indigenous)'),
(49,'Dancing(Bharata)'),
(50,'Western Music'),
(51,'Eastern Music'),
(52,'Drama'),
(53,'Arts'),
(54,'Home Science'),
(55,'Engineering Technology'),
(56,'Bio-system Technology'),
(57,'Science for Technology');

/*Table structure for table `applications` */

DROP TABLE IF EXISTS `applications`;

CREATE TABLE `applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `marital_status` varchar(10) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `initials_name` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `social_status` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `grama_seva` varchar(100) DEFAULT NULL,
  `electorate` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nic` varchar(15) DEFAULT NULL,
  `passport` varchar(15) DEFAULT NULL,
  `nic_file_path` varchar(255) DEFAULT NULL,
  `sinhala_reading` tinyint(1) DEFAULT 0,
  `sinhala_writing` tinyint(1) DEFAULT 0,
  `sinhala_speaking` tinyint(1) DEFAULT 0,
  `english_reading` tinyint(1) DEFAULT 0,
  `english_writing` tinyint(1) DEFAULT 0,
  `english_speaking` tinyint(1) DEFAULT 0,
  `tamil_reading` tinyint(1) DEFAULT 0,
  `tamil_writing` tinyint(1) DEFAULT 0,
  `tamil_speaking` tinyint(1) DEFAULT 0,
  `other_language` varchar(100) DEFAULT NULL,
  `other_reading` tinyint(1) DEFAULT 0,
  `other_writing` tinyint(1) DEFAULT 0,
  `other_speaking` tinyint(1) DEFAULT 0,
  `is_citizen` tinyint(1) DEFAULT NULL,
  `work_authorized` int(11) DEFAULT NULL,
  `employed_before` tinyint(1) DEFAULT NULL,
  `employment_details` text DEFAULT NULL,
  `crime_convicted` tinyint(1) DEFAULT NULL,
  `crime_details` text DEFAULT NULL,
  `ol_year` int(11) DEFAULT NULL,
  `ol_index_number` varchar(20) DEFAULT NULL,
  `subject1` varchar(100) DEFAULT NULL,
  `grade1` varchar(10) DEFAULT NULL,
  `subject2` varchar(100) DEFAULT NULL,
  `grade2` varchar(10) DEFAULT NULL,
  `subject3` varchar(100) DEFAULT NULL,
  `grade3` varchar(10) DEFAULT NULL,
  `subject4` varchar(100) DEFAULT NULL,
  `grade4` varchar(10) DEFAULT NULL,
  `subject5` varchar(100) DEFAULT NULL,
  `grade5` varchar(10) DEFAULT NULL,
  `subject6` varchar(100) DEFAULT NULL,
  `grade6` varchar(10) DEFAULT NULL,
  `ol_doc_path` varchar(255) DEFAULT NULL,
  `al_first_year` int(11) DEFAULT NULL,
  `al_first_index_number` varchar(20) DEFAULT NULL,
  `al_first_subject1` varchar(100) DEFAULT NULL,
  `al_first_grade1` varchar(10) DEFAULT NULL,
  `al_first_subject2` varchar(100) DEFAULT NULL,
  `al_first_grade2` varchar(10) DEFAULT NULL,
  `al_first_subject3` varchar(100) DEFAULT NULL,
  `al_first_grade3` varchar(10) DEFAULT NULL,
  `al_first_doc_path` varchar(255) DEFAULT NULL,
  `al_final_year` int(11) DEFAULT NULL,
  `al_final_index_number` varchar(20) DEFAULT NULL,
  `al_final_subject1` varchar(100) DEFAULT NULL,
  `al_final_grade1` varchar(10) DEFAULT NULL,
  `al_final_subject2` varchar(100) DEFAULT NULL,
  `al_final_grade2` varchar(10) DEFAULT NULL,
  `al_final_subject3` varchar(100) DEFAULT NULL,
  `al_final_grade3` varchar(10) DEFAULT NULL,
  `al_final_doc_path` varchar(255) DEFAULT NULL,
  `option1_title` varchar(255) DEFAULT NULL,
  `option1_file_path` varchar(255) DEFAULT NULL,
  `option2_title` varchar(255) DEFAULT NULL,
  `option2_file_path` varchar(255) DEFAULT NULL,
  `ref1_name` varchar(255) DEFAULT NULL,
  `ref1_email` varchar(255) DEFAULT NULL,
  `ref1_company` varchar(255) DEFAULT NULL,
  `ref1_phone` varchar(20) DEFAULT NULL,
  `ref1_address` text DEFAULT NULL,
  `ref2_name` varchar(255) DEFAULT NULL,
  `ref2_email` varchar(255) DEFAULT NULL,
  `ref2_company` varchar(255) DEFAULT NULL,
  `ref2_phone` varchar(20) DEFAULT NULL,
  `ref2_address` text DEFAULT NULL,
  `ref3_name` varchar(255) DEFAULT NULL,
  `ref3_email` varchar(255) DEFAULT NULL,
  `ref3_company` varchar(255) DEFAULT NULL,
  `ref3_phone` varchar(20) DEFAULT NULL,
  `ref3_address` text DEFAULT NULL,
  `organization1` varchar(255) DEFAULT NULL,
  `phone1` varchar(20) DEFAULT NULL,
  `address1` text DEFAULT NULL,
  `supervisor1` varchar(255) DEFAULT NULL,
  `job_title1` varchar(255) DEFAULT NULL,
  `salary_start1` decimal(10,2) DEFAULT NULL,
  `salary_end1` decimal(10,2) DEFAULT NULL,
  `responsibilities1` text DEFAULT NULL,
  `from1` date DEFAULT NULL,
  `to1` date DEFAULT NULL,
  `reason_leaving1` varchar(255) DEFAULT NULL,
  `contact_reference1` tinyint(1) DEFAULT NULL,
  `organization2` varchar(255) DEFAULT NULL,
  `phone2` varchar(20) DEFAULT NULL,
  `address2` text DEFAULT NULL,
  `supervisor2` varchar(255) DEFAULT NULL,
  `job_title2` varchar(255) DEFAULT NULL,
  `salary_start2` decimal(10,2) DEFAULT NULL,
  `salary_end2` decimal(10,2) DEFAULT NULL,
  `responsibilities2` text DEFAULT NULL,
  `from2` date DEFAULT NULL,
  `to2` date DEFAULT NULL,
  `reason_leaving2` varchar(255) DEFAULT NULL,
  `contact_reference2` tinyint(1) DEFAULT NULL,
  `declaration_agreed` tinyint(1) DEFAULT NULL,
  `declaration_date` date DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nic` (`nic`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `applications` */

insert  into `applications`(`id`,`marital_status`,`full_name`,`initials_name`,`dob`,`gender`,`social_status`,`address`,`city`,`grama_seva`,`electorate`,`district`,`phone`,`mobile`,`email`,`nic`,`passport`,`nic_file_path`,`sinhala_reading`,`sinhala_writing`,`sinhala_speaking`,`english_reading`,`english_writing`,`english_speaking`,`tamil_reading`,`tamil_writing`,`tamil_speaking`,`other_language`,`other_reading`,`other_writing`,`other_speaking`,`is_citizen`,`work_authorized`,`employed_before`,`employment_details`,`crime_convicted`,`crime_details`,`ol_year`,`ol_index_number`,`subject1`,`grade1`,`subject2`,`grade2`,`subject3`,`grade3`,`subject4`,`grade4`,`subject5`,`grade5`,`subject6`,`grade6`,`ol_doc_path`,`al_first_year`,`al_first_index_number`,`al_first_subject1`,`al_first_grade1`,`al_first_subject2`,`al_first_grade2`,`al_first_subject3`,`al_first_grade3`,`al_first_doc_path`,`al_final_year`,`al_final_index_number`,`al_final_subject1`,`al_final_grade1`,`al_final_subject2`,`al_final_grade2`,`al_final_subject3`,`al_final_grade3`,`al_final_doc_path`,`option1_title`,`option1_file_path`,`option2_title`,`option2_file_path`,`ref1_name`,`ref1_email`,`ref1_company`,`ref1_phone`,`ref1_address`,`ref2_name`,`ref2_email`,`ref2_company`,`ref2_phone`,`ref2_address`,`ref3_name`,`ref3_email`,`ref3_company`,`ref3_phone`,`ref3_address`,`organization1`,`phone1`,`address1`,`supervisor1`,`job_title1`,`salary_start1`,`salary_end1`,`responsibilities1`,`from1`,`to1`,`reason_leaving1`,`contact_reference1`,`organization2`,`phone2`,`address2`,`supervisor2`,`job_title2`,`salary_start2`,`salary_end2`,`responsibilities2`,`from2`,`to2`,`reason_leaving2`,`contact_reference2`,`declaration_agreed`,`declaration_date`,`submitted_at`) values 
(1,'Ms','Ruuu','G.U.M.Ruuuuuuuuu','2025-05-02','Male','Divorced','301/1, Pinnagolla Road, Nittamnbuwa','Nittambuwa','Nittambuwa','Nittambuwa','Nittambuwa','0332212345','+94702774093','It@bakertilly.lk','990000000v','N12344444','uploads/NIC_990000000v.pdf',1,1,1,0,0,0,1,1,1,'',0,0,0,0,1,0,'',0,'',1984,'22222222','Sinhala/Tamil','A','English','A','Mathematics','A','French','A','German','A','Japanese','A','uploads/OL_990000000v.pdf',1985,'55555555','Physics','B','Science for Technology','B','Biology','B','uploads/AL_First_990000000v.pdf',NULL,'','','','','','','','','BSc in Information Technology','uploads/990000000v_Option1_Option1_Msc.pdf','Diploma in Information Technology','uploads/990000000v_Option2_Option2_Bsc.pdf','xx','vv@gmail.com','xx','','','yy','vv@gamil.com','yy','','','zz','vv@gmail.com','zz','0702774093','zz','','','','','',NULL,NULL,'',NULL,NULL,'',0,'','','','','',NULL,NULL,'',NULL,NULL,'',0,0,'2025-05-30','2025-05-30 13:23:47');

/*Table structure for table `grades` */

DROP TABLE IF EXISTS `grades`;

CREATE TABLE `grades` (
  `Grade_id` int(11) NOT NULL,
  `Grade` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `grades` */

insert  into `grades`(`Grade_id`,`Grade`) values 
(1,'A'),
(2,'B'),
(3,'C'),
(4,'S');

/*Table structure for table `olsubject` */

DROP TABLE IF EXISTS `olsubject`;

CREATE TABLE `olsubject` (
  `OLSubject_id` int(11) NOT NULL,
  `OLSubject` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `olsubject` */

insert  into `olsubject`(`OLSubject_id`,`OLSubject`) values 
(1,'Buddhism'),
(2,'Saivanery'),
(3,'Catholicism'),
(4,'Christianity'),
(5,'Islam'),
(10,'History'),
(11,'Science'),
(12,'Business & Accounting Studies'),
(13,'Geography'),
(14,'Civic Education'),
(15,'Entrepreneurship Studies'),
(16,'Second Language (Sinhala)'),
(17,'Second Language (Tamil)'),
(18,'Pali'),
(19,'Sanskrit'),
(20,'French'),
(21,'German'),
(22,'Hindi'),
(23,'Japanese'),
(24,'Arabic'),
(25,'Korean'),
(26,'Chinese'),
(27,'Russian'),
(28,'Music (Oriental)'),
(29,'Music (Western)'),
(30,'Music (Carnatic)'),
(31,'Art'),
(32,'Dancing (Oriental)'),
(33,'Dancing (Bharata)'),
(34,'Appreciation of English Literary Texts'),
(35,'Appreciation of Sinhala Literary Texts'),
(36,'Appreciation of Tamil Literary Texts'),
(37,'Appreciation of Arabic Literary Texts'),
(38,'Drama and Theatre (Sinhala)'),
(39,'Drama and Theatre (Tamil)'),
(40,'Drama and Theatre (English)'),
(41,'Information & Communication Technology'),
(42,'Agriculture & Food Technology'),
(43,'Aquatic Bioresources Technology'),
(44,'Art & Crafts'),
(45,'Home Economics'),
(46,'Health & Physical Education'),
(47,'Communication & Media Studies'),
(48,'Design & Construction Technology'),
(49,'Design & Mechanical Technology'),
(50,'Design, Electrical & Electronic Technology'),
(51,'Electronic Writing & Shorthand (Sinhala)'),
(52,'Electronic Writing & Shorthand (Tamil)'),
(53,'Electronic Writing & Shorthand (English)');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nic` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `nic` (`nic`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`name`,`email`,`nic`,`password_hash`,`created_at`,`reset_token`,`token_expiry`) values 
(1,'Nethma','sdg@gmail.com','990912475v','$2y$10$jI0ttMBohE6w1q0YCqZrPONv8wAeyuTugXYJnYf6PGWO7qSby5dpW','2025-05-29 12:08:31',NULL,NULL),
(2,'Ravindu Himansha','It@bakertilly.lk','990000000v','$2y$10$VcmOMEFKFRnVBctBUZb3PujA2m/G/vVElZqZV32PxDluoqX.KkrRO','2025-05-29 12:19:27',NULL,NULL),
(3,'Gimmmm','vv@gmail.com','990000001v','$2y$10$ojy8YMdaCvcBc8W7QO7hP.sj.NkNLO5Mecs9VTlephT/zP/yvYroS','2025-05-29 13:49:50',NULL,NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
