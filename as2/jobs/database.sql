-- Adminer 5.4.2 MariaDB 12.2.2-MariaDB-ubu2404 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS `job`;
CREATE DATABASE `job` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci */;
USE `job`;

DROP TABLE IF EXISTS `applicants`;
CREATE TABLE `applicants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `details` longblob DEFAULT NULL,
  `jobId` int(11) DEFAULT NULL,
  `cv` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `applicants` (`id`, `name`, `email`, `details`, `jobId`, `cv`) VALUES
(9,	'Roman Karki',	'romankarki2017@gmail.com',	'hello . iam roman karki',	8,	'6a294dafa15e4.pdf'),
(10,	'karki',	'karki2017@gmail.com',	'hello i am roman',	8,	'6a29a6ca069cc.pdf'),
(11,	'apple',	'apple@gmail.com',	'hello',	7,	'6a38a27d929ce.docx'),
(12,	'balen shah',	'balenshan@pmgmail.com',	'hello',	8,	'6a38ac2211f1c.docx'),
(13,	'Roman Karki',	'romankarki2017@gmail.com',	'hi i am roman karki',	10,	'6a3a7d06b7d26.docx'),
(14,	'Dipesh Kumar Yadav',	'dipeshpandey20@gmail.com',	'helloooooo',	12,	'6a3a7d22a17c7.docx'),
(15,	'Roman Karki',	'romankarki2017@gmail.com',	'hello hi',	9,	'6a3a7df59ec71.docx'),
(16,	'Roman Karki',	'romankarki2017@gmail.com',	'ejbjebjcx',	13,	'6a437e1625c44.docx'),
(19,	'mbdj',	'romankarki2017@gmail.com',	'wmbwjd',	13,	'6a43b1c1dae6a.docx'),
(20,	'bejbd',	'romankarki2017@gmail.com',	'jbedj',	13,	'6a43b3ba1c258.docx'),
(21,	'bjebj',	'romankarki2017@gmail.com',	'jbdjeb',	11,	'6a43b7474c90b.docx'),
(22,	'Dipesh Kumar Yadav',	'romankarki2017@gmail.com',	'jbdjebede',	8,	'6a43b937e84bd.docx'),
(23,	'Dipesh Kumar Yadav',	'romankarki2017@gmail.com',	'333',	11,	'6a43bc02771d4.docx')
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`), `name` = VALUES(`name`), `email` = VALUES(`email`), `details` = VALUES(`details`), `jobId` = VALUES(`jobId`), `cv` = VALUES(`cv`);

DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `category` (`id`, `name`) VALUES
(1,	'IT'),
(2,	'Human Resources'),
(4,	'Sales')
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`), `name` = VALUES(`name`);

DROP TABLE IF EXISTS `client`;
CREATE TABLE `client` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(45) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `client` (`id`, `username`, `password`) VALUES
(1,	'client1',	'$2y$10$T/24H3TgUilFPiVGGQEvxOgQVBLxspnxXlvVYmrQA73MV35jNAL8i'),
(2,	'client2',	'$2y$10$5pBx1gVmwO2qd8hKl6sMYe/W9HSedrvMbMx3Ajme/1iRnAnx8Lqai'),
(3,	'client3',	'$2y$10$do8Ws4BD5nSwkdQ1pJi/z.Yil4dBvcJgekCLD01ERNZy637/7o5Tm'),
(5,	'djbjd',	'$2y$10$IB6znGEOy.JhZBx1NltII.vDv0YRgLHTungQlKy5FyGPpx2dXSwH.')
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`), `username` = VALUES(`username`), `password` = VALUES(`password`);

DROP TABLE IF EXISTS `enquiries`;
CREATE TABLE `enquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(255) DEFAULT NULL,
  `surname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `enquiry` text DEFAULT NULL,
  `dateReceived` date DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `staffId` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `enquiries` (`id`, `firstname`, `surname`, `email`, `telephone`, `enquiry`, `dateReceived`, `status`, `staffId`) VALUES
