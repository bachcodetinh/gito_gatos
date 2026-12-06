-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 03:09 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `database_gito_gatos`
--
CREATE DATABASE IF NOT EXISTS `database_gito_gatos` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `database_gito_gatos`;

-- --------------------------------------------------------

--
-- Table structure for table `contributions`
--

DROP TABLE IF EXISTS `contributions`;
CREATE TABLE `contributions` (
  `id` int(11) NOT NULL,
  `student_id` varchar(10) NOT NULL,
  `project_part` int(11) NOT NULL,
  `project_contributions` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contributions`
--

INSERT INTO `contributions` (`id`, `student_id`, `project_part`, `project_contributions`) VALUES
(1, '106913104', 1, 'Took initiative in developing first | Handled home and about page | Made the first prototype for nav bar and footer | Made the basic core structure of variables in style.css'),
(2, '106913256', 1, 'Coordinated team agendas | Designed the theme of our website | Developed jobs page | Made the second prototype of nav bar | Made all of the design elements for our web'),
(3, '106913544', 1, 'Set up central Git repository protocols and handle merging | Designed the theme of our website | Developed apply page | Made the final version of nav bar and footer by mixing the first and second prototype versions'),
(4, '106913104', 2, 'Gave suggestions on how to normalize database | Handled the back-end part of login and logout | Took main responsibility for manage page, handled the list by options, sort by fields, styling the page, changing status, redirecting direct URL access back to login | Connected contributions table to about page and displaying it'),
(5, '106913256', 2, 'Handled the front-end part for login page | Made editing jobs part in manage page and styling it | Made search bar retrive data from database in jobs apge | Connected jobs tables for dynamic jobs sections | Took main responsibility for common files being nav and footer | Made the common read me files | Did settings.php'),
(6, '106913544', 2, 'Took responsibility for process EOI, creating EOI table if not exist, auto generate EOI number, blocking direct URL access to process, did all the validation, styling the page | Designing the layout for manage page | Connected apply page to eoi tables, skills list retrived dynamically from job_skills table');

-- --------------------------------------------------------

--
-- Table structure for table `eoi`
--

DROP TABLE IF EXISTS `eoi`;
CREATE TABLE `eoi` (
  `EOInumber` int(11) NOT NULL,
  `job_ref` char(5) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(15) NOT NULL,
  `street_address` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `state` enum('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(254) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoi`
--

INSERT INTO `eoi` (`EOInumber`, `job_ref`, `first_name`, `last_name`, `dob`, `gender`, `street_address`, `suburb`, `state`, `postcode`, `email`, `phone`, `other_skills`, `status`) VALUES
(1, 'FED01', 'Liam', 'OConnor', '1994-05-14', 'Male', '124 Collins Street', 'Melbourne', 'VIC', '3000', 'liam.oconnor@gmail.com', '0412893401', 'Experienced with React, Next.js, and Tailwind CSS optimization.', 'New'),
(2, 'UID02', 'Minh', 'Nguyen', '1998-11-22', 'Male', '45 Glenferrie Road', 'Hawthorn', 'VIC', '3122', 'minh.nguyen.ui@outlook.com', '0423719842', 'Proficient in Blender 3D and Lottie animations for web UI.', 'Current'),
(3, 'FED01', 'Chloe', 'Tan', '1996-02-09', 'Female', '88 George Street', 'Sydney', 'NSW', '2000', 'chloe.tan.dev@yahoo.com', '0431904512', NULL, 'New'),
(4, 'UID02', 'Sofia', 'Rossi', '1993-08-30', 'Female', '210 Crown Street', 'Surry Hills', 'NSW', '2010', 'sofia.rossi.design@gmail.com', '0408652319', 'Strong editorial illustration background and Webflow prototyping.', 'Final'),
(5, 'FED01', 'Noah', 'Williams', '1991-07-19', 'Male', '315 Adelaide Street', 'Brisbane City', 'QLD', '4000', 'noah.williams@techmail.com.au', '0419338721', 'Built custom headless WordPress themes and GraphQL APIs.', 'Current'),
(6, 'UID02', 'Aarav', 'Patel', '1997-04-03', 'Male', '72 Grey Street', 'South Brisbane', 'QLD', '4101', 'aarav.patel.ux@gmail.com', '0451209834', 'Conducted A/B usability testing for fintech mobile apps.', 'New'),
(7, 'FED01', 'Hannah', 'Kowalski', '1995-12-11', 'Female', '19 St Georges Terrace', 'Perth', 'WA', '6000', 'hannah.kowalski@proton.me', '0467812390', 'Familiar with Jest, Cypress end-to-end testing, and CI/CD.', 'Final'),
(8, 'UID02', 'Jordan', 'Taylor', '1999-09-25', 'Non-binary', '54 South Terrace', 'Fremantle', 'WA', '6160', 'jordan.taylor.art@icloud.com', '0478923415', NULL, 'New'),
(9, 'FED01', 'Elena', 'Papadopoulos', '1992-01-17', 'Female', '102 Rundle Mall', 'Adelaide', 'SA', '5000', 'elena.papa@internode.on.net', '0481234907', 'WCAG 2.2 AA accessibility auditor and technical documentation writer.', 'Current'),
(10, 'UID02', 'Lucas', 'Meyer', '1990-06-28', 'Male', '38 The Parade', 'Norwood', 'SA', '5067', 'lucas.meyer.studio@gmail.com', '0492345618', '8 years leading design systems in creative digital agencies.', 'Final'),
(11, 'FED01', 'Linh', 'Tran', '2000-03-15', 'Female', '67 Salamanca Place', 'Hobart', 'TAS', '7000', 'linh.tran.code@gmail.com', '0403456729', 'Skilled in Vue 3, Vite, and interactive SVG animations.', 'New'),
(12, 'UID02', 'Oliver', 'Bennett', '1994-10-08', 'Male', '141 Brisbane Street', 'Launceston', 'TAS', '7250', 'oliver.bennett@bigpond.com', '0414567830', NULL, 'Current'),
(13, 'FED01', 'Tariq', 'Haddad', '1989-11-04', 'Male', '25 London Circuit', 'Canberra', 'ACT', '2601', 'tariq.haddad.au@gmail.com', '0425678941', 'Experienced with government WCAG compliance and Agile Scrum teams.', 'Current'),
(14, 'UID02', 'Grace', 'Kim', '1996-07-12', 'Female', '9 Lonsdale Street', 'Braddon', 'ACT', '2612', 'grace.kim.design@naver.com', '0436789052', 'Bilingual English/Korean UI localization and user research.', 'New'),
(15, 'FED01', 'Riley', 'Campbell', '1997-01-29', 'Other', '80 Mitchell Street', 'Darwin City', 'NT', '0800', 'riley.campbell.nt@gmail.com', '0447890163', 'Remote-first developer experienced with performance profiling.', 'New'),
(16, 'UID02', 'Mei', 'Lin', '1995-05-20', 'Female', '14 Todd Mall', 'Alice Springs', 'NT', '0870', 'mei.lin.creative@gmail.com', '0458901274', NULL, 'Final'),
(17, 'FED01', 'Ethan', 'Murphy', '1988-09-02', 'Male', '215 Chapel Street', 'South Yarra', 'VIC', '3141', 'ethan.murphy.fe@gmail.com', '0398124567', 'Full-stack awareness with PHP, MySQL, and RESTful API integration.', 'Final'),
(18, 'UID02', 'Isabella', 'Chen', '2001-12-05', 'Female', '180 Lygon Street', 'Carlton', 'VIC', '3053', 'isabella.chen.ui@hotmail.com', '0469012385', 'Fresh portfolio featuring interactive Figma variables and tokens.', 'New'),
(19, 'FED01', 'Daniel', 'Silva', '1993-04-18', 'Male', '55 Mount Street', 'North Sydney', 'NSW', '2060', 'daniel.silva.dev@gmail.com', '0289345612', 'Strong TypeScript, React, and Core Web Vitals optimization track record.', 'Current'),
(20, 'UID02', 'Zoe', 'MacLeod', '1998-08-14', 'Non-binary', '302 Cavill Avenue', 'Surfers Paradise', 'QLD', '4217', 'zoe.macleod.ux@gmail.com', '0471239856', NULL, 'Current');

-- --------------------------------------------------------

--
-- Table structure for table `eoi_skills`
--

DROP TABLE IF EXISTS `eoi_skills`;
CREATE TABLE `eoi_skills` (
  `EOInumber` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoi_skills`
--

INSERT INTO `eoi_skills` (`EOInumber`, `skill_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 5),
(1, 6),
(1, 10),
(2, 14),
(2, 16),
(2, 17),
(2, 18),
(2, 22),
(2, 24),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(4, 14),
(4, 15),
(4, 18),
(4, 21),
(4, 25),
(5, 1),
(5, 2),
(5, 5),
(5, 7),
(5, 8),
(5, 9),
(5, 10),
(5, 12),
(6, 14),
(6, 16),
(6, 19),
(6, 20),
(6, 23),
(7, 3),
(7, 4),
(7, 5),
(7, 6),
(7, 10),
(7, 11),
(8, 14),
(8, 15),
(8, 16),
(8, 18),
(8, 20),
(9, 1),
(9, 2),
(9, 3),
(9, 4),
(9, 7),
(9, 13),
(10, 14),
(10, 15),
(10, 17),
(10, 18),
(10, 21),
(10, 24),
(10, 25),
(11, 1),
(11, 2),
(11, 3),
(11, 5),
(11, 6),
(11, 8),
(12, 14),
(12, 16),
(12, 17),
(12, 20),
(12, 24),
(13, 1),
(13, 4),
(13, 7),
(13, 10),
(13, 11),
(13, 12),
(13, 13),
(14, 14),
(14, 16),
(14, 19),
(14, 22),
(14, 23),
(15, 2),
(15, 3),
(15, 5),
(15, 8),
(15, 10),
(15, 11),
(16, 14),
(16, 15),
(16, 18),
(16, 20),
(16, 21),
(17, 1),
(17, 2),
(17, 5),
(17, 6),
(17, 8),
(17, 9),
(17, 10),
(17, 12),
(17, 13),
(18, 14),
(18, 16),
(18, 17),
(18, 18),
(18, 22),
(19, 3),
(19, 4),
(19, 5),
(19, 6),
(19, 8),
(19, 10),
(19, 11),
(20, 14),
(20, 15),
(20, 19),
(20, 23),
(20, 24),
(20, 25);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `job_ref` char(5) NOT NULL,
  `title` varchar(50) NOT NULL,
  `salary` decimal(8,2) NOT NULL,
  `reporting_to` varchar(100) NOT NULL,
  `job_level` varchar(30) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_ref`, `title`, `salary`, `reporting_to`, `job_level`, `description`) VALUES
('FED01', 'Front End Developer', 12000.00, 'Technical Lead', 'Senior', 'We are looking for a Front-End Developer to build interactive, responsive websites for our diverse client projects.'),
('UID02', 'UI Designer', 10000.00, 'Creative Director', 'Senior', 'Join our creative team to design visually appealing, interactive, and intuitive interfaces for our web and digital products.');

-- --------------------------------------------------------

--
-- Table structure for table `job_requirements`
--

DROP TABLE IF EXISTS `job_requirements`;
CREATE TABLE `job_requirements` (
  `id` int(11) NOT NULL,
  `job_ref` char(5) NOT NULL,
  `type` enum('essential','preferable') NOT NULL,
  `requirement` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_requirements`
--

INSERT INTO `job_requirements` (`id`, `job_ref`, `type`, `requirement`) VALUES
(1, 'FED01', 'essential', '5+ years of experience.'),
(2, 'FED01', 'essential', 'Proficient in HTML, CSS, and pure JavaScript.'),
(3, 'FED01', 'essential', 'Has practical experience with Responsive Web Design (works well on all devices).'),
(4, 'FED01', 'essential', 'Strong problem-solving and teamwork skills.'),
(5, 'FED01', 'preferable', 'Has basic knowledge of search engine optimization (SEO).'),
(6, 'FED01', 'preferable', 'Has experience using Git and GitHub for source code management.'),
(7, 'UID02', 'essential', '5+ years of experience.'),
(8, 'UID02', 'essential', 'Proven experience in UI design with a strong portfolio demonstrating web design, aesthetics, and visual skills.'),
(9, 'UID02', 'essential', 'Proficient in design software such as Figma, Adobe XD or Sketch.'),
(10, 'UID02', 'essential', 'Deep understanding of visual design principles (including typography, color theory, layout, and grid systems).'),
(11, 'UID02', 'preferable', 'Has basic knowledge of implementing HTML5 and CSS3 from designs.'),
(12, 'UID02', 'preferable', 'Has experience working in an agency environment, which is a significant advantage.');

-- --------------------------------------------------------

--
-- Table structure for table `job_responsibilities`
--

DROP TABLE IF EXISTS `job_responsibilities`;
CREATE TABLE `job_responsibilities` (
  `id` int(11) NOT NULL,
  `job_ref` char(5) NOT NULL,
  `responsibility` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_responsibilities`
--

INSERT INTO `job_responsibilities` (`id`, `job_ref`, `responsibility`) VALUES
(1, 'FED01', 'Develop user interface features using HTML5, CSS3 and JavaScript.'),
(2, 'FED01', 'Collaborate closely with the design team to translate graphic designs into actual web interfaces.'),
(3, 'FED01', 'Optimize websites to ensure fast loading times and the best possible user experience.'),
(4, 'UID02', 'Collaborate with UX designers and product teams to translate wireframes and user flows into high-fidelity visual designs.'),
(5, 'UID02', 'Create high-quality mockups, interactive prototypes, and maintain design systems/style guides for web projects.'),
(6, 'UID02', 'Design and refine visual interface components such as menus, tabs, icons, and widgets, ensuring visual consistency across all screens.');

-- --------------------------------------------------------

--
-- Table structure for table `job_skills`
--

DROP TABLE IF EXISTS `job_skills`;
CREATE TABLE `job_skills` (
  `skill_id` int(11) NOT NULL,
  `job_ref` char(5) NOT NULL,
  `skill_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_skills`
--

INSERT INTO `job_skills` (`skill_id`, `job_ref`, `skill_name`) VALUES
(7, 'FED01', 'Accessibility (WCAG) & SEO'),
(12, 'FED01', 'Agile Workflow & Jira'),
(13, 'FED01', 'Client Communication & Requirements Gathering'),
(9, 'FED01', 'CMS Platforms (WordPress)'),
(4, 'FED01', 'Cross-browser Compatibility'),
(2, 'FED01', 'CSS3 & Sass (SCSS)'),
(6, 'FED01', 'Front-end Frameworks (React, Vue)'),
(10, 'FED01', 'Git & GitHub Version Control'),
(5, 'FED01', 'JavaScript (ES6+) & TypeScript'),
(3, 'FED01', 'Responsive Web Design'),
(1, 'FED01', 'Semantic HTML5'),
(11, 'FED01', 'Testing & Debugging'),
(8, 'FED01', 'Web Performance Optimization'),
(19, 'UID02', 'Accessibility (WCAG) & Inclusive Design'),
(15, 'UID02', 'Adobe Creative Suite (Photoshop, Illustrator)'),
(21, 'UID02', 'Brand Identity & Visual Branding'),
(17, 'UID02', 'Design Systems, Component Libraries & Style Guides'),
(24, 'UID02', 'Design-to-Developer Handoff'),
(14, 'UID02', 'Figma (auto layout, components, variants)'),
(22, 'UID02', 'Motion Design & Micro-interactions'),
(25, 'UID02', 'Presenting Concepts to Clients'),
(20, 'UID02', 'Responsive Web Design'),
(18, 'UID02', 'Typography, Color Theory & Layout'),
(23, 'UID02', 'User Research & Usability Testing'),
(16, 'UID02', 'Wireframing & Interactive Prototyping');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
  `student_id` varchar(10) NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `short_name` varchar(50) NOT NULL,
  `nick_name` varchar(50) NOT NULL,
  `quote_vi` text NOT NULL,
  `quote_en` text NOT NULL,
  `fun_fact` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`student_id`, `member_name`, `short_name`, `nick_name`, `quote_vi`, `quote_en`, `fun_fact`) VALUES
('106913104', 'Nguyễn Hoàng Đăng Dương', 'Đăng Dương', 'Microwave', 'Tới đâu thì tới.', 'Whatever happens, happens.', 'i 100%\'ed Armored Core 6: Fires of Rubicon'),
('106913256', 'Bùi Thuỵ Yến Ngân', 'Yến Ngân', 'Bo', 'Nếu phương án A không thành công, bảng chữ cái vẫn còn 25 chữ cái nữa.', 'If plan A doesn\'t work, the alphabet has 25 more letters.', 'If you want to find a cat can play Aram Mayhem (LoL) with you, call me.'),
('106913544', 'Lê Bá Cao Minh', 'Cao Minh', 'Mon Lê', 'Đi Dookki gọi một phần mì tương tư về em.', 'I went to Dookki for noodles and came home feeling a little ramen-tic about you.', 'I like older woman.');

-- --------------------------------------------------------

--
-- Table structure for table `member_roles`
--

DROP TABLE IF EXISTS `member_roles`;
CREATE TABLE `member_roles` (
  `id` int(11) NOT NULL,
  `student_id` varchar(10) NOT NULL,
  `role_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_roles`
--

INSERT INTO `member_roles` (`id`, `student_id`, `role_name`) VALUES
(1, '106913256', 'Project Manager (Scrum Master)'),
(2, '106913256', 'Developer'),
(3, '106913256', 'UI/UX co-designer'),
(4, '106913104', 'Developer'),
(5, '106913544', 'Tech Lead (Git Master)'),
(6, '106913544', 'Developer'),
(7, '106913544', 'UI/UX co-designer');

-- --------------------------------------------------------

--
-- Table structure for table `member_sections`
--

DROP TABLE IF EXISTS `member_sections`;
CREATE TABLE `member_sections` (
  `id` int(11) NOT NULL,
  `student_id` varchar(10) NOT NULL,
  `section_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_sections`
--

INSERT INTO `member_sections` (`id`, `student_id`, `section_name`) VALUES
(1, '106913256', 'jobs.php'),
(2, '106913256', 'jobs.css'),
(3, '106913256', 'search.php'),
(4, '106913256', 'login.css'),
(5, '106913256', 'manage.php'),
(6, '106913256', 'manage.css'),
(7, '106913256', 'styles.css'),
(8, '106913104', 'index.php'),
(9, '106913104', 'index.css'),
(10, '106913104', 'about.php'),
(11, '106913104', 'about.css'),
(12, '106913104', 'login.php'),
(13, '106913104', 'logout.php'),
(14, '106913104', 'manage.php'),
(15, '106913104', 'manage.css'),
(16, '106913104', 'styles.css'),
(17, '106913544', 'apply.php'),
(18, '106913544', 'apply.css'),
(19, '106913544', 'process_eoi.php'),
(20, '106913544', 'styles.css'),
(21, '106913544', 'manage.php'),
(22, '106913544', 'manage.css');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`) VALUES
(1, 'gitogatos', '$2y$10$lPZxyokXbXbMPU9eYB3p2uJSKqlFvnpVX6EDByhrPaawHyDminPVu'),
(2, 'admin', '$2y$10$tMtUefhShHiTKPrySK4UP.pQmFVuJnFi081UujoZzkybIOt15qDm6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contributions`
--
ALTER TABLE `contributions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_contributions_student` (`student_id`);

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`),
  ADD KEY `fk_eoi_job_ref` (`job_ref`);

--
-- Indexes for table `eoi_skills`
--
ALTER TABLE `eoi_skills`
  ADD PRIMARY KEY (`EOInumber`,`skill_id`),
  ADD KEY `fk_eoi_skills_skill` (`skill_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_ref`);

--
-- Indexes for table `job_requirements`
--
ALTER TABLE `job_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_ref` (`job_ref`);

--
-- Indexes for table `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_ref` (`job_ref`);

--
-- Indexes for table `job_skills`
--
ALTER TABLE `job_skills`
  ADD PRIMARY KEY (`skill_id`),
  ADD UNIQUE KEY `uq_job_skill` (`job_ref`,`skill_name`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `member_roles`
--
ALTER TABLE `member_roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_roles_student` (`student_id`);

--
-- Indexes for table `member_sections`
--
ALTER TABLE `member_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sections_student` (`student_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contributions`
--
ALTER TABLE `contributions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `job_requirements`
--
ALTER TABLE `job_requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `job_skills`
--
ALTER TABLE `job_skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `member_roles`
--
ALTER TABLE `member_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `member_sections`
--
ALTER TABLE `member_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contributions`
--
ALTER TABLE `contributions`
  ADD CONSTRAINT `fk_contributions_student` FOREIGN KEY (`student_id`) REFERENCES `members` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `eoi`
--
ALTER TABLE `eoi`
  ADD CONSTRAINT `fk_eoi_job_ref` FOREIGN KEY (`job_ref`) REFERENCES `jobs` (`job_ref`) ON UPDATE CASCADE;

--
-- Constraints for table `eoi_skills`
--
ALTER TABLE `eoi_skills`
  ADD CONSTRAINT `fk_eoi_skills_eoi` FOREIGN KEY (`EOInumber`) REFERENCES `eoi` (`EOInumber`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_eoi_skills_skill` FOREIGN KEY (`skill_id`) REFERENCES `job_skills` (`skill_id`) ON DELETE CASCADE;

--
-- Constraints for table `job_requirements`
--
ALTER TABLE `job_requirements`
  ADD CONSTRAINT `job_requirements_ibfk_1` FOREIGN KEY (`job_ref`) REFERENCES `jobs` (`job_ref`) ON DELETE CASCADE;

--
-- Constraints for table `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  ADD CONSTRAINT `job_responsibilities_ibfk_1` FOREIGN KEY (`job_ref`) REFERENCES `jobs` (`job_ref`) ON DELETE CASCADE;

--
-- Constraints for table `job_skills`
--
ALTER TABLE `job_skills`
  ADD CONSTRAINT `fk_job_skills_job_ref` FOREIGN KEY (`job_ref`) REFERENCES `jobs` (`job_ref`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `member_roles`
--
ALTER TABLE `member_roles`
  ADD CONSTRAINT `fk_roles_student` FOREIGN KEY (`student_id`) REFERENCES `members` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `member_sections`
--
ALTER TABLE `member_sections`
  ADD CONSTRAINT `fk_sections_student` FOREIGN KEY (`student_id`) REFERENCES `members` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
