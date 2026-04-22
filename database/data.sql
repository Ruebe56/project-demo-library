-- data.sql — Ruebe Library Management System test data
-- Run AFTER init.sql. Passwords: admin → admin123, students → student123

SET NAMES utf8mb4;
SET foreign_key_checks = 0;
USE `afifzuhd_lms`;

-- ── Users ─────────────────────────────────────────────────────────────────────
-- Password: admin123
INSERT INTO `user` (`RollNo`, `Name`, `Type`, `Category`, `EmailId`, `MobNo`, `Password`) VALUES
('ADMIN', 'Library Admin', 'Admin', NULL, 'admin@ruebe-library.com', '0139623508', '$2y$10$dWtBURr503o2s.k05YMW.eI7BnV4iic/BBT.KAYAA4ryqOwKpKlqS');

-- Password: student123
INSERT INTO `user` (`RollNo`, `Name`, `Type`, `Category`, `EmailId`, `MobNo`, `Password`) VALUES
('S001', 'Ahmad Razif',   'Student', 'GEN', 'ahmad@student.edu.my',  '0112345678', '$2y$10$xpcnac4a1GgjMxtM.vLpNOWM/oVEh8rTSPiVAbVM3IINi0T7ddbEW'),
('S002', 'Nur Aisyah',    'Student', 'OBC', 'aisyah@student.edu.my', '0123456789', '$2y$10$xpcnac4a1GgjMxtM.vLpNOWM/oVEh8rTSPiVAbVM3IINi0T7ddbEW'),
('S003', 'Raj Kumar',     'Student', 'SC',  'raj@student.edu.my',    '0134567890', '$2y$10$xpcnac4a1GgjMxtM.vLpNOWM/oVEh8rTSPiVAbVM3IINi0T7ddbEW'),
('S004', 'Siti Hajar',    'Student', 'ST',  'siti@student.edu.my',   '0145678901', '$2y$10$xpcnac4a1GgjMxtM.vLpNOWM/oVEh8rTSPiVAbVM3IINi0T7ddbEW'),
('S005', 'Wei Liang',     'Student', 'GEN', 'wei@student.edu.my',    '0156789012', '$2y$10$xpcnac4a1GgjMxtM.vLpNOWM/oVEh8rTSPiVAbVM3IINi0T7ddbEW');

-- ── Books ─────────────────────────────────────────────────────────────────────
INSERT INTO `book` (`BookId`, `Title`, `Publisher`, `Year`, `Availability`) VALUES
(1,  'Clean Code',                          'Prentice Hall',  '2008', 3),
(2,  'The Pragmatic Programmer',            'Addison-Wesley', '1999', 2),
(3,  'Introduction to Algorithms',          'MIT Press',      '2009', 4),
(4,  'Database System Concepts',            'McGraw-Hill',    '2019', 3),
(5,  'Operating System Concepts',           'Wiley',          '2018', 5),
(6,  'Computer Networks',                   'Pearson',        '2011', 2),
(7,  'Discrete Mathematics',                'Pearson',        '2017', 4),
(8,  'Artificial Intelligence: A Modern Approach', 'Pearson', '2020', 3),
(9,  'Design Patterns',                     'Addison-Wesley', '1994', 2),
(10, 'You Don\'t Know JS',                  'O\'Reilly',      '2015', 5),
(11, 'The Mythical Man-Month',              'Addison-Wesley', '1995', 3),
(12, 'Structure and Interpretation of Computer Programs', 'MIT Press', '1996', 2);

-- ── Authors ───────────────────────────────────────────────────────────────────
INSERT INTO `author` (`BookId`, `Author`) VALUES
(1,  'Robert C. Martin'),
(2,  'Andrew Hunt'),
(2,  'David Thomas'),
(3,  'Thomas H. Cormen'),
(3,  'Charles E. Leiserson'),
(4,  'Abraham Silberschatz'),
(4,  'Henry F. Korth'),
(5,  'Abraham Silberschatz'),
(5,  'Greg Gagne'),
(6,  'Andrew S. Tanenbaum'),
(7,  'Kenneth H. Rosen'),
(8,  'Stuart Russell'),
(8,  'Peter Norvig'),
(9,  'Erich Gamma'),
(9,  'Richard Helm'),
(10, 'Kyle Simpson'),
(11, 'Frederick P. Brooks Jr.'),
(12, 'Harold Abelson'),
(12, 'Gerald Jay Sussman');