(1,	'Roman',	'Karki',	'romankarki2017@gmail.com',	'9841079773',	'i want a employee',	'2026-06-10',	'Complete',	1),
(3,	'Dipesh',	'Yadav',	'yadav123@gmail.com',	'124151',	'hello',	'2026-06-10',	'Complete',	1),
(4,	'karki',	'karki',	'karki2017@gmail.com',	'124151',	'd',	'2026-06-11',	'Complete',	4),
(5,	'karki',	'karki',	'karki2017@gmail.com',	'124151',	'd',	'2026-06-11',	'Complete',	1),
(6,	'ram',	'thapa',	'ram1234@gmail.com',	'10000',	'elele',	'2026-06-11',	'Complete',	1),
(7,	'mac',	'book',	'macbook1234@gmail.com',	'9868383',	'hello i am ac',	'2026-06-12',	'Complete',	4),
(8,	'K.P',	'Oli',	'kpoli@gmail.com',	'01-919383',	'hello i need a job',	'2026-06-22',	'Complete',	1),
(9,	'Donut',	'Trump',	'donuttrump@gmail.com',	'097222',	'i need a job in US',	'2026-06-23',	'Complete',	1),
(11,	'Dipesh',	'Yadav',	'ccc@gmail.com',	'fmbjfe',	'n ef nf',	'2026-06-30',	'Complete',	1),
(15,	'dkhjddjb',	'dhbdhe',	'romankarki2017@gmail.com',	'687676',	'jhbjdwbj',	'2026-06-30',	'Complete',	1),
(16,	'Dipesh',	'Yadav',	'romankarki2017@gmail.com',	'333n',	'mn sdk',	'2026-06-30',	'Complete',	1),
(17,	'Dipesh',	'Yadav',	'romankarki2017@gmail.com',	'222',	'fcv',	'2026-06-30',	'Complete',	1)
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`), `firstname` = VALUES(`firstname`), `surname` = VALUES(`surname`), `email` = VALUES(`email`), `telephone` = VALUES(`telephone`), `enquiry` = VALUES(`enquiry`), `dateReceived` = VALUES(`dateReceived`), `status` = VALUES(`status`), `staffId` = VALUES(`staffId`);

DROP TABLE IF EXISTS `job`;
CREATE TABLE `job` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(45) DEFAULT NULL,
  `description` longblob DEFAULT NULL,
  `salary` varchar(45) DEFAULT NULL,
  `closingDate` date DEFAULT NULL,
  `categoryId` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `archived` tinyint(1) DEFAULT 0,
  `dateReceived` date DEFAULT curdate(),
  `clientId` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `job` (`id`, `title`, `description`, `salary`, `closingDate`, `categoryId`, `location`, `archived`, `dateReceived`, `clientId`) VALUES
(3,	'First level tech support',	'Job overview:\r\n\r\nTo work alongside the IT field based team in one of our acute Hospital sites. This team provides high quality equipment installation, technical support and advisory services for EKHUFT staff. They proactively manage incidents and requests, accepting ownership, evaluating, resolving and enabling the rapid resolution of a broad range of issues. This will include the testing and implementing of new and replacement hardware and appropriate software and the resolving of malfunctions. They look to achieve high standards of customer service and delivery of maximum business benefits.\r\n\r\nMain responsibilities:\r\n\r\n\r\n    To analyse incidents and deliver technical resolutions as part of the IT support\r\n\r\n    Service, to contribute to an efficient and effective IT service desk.\r\n\r\n    Review tickets within Service Management systems using established priorities.\r\n\r\n    Man the helpdesk telephone on a daily basis to resolve issues for end users.\r\n\r\n    Learn what notes and updates should be done on tickets.\r\n\r\n    The initial investigation and resolution of incidents relating to business and\r\n\r\n    desktop applications, and subsequent referral to either senior support analysts, to\r\n\r\n    2nd/ 3rd line support, the application management team or a 3rd party.\r\n\r\n    Learn to deliver end user introductory training on IT systems.\r\n\r\n    Undertakes daily operational checks as defined and trained by the wider team.\r\n\r\n    Participate in projects as required.\r\n\r\n    Support tracking of IT assets (software and hardware) using software tools.\r\n\r\n    Setup workstations and laptops for new starters\r\n\r\n    Support with physical desk moves between locations\r\n\r\n    Deploy and install software to computers\r\n\r\n    Perform password resets and help end users with profile and connectivity issues.\r\n\r\n    Allow and remove access to folders and email distribution lists\r\n\r\n    Perform basic proactive tasks for backups and learn how to restore backups.\r\n\r\n    Carry out any other duties as required by the IT Management Team.',	'£15,000 - £18,000',	'2023-04-09',	1,	'Northampton',	0,	'2026-06-09',	NULL),
(4,	'IT Infrastructure Manager',	'About the role\r\n\r\nAs an experienced IT Infrastructure Manager, you will work closely with the Head of IT to design and deliver a robust, secure, and flexible IT solution.\r\n\r\nTaking day-to-day responsibility for the smooth running of the IT systems, you will ensure that full business continuity plans are in place for our IT systems and services.\r\n\r\nYou will work closely with the Park Services and Events teams to ensure that appropriate access to IT services, including CCTV, is available throughout the Parks.',	'£45,000 - £58,000',	'2023-05-15',	1,	'Northampton',	1,	'2026-06-09',	NULL),
(5,	'Sales Assistant',	'Our client is an award winning sales and marketing organisation; who are looking to enhance their sales team with independent individuals who are capable of seeking and developing new opportunities within the sales and marketing industry.\r\n\r\nWithin this opportunity you will be working alongside the best sales and marketing specialists, promoting an exciting client portfolio. You will represent iconic brands and play a very important role in ongoing business success while developing your skills in residential environments. This opportunity will provide high rewards both career wise, and financially.\r\n\r\nThe successful candidate will be a well-presented, self-starter capable of demonstrating a desire to succeed in a sales environment.\r\n\r\nSuccessful candidates will:\r\n\r\n    Have strong communication skills\r\n    Be self-motivated\r\n    Possess an impeccable work ethic\r\n    Have a tenacious approach to personal development\r\n    Possess a competitive sales mentality\r\n    Have an entrepreneurial mind-set\r\n    Team work\r\n\r\nIf you can demonstrate the qualities as set out above and believe that you have the ability to develop new business, they would like to hear from you!\r\n\r\nNo experience is necessary although our client welcomes candidates with any previous experience in the following areas: customer service, sales representative, marketing supervisor, sales executive, direct sales, field sales, marketing executive, retail, service supervisor, call centre, call centre inbound, marketing representative, manager, bar manager, hospitality, receptionist, warehouse, marketing assistant, front of house, direct marketing, sales assistant, and any other customer service or sales role. This is a self employed commission only opportunity with the ability to create your own future.',	'£12,000 - £15,000',	'2023-05-29',	4,	'Northampton',	0,	'2026-06-09',	NULL),
(6,	'HR Manager',	'HR Manager: An ambitious HR Manager is required to help deliver an effective and comprehensive Human Resource service to a growing organisation with fully-funded plans to double in size over the next 18 months.\r\n\r\nWorking in a consultative manner, the successful HR Manager will work on a standalone basis to ensure quality advice and support is provided as part of the journey to make the organisation an industry leading \"Employer of Choice\".\r\n\r\nThis exciting new role would ideally suit an ambitious generalist HR professional eager to take on a dynamic position offering genuine career progression opportunities.\r\n\r\nKey Responsibilities\r\n\r\n    Provide HR support and advice to management on company HR policies and procedures, including employment law advice e.g. disciplinary, grievance, performance.\r\n    Provide high-quality recruitment and selection service to all departments including the use of social media.\r\n    Develop and implement HR policy and practice, contract templates, HR documentation and HR database developments, ensuring that all are up to date with UK legislation.\r\n    Provide ongoing employee relations support and advice to whole firm relating to contractual and general HR matters.\r\n    Review compensation and benefit plans e.g. salary review, bonus plan and other non-specified benefit plans.\r\n    Propose and advise on internal and external training for employees.\r\n    Create career path models to include job descriptions, person specs and competency models for all roles to support individuals\' career progression.\r\n    Manage the HR calendar: performance reviews, salary reviews, development planning, ensuring these processes support the ongoing strategic growth plan.\r\n    Develop the organisation culture to ensure \"Employer of Choice\" status is attained through determining the current culture, proposing organisation initiatives and then implementing after approval to achieve \"EOC\" tag.',	'£35,000 - £40,000',	'2023-05-29',	2,	'Northampton',	0,	'2026-06-09',	NULL),
(7,	'Junior software developer',	'We are looking for a motivated Junior Software Developer to join our IT team. The successful candidate will assist in developing, testing, and maintaining software applications while working closely with senior developers and project managers.',	'50,000',	'2026-11-25',	1,	'New Baneshwor',	0,	'2026-06-10',	1),
(8,	'It Support officer',	'We are seeking a dedicated IT Support Officer to provide technical assistance to employees and ensure the smooth operation of computer systems and networks. The ideal candidate should be customer-focused, organized, and eager to solve technical problems.',	'100,000',	'2026-10-06',	1,	'Chabhil',	0,	'2026-06-10',	1),
(9,	'Human Resource officer',	'We are looking for a proactive and organized Human Resources (HR) Officer to join our team. The HR Officer will be responsible for supporting recruitment, employee relations, attendance management, and various HR administrative functions to ensure a positive and productive workplace.',	'300000',	'2027-12-05',	2,	'London',	0,	'2026-06-23',	2),
(10,	'Sales Executive',	'We are looking for an energetic and results-driven Sales Executive to join our growing team. The ideal candidate will be responsible for generating leads, building strong customer relationships, and achieving sales targets.',	'20000',	'2026-10-22',	4,	'whichstone',	1,	'2026-06-23',	2),
(11,	'IT Administrator',	'We are seeking a skilled IT Administrator to manage and maintain our organization’s IT infrastructure. The ideal candidate will ensure the smooth operation of computer systems, networks, and security measures while providing technical support to employees.',	'9000000',	'2026-09-01',	1,	'Pokhara',	0,	'2026-06-23',	3),
(12,	'Senior sales executive',	'We are looking for a highly motivated Senior Sales Executive to drive revenue growth and expand our customer base. The ideal candidate will be responsible for developing sales strategies, managing client relationships, and achieving sales targets.',	'30000',	'2028-01-22',	4,	'Chabhil',	0,	'2026-06-23',	3),
(13,	'IT Officer',	'We are seeking a talented and enthusiastic IT Officer to join our team. The successful candidate will be responsible for maintaining computer systems, providing technical support, and ensuring the smooth operation of the organization’s IT infrastructure.',	'707070',	'2026-08-26',	1,	'Amsterdam',	0,	'2026-06-23',	2),
(19,	'ee',	'ejbjd',	'jnbefj',	'1111-11-11',	2,	'jbdje',	0,	'2026-06-30',	NULL),
(20,	'ffff',	'ff',	'444',	'1111-11-11',	2,	'gg',	0,	'2026-06-30',	NULL)
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`), `title` = VALUES(`title`), `description` = VALUES(`description`), `salary` = VALUES(`salary`), `closingDate` = VALUES(`closingDate`), `categoryId` = VALUES(`categoryId`), `location` = VALUES(`location`), `archived` = VALUES(`archived`), `dateReceived` = VALUES(`dateReceived`), `clientId` = VALUES(`clientId`);

DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(45) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `staff` (`id`, `username`, `password`) VALUES
(1,	'romankarki2017',	'$2y$10$wz6vEeTUz.yZceBqS8w53Ougsm/Fg4.yxdhdnIV5Nv6eBoA/BBmNC'),
(4,	'karki2017',	'$2y$10$U6OtGoH15kNkTAUZGc2JCOM5HysvrhjT5/q5Ikklpq5uN4mF1Pa22'),
(6,	'roman',	'$2y$10$STcwmYT161fOy6opr/2v/.kvMEcrnzhcgGF/pptbCV8yPHq5GH6/C')
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`), `username` = VALUES(`username`), `password` = VALUES(`password`);

-- 2026-06-30 16:46:22 UTC