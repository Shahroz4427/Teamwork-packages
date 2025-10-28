-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2025 at 01:59 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `teamwork`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_image` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `page_name`, `banner_image`, `created_at`, `updated_at`) VALUES
(1, 'home', '6864e39b3ddaa.webp', '2025-03-27 00:21:31', '2025-07-02 02:45:31'),
(2, 'about', '67e4e06c4df2e.jpg', '2025-03-27 00:21:48', '2025-03-27 00:21:48'),
(3, 'careers', '6864cb77206a4.jpg', '2025-03-27 00:22:26', '2025-07-02 01:02:31'),
(4, 'contact', '67e4e0a35d344.jpg', '2025-03-27 00:22:43', '2025-03-27 00:22:43');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(1500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `mobile`, `subject`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Griffith Odom', 'kapyso@mailinator.com', 'Quisquam incididunt', 'Ipsa quae dolor off', 'Ipsam eum quia sequi', '2025-04-04 01:41:41', '2025-04-04 01:41:41'),
(3, 'Shahroz Khan', 'shah.shahrozkhanshah@gmail.com', '03422987200', 'Blanditiis ut rerum', 'testing', '2025-07-02 01:10:51', '2025-07-02 01:10:51'),
(4, 'Shahroz Khan', 'admin@info.com', '03422987200', 'Mollitia ut exceptur', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', '2025-07-02 01:11:26', '2025-07-02 01:11:26');

-- --------------------------------------------------------

--
-- Table structure for table `emails`
--

CREATE TABLE `emails` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `emails`
--

INSERT INTO `emails` (`id`, `email`, `created_at`, `updated_at`) VALUES
(1, 'info@teamworkpackages.com', '2025-03-26 23:42:14', '2025-07-02 03:11:30');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` varchar(1500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `created_at`, `updated_at`) VALUES
(1, 'Where Can I Find More Information?', 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes', '2025-03-26 23:42:14', '2025-03-26 23:42:14'),
(2, 'What Kinds of Payment Do You Accept?', 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes', '2025-03-26 23:42:14', '2025-03-26 23:42:14'),
(3, 'What Are Your Terms and Conditions?', 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes', '2025-03-26 23:42:14', '2025-03-26 23:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `global_tags`
--

CREATE TABLE `global_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `global_tags`
--

INSERT INTO `global_tags` (`id`, `name`, `created_at`, `updated_at`) VALUES
(6, 'Creative Solutions', '2025-04-04 04:07:49', '2025-07-02 02:57:52'),
(7, 'Customer Satisfaction', '2025-04-04 04:07:57', '2025-07-02 02:57:57'),
(8, 'Offers Significant Value', '2025-04-04 04:08:05', '2025-04-04 04:08:05'),
(9, 'Continuous Improvement', '2025-04-04 04:08:13', '2025-04-04 04:08:13'),
(10, 'Conserving Natural Resources', '2025-04-04 04:08:23', '2025-04-04 04:08:23'),
(12, 'Innovative Packaging', '2025-04-04 06:58:45', '2025-04-04 06:58:45');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location` varchar(1500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hours_of_operations` varchar(1500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `map_embed_html` text COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `location`, `hours_of_operations`, `created_at`, `updated_at`, `map_embed_html`) VALUES
(1, '136-137, Korangi Industrial Area,Sector-23, Karachi, Pakistan', 'Everyday 08:00 AM - 07:00 PM', '2025-03-26 23:42:14', '2025-07-02 03:04:16', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14483.31871786812!2d67.09953562691985!3d24.835497597124206!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33bbe028aa4ab%3A0x64825af4ae084ca9!2sTeamwork%20Packages%20(Private)%20Limited!5e0!3m2!1sen!2s!4v1743768392926!5m2!1sen!2s\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>');

-- --------------------------------------------------------

--
-- Table structure for table `manage_about_page_contents`
--

CREATE TABLE `manage_about_page_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `our_story_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `our_story_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `our_story_section_square_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `our_story_section_rectangular_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `what_we_do_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `what_we_do_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `what_we_do_section_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `what_we_do_section_quality_percentage` int(11) DEFAULT NULL,
  `what_we_do_section_sustainable_percentage` int(11) DEFAULT NULL,
  `what_we_do_section_design_percentage` int(11) DEFAULT NULL,
  `why_us_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `why_us_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `why_us_section_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manage_about_page_contents`
--

INSERT INTO `manage_about_page_contents` (`id`, `our_story_section_heading`, `our_story_section_content`, `our_story_section_square_image`, `our_story_section_rectangular_image`, `what_we_do_section_heading`, `what_we_do_section_content`, `what_we_do_section_image`, `what_we_do_section_quality_percentage`, `what_we_do_section_sustainable_percentage`, `what_we_do_section_design_percentage`, `why_us_section_heading`, `why_us_section_content`, `why_us_section_image`, `created_at`, `updated_at`) VALUES
(1, 'ABOUT TEAMWORK', '<p>Teamwork Packages delivers premium quality printing and packaging services to a broad clientele of Pakistan\'s top notch brands and FMCGs. Offering a wide range of services including offset printing as well as design and other finishing services, Teamwork has established itself as an industry leader in the packaging industry with its use of ultramodern technology and unparalleled creativity. We print product packaging, cartons and boxes of all shapes, sizes and technical complexity, as well as brochures, leaflets, flyers, and point of sales materials. Our highly knowledgeable team of experts ensure that you are supported and efficiently communicated with throughout the process of concept to product creation to ascertain that your vision reflects in our final product.</p>', 'admin_panel/services/about_cms/1743053197_our_story_section_square_image.webp', 'admin_panel/services/about_cms/1743053197_our_story_section_rectangular_image.webp', 'Innovative Solutions for Industry Evolution', '<p>We envision being a value added partner to our clientele not just by dealing the additional costs but contributing effectively to the product value through our intelligent and creative services. We also aim to contribute towards the dynamical evolution of the industry by introducing cost effective, brisk and qualitative solutions.</p>', 'admin_panel/services/about_cms/1743053197_what_we_do_section_image.jpg', 95, 93, 90, 'Our Vision Mission And History', '<p>Teamwork Packages (Private) Limited was established in 1986 by Luengot Rasheed Sheikh. For over three decades, Teamwork Packages has remained committed to delivering top-notch packaging and printing solutions to the industry. What began as the vision of an ambitious man has evolved into a leading packaging and printing firm, backed by a dedicated team of professionals and a loyal clientele that places complete trust in our services.</p>', 'admin_panel/services/about_cms/1743053197_why_us_section_image.jpg', '2025-03-26 23:42:14', '2025-07-03 02:01:54');

-- --------------------------------------------------------

--
-- Table structure for table `manage_career_page_contents`
--

CREATE TABLE `manage_career_page_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `career_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `career_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_with_us_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_with_us_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_with_us_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_with_us_environment_percentage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_with_us_activities_percentage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_with_us_facilities_percentage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manage_career_page_contents`
--

INSERT INTO `manage_career_page_contents` (`id`, `career_section_heading`, `career_section_content`, `work_with_us_heading`, `work_with_us_content`, `work_with_us_image`, `work_with_us_environment_percentage`, `work_with_us_activities_percentage`, `work_with_us_facilities_percentage`, `created_at`, `updated_at`) VALUES
(1, 'Careers at Teamwork Packages', '<p>We ensure that these are demonstrated on an everyday basis, as our focus remains not just on what we do, but also on how we do it!</p>', 'A TEAM THAT BOASTS EXPERTISE', '<p>Our team of experienced professionals possess unparalleled skills and a knack of creativity that sets them apart from the rest. We believe in creating products that testify for our commitment and unending pursuit for 3 perfection. With over 30 years of experience in the printing and packaging industry, we believe in introducing n</p>', 'admin_panel/services/carrer_cms/work_with_us_1743053238.jpg', '100', '100', '100', '2025-03-26 23:42:14', '2025-07-03 00:16:18');

-- --------------------------------------------------------

--
-- Table structure for table `manage_contact_page_contents`
--

CREATE TABLE `manage_contact_page_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contact_us_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_us_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_form_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_form_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manage_contact_page_contents`
--

INSERT INTO `manage_contact_page_contents` (`id`, `contact_us_section_heading`, `contact_us_section_content`, `contact_form_heading`, `contact_form_content`, `created_at`, `updated_at`) VALUES
(1, 'Get In Touch', '<p>We are offering a full range of printing, packaging, and customized solutions to a diverse set of clients using state-of-the-art technology and solutions across all business segments. We have an outstanding reputation as a high-quality printer whose customer service is second to none. The parameters of quality, speed, and service are the landmark of Teamwork since its inception.</p>', 'Leave A Message', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore</p>', '2025-03-26 23:42:14', '2025-03-28 04:50:22');

-- --------------------------------------------------------

--
-- Table structure for table `manage_home_page_contents`
--

CREATE TABLE `manage_home_page_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `banner_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_side_square_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quality_percentage_unit` int(11) DEFAULT NULL,
  `sustainable_percentage_unit` int(11) DEFAULT NULL,
  `design_percentage_unit` int(11) DEFAULT NULL,
  `about_us_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_us_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_us_section_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `why_us_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `why_us_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `why_us_section_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `our_service_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `our_service_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manage_home_page_contents`
--

INSERT INTO `manage_home_page_contents` (`id`, `banner_section_heading`, `banner_section_content`, `banner_side_square_image`, `quality_percentage_unit`, `sustainable_percentage_unit`, `design_percentage_unit`, `about_us_section_heading`, `about_us_section_content`, `about_us_section_image`, `why_us_section_heading`, `why_us_section_content`, `why_us_section_image`, `our_service_section_heading`, `our_service_section_content`, `created_at`, `updated_at`) VALUES
(1, 'Inovative Packaging To Enhance Brands', '<p>At Teamwork Packages, we put our industry expertise to develop a worthy end product that boasts quality and credibility of our clients.</p>', 'admin_panel/services/home_cms/banner_1743053049.jpg', 95, 93, 95, 'High-Quality Packaging Solutions', '<p>Teamwork Packages delivers premium-quality printing and packaging services to a broad clientele of Pakistan\'s top-notch brands and FMCGs. Offering a wide range of solutions, including offset printing, design, and finishing services, Teamwork has established itself as a leader in the packaging industry through its use of ultramodern technology and unmatched creativity. We print product packaging, cartons, and boxes of all shapes, sizes, and technical complexity, as well as brochures, leaflets, flyers, and point-of-sale materials. Our highly knowledgeable team ensures consistent support and effective communication throughout the process—from concept to product creation—to ensure your vision is reflected in the final outcome.</p>', 'admin_panel/services/home_cms/about_us_1743053049.png', 'What Sets Us Apart', '<p>While the printing and packaging industry is progressing dynamically with technology evolution, Teamwork sets itself apart from the hoard through its exceptional services and core values.&nbsp;</p>', 'admin_panel/services/home_cms/why_us_1743053049.jpg', 'END TO END SERVICES FOR A VISIONARY PRODUCT', '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>', '2025-03-26 23:42:14', '2025-07-03 02:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `manage_percentage_units`
--

CREATE TABLE `manage_percentage_units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quality_percentage_unit` int(11) NOT NULL,
  `sustainable_percentage_unit` int(11) NOT NULL,
  `design_percentage_unit` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manage_percentage_units`
--

INSERT INTO `manage_percentage_units` (`id`, `quality_percentage_unit`, `sustainable_percentage_unit`, `design_percentage_unit`, `created_at`, `updated_at`) VALUES
(1, 97, 88, 90, '2025-04-04 05:51:00', '2025-04-04 06:56:14');

-- --------------------------------------------------------

--
-- Table structure for table `manage_seo_for_pages`
--

CREATE TABLE `manage_seo_for_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keywords` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manage_service_page_contents`
--

CREATE TABLE `manage_service_page_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `our_service_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `our_service_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `parallax_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parallax_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `faq_section_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `faq_section_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `faq_section_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_03_22_073907_create_services_table', 1),
(6, '2025_03_22_073926_create_phones_table', 1),
(7, '2025_03_22_073945_create_emails_table', 1),
(8, '2025_03_22_074002_create_locations_table', 1),
(9, '2025_03_22_075026_create_banners_table', 1),
(10, '2025_03_22_075440_create_contact_us_table', 1),
(11, '2025_03_22_075618_create_faqs_table', 1),
(12, '2025_03_22_075752_create_sub_services_table', 1),
(13, '2025_03_23_085707_create_manage_home_page_contents_table', 1),
(14, '2025_03_23_095247_create_manage_about_page_contents_table', 1),
(15, '2025_03_23_102619_create_manage_career_page_contents_table', 1),
(16, '2025_03_23_104949_create_manage_contact_page_contents_table', 1),
(17, '2025_03_23_162150_create_testimonials_table', 1),
(18, '2025_03_24_060852_create_trusted_brands_table', 1),
(19, '2025_03_26_102325_create_manage_service_page_contents_table', 1),
(20, '2025_03_27_061559_create_manage_seo_for_pages_table', 2),
(22, '2025_04_04_084330_create_global_tags_table', 3),
(23, '2025_04_04_095350_add_map_embed_html_to_locations', 4),
(26, '2025_04_04_102758_create_manage_percentage_units_table', 5),
(27, '2025_04_04_103047_make_percentage_units_nullable_in_manage_home_page_contents_table', 5),
(28, '2025_04_04_103228_make_what_we_do_percentages_nullable_in_about_page_contents', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phones`
--

CREATE TABLE `phones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone_number` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phones`
--

INSERT INTO `phones` (`id`, `phone_number`, `created_at`, `updated_at`) VALUES
(1, '+92 21 35115606-07-08', '2025-03-26 23:42:14', '2025-07-02 03:05:41');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `main_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `main_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `home_page_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `home_page_image_hover_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `banner`, `main_heading`, `main_content`, `home_page_image`, `home_page_image_hover_text`, `created_at`, `updated_at`) VALUES
(1, 'Press', '67e4d9e0141e8.jpg', 'END TO END SERVICES FOR A VISIONARY PRODUCT', '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>', '67e4d9e014a29.webp', '<p>Services to print through Offset method are available and multicolor printing machines are installed. Folding Cartons and POS materials are produced on Offset Printing machines. Printing multi colors with different inline coating options, as per desire of the customer, is available for better results.&nbsp;</p>', '2025-03-26 23:53:52', '2025-07-03 00:32:08'),
(3, 'Offset Printing', '67e4de1ba1da7.jpg', 'END TO END SERVICES FOR A VISIONARY PRODUCT', '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>', '67e4de1ba2210.jpg', '<p>For quality printing, our services include state-of-the-art multi-color Heidelberg printing presses with coating features. These offset printing machines enable us to ensure high productivity, excellent print quality, and minimal make-ready time.</p>', '2025-03-27 00:11:55', '2025-07-03 00:31:59'),
(4, 'Post Press / Finishing', '67e4df0d48af7.jpg', 'END TO END SERVICES FOR A VISIONARY PRODUCT', '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>', '67e4df0d48f34.jpg', '<p>For folding cartons and POS materials, we offer facilities for laminating, hot foil stamping, and die cutting. Our automatic high-speed cutting and creasing machines, equipped with stripping units, help ensure timely delivery of products.</p>', '2025-03-27 00:15:57', '2025-07-03 00:31:41'),
(11, 'Pre-Press', '686526ea1b689.jpg', 'END TO END SERVICES FOR A VISIONARY PRODUCT', '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>', '686526ea1b996.jpg', '<p>All actions prior to the beginning of bulk production — including design preparation, modification, enhancement, and changes to the presented design up to initial proofing — are carried out in the Pre-Press department.</p>', '2025-07-02 07:32:42', '2025-07-02 08:16:19');

-- --------------------------------------------------------

--
-- Table structure for table `sub_services`
--

CREATE TABLE `sub_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text_on_hover` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_services`
--

INSERT INTO `sub_services` (`id`, `service_id`, `name`, `image`, `text_on_hover`, `created_at`, `updated_at`) VALUES
(1, 1, 'Printing Services', '67e4d9e015f95.webp', '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial packaging solution.</p>', '2025-03-26 23:53:52', '2025-07-03 00:26:40'),
(2, 1, 'Design Services', '67e4d9e01769a.jpg', '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trendiest design solutions for you.</p>', '2025-03-26 23:53:52', '2025-07-03 00:26:40'),
(3, 1, 'Finishing Services', '67e4d9e01866b.jpg', '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>', '2025-03-26 23:53:52', '2025-07-03 00:26:40'),
(9, 3, 'Printing Services', '67e4de1ba3d74.webp', '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial packaging solution.</p>', '2025-03-27 00:11:55', '2025-07-03 00:25:22'),
(10, 3, 'Design Services', '67e4de1ba5055.jpg', '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trend</p>', '2025-03-27 00:11:55', '2025-07-03 00:25:22'),
(11, 3, 'Finishing Services', '67e4de1ba5de5.jpg', '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>', '2025-03-27 00:11:55', '2025-07-03 00:25:22'),
(12, 3, 'Holographic Coating Services', '67e4de1ba6cfe.jpg', '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>', '2025-03-27 00:11:55', '2025-07-03 00:25:22'),
(13, 4, 'Printing Services', '3ac56503-7e64-4e41-bbf8-1dafbc9d098f.webp', '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial</p>', '2025-03-27 00:15:57', '2025-07-03 00:24:10'),
(14, 4, 'Design Services', '67e4df0d4baac.jpg', '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trendies</p>', '2025-03-27 00:15:57', '2025-07-03 00:24:10'),
(15, 4, 'Finishing Service', '67e4df0d4ccf7.jpg', '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>', '2025-03-27 00:15:57', '2025-07-03 00:24:10'),
(16, 4, 'Holographic Coating Services', '67e4df0d4e124.jpg', '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>', '2025-03-27 00:15:57', '2025-07-03 00:24:10'),
(18, 1, 'Holographic Coating Services', '67e4ec62e0c25.jpg', '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>', '2025-03-27 01:12:50', '2025-07-03 00:26:40'),
(43, 11, 'Printing Services', '686526ea1cd6f.webp', '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial packaging solution.</p>', '2025-07-02 07:32:42', '2025-07-03 00:19:54'),
(44, 11, 'Finishing Services', '686526ea1dd14.jpg', '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>', '2025-07-02 07:32:42', '2025-07-03 00:19:54'),
(45, 11, 'Design Services', '686526ea1e9ca.jpg', '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trendiest</p>', '2025-07-02 07:32:42', '2025-07-03 00:19:54'),
(46, 11, 'Holographic Coating Services', '686526ea1f86c.jpg', '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>', '2025-07-02 07:32:42', '2025-07-03 00:19:54');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int(11) NOT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `designation`, `message`, `rating`, `profile_picture`, `created_at`, `updated_at`) VALUES
(1, 'William Boar', 'Client', 'We use Teamwork Packages for the majority of our print advertising needs. Pricing is very competitive and service is excellent. I appreciate the fact that any possible problem is discussed with me during the proofing process before our jobs are printed. Teamwork Packages continues to earn our business.', 5, 'admin_panel/services/testimonial/1743052661_06-bearded-smiling-engineer-with-arms-crossed-on-ches-2021-09-24-02-50-50-utc-150x150.jpg', '2025-03-27 00:17:41', '2025-07-03 02:17:05'),
(2, 'John Doe', 'Client', 'We have been using Teamwork Packages for our printing needs for the last 3 years. With Teamwork Packages, we are able to hand out our materials at top-notch quality. Their team have been the easiest to work with, especially when I have last minute changes or need something out quickly. I would absolutely recommend Teamwork Packages for any printing needs.', 5, 'admin_panel/services/testimonial/1743052696_06-EWC24GN-150x150.jpeg', '2025-03-27 00:18:16', '2025-07-03 02:15:10'),
(3, 'Jessica Fins', 'Client', 'Teamwork Packages is more than a solid printer for my projects, but often works with me in deciding the best approach for my budget, desired output and delivery. They handle everything with proficiency. Teamwork Packages has become a partner in delivering best quality products on deadline to bring my creative concepts to life.', 5, 'admin_panel/services/testimonial/1743052725_06-PCXJHSB-150x150.jpeg', '2025-03-27 00:18:45', '2025-07-03 02:15:55');

-- --------------------------------------------------------

--
-- Table structure for table `trusted_brands`
--

CREATE TABLE `trusted_brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trusted_brands`
--

INSERT INTO `trusted_brands` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Colgate', 'admin_panel/services/brands/1743052766_67e4dfde172d3.png', '2025-03-27 00:19:26', '2025-03-27 00:19:26'),
(2, 'CandyLand', 'admin_panel/services/brands/1743052782_67e4dfee696e7.png', '2025-03-27 00:19:42', '2025-03-27 00:19:42'),
(3, 'Imtiaz', 'admin_panel/services/brands/1743052805_67e4e0050eb30.png', '2025-03-27 00:20:05', '2025-03-27 00:20:05'),
(4, 'EU', 'admin_panel/services/brands/1743052820_67e4e01454631.png', '2025-03-27 00:20:20', '2025-03-27 00:20:20'),
(5, 'Bisconni', 'admin_panel/services/brands/1743052840_67e4e0289a767.png', '2025-03-27 00:20:40', '2025-03-27 00:20:40'),
(26, 'A1014', 'admin_panel/services/brands/1743772591_67efdbaf4cbf6.png', '2025-04-04 08:16:04', '2025-04-04 08:16:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@info.com', NULL, '$2y$10$OUePcdEqaI/W88vQE2GYj.DQQTk68DaWNky8ZnX6ArwOPTlVrHTR6', NULL, '2025-03-26 23:42:14', '2025-03-26 23:42:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emails`
--
ALTER TABLE `emails`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `emails_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `global_tags`
--
ALTER TABLE `global_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_about_page_contents`
--
ALTER TABLE `manage_about_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_career_page_contents`
--
ALTER TABLE `manage_career_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_contact_page_contents`
--
ALTER TABLE `manage_contact_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_home_page_contents`
--
ALTER TABLE `manage_home_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_percentage_units`
--
ALTER TABLE `manage_percentage_units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_seo_for_pages`
--
ALTER TABLE `manage_seo_for_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_service_page_contents`
--
ALTER TABLE `manage_service_page_contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `manage_service_page_contents_service_id_foreign` (`service_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `phones`
--
ALTER TABLE `phones`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_services`
--
ALTER TABLE `sub_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_services_service_id_foreign` (`service_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trusted_brands`
--
ALTER TABLE `trusted_brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `emails`
--
ALTER TABLE `emails`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `global_tags`
--
ALTER TABLE `global_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `manage_about_page_contents`
--
ALTER TABLE `manage_about_page_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `manage_career_page_contents`
--
ALTER TABLE `manage_career_page_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `manage_contact_page_contents`
--
ALTER TABLE `manage_contact_page_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `manage_home_page_contents`
--
ALTER TABLE `manage_home_page_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `manage_percentage_units`
--
ALTER TABLE `manage_percentage_units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `manage_seo_for_pages`
--
ALTER TABLE `manage_seo_for_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `manage_service_page_contents`
--
ALTER TABLE `manage_service_page_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phones`
--
ALTER TABLE `phones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sub_services`
--
ALTER TABLE `sub_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `trusted_brands`
--
ALTER TABLE `trusted_brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `manage_service_page_contents`
--
ALTER TABLE `manage_service_page_contents`
  ADD CONSTRAINT `manage_service_page_contents_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_services`
--
ALTER TABLE `sub_services`
  ADD CONSTRAINT `sub_services_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
