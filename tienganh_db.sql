-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 10, 2026 lúc 03:38 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `tienganh_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `exam_results`
--

CREATE TABLE `exam_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `score` decimal(4,2) NOT NULL,
  `correct_answers` int(11) NOT NULL,
  `total_questions` int(11) NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `exam_results`
--

INSERT INTO `exam_results` (`id`, `user_id`, `test_id`, `score`, `correct_answers`, `total_questions`, `completed_at`) VALUES
(1, 3, 1, 5.00, 1, 2, '2026-01-06 05:46:42'),
(2, 4, 1, 5.00, 1, 2, '2026-01-09 15:17:19'),
(3, 4, 1, 0.00, 0, 2, '2026-01-09 15:29:29'),
(4, 4, 1, 0.00, 0, 2, '2026-01-09 15:30:10'),
(5, 5, 1, 5.00, 1, 2, '2026-01-09 15:37:06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vocab_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `vocab_id`, `created_at`) VALUES
(3, 3, 1, '2026-01-06 04:58:04'),
(4, 3, 4, '2026-01-06 04:58:12'),
(5, 3, 91, '2026-01-06 05:00:42'),
(6, 3, 93, '2026-01-06 05:00:43'),
(7, 3, 94, '2026-01-06 05:00:44'),
(8, 3, 98, '2026-01-06 05:00:45'),
(9, 3, 99, '2026-01-06 05:00:46'),
(10, 1, 1, '2026-01-06 05:25:47'),
(11, 1, 3, '2026-01-06 05:25:48'),
(12, 1, 5, '2026-01-06 05:25:48'),
(13, 1, 6, '2026-01-06 05:25:49'),
(14, 1, 4, '2026-01-06 05:25:50'),
(15, 1, 2, '2026-01-06 05:25:50'),
(16, 4, 1, '2026-01-09 15:16:11'),
(17, 4, 2, '2026-01-09 15:16:12'),
(19, 4, 3, '2026-01-09 15:16:14'),
(20, 4, 4, '2026-01-09 15:16:15'),
(21, 4, 5, '2026-01-09 15:16:16'),
(22, 4, 6, '2026-01-09 15:16:17');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `grammar_lessons`
--

CREATE TABLE `grammar_lessons` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `level` varchar(50) DEFAULT NULL,
  `is_vip` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `grammar_lessons`
--

INSERT INTO `grammar_lessons` (`id`, `title`, `summary`, `content`, `level`, `is_vip`, `created_at`) VALUES
(1, 'Thì Hiện Tại Đơn', 'Cách dùng cơ bản và dấu hiệu nhận biết thì HTĐ.', '...', 'Easy', 0, '2026-01-09 15:42:58'),
(2, 'Câu Đảo Ngữ (Inversion)', 'Các cấu trúc đảo ngữ nâng cao dùng trong đề thi.', '...', 'Hard', 1, '2026-01-09 15:42:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `grammar_questions`
--

CREATE TABLE `grammar_questions` (
  `id` int(11) NOT NULL,
  `grammar_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` enum('A','B','C','D') NOT NULL,
  `explanation` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `grammar_questions`
--

INSERT INTO `grammar_questions` (`id`, `grammar_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `explanation`) VALUES
(1, 1, 'She _______ her teeth twice a day.', 'brush', 'brushes', 'brushing', 'is brush', 'B', 'Chủ ngữ ngôi thứ 3 số ít (She) thêm \"es\" vào sau động từ kết thúc bằng \"sh\".'),
(2, 1, '_______ your parents live in a big city?', 'Do', 'Does', 'Are', 'Is', 'A', 'Chủ ngữ \"your parents\" là số nhiều nên dùng trợ động từ \"Do\".'),
(3, 1, 'The sun _______ in the East.', 'rise', 'rises', 'rising', 'is rise', 'B', 'Sự thật hiển nhiên, chủ ngữ số ít chia động từ thêm \"s\".'),
(4, 1, 'They _______ (not/work) on Saturdays.', 'don\'t work', 'doesn\'t work', 'not work', 'aren\'t work', 'A', 'Chủ ngữ \"They\" dùng trợ động từ phủ định \"don\'t\".'),
(5, 1, 'What time _______ the movie start?', 'do', 'is', 'does', 'are', 'C', 'Câu hỏi thì hiện tại đơn cho chủ ngữ số ít \"the movie\".'),
(6, 2, 'Hardly _______ the phone when it rang again.', 'I had hung up', 'had I hung up', 'did I hang up', 'I hung up', 'B', 'Cấu trúc: Hardly + had + S + V3.'),
(7, 2, 'Only by practicing every day _______ speak English fluently.', 'you can', 'can you', 'did you', 'you could', 'B', 'Đảo ngữ sau \"Only by...\".'),
(8, 2, 'Never _______ such a strange story.', 'I have heard', 'have I heard', 'did I heard', 'I heard', 'B', 'Đảo ngữ sau trạng từ phủ định \"Never\".'),
(9, 2, 'Not only _______ beautiful but she is also kind.', 'is she', 'she is', 'was she', 'she was', 'A', 'Đảo ngữ với \"Not only\" ở mệnh đề đầu tiên.'),
(10, 2, 'No sooner had the match started _______ it began to rain.', 'when', 'than', 'then', 'that', 'B', 'Cấu trúc \"No sooner... than...\".');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `grammar_results`
--

CREATE TABLE `grammar_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `grammar_id` int(11) NOT NULL,
  `score` float NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `grammar_results`
--

INSERT INTO `grammar_results` (`id`, `user_id`, `grammar_id`, `score`, `created_at`) VALUES
(1, 4, 2, 2, '2026-01-09 16:14:44');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lessons`
--

CREATE TABLE `lessons` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `level` enum('Easy','Medium','Hard') DEFAULT 'Easy'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lessons`
--

INSERT INTO `lessons` (`id`, `title`, `description`, `level`) VALUES
(1, 'Gia đình (Family)', 'Các từ vựng cơ bản về gia đình.', 'Easy'),
(2, 'Job Interview', 'Các từ vựng và mẫu câu chuyên sâu cho phỏng vấn xin việc.', 'Hard'),
(3, 'Travel & Explore', 'Cẩm nang từ vựng căn bản cho những chuyến đi xa.', 'Easy'),
(4, 'Restaurant Dining', 'Giao tiếp và gọi món tại nhà hàng chuyên nghiệp.', 'Medium'),
(6, 'Weather Today', 'Các hiện tượng thời tiết và khí hậu hằng ngày.', 'Medium'),
(15, 'Artificial Intelligence', 'Tương lai của trí tuệ nhân tạo và công nghệ số.', 'Hard'),
(16, 'Daily Routine', 'Những hoạt động và thói quen sinh hoạt hằng ngày bằng tiếng Anh.', 'Easy'),
(17, 'Technology & Future', 'Từ vựng về thế giới số, trí tuệ nhân tạo và thiết bị công nghệ.', 'Medium'),
(18, 'Healthcare & Medical', 'Giao tiếp tại bệnh viện và các thuật ngữ y tế cơ bản.', 'Hard');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mock_tests`
--

CREATE TABLE `mock_tests` (
  `id` int(11) NOT NULL,
  `test_name` varchar(255) NOT NULL,
  `duration` int(11) NOT NULL COMMENT 'Thời gian làm bài tính bằng phút',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mock_tests`
--

INSERT INTO `mock_tests` (`id`, `test_name`, `duration`, `description`, `created_at`) VALUES
(1, 'Đề thi thử THPT Quốc Gia - Số 1', 60, 'Đề thi minh họa cấu trúc 50 câu hỏi tiếng Anh.', '2026-01-06 05:41:13');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pronunciation_logs`
--

CREATE TABLE `pronunciation_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vocab_id` int(11) NOT NULL,
  `recognized_text` text DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `pronunciation_logs`
--

INSERT INTO `pronunciation_logs` (`id`, `user_id`, `vocab_id`, `recognized_text`, `is_correct`, `created_at`) VALUES
(1, 2, 1, 'father', 1, '2026-01-05 12:47:13'),
(2, 2, 89, 'map', 0, '2026-01-05 13:05:59'),
(3, 2, 89, 'nap', 1, '2026-01-05 13:06:03'),
(4, 3, 1, 'father', 1, '2026-01-06 04:43:20'),
(5, 4, 1, 'flee', 0, '2026-01-09 15:12:12'),
(6, 4, 1, 'scar', 0, '2026-01-09 15:13:12'),
(7, 4, 1, 'father', 1, '2026-01-09 15:13:45'),
(8, 4, 2, 'mother mother', 0, '2026-01-09 15:13:57'),
(9, 4, 2, 'mother', 1, '2026-01-09 15:14:04');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `test_id` int(11) DEFAULT NULL,
  `lesson_id` int(11) DEFAULT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` enum('A','B','C','D') NOT NULL,
  `explanation` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `questions`
--

INSERT INTO `questions` (`id`, `test_id`, `lesson_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `explanation`) VALUES
(1, NULL, 1, 'Who is your mother\'s husband?', 'Uncle', 'Father', 'Brother', 'Grandfather', 'B', NULL),
(2, NULL, 1, 'Your father\'s sister is your...', 'Aunt', 'Mother', 'Sister', 'Cousin', 'A', NULL),
(3, NULL, 1, 'Who is your father\'s father?', 'Uncle', 'Grandfather', 'Brother', 'Cousin', 'B', NULL),
(4, NULL, 1, 'Your aunt\'s son is your...', 'Brother', 'Nephew', 'Cousin', 'Uncle', 'C', NULL),
(5, NULL, 1, 'Who is a female parent?', 'Father', 'Brother', 'Mother', 'Uncle', 'C', NULL),
(6, NULL, 1, 'Your sister\'s son is your...', 'Nephew', 'Cousin', 'Brother', 'Son', 'A', NULL),
(7, NULL, 1, 'Who is the wife of your grandfather?', 'Aunt', 'Mother', 'Sister', 'Grandmother', 'D', NULL),
(8, NULL, 1, 'Your male sibling is your...', 'Sister', 'Brother', 'Cousin', 'Father', 'B', NULL),
(9, NULL, 1, 'The female sibling of your father is your...', 'Aunt', 'Mother', 'Uncle', 'Sister', 'A', NULL),
(10, NULL, 1, 'Who is the daughter of your parents?', 'Brother', 'Sister', 'Cousin', 'Aunt', 'B', NULL),
(21, NULL, 15, 'What does AI stand for?', 'Auto Index', 'Artificial Intelligence', 'Active Intel', 'Apple iOS', 'B', NULL),
(22, NULL, 15, 'A set of rules for a computer to follow is an...', 'Algorithm', 'Art', 'Album', 'Area', 'A', NULL),
(23, NULL, 15, 'A program that simulates human conversation is a...', 'Chatbot', 'Box', 'Chair', 'Car', 'A', NULL),
(24, NULL, 15, 'What is the field of building and using robots?', 'Biology', 'Robotics', 'Chemistry', 'History', 'B', NULL),
(25, NULL, 15, 'Facial _______ is used to unlock smartphones.', 'Reading', 'Recognition', 'Writing', 'Speaking', 'B', NULL),
(26, NULL, 15, 'Machines doing tasks without human help is...', 'Manual', 'Automation', 'Walking', 'Sleeping', 'B', NULL),
(27, NULL, 15, 'Neural _______ are inspired by the human brain.', 'Trees', 'Networks', 'Roads', 'Houses', 'B', NULL),
(28, NULL, 15, 'Large collection of organized data is a...', 'Database', 'Notebook', 'Library', 'Store', 'A', NULL),
(29, NULL, 15, 'The \"I\" in AI means...', 'Internal', 'Intelligence', 'Internet', 'Island', 'B', NULL),
(30, NULL, 15, 'Computing that is not physical is called...', 'Hard', 'Virtual', 'Heavy', 'Solid', 'B', NULL),
(31, NULL, 2, 'A person who applies for a job is a...', 'Manager', 'Candidate', 'CEO', 'Customer', 'B', NULL),
(32, NULL, 2, 'Working more than official hours is called...', 'Part-time', 'Full-time', 'Overtime', 'Freelance', 'C', NULL),
(33, NULL, 2, 'Your degrees and certificates are your...', 'Hobbies', 'Family', 'Salary', 'Qualifications', 'D', NULL),
(34, NULL, 2, 'A legal agreement between employer and employee:', 'Book', 'Contract', 'Letter', 'Email', 'B', NULL),
(35, NULL, 2, 'What does \"Salary\" mean?', 'Kinh nghiệm', 'Mức lương', 'Kỹ năng', 'Vị trí', 'B', NULL),
(36, NULL, 2, 'Extra things you get from a job (insurance, gym):', 'Taxes', 'Bills', 'Benefits', 'Penalty', 'C', NULL),
(37, NULL, 2, 'What are your \"Strengths\"?', 'Things you are bad at', 'Things you are good at', 'Your family', 'Your age', 'B', NULL),
(38, NULL, 2, 'The opposite of \"Strengths\" is...', 'Weaknesses', 'Powers', 'Skills', 'Success', 'A', NULL),
(39, NULL, 2, 'A thing you have done successfully:', 'Mistake', 'Achievement', 'Problem', 'Fail', 'B', NULL),
(40, NULL, 2, 'Something you must do as part of your job:', 'Hobby', 'Responsibility', 'Dream', 'Holiday', 'B', NULL),
(41, NULL, 3, 'You need this document to travel abroad:', 'Menu', 'Passport', 'Ticket', 'Map', 'B', NULL),
(42, NULL, 3, 'The place you are going to is your...', 'Departure', 'Station', 'Destination', 'Airport', 'C', NULL),
(43, NULL, 3, 'A plan of your journey is called an...', 'Itinerary', 'Map', 'Passport', 'Ticket', 'A', NULL),
(44, NULL, 3, 'Where you stay during travel (hotel, hostel):', 'Transport', 'Accommodation', 'Food', 'Airport', 'B', NULL),
(45, NULL, 3, 'Visiting famous places as a tourist:', 'Working', 'Sleeping', 'Sightseeing', 'Shopping', 'C', NULL),
(46, NULL, 3, 'Something you buy to remember a place:', 'Food', 'Souvenir', 'Trash', 'Clothes', 'B', NULL),
(47, NULL, 3, 'The document to get on a plane:', 'ID card', 'Credit card', 'Boarding pass', 'Library card', 'C', NULL),
(48, NULL, 3, 'Bags and suitcases you carry:', 'Furniture', 'Luggage', 'Vehicles', 'Tools', 'B', NULL),
(49, NULL, 3, 'You do this when you arrive at a hotel:', 'Check-out', 'Check-in', 'Departure', 'Flying', 'B', NULL),
(50, NULL, 3, 'It protects you against loss or accident:', 'Passport', 'Ticket', 'Insurance', 'Map', 'C', NULL),
(51, NULL, 4, 'When you book a table in advance, it is a...', 'Reservation', 'Recipe', 'Order', 'Bill', 'A', NULL),
(52, NULL, 4, 'If the food tastes very good, it is...', 'Bitter', 'Salty', 'Delicious', 'Sour', 'C', NULL),
(53, NULL, 4, 'A woman who serves food in a restaurant:', 'Chef', 'Waitress', 'Manager', 'Doctor', 'B', NULL),
(54, NULL, 4, 'Another word for drinks:', 'Food', 'Beverage', 'Meat', 'Vegetable', 'B', NULL),
(55, NULL, 4, 'The small dish you eat before the main meal:', 'Dessert', 'Soup', 'Appetizer', 'Snack', 'C', NULL),
(56, NULL, 4, 'The biggest part of the meal:', 'Appetizer', 'Main course', 'Dessert', 'Drink', 'B', NULL),
(57, NULL, 4, 'Sweet food eaten at the end of a meal:', 'Appetizer', 'Dessert', 'Starter', 'Salad', 'B', NULL),
(58, NULL, 4, 'The paper that shows how much you must pay:', 'Menu', 'Letter', 'Bill', 'Card', 'C', NULL),
(59, NULL, 4, 'Extra money added to the bill for service:', 'Tip', 'Service charge', 'Tax', 'Discount', 'B', NULL),
(60, NULL, 4, 'A person who does not eat meat:', 'Chef', 'Vegetarian', 'Customer', 'Waiter', 'B', NULL),
(121, NULL, 16, 'The first meal of the day is...', 'Lunch', 'Dinner', 'Breakfast', 'Snack', 'C', NULL),
(122, NULL, 16, 'To spend time travelling to work every day:', 'Commute', 'Walk', 'Run', 'Fly', 'A', NULL),
(123, NULL, 16, 'Physical activity to stay healthy:', 'Sleeping', 'Exercise', 'Eating', 'Watching TV', 'B', NULL),
(124, NULL, 16, 'A short sleep during the day:', 'Dream', 'Nap', 'Nightmare', 'Hibernation', 'B', NULL),
(125, NULL, 16, 'Washing clothes is called doing the...', 'Dishes', 'Laundry', 'Cooking', 'Cleaning', 'B', NULL),
(126, NULL, 16, 'Something you do often and regularly:', 'Habit', 'Accident', 'Surprise', 'Event', 'A', NULL),
(127, NULL, 16, 'To give all your attention to something:', 'Forget', 'Sleep', 'Concentrate', 'Ignore', 'C', NULL),
(128, NULL, 16, 'Sitting quietly to calm your mind:', 'Dancing', 'Meditation', 'Shouting', 'Working', 'B', NULL),
(129, NULL, 16, 'Buying food and household items:', 'Grocery shopping', 'Window shopping', 'Online shopping', 'Fishing', 'A', NULL),
(130, NULL, 16, 'To rest and become less anxious:', 'Stress', 'Work', 'Relax', 'Cry', 'C', NULL),
(131, NULL, 17, 'Intelligence created by machines (AI):', 'Natural', 'Artificial', 'Real', 'Human', 'B', NULL),
(132, NULL, 17, 'Programs used by a computer:', 'Hardware', 'Software', 'Metal', 'Plastic', 'B', NULL),
(133, NULL, 17, 'A structured set of data held in a computer:', 'Paper', 'Database', 'Cabinet', 'Box', 'B', NULL),
(134, NULL, 17, 'The protection of computer systems from theft:', 'Cybersecurity', 'Police', 'Lock', 'Alarm', 'A', NULL),
(135, NULL, 17, 'A set of rules for solving a problem:', 'Story', 'Song', 'Algorithm', 'Picture', 'C', NULL),
(136, NULL, 17, 'Communication without using cables:', 'Wired', 'Wireless', 'Broken', 'Electric', 'B', NULL),
(137, NULL, 17, 'The point where a user interacts with a computer:', 'Surface', 'Interface', 'Border', 'Wall', 'B', NULL),
(138, NULL, 17, 'Storing data on the internet instead of a PC:', 'Ground', 'Cloud', 'Water', 'Forest', 'B', NULL),
(139, NULL, 17, 'A new method, idea, or product:', 'Tradition', 'Innovation', 'Old', 'Past', 'B', NULL),
(140, NULL, 17, 'Working by itself with little human control:', 'Manual', 'Automatic', 'Heavy', 'Slow', 'B', NULL),
(141, NULL, 18, 'A physical or mental feature indicating a disease:', 'Health', 'Symptom', 'Strength', 'Energy', 'B', NULL),
(142, NULL, 18, 'A piece of paper on which a doctor writes medicine:', 'Letter', 'Prescription', 'Menu', 'Invoice', 'B', NULL),
(143, NULL, 18, 'The identification of the nature of an illness:', 'Guess', 'Diagnosis', 'Wish', 'Prediction', 'B', NULL),
(144, NULL, 18, 'Medicine that inhibits the growth of bacteria:', 'Candy', 'Antibiotics', 'Soda', 'Water', 'B', NULL),
(145, NULL, 18, 'A doctor who performs operations:', 'Nurse', 'Surgeon', 'Pharmacist', 'Dentist', 'B', NULL),
(146, NULL, 18, 'A serious situation needing immediate action:', 'Holiday', 'Emergency', 'Meeting', 'Break', 'B', NULL),
(147, NULL, 18, 'A place where you buy medicine:', 'Bakery', 'Pharmacy', 'Library', 'Gym', 'B', NULL),
(148, NULL, 18, 'Something used to prevent a specific disease:', 'Vaccine', 'Poison', 'Salt', 'Sugar', 'A', NULL),
(149, NULL, 18, 'Medical care given to a patient:', 'Treatment', 'Argument', 'Punishment', 'Payment', 'A', NULL),
(150, NULL, 18, 'When bacteria or viruses enter the body:', 'Growth', 'Infection', 'Health', 'Cleanliness', 'B', NULL),
(151, 1, NULL, 'She _______ to the cinema yesterday.', 'go', 'goes', 'went', 'gone', 'C', 'Câu có \"yesterday\" nên dùng thì Quá khứ đơn (V2/ed). Cột 2 của \"go\" là \"went\".'),
(152, 1, NULL, 'If I _______ you, I would tell the truth.', 'am', 'was', 'were', 'had been', 'C', 'Câu điều kiện loại 2, diễn tả giả định không có thật ở hiện tại. To-be luôn chia là \"were\" cho tất cả các ngôi.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `lesson_id` int(11) DEFAULT NULL,
  `score` float DEFAULT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `results`
--

INSERT INTO `results` (`id`, `user_id`, `lesson_id`, `score`, `completed_at`, `created_at`) VALUES
(1, 2, 1, 0, '2026-01-05 12:32:45', '2026-01-05 12:45:33'),
(2, 2, 1, 10, '2026-01-05 12:32:51', '2026-01-05 12:45:33'),
(3, 2, 15, 2, '2026-01-05 12:39:43', '2026-01-05 12:45:33'),
(4, 2, 18, 2, '2026-01-05 13:09:13', '2026-01-05 13:09:13'),
(5, 2, 16, 0, '2026-01-05 13:11:08', '2026-01-05 13:11:08'),
(6, 3, 1, 10, '2026-01-06 05:28:28', '2026-01-06 05:28:28'),
(7, 4, 1, 9, '2026-01-09 15:15:18', '2026-01-09 15:15:18'),
(8, 4, 1, 0, '2026-01-09 16:01:25', '2026-01-09 16:01:25'),
(9, 4, 1, 1, '2026-01-09 16:04:39', '2026-01-09 16:04:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `transaction_code` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `amount`, `status`, `transaction_code`, `created_at`) VALUES
(1, 3, 50000.00, 'completed', 'vudz', '2026-01-06 04:37:57'),
(2, 3, 50000.00, 'completed', '12331231', '2026-01-06 05:29:12'),
(3, 2, 200000.00, 'completed', 'ADMIN_SET_1767677622', '2026-01-06 05:33:42'),
(4, 3, 50000.00, 'completed', 'ADMIN_UPGRADE_1767677722', '2026-01-06 05:35:22'),
(5, 4, 50000.00, 'completed', 'vip', '2026-01-09 15:15:55'),
(6, 5, 50000.00, 'completed', '123', '2026-01-09 15:36:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin','vip') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `fullname`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Nguyễn Hoàng Vũ', 'Nguyễn Hoàng Vũ', 'vuhoang16704@gmail.com', '$2y$10$w.w5wpt9xofIEb.MMh2RUOSyNuuUu6GrcU.AZM1loLEwlvgBaqrU2', 'admin', '2026-01-05 12:20:54'),
(2, 'Nguyễn Hoàng Vũ', 'Nguyễn Hoàng Vũ', 'vuhoang1670@gmail.com', '$2y$10$BFSL6wLzYV3Wlcf0RtGfwOjuIc7QQlDuwQi.vUAFzq5N4WE0/.PP6', 'vip', '2026-01-05 12:23:31'),
(3, 'Nguyễn Hoàng Vũ', NULL, 'vuhoang167@gmail.com', '$2y$10$ckahMhqZ4rMBE6P5zOkLvOc2Dy0iD/OC9E69DFpyTb7moyXFn9e5i', 'vip', '2026-01-06 04:36:02'),
(4, 'Lê Hoàng Oanh', NULL, 'Loanh9771@gmail.com', '$2y$10$cVGpgL8Lpgvix4HRutnnauXAUDKwrzJQWj.WzY7h7URAAXi6hkSYW', 'vip', '2026-01-09 15:09:59'),
(5, 'Lê Hoàng Oanh', NULL, 'Loanh977@gmail.com', '$2y$10$DUIRnse8zdSNkIwtPRFDuObBfP2TyoL1.w143xFWF.Lkh72V1sD/e', 'vip', '2026-01-09 15:32:48');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vocabulary`
--

CREATE TABLE `vocabulary` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) DEFAULT NULL,
  `word` varchar(100) NOT NULL,
  `meaning` varchar(255) NOT NULL,
  `pronunciation` varchar(100) DEFAULT NULL,
  `example` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `vocabulary`
--

INSERT INTO `vocabulary` (`id`, `lesson_id`, `word`, `meaning`, `pronunciation`, `example`) VALUES
(1, 1, 'Father', 'Bố/Cha', '/ˈfɑː.ðər/', 'My father is a doctor.'),
(2, 1, 'Mother', 'Mẹ', '/ˈmʌð.ər/', 'My mother cooks very well.'),
(3, 1, 'Brother', 'Anh/Em trai', '/ˈbrʌð.ər/', 'I have an older brother.'),
(4, 1, 'Sister', 'Chị/Em gái', '/ˈsɪs.tər/', 'My sister is a student.'),
(5, 1, 'Grandfather', 'Ông nội/ngoại', '/ˈɡræn.fɑː.ðər/', 'My grandfather is 80 years old.'),
(6, 1, 'Grandmother', 'Bà nội/ngoại', '/ˈɡræn.mʌð.ər/', 'My grandmother tells great stories.'),
(7, 1, 'Uncle', 'Chú/Bác/Cậu', '/ˈʌŋ.kəl/', 'My uncle lives in New York.'),
(8, 1, 'Aunt', 'Cô/Dì/Mợ', '/ɑːnt/', 'My aunt is a teacher.'),
(9, 1, 'Cousin', 'Anh chị em họ', '/ˈkʌz.ən/', 'I play football with my cousin.'),
(10, 1, 'Nephew', 'Cháu trai (con anh/chị)', '/ˈnef.juː/', 'My nephew is very naughty.'),
(41, 15, 'Algorithm', 'Thuật toán', '/ˈæl.ɡə.rɪ.ðəm/', 'The algorithm analyzes user data.'),
(42, 15, 'Automation', 'Tự động hóa', '/ˌɔː.təˈmeɪ.ʃən/', 'AI leads to more automation in factories.'),
(43, 15, 'Intelligence', 'Sự thông minh', '/ɪnˈtel.ɪ.dʒəns/', 'AI mimics human intelligence.'),
(44, 15, 'Chatbot', 'Robot trò chuyện', '/ˈtʃæt.bɒt/', 'This website uses a chatbot for support.'),
(45, 15, 'Database', 'Cơ sở dữ liệu', '/ˈdeɪ.tə.beɪs/', 'We need a large database for training.'),
(46, 15, 'Network', 'Mạng lưới', '/ˈnet.wɜːk/', 'Neural networks are part of deep learning.'),
(47, 15, 'Processing', 'Xử lý', '/ˈprəʊ.ses.ɪŋ/', 'The CPU is responsible for data processing.'),
(48, 15, 'Virtual', 'Ảo', '/ˈvɜː.tʃu.əl/', 'Virtual reality is becoming more popular.'),
(49, 15, 'Robotics', 'Rô-bốt học', '/rəʊˈbɒt.ɪks/', 'He is studying robotics at university.'),
(50, 15, 'Recognition', 'Sự nhận dạng', '/ˌrek.əɡˈnɪʃ.ən/', 'Facial recognition is used for security.'),
(51, 2, 'Candidate', 'Ứng viên', '/ˈkæn.dɪ.dət/', NULL),
(52, 2, 'Qualification', 'Bằng cấp', '/ˌkwɒl.ɪ.fɪˈkeɪ.ʃən/', NULL),
(53, 2, 'Experience', 'Kinh nghiệm', '/ɪkˈspɪə.ri.əns/', NULL),
(54, 2, 'Salary', 'Mức lương', '/ˈsæl.ər.i/', NULL),
(55, 2, 'Strengths', 'Điểm mạnh', '/streŋθs/', NULL),
(56, 2, 'Weaknesses', 'Điểm yếu', '/ˈwiːk.nəs.ɪz/', NULL),
(57, 2, 'Responsibility', 'Trách nhiệm', '/rɪˌspɒn.sɪˈbɪl.ə.ti/', NULL),
(58, 2, 'Achievement', 'Thành tựu', '/əˈtʃiːv.mənt/', NULL),
(59, 2, 'Requirement', 'Yêu cầu', '/rɪˈkwaɪə.mənt/', NULL),
(60, 2, 'Overtime', 'Làm thêm giờ', '/ˈəʊ.və.taɪm/', NULL),
(61, 3, 'Passport', 'Hộ chiếu', '/ˈpɑːs.pɔːt/', NULL),
(62, 3, 'Departure', 'Giờ khởi hành', '/dɪˈpɑː.tʃər/', NULL),
(63, 3, 'Destination', 'Điểm đến', '/ˌdes.tɪˈneɪ.ʃən/', NULL),
(64, 3, 'Itinerary', 'Lịch trình', '/aɪˈtɪn.ər.ər.i/', NULL),
(65, 3, 'Accommodation', 'Chỗ ở', '/əˌkɒm.əˈdeɪ.ʃən/', NULL),
(66, 3, 'Sightseeing', 'Ngắm cảnh', '/ˈsaɪtˌsiː.ɪŋ/', NULL),
(67, 3, 'Souvenir', 'Quà lưu niệm', '/ˌsuː.vəˈnɪər/', NULL),
(68, 3, 'Insurance', 'Bảo hiểm', '/ɪnˈʃɔː.rəns/', NULL),
(69, 3, 'Check-in', 'Làm thủ tục vào', '/ˈtʃek.ɪn/', NULL),
(70, 3, 'Luggage', 'Hành lý', '/ˈlʌɡ.ɪdʒ/', NULL),
(71, 4, 'Reservation', 'Đặt chỗ trước', '/ˌrez.əˈveɪ.ʃən/', NULL),
(72, 4, 'Menu', 'Thực đơn', '/ˈmen.juː/', NULL),
(73, 4, 'Appetizer', 'Món khai vị', '/ˈæp.ə.taɪ.zər/', NULL),
(74, 4, 'Main course', 'Món chính', '/meɪn kɔːrs/', NULL),
(75, 4, 'Dessert', 'Món tráng miệng', '/dɪˈzɜːt/', NULL),
(76, 4, 'Beverage', 'Đồ uống', '/ˈbev.ər.ɪdʒ/', NULL),
(77, 4, 'Delicious', 'Ngon miệng', '/dɪˈlɪʃ.əs/', NULL),
(78, 4, 'Vegetarian', 'Người ăn chay', '/ˌvedʒ.ɪˈteə.ri.ən/', NULL),
(79, 4, 'Service charge', 'Phí phục vụ', '/ˈsɜː.vɪs tʃɑːdʒ/', NULL),
(80, 4, 'Bill', 'Hóa đơn', '/bɪl/', NULL),
(81, 16, 'Exercise', 'Tập thể dục', '/ˈek.sə.saɪz/', NULL),
(82, 16, 'Breakfast', 'Bữa sáng', '/ˈbrek.fəst/', NULL),
(83, 16, 'Commute', 'Đi làm hằng ngày', '/kəˈmjuːt/', NULL),
(84, 16, 'Concentrate', 'Tập trung', '/ˈkɒn.sən.treɪt/', NULL),
(85, 16, 'Relax', 'Thư giãn', '/rɪˈlæks/', NULL),
(86, 16, 'Laundry', 'Giặt giũ', '/ˈlɔːn.dri/', NULL),
(87, 16, 'Grocery', 'Thực phẩm/Tạp hóa', '/ˈɡrəʊ.sər.i/', NULL),
(88, 16, 'Meditation', 'Thiền định', '/ˌmed.ɪˈteɪ.ʃən/', NULL),
(89, 16, 'Nap', 'Giấc ngủ ngắn', '/næp/', NULL),
(90, 16, 'Habit', 'Thói quen', '/ˈhæb.ɪt/', NULL),
(91, 17, 'Artificial', 'Nhân tạo', '/ˌɑː.tɪˈfɪʃ.əl/', NULL),
(92, 17, 'Software', 'Phần mềm', '/ˈsɒft.weər/', NULL),
(93, 17, 'Database', 'Cơ sở dữ liệu', '/ˈdeɪ.tə.beɪs/', NULL),
(94, 17, 'Cybersecurity', 'An ninh mạng', '/ˌsaɪ.bə.sɪˈkjʊə.rə.ti/', NULL),
(95, 17, 'Algorithm', 'Thuật toán', '/ˈæl.ɡə.rɪ.ðəm/', NULL),
(96, 17, 'Interface', 'Giao diện', '/ˈɪn.tə.feɪs/', NULL),
(97, 17, 'Cloud', 'Điện toán đám mây', '/klaʊd/', NULL),
(98, 17, 'Wireless', 'Không dây', '/ˈwaɪə.ləs/', NULL),
(99, 17, 'Innovation', 'Sự đổi mới', '/ˌɪn.əˈveɪ.ʃən/', NULL),
(100, 17, 'Automatic', 'Tự động', '/ˌɔː.təˈmæt.ɪk/', NULL),
(101, 18, 'Symptom', 'Triệu chứng', '/ˈsɪmp.təm/', NULL),
(102, 18, 'Prescription', 'Đơn thuốc', '/rɪˈskrɪp.ʃən/', NULL),
(103, 18, 'Diagnosis', 'Sự chẩn đoán', '/ˌdaɪ.əɡˈnəʊ.sɪs/', NULL),
(104, 18, 'Antibiotics', 'Thuốc kháng sinh', '/ˌæn.ti.baɪˈɒt.ɪks/', NULL),
(105, 18, 'Infection', 'Sự nhiễm trùng', '/ɪnˈfek.ʃən/', NULL),
(106, 18, 'Emergency', 'Cấp cứu', '/ɪˈmɜː.dʒən.si/', NULL),
(107, 18, 'Surgeon', 'Bác sĩ phẫu thuật', '/ˈsɜː.dʒən/', NULL),
(108, 18, 'Treatment', 'Sự điều trị', '/ˈtriːt.mənt/', NULL),
(109, 18, 'Vaccine', 'Vắc-xin', '/ˈvæk.siːn/', NULL),
(110, 18, 'Pharmacy', 'Hiệu thuốc', '/ˈfɑː.mə.si/', NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `exam_results`
--
ALTER TABLE `exam_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`test_id`);

--
-- Chỉ mục cho bảng `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_vocab` (`user_id`,`vocab_id`),
  ADD KEY `vocab_id` (`vocab_id`);

--
-- Chỉ mục cho bảng `grammar_lessons`
--
ALTER TABLE `grammar_lessons`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `grammar_questions`
--
ALTER TABLE `grammar_questions`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `grammar_results`
--
ALTER TABLE `grammar_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `grammar_id` (`grammar_id`);

--
-- Chỉ mục cho bảng `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `mock_tests`
--
ALTER TABLE `mock_tests`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `pronunciation_logs`
--
ALTER TABLE `pronunciation_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_pronunciation` (`user_id`),
  ADD KEY `fk_vocab_pronunciation` (`vocab_id`);

--
-- Chỉ mục cho bảng `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`),
  ADD KEY `fk_test` (`test_id`);

--
-- Chỉ mục cho bảng `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Chỉ mục cho bảng `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `vocabulary`
--
ALTER TABLE `vocabulary`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `exam_results`
--
ALTER TABLE `exam_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `grammar_lessons`
--
ALTER TABLE `grammar_lessons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `grammar_questions`
--
ALTER TABLE `grammar_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `grammar_results`
--
ALTER TABLE `grammar_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `mock_tests`
--
ALTER TABLE `mock_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `pronunciation_logs`
--
ALTER TABLE `pronunciation_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT cho bảng `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `vocabulary`
--
ALTER TABLE `vocabulary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `exam_results`
--
ALTER TABLE `exam_results`
  ADD CONSTRAINT `exam_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_results_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `mock_tests` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`vocab_id`) REFERENCES `vocabulary` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `grammar_results`
--
ALTER TABLE `grammar_results`
  ADD CONSTRAINT `grammar_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grammar_results_ibfk_2` FOREIGN KEY (`grammar_id`) REFERENCES `grammar_lessons` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `pronunciation_logs`
--
ALTER TABLE `pronunciation_logs`
  ADD CONSTRAINT `fk_user_pronunciation` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_vocab_pronunciation` FOREIGN KEY (`vocab_id`) REFERENCES `vocabulary` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `fk_test` FOREIGN KEY (`test_id`) REFERENCES `mock_tests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `results_ibfk_2` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `vocabulary`
--
ALTER TABLE `vocabulary`
  ADD CONSTRAINT `vocabulary_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