-- ── Records (loan history) ────────────────────────────────────────────────────
-- S001: active loan (GEN = 60 days), not overdue
INSERT INTO `record` (`RollNo`, `BookId`, `Date_of_Issue`, `Due_Date`, `Date_of_Return`, `Dues`, `Renewals_left`, `Time`) VALUES
('S001', 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 10 DAY), INTERVAL 60 DAY), NULL, NULL, 1, '09:00:00');

-- S001: completed loan (returned on time, no fine)
INSERT INTO `record` (`RollNo`, `BookId`, `Date_of_Issue`, `Due_Date`, `Date_of_Return`, `Dues`, `Renewals_left`, `Time`) VALUES
('S001', 5, DATE_SUB(CURDATE(), INTERVAL 90 DAY), DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 35 DAY), 0.00, 1, '10:00:00');

-- S002: active loan (OBC = 60 days), overdue by 5 days → fine RM 2.50
INSERT INTO `record` (`RollNo`, `BookId`, `Date_of_Issue`, `Due_Date`, `Date_of_Return`, `Dues`, `Renewals_left`, `Time`) VALUES
('S002', 3, DATE_SUB(CURDATE(), INTERVAL 65 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL, NULL, 0, '11:00:00');

-- S003: pending issue request (not yet approved)
INSERT INTO `record` (`RollNo`, `BookId`, `Date_of_Issue`, `Due_Date`, `Date_of_Return`, `Dues`, `Renewals_left`, `Time`) VALUES
('S003', 7, NULL, NULL, NULL, NULL, NULL, '14:00:00');

-- S004: active loan (ST = 180 days), not overdue
INSERT INTO `record` (`RollNo`, `BookId`, `Date_of_Issue`, `Due_Date`, `Date_of_Return`, `Dues`, `Renewals_left`, `Time`) VALUES
('S004', 8, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 20 DAY), INTERVAL 180 DAY), NULL, NULL, 1, '08:30:00');

-- S005: completed loan with fine (overdue, returned late)
INSERT INTO `record` (`RollNo`, `BookId`, `Date_of_Issue`, `Due_Date`, `Date_of_Return`, `Dues`, `Renewals_left`, `Time`) VALUES
('S005', 9, DATE_SUB(CURDATE(), INTERVAL 120 DAY), DATE_SUB(CURDATE(), INTERVAL 60 DAY), DATE_SUB(CURDATE(), INTERVAL 50 DAY), 5.00, 0, '15:00:00');

-- S005: pending issue request
INSERT INTO `record` (`RollNo`, `BookId`, `Date_of_Issue`, `Due_Date`, `Date_of_Return`, `Dues`, `Renewals_left`, `Time`) VALUES
('S005', 2, NULL, NULL, NULL, NULL, NULL, '15:30:00');

-- ── Return queue (S002 requesting return of overdue book) ─────────────────────
INSERT INTO `return` (`RollNo`, `BookId`) VALUES ('S002', 3);

-- ── Messages ──────────────────────────────────────────────────────────────────
INSERT INTO `message` (`RollNo`, `Msg`, `Date`, `Time`, `is_read`) VALUES
('S001', 'Welcome to Ruebe Library! Your account is ready.',            CURDATE(), '08:00:00', 1),
('S002', 'Reminder: Your loan for "Introduction to Algorithms" is overdue. Please return it soon.', CURDATE(), '09:00:00', 0),
('S004', 'Your borrow request for "Artificial Intelligence: A Modern Approach" has been accepted.', DATE_SUB(CURDATE(), INTERVAL 20 DAY), '08:30:00', 1);

SET foreign_key_checks = 1;
