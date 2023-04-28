-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 01-Jan-2023 às 19:57
-- Versão do servidor: 5.7.33
-- versão do PHP: 8.1.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `neroquimicaerp`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `bank_account_transations`
--

CREATE TABLE `bank_account_transations` (
  `id_bank_account_transation` int(10) UNSIGNED NOT NULL,
  `bank_account_transation_type` int(11) NOT NULL,
  `bank_account_transation_description` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `bank_account_transation_value` double(26,6) NOT NULL,
  `bank_account_transation_date` datetime NOT NULL,
  `id_bank_account` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_cashbook_register` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `bank_account_transations`
--

INSERT INTO `bank_account_transations` (`id_bank_account_transation`, `bank_account_transation_type`, `bank_account_transation_description`, `bank_account_transation_value`, `bank_account_transation_date`, `id_bank_account`, `created_at`, `updated_at`, `deleted_at`, `id_cashbook_register`) VALUES
(1, 2, 'Transferencia entre contas', -200.000000, '2022-12-27 10:17:41', 1, '2022-12-27 13:17:41', '2022-12-27 13:17:41', NULL, NULL),
(2, 1, 'Transferencia entre contas', 200.000000, '2022-12-27 10:17:41', 1, '2022-12-27 13:17:41', '2022-12-27 13:17:41', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `mail_model_variables`
--

CREATE TABLE `mail_model_variables` (
  `id_mail_model_variables` int(10) UNSIGNED NOT NULL,
  `variable` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `table` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `column` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2022_03_10_014108_create_statuses_table', 2),
(3, '2022_03_10_014116_create_routes_table', 2),
(4, '2022_03_10_014126_create_mail_models_table', 2),
(5, '2022_03_10_014156_create_companies_table', 2),
(6, '2022_03_10_014218_create_bank_accounts_table', 2),
(7, '2022_03_10_019657_create_cost_centers_table', 2),
(8, '2022_03_10_020352_create_departments_table', 2),
(9, '2022_03_10_022349_create_user_table', 2),
(10, '2022_03_15_204521_create_logs_table', 2),
(11, '2022_03_15_210243_create_users_accesses_table', 2),
(12, '2022_03_15_210355_create_shippings_table', 2),
(13, '2022_03_15_210458_create_providers_table', 2),
(14, '2022_03_15_212240_create_clients_table', 2),
(15, '2022_03_15_214143_create_product_types_table', 2),
(16, '2022_03_15_215754_create_product_categorys_table', 2),
(17, '2022_03_15_220543_create_notification_types_users_table', 2),
(18, '2022_03_15_221402_create_stocks_table', 2),
(19, '2022_03_15_222132_create_products_table', 2),
(20, '2022_03_15_232939_create_shipping_rates_table', 2),
(21, '2022_03_15_233454_create_shipping_contacts_table', 2),
(22, '2022_03_15_234058_create_provider_contacts_table', 2),
(23, '2022_03_15_234415_create_client_contacts_table', 2),
(24, '2022_03_15_234642_create_stock_user_accesses_table', 2),
(25, '2022_03_15_235019_create_stock_requisitions_table', 2),
(26, '2022_03_15_235609_create_purchase_requests_table', 2),
(27, '2022_03_16_100003_create_product_stocks_table', 2),
(28, '2022_03_16_100440_create_product_batches_table', 2),
(29, '2022_03_16_101155_create_stock_requisition_products_table', 2),
(30, '2022_03_16_101741_create_purchase_request_products_table', 2),
(31, '2022_03_16_102319_create_purchase_budgets_table', 2),
(32, '2022_03_16_103326_create_product_patrimony_table', 2),
(33, '2022_03_16_104108_create_purchase_budget_products_table', 2),
(34, '2022_03_16_104616_create_purchase_orders_table', 2),
(35, '2022_03_18_154204_create_notifications_table', 2),
(36, '2022_04_08_151738_create_bank_account_transations_table', 2),
(37, '2022_05_12_181629_create_mail_model_variables', 2),
(38, '2022_05_12_222754_create_sys_providers_rate', 2),
(39, '2022_05_13_042721_create_notification_type', 2),
(40, '2022_05_24_230320_create_sys_purchase_reason', 2),
(41, '2022_05_30_190755_edit_table_sys_purchase_orders', 2),
(42, '2022_05_31_194222_create_purchase_order_payments', 2),
(43, '2022_06_13_163439_new_column_in_products', 2),
(44, '2022_06_14_191937_create_sys_product_composition', 2),
(45, '2022_06_14_212335_create_sys_production', 2),
(46, '2022_06_16_200419_create_sys_production_product_composition', 2),
(47, '2022_06_29_124413_create_sys_quotation', 2),
(48, '2022_06_29_124433_create_sys_sales', 2),
(49, '2022_07_01_16000_sys_cashbooks', 2),
(50, '2022_07_01_173006_create_sys_quotation_check', 2),
(51, '2022_07_07_004729_create_sys_sale_invoice', 2),
(52, '2022_07_08_185305_create_sys_sale_invoice_correction', 2),
(53, '2022_07_11_173353_create_product_taxes', 2),
(54, '2022_07_12_145643_create_contracts_table', 2),
(55, '2022_07_12_145859_create_services_table', 2),
(56, '2022_07_13_134354_create_contract_files_table', 2),
(57, '2022_07_13_180919_create_service_expenses_table', 2),
(58, '2022_07_19_164258_create_contract_expenses_table', 2),
(59, '2022_07_20_183327_create_sys_purchase_invoice', 2),
(60, '2022_07_21_192251_sys_tax_icms_state', 2),
(61, '2022_08_02_194908_create_sys_sped_table', 2),
(62, '2022_08_07_105038_sys_cashbook_registers', 2),
(63, '2022_08_08_095023_create_sub_routes_table', 2);

-- --------------------------------------------------------

--
-- Estrutura da tabela `notifications`
--

CREATE TABLE `notifications` (
  `id_notification` int(10) UNSIGNED NOT NULL,
  `id_user` int(10) UNSIGNED NOT NULL,
  `notification_title` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `notification_body` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `notification_url` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `notification_read` int(11) NOT NULL,
  `notification_type` int(11) NOT NULL,
  `notifications_icon` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `notification_types`
--

CREATE TABLE `notification_types` (
  `id_notification_type` int(10) UNSIGNED NOT NULL,
  `notification_type_name` varchar(600) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `notification_types`
--

INSERT INTO `notification_types` (`id_notification_type`, `notification_type_name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Cadastrar', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `provider_rates`
--

CREATE TABLE `provider_rates` (
  `id_provider_rate` int(10) UNSIGNED NOT NULL,
  `provider_rate_product` int(10) UNSIGNED NOT NULL,
  `provider_rate_delivery` int(10) UNSIGNED NOT NULL,
  `provider_rate_attendance` int(10) UNSIGNED NOT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `id_provider` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `provider_rates`
--

INSERT INTO `provider_rates` (`id_provider_rate`, `provider_rate_product`, `provider_rate_delivery`, `provider_rate_attendance`, `created_by`, `id_provider`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 4, 5, 1, 1, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `shipping_rates`
--

CREATE TABLE `shipping_rates` (
  `id_shipping_rate` int(10) UNSIGNED NOT NULL,
  `shipping_rate_time` int(11) NOT NULL,
  `shipping_rate_attendance` int(11) NOT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `id_shipping` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `shipping_rates`
--

INSERT INTO `shipping_rates` (`id_shipping_rate`, `shipping_rate_time`, `shipping_rate_attendance`, `created_by`, `id_shipping`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 5, 1, 1, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_bank_accounts`
--

CREATE TABLE `sys_bank_accounts` (
  `id_bank_account` int(10) UNSIGNED NOT NULL,
  `bank_account_number` int(11) NOT NULL,
  `bank_account_agency` int(11) NOT NULL,
  `bank_account_desc` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `bank_account_name` char(60) COLLATE utf8_unicode_ci NOT NULL,
  `bank_account_transfertax` double(5,2) NOT NULL,
  `bank_account_withdrawtax` double(5,2) NOT NULL,
  `bank_account_maintenance` double(5,2) NOT NULL,
  `bank_account_code` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `bank_account_wallet` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_bank_accounts`
--

INSERT INTO `sys_bank_accounts` (`id_bank_account`, `bank_account_number`, `bank_account_agency`, `bank_account_desc`, `bank_account_name`, `bank_account_transfertax`, `bank_account_withdrawtax`, `bank_account_maintenance`, `bank_account_code`, `bank_account_wallet`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 0, 0, 'Conta destinada ao dinheiro fisico', 'Dinheiro', 0.00, 0.00, 0.00, 'dinheiro', '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_billets`
--

CREATE TABLE `sys_billets` (
  `id_billet` int(10) UNSIGNED NOT NULL,
  `billet_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `billet_recipient` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `billet_payer` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `billet_number_barcode` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `billet_value` double(21,4) DEFAULT NULL,
  `billet_maxdate` datetime DEFAULT NULL,
  `billet_status` int(11) NOT NULL,
  `id_sale` int(10) UNSIGNED DEFAULT NULL,
  `id_purchase_order` int(10) UNSIGNED DEFAULT NULL,
  `id_cashbook` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_billets`
--

INSERT INTO `sys_billets` (`id_billet`, `billet_number`, `billet_recipient`, `billet_payer`, `billet_number_barcode`, `billet_value`, `billet_maxdate`, `billet_status`, `id_sale`, `id_purchase_order`, `id_cashbook`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '021', 'SEE ALL SOFTWARES', 'Nero Química Produtos e Serviços', '0', 41.6667, '2023-01-10 00:00:00', 0, NULL, 1, 1, '2022-12-30 11:21:04', '2022-12-30 11:21:04', NULL),
(2, '022', 'SEE ALL SOFTWARES', 'Nero Química Produtos e Serviços', '0', 41.6667, '2023-01-20 00:00:00', 0, NULL, 1, 2, '2022-12-30 11:21:04', '2022-12-30 11:21:04', NULL),
(3, '023', 'SEE ALL SOFTWARES', 'Nero Química Produtos e Serviços', '0', 41.6667, '2023-01-30 00:00:00', 0, NULL, 1, 3, '2022-12-30 11:21:04', '2022-12-30 11:21:04', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_cashbooks`
--

CREATE TABLE `sys_cashbooks` (
  `id_cashbook` int(10) UNSIGNED NOT NULL,
  `cashbook_title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `cashbook_description` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cashbook_type` int(11) NOT NULL,
  `cashbook_date` datetime NOT NULL,
  `cashbook_value` double(21,4) NOT NULL,
  `cashbook_recurrence` int(11) NOT NULL,
  `cashbook_recurrencetime` int(11) DEFAULT NULL,
  `cashbook_paymentinfo` int(11) NOT NULL,
  `cashbook_paymentinfotype` int(11) DEFAULT NULL,
  `cashbook_pixkey` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cashbook_pibank` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cashbook_piagency` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cashbook_piaccount` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_sale` int(10) UNSIGNED DEFAULT NULL,
  `id_purchase_order` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_cashbooks`
--

INSERT INTO `sys_cashbooks` (`id_cashbook`, `cashbook_title`, `cashbook_description`, `cashbook_type`, `cashbook_date`, `cashbook_value`, `cashbook_recurrence`, `cashbook_recurrencetime`, `cashbook_paymentinfo`, `cashbook_paymentinfotype`, `cashbook_pixkey`, `cashbook_pibank`, `cashbook_piagency`, `cashbook_piaccount`, `id_sale`, `id_purchase_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '-R$ 41,67 / OC:1', 'PAGAMENTO DA ORDEM DE COMPRA 1 DESTINADO AO FORNECEDOR SEE ALL SOFTWARES', 1, '2023-01-10 00:00:00', 41.6667, 0, NULL, 1, 2, NULL, NULL, NULL, NULL, NULL, 1, '2022-12-30 11:21:04', '2022-12-30 11:21:04', NULL),
(2, '-R$ 41,67 / OC:1', 'PAGAMENTO DA ORDEM DE COMPRA 1 DESTINADO AO FORNECEDOR SEE ALL SOFTWARES', 1, '2023-01-20 00:00:00', 41.6667, 0, NULL, 1, 2, NULL, NULL, NULL, NULL, NULL, 1, '2022-12-30 11:21:04', '2022-12-30 11:21:04', NULL),
(3, '-R$ 41,67 / OC:1', 'PAGAMENTO DA ORDEM DE COMPRA 1 DESTINADO AO FORNECEDOR SEE ALL SOFTWARES', 1, '2023-01-30 00:00:00', 41.6667, 0, NULL, 1, 2, NULL, NULL, NULL, NULL, NULL, 1, '2022-12-30 11:21:04', '2022-12-30 11:21:04', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_cashbook_registers`
--

CREATE TABLE `sys_cashbook_registers` (
  `id_cashbook_register` int(10) UNSIGNED NOT NULL,
  `cashbook_register_paymentday` datetime NOT NULL,
  `cashbook_register_value` double(21,4) NOT NULL,
  `id_cashbook` int(10) UNSIGNED NOT NULL,
  `id_bank_account` int(10) UNSIGNED NOT NULL,
  `id_billet` int(10) UNSIGNED DEFAULT NULL,
  `id_check` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_checks`
--

CREATE TABLE `sys_checks` (
  `id_check` int(10) UNSIGNED NOT NULL,
  `check_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `check_value` double(21,4) DEFAULT NULL,
  `check_crossed` int(11) DEFAULT NULL,
  `check_nominal` int(11) DEFAULT NULL,
  `check_person_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `check_maxdate` datetime DEFAULT NULL,
  `check_status` int(11) NOT NULL,
  `id_sale` int(10) UNSIGNED DEFAULT NULL,
  `id_purchase_order` int(10) UNSIGNED DEFAULT NULL,
  `id_cashbook` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_clients`
--

CREATE TABLE `sys_clients` (
  `id_client` int(10) UNSIGNED NOT NULL,
  `client_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_corporate_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_cnpj` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_ie` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_cep` int(11) NOT NULL,
  `client_address_street` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_address_number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_address_district` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_address_city` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_address_country` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `client_address_state` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `client_active` int(11) NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_clients`
--

INSERT INTO `sys_clients` (`id_client`, `client_name`, `client_corporate_name`, `client_cnpj`, `client_ie`, `client_cep`, `client_address_street`, `client_address_number`, `client_address_district`, `client_address_city`, `client_address_country`, `client_address_state`, `client_active`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'GMAR SOLUCOES AMBIENTAIS.', 'GMAR SOLUCOES AMBIENTAIS LTDA', '21.296.114/0001-09', '442285140111', 9371450, 'CAPITAO JOSE ANTONIO LAGAREIRO', '520', 'PARQUE SAO VICENTE', 'Mauá', 'Brasil', 'SP', 1, 1, '2022-12-27 11:21:03', '2022-12-27 11:21:03', NULL),
(2, 'SINDIMEI', 'SIND INTERMUN DAS IND MET MEC E DO MAT ELETR DE ITAUNA', '23.770.001/0001-10', 'ISENTO', 35680047, 'GODOFREDO GONCALVES', '316', 'CENTRO', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 11:22:58', '2022-12-27 11:22:58', NULL),
(3, 'DENSO SISTEMAS TERMICOS DO BRASIL LTDA.', 'DENSO SISTEMAS TERMICOS DO BRASIL LTDA.', '03.523.188/0001-40', '0670542560037', 32667465, 'Rodovia BR-381 Fernão Dias - do km 489,701 ao km 490,599 -', NULL, 'Santa Cruz', 'Betim', 'Brasil', 'MG', 1, 1, '2022-12-27 11:25:03', '2022-12-27 11:25:03', NULL),
(4, 'ADEEL ALIMENTOS S.A.', 'ADEEL ALIMENTOS S.A.', '09.296.491/0001-34', '0015661570031', 35660970, 'PADRE ZANOR', '2500', 'DIST.INDL.FERNANDO A.P.ALMEIDA', 'Pará de Minas', 'Brasil', 'MG', 1, 1, '2022-12-27 11:27:05', '2022-12-27 11:27:05', NULL),
(5, 'CRISTAULAT', 'CRISTAULAT INDUSTRIA E COMERCIO DE LATICINIOS LTDA', '30.019.349/0001-36', '0031578570018', 39707000, 'ROD MG 736', NULL, 'ZONA RURAL', 'São José do Jacuri', 'Brasil', 'MG', 1, 1, '2022-12-27 11:28:45', '2022-12-27 11:28:45', NULL),
(6, 'MINERACAO CAMARGOS JUNIOR', 'MTRANSMINAS MINERACAO LTDA', '21.488.333/0005-05', '3380144780395', 35537000, 'FAZENDA  MORRO DO FERRO', NULL, 'PASSA TEMPO', 'Passa Tempo', 'Brasil', 'MG', 1, 1, '2022-12-27 11:30:25', '2022-12-27 11:30:25', NULL),
(7, 'VIDRACARIA IRMAOS PAIVA LTDA', 'VIDRACARIA IRMAOS PAIVA LTDA', '22.753.966/0001-32', '0010783850018', 32113330, 'ONIX', '55', 'SAO JOAQUIM', 'Contagem', 'Brasil', 'MG', 1, 1, '2022-12-27 11:38:32', '2022-12-27 11:38:32', NULL),
(8, 'CURTIDORA ITAUNA - EIRELI', 'CURTIDORA ITAUNA - EIRELI', '21.253.596/0001-01', '3380594330064', 35681750, 'MG-050', NULL, 'DISTRITO INDUSTRIAL', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 11:39:39', '2022-12-27 11:39:39', NULL),
(9, 'PERIPAN INDUSTRIAL LTDA', 'PERIPAN INDUSTRIAL LTDA', '16.768.319/0001-00', '3383047440090', 35681779, 'DO HORTO', '940', 'DISTRITO INDUSTRIAL', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 11:41:53', '2022-12-27 11:41:53', NULL),
(10, 'FUNARBE', 'FUNDACAO ARTHUR BERNARDES', '20.320.503/0009-09', '7132989690475', 36570900, 'Avenida Peter Henry Rolfs s/n', NULL, 'Campus Universitário', 'Viçosa', 'Brasil', 'MG', 1, 1, '2022-12-27 11:43:05', '2022-12-27 11:43:05', NULL),
(11, 'DINAMICA TECIDOS LTDA', 'DINAMICA TECIDOS LTDA', '21.261.623/0001-98', '3380931680065', 35680108, 'MG-050', NULL, 'ELDORADO', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 11:45:12', '2022-12-27 11:45:12', NULL),
(12, 'PLENA ALIMENTOS S/A', 'PLENA ALIMENTOS S/A', '10.198.974/0006-90', '0016950800436', 35660385, 'MARTINHO CAMPOS', '21', 'SAO CRISTOVAO', 'Pará de Minas', 'Brasil', 'MG', 1, 1, '2022-12-27 11:47:25', '2022-12-27 11:47:25', NULL),
(13, 'VIASOLO ENGENHARIA AMBIENTAL S.A', 'VIASOLO ENGENHARIA AMBIENTAL S.A', '00.292.081/0008-17', 'ISENTO', 32671172, 'DA PRAIA', '100', 'RIACHO DAS AREIAS', 'Betim', 'BRASIL', 'MG', 1, 1, '2022-12-27 11:50:01', '2022-12-27 11:50:01', NULL),
(14, 'JOAGRO EMBALAGENS', 'JOAGRO IND E COM DE EMBALAGENS LTDA', '07.347.983/0001-86', '0010128920050', 35661612, 'SIDMAR ALMEIDA MENDONCA', '386', 'BELVEDERE', 'Pará de Minas', 'Brasil', 'MG', 1, 1, '2022-12-27 11:52:12', '2022-12-27 11:52:12', NULL),
(15, 'MINA CENTRAL', 'MINERACAO USIMINAS S.A.', '12.056.613/0004-72', '0016101770311', 35685000, 'SAMAMBAIA', NULL, 'ZONA RURAL', 'Itatiaiuçu', 'Brasil', 'MG', 1, 1, '2022-12-27 12:01:35', '2022-12-27 12:01:35', NULL),
(16, 'ENCORPAR', 'EMPRESA NACIONAL DE COMERCIO, REDITO E PARTICIPACOES S.A.-ENCORPAR', '01.971.614/0001-83', '0621410160016', 30140071, 'AIMORES', '981', 'FUNCIONARIOS', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 12:04:58', '2022-12-27 12:04:58', NULL),
(17, 'MODERNA I', 'MODERNA INDUSTRIA DE PLASTICOS E MOVEIS LTDA', '17.304.635/0004-28', '1860000110372', 32010040, 'EU MANOEL PEREIRA MENDES', '282', 'CINCO', 'Contagem', 'Brasil', 'MG', 1, 1, '2022-12-27 12:06:51', '2022-12-27 12:06:51', NULL),
(18, 'MODERNA II', 'MODERNA INDUSTRIA DE PLASTICOS E MOVEIS LTDA', '17.304.635/0009-32', '1860000110526', 32010030, 'AMERICO S PIACENZA', '1805', 'CINCO', 'Contagem', 'Brasil', 'MG', 1, 1, '2022-12-27 12:07:47', '2022-12-27 12:07:47', NULL),
(19, 'LACERDA FUNDIDOS', 'LACERDA INDUSTRIA E COMERCIO DE FUNDIDOS LTDA', '07.001.970/0001-50', '2233514710091', 35502289, 'YARA', '751', 'DISTRITO INDUSTRIAL CORONEL JOVELINO RAB', 'Divinópolis', 'Brasil', 'MG', 1, 1, '2022-12-27 12:10:04', '2022-12-27 12:10:04', NULL),
(20, 'PROMA BRASIL AUTOMOTIVA JUATUBA', 'PROMA BRASIL AUTOMOTIVA LTDA', '00.353.808/0002-33', '1869118030192', 35675000, 'BR 262 KM 373', NULL, 'DISTRITO INDUSTRIAL III', 'Juatuba', 'Brasil', 'MG', 1, 1, '2022-12-27 12:12:05', '2022-12-27 12:12:05', NULL),
(21, 'SEE ALL SOFTWARES', 'PEDRO HENRIQUE DE PAULA COSTA 14224717646', '34.515.554/0001-43', '0035160540016', 30280260, 'FELIPE CAMARAO', '281', 'ESPLANADA', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 12:15:04', '2022-12-27 12:15:04', NULL),
(22, 'INTERCAST S/A', 'INTERCAST S/A', '02.326.750/0001-83', '3387263650033', 35681750, 'MG-050', 'KM 92', 'DISTRITO INDUSTRIAL', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 12:18:45', '2022-12-27 12:18:45', NULL),
(23, 'K M CLEAN', 'K M CLEAN SERVICOS E COMERCIO LTDA', '05.274.350/0001-60', 'ISENTO', 32672235, 'COLETORA ARTUR TRINDADE', '919', 'SENHORA DE FATIMA', 'Betim', 'Brasik', 'MG', 1, 1, '2022-12-27 12:20:42', '2022-12-27 12:20:42', NULL),
(24, 'CEVA VETERINARIA', 'CEVA SAUDE ANIMAL LTDA.', '07.086.487/0001-16', '7400680320079', 35675000, 'MG 050 KM 18,5', '2001', 'DISTRITO INDUSTRIAL', 'Juatuba', 'Brasil', 'MG', 1, 1, '2022-12-27 12:22:12', '2022-12-27 12:22:12', NULL),
(25, 'COOPERCARNE', 'COOPERCARNE-COOPERATIVA REGIONAL DE CARNES E DERIVADOS LTDA', '64.310.634/0001-23', '3388168120058', 35680070, 'JACINTO FERREIRA', 'SN', 'ANTUNES', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 12:23:51', '2022-12-27 12:23:51', NULL),
(26, 'NOVO NORDISK PRODUCAO FARMACEUTICA DO BRASIL LTDA.', 'NOVO NORDISK PRODUCAO FARMACEUTICA DO BRASIL LTDA.', '16.921.603/0001-66', '0100656000186', 39404004, 'C', '1413', 'DISTRITO INDUSTRIAL', 'Montes Claros', 'Brasil', 'MG', 1, 1, '2022-12-27 12:24:44', '2022-12-27 12:24:44', NULL),
(27, 'SRK-HDB', 'S RIKO AUTOMOTIVE HOSE DO BRASIL LTDA', '02.236.908/0001-24', '7407225480000', 35675000, 'MG 050 KM 18,5 LOTE 13', 'S/N', 'D. I. RENATO AZEREDO', 'Juatuba', 'Brasil', 'MG', 1, 1, '2022-12-27 12:27:03', '2022-12-27 12:27:03', NULL),
(28, 'TERRA CONSULTORIA', 'TERRA CONSULTORIA E ANALISES AMBIENTAIS LTDA', '09.115.746/0001-15', '0015646970008', 35681156, 'IDALINA DORNAS', '80', 'UNIVERSITARIO', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 12:29:31', '2022-12-27 12:29:31', NULL),
(29, 'CONSTRUTORA ALICERCE', 'TINTURARIA E ESTAMPARIA JURUAIA LTDA', '28.482.343/0001-59', '0030291010008', 37805000, 'SEBASTIAO SENEDESE', '145', 'SANTO ANTONIO III', 'Juruaia', 'Brasil', 'MG', 1, 1, '2022-12-27 12:30:43', '2022-12-27 12:30:43', NULL),
(30, 'IBF INDUSTRIA', 'IBF INDUSTRIA BRASILEIRA DE FILMES S/A.', '33.255.787/0001-91', '0774828500175', 25250613, 'DOUTOR SABINO ARIAS', '187', 'MANTIQUIRA', 'Duque de Caxias', 'Brasil', 'RJ', 1, 1, '2022-12-27 12:31:05', '2022-12-27 12:31:05', NULL),
(31, 'AUTOMETAL', 'AUTOMETAL MINAS CROMACAO, PINTURA E INJECAO DE PLASTICOS LTDA', '02.232.278/0001-10', '4077256860098', 35670000, 'MOACIR JARDIM', '355', 'N.S.DO ROSARIO', 'Mateus Leme', 'Brasil', 'MG', 1, 1, '2022-12-27 12:31:30', '2022-12-27 12:31:30', NULL),
(32, 'ADILSON PISCINAS', 'ADILSON PISCINAS LTDA', '10.518.519/0001-10', '0011025640012', 35680346, 'JOVE SOARES', '1461', 'GRACAS', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 12:32:17', '2022-12-27 12:32:17', NULL),
(33, 'USINOVA', 'USINOVA COMERCIAL LTDA.', '08.716.024/0001-53', '0010346000068', 35524124, 'AGENOR OLIMPIO DE CARVALHO', '80', 'PARK DONA GUMERCINDA MARTINS', 'Nova Serrana', 'Brasil', 'MG', 1, 1, '2022-12-27 12:54:42', '2022-12-27 12:54:42', NULL),
(34, 'CONDOMINIO LAGO DO SOL', 'CONDOMINIO LAGO DO SOL', '64.487.556/0001-37', 'ISENTO', 35681510, 'MG 431', 'KM 55,', 'ZONA RURAL', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 12:55:13', '2022-12-27 12:55:13', NULL),
(35, 'ROCA SANITARIOS', 'ROCA SANITARIOS BRASIL LTDA', '75.801.902/0025-01', '0103715100123', 33040230, 'JOSE CALIXTO', '410', 'VILA OLGA', 'Santa Luzia', 'Brasil', 'MG', 1, 1, '2022-12-27 12:55:47', '2022-12-27 12:55:47', NULL),
(36, 'TUCA FRANGOS', 'TUCA FRANGOS LTDA', '10.307.485/0001-14', '0010878490051', 35774000, 'PONTE DO CEDRO', 'S/N', 'ZONA RURAL', 'Paraopeba', 'Brasil', 'MG', 1, 1, '2022-12-27 12:56:02', '2022-12-27 12:56:02', NULL),
(37, 'WTR ENGENHARIA', 'WTR ENGENHARIA DE TRATAMENTO DE AGUA LTDA', '23.146.864/0001-11', '0026165250009', 30150334, 'MARANHAO', '493', 'SANTA EFIGENIA', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 12:56:51', '2022-12-27 12:56:51', NULL),
(38, 'MAGIPLAS INDUSTRIA', 'MAGIPLAS INDUSTRIA E COMERCIO DE PRODUTOS PLASTICOS EIRELI', '10.186.957/0001-28', '0010797960082', 35670000, 'OITO', '401', 'PLANALTO', 'Mateus Leme', 'Brasil', 'MG', 1, 1, '2022-12-27 12:57:09', '2022-12-27 12:57:09', NULL),
(39, 'LEV TERMOPLASTICOS', 'LEV TERMOPLASTICOS LTDA', '05.936.089/0001-16', '4712588450071', 35661390, 'BR-262', '18.700', 'PATAFUFO', 'Pará de Minas', 'Brasil', 'MG', 1, 1, '2022-12-27 12:57:32', '2022-12-27 12:57:32', NULL),
(40, 'RÔMULO AGUIAR SANTANA', 'RÔMULO AGUIAR SANTANA', '08.988.562/0001-05', 'isento', 33236150, 'Rua Vereador João José da Silva', 'S/N', 'Recanto da Lagoa', 'Lagoa Santa', 'Brasil', 'MG', 1, 1, '2022-12-27 13:01:37', '2022-12-27 13:01:37', NULL),
(41, 'LATICINIO VITORIA', 'INDUSTRIA E COMERCIO DE LATICINIO VITORIA LTDA', '07.492.402/0001-08', '076727870', 45780000, 'POTIRAGUA', '156', 'PRSIDENTE MEDICI', 'Itarantim', 'Brasil', 'BA', 1, 1, '2022-12-27 13:02:00', '2022-12-27 13:02:00', NULL),
(42, 'TECELAGEM', 'TECELAGEM SILVA ROCHA LTDA', '00.859.098/0001-37', '3389473860028', 35681100, 'JOAO MOREIRA CARVALHO', '1048', 'PQ JD SANTANENSE', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 13:02:26', '2022-12-27 13:02:26', NULL),
(43, 'NERO QUIMICA', 'NERO QUIMICA PRODUTOS E SERVICOS LTDA', '21.959.857/0001-03', '0025170550081', 35670000, '8 (OITO)', '197', 'PLANALTO', 'Mateus Leme', 'Brasil', 'MG', 1, 1, '2022-12-27 13:03:18', '2022-12-27 13:03:18', NULL),
(44, 'MINA OESTE', 'MINERACAO USIMINAS S.A.', '12.056.613/0005-53', '0016101770494', 35685000, 'POVOADO DE SAMAMBAIA', 'S/N', 'ZONA RURAL', 'Itatiaiuçu', 'Brasil', 'MG', 1, 1, '2022-12-27 13:03:34', '2022-12-27 13:03:34', NULL),
(45, 'PROMA BRASIL', 'PROMA BRASIL AUTOMOTIVA LTDA', '00.353.808/0001-52', '1869118030010', 32010120, 'HAECKEL BEN HUR SALVADOR', '101', 'CINCO', 'Contagem', 'Brasil', 'MG', 1, 1, '2022-12-27 13:03:53', '2022-12-27 13:03:53', NULL),
(46, 'OURO PRETO', 'OURO PRETO MINERAIS LTDA', '23.558.294/0001-77', 'ISENTO', 35411000, 'B', '16', 'ANTONIO PEREIRA', 'Ouro Preto', 'Brasil', 'MG', 1, 1, '2022-12-27 13:24:34', '2022-12-27 13:24:34', NULL),
(47, 'QUEIJOS ORIENTE', 'INDUSTRIA E COMERCIO DE QUEIJOS ORIENTE LTDA', '14.493.886/0001-67', '020163224', 45780000, 'DA AREIA', '63', 'VILA RIBEIRAO DO SALTO', 'Itarantim', 'Brasil', 'BA', 1, 1, '2022-12-27 13:25:04', '2022-12-27 13:25:04', NULL),
(48, 'QUEIJOS ORIENTE', 'INDUSTRIA E COMERCIO DE QUEIJOS ORIENTE LTDA', '14.493.886/0001-67', '020163224', 45780000, 'DA AREIA', '63', 'VILA RIBEIRAO DO SALTO', 'Itarantim', 'Brasil', 'BA', 1, 1, '2022-12-27 13:25:04', '2022-12-27 13:25:27', '2022-12-27 13:25:27'),
(49, 'QUEIJOS ORIENTE', 'INDUSTRIA E COMERCIO DE QUEIJOS ORIENTE LTDA', '14.493.886/0001-67', '020163224', 45780000, 'DA AREIA', '63', 'VILA RIBEIRAO DO SALTO', 'Itarantim', 'Brasil', 'BA', 1, 1, '2022-12-27 13:25:04', '2022-12-27 13:25:32', '2022-12-27 13:25:32'),
(50, 'CONDOMINIO PATIO SAVASSI', 'CONDOMINIO PATIO SAVASSI', '05.520.209/0001-08', 'ISENTO', 30110035, 'DO CONTORNO', '6061', 'FUNCIONARIOS', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 13:26:22', '2022-12-27 13:26:22', NULL),
(51, 'HANNA INSTRUMENTS', 'HANNA INSTRUMENTS BRASIL IMPORTACAO E EXPORTACAO LTDA.', '07.175.849/0001-45', '206323912114', 6460110, 'CAIAPOS', '596', 'TAMBORE', 'Barueri', 'Brasil', 'SP', 1, 1, '2022-12-27 13:26:45', '2022-12-27 13:26:45', NULL),
(52, 'VITTA QUIMICA', 'VITTA QUIMICA INDUSTRIA E COMERCIO LTDA', '10.745.687/0001-48', '528152556114', 12412805, 'DOM JOAO VI', '600', 'SOCORRO', 'Pindamonhangaba', 'Brasil', 'SP', 1, 1, '2022-12-27 13:27:39', '2022-12-27 13:27:39', NULL),
(53, 'EXATTA PRECISAO EM DOSAGEM', 'EXATTA BOMBAS LTDA', '05.319.720/0001-38', '254470645', 88133516, 'ROMALINO JOAO DA ROSA', '111', 'JARDIM ELDORADO', 'Palhoça', 'Brasil', 'SC', 1, 1, '2022-12-27 13:28:05', '2022-12-27 13:28:05', NULL),
(54, 'AKSO PRODUTOS', 'AKSO PRODUTOS ELETRONICOS LTDA', '05.545.381/0001-08', '0015844740009', 93032200, 'Rua Emilio h. Dexheimer', '357', 'Jardim America', 'São Leopoldo', 'Brasil', 'RS', 1, 1, '2022-12-27 13:28:45', '2022-12-27 13:28:45', NULL),
(55, 'NEXA RECURSOS', 'NEXA RECURSOS MINERAIS S.A.', '42.416.651/0010-06', '3672198830605', 38780000, 'LMG 706', 'S/N', 'ZONA RURAL', 'Vazante', 'Brasil', 'MG', 1, 1, '2022-12-27 13:29:04', '2022-12-27 13:29:04', NULL),
(56, 'SRK-HTB', 'S RIKO AUTOMOTIVE HOSE TECALON BRASIL S.A.', '60.689.346/0001-70', '0010237600013', 35675000, 'JUQUITA FIRMINO', '80', 'DISTRITO RENATO AZEREDO', 'Juatuba', 'Brasil', 'MG', 1, 1, '2022-12-27 13:29:42', '2022-12-27 13:29:42', NULL),
(57, 'TAMBASA ATACADISTAS', 'TECIDOS E ARMARINHOS MIGUEL BARTOLOMEU S/A', '17.359.233/0001-88', '0103471800164', 32060514, 'MUNICIPAL MANOEL JACINTO COELHO JR', 'S/N', 'TAPERA', 'Contagem', 'Brasil', 'MG', 1, 1, '2022-12-27 13:30:40', '2022-12-27 13:30:40', NULL),
(58, 'TELSAN ENGENHARIA E SERVICOS', 'TELSAN ENGENHARIA E SERVICOS LTDA', '00.740.230/0001-97', '0623491600072', 30110017, 'DO CONTORNO', '3513', 'SANTA EFIGENIA', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 13:31:54', '2022-12-27 13:31:54', NULL),
(59, 'SAFM MINERACAO LTDA', 'SAFM MINERACAO LTDA', '09.325.670/0002-33', '0010851250025', 35458000, 'RETIRO NOVO', 'S/N', 'ZONA RURAL', 'Itabirito', 'Brasil', 'MG', 1, 1, '2022-12-27 13:32:09', '2022-12-27 13:32:09', NULL),
(60, 'PROMINENT BRASIL LTDA', 'PROMINENT BRASIL LTDA', '38.875.381/0001-25', '00134200152', 9672070, 'Rua Alfredo Dumont Villares', '115', 'Taboao', 'São Bernardo do Campo', 'Brasil', 'SP', 1, 1, '2022-12-27 13:32:58', '2022-12-27 13:32:58', NULL),
(61, 'JMN MINERACAO S.A.', 'JMN MINERACAO S.A.', '08.579.947/0002-91', '0010670170119', 35494000, 'DO PASTO DO CAPAO FUNDO', 'S/N', 'ZONA RURAL', 'Desterro de Entre Rios', 'Brasil', 'MG', 1, 1, '2022-12-27 13:33:15', '2022-12-27 13:33:15', NULL),
(62, 'MINAS POCOS', 'MINAS POCOS LTDA', '13.184.380/0001-03', '0017265080041', 36406259, 'GERALDO PLAZA', '1120', 'PAULO VI', 'Conselheiro Lafaiete', 'Brasil', 'MG', 1, 1, '2022-12-27 13:33:57', '2022-12-27 13:33:57', NULL),
(63, 'ANGLOGOLD ASHANTI CORREGO DO SITIO MINERACAO S.A.', 'ANGLOGOLD ASHANTI CORREGO DO SITIO MINERACAO S.A.', '18.565.382/0008-32', '5724029100442', 34505320, 'MINA DO LAMEGO', 'S/N', 'LAMEGO', 'Sabará', 'Brasil', 'MG', 1, 1, '2022-12-27 13:34:12', '2022-12-27 13:34:12', NULL),
(64, 'KAPOTO INDUSTRIA', 'KAPOTO INDUSTRIA E COMERCIO LTDA', '06.138.148/0001-73', '3382772110024', 35681000, 'ALBINO SANTOS', '1860', 'GARCIAS', 'Itaúna', 'Brasil', 'MG', 1, 1, '2022-12-27 13:37:18', '2022-12-27 13:37:18', NULL),
(65, 'LIFE SANEAMENTO LTDA', 'LIFE SANEAMENTO LTDA.', '29.172.777/0001-15', '0030870710044', 30350150, 'ANTONIO DIAS', '144', 'SANTO ANTONIO', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 13:38:14', '2022-12-27 13:38:14', NULL),
(66, 'ARPEMEBAQUIBOV', 'ASSOC.RECREATIVA COMUNITARIA PRO MELHOR.B.Q.BOA VISTA', '00.641.681/0001-77', 'ISENTO', 35675000, 'HUM', '268', 'QUINTAS DA BOA VISTA', 'Juatuba', 'Brasil', 'MG', 1, 1, '2022-12-27 13:39:15', '2022-12-27 13:39:15', NULL),
(67, 'AQUA CLORO', 'INTER VERITAS COMERCIALIZACAO DE PRODUTOS DIVERSOS EIRELI', '23.122.757/0003-15', '0621428780113', 30850000, 'IVAI', '440', 'DOM BOSCO', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 13:39:29', '2022-12-27 13:39:29', NULL),
(68, 'QUICEBRAS', 'QUIMICA CENTRAL DO BRASIL LTDA', '05.272.759/0001-47', '283237554', 79108550, 'PRINCIPAL 01', '1246', 'NUCLEO INDUSTRIAL', 'Campo Grande', 'Brasil', 'MS', 1, 1, '2022-12-27 13:40:10', '2022-12-27 13:40:10', NULL),
(69, 'INOXCOLOR ACOS INOXIDAVEIS', 'INOXCOLOR ACOS INOXIDAVEIS COLORIDOS LTDA', '02.724.305/0001-71', '4079302700037', 35670000, 'SANTOS DUMONT', '1186', 'VILA SUZANA', 'Mateus Leme', 'Brasil', 'MG', 1, 1, '2022-12-27 13:40:33', '2022-12-27 13:40:33', NULL),
(70, 'FERRO + MINERACAO S.A.', 'FERRO + MINERACAO S.A.', '21.256.870/0002-87', '0010033550042', 35414000, 'DO PIRES', 'SN', 'MIGUEL BURNIER', 'Ouro Preto', 'Brasil', 'MG', 1, 1, '2022-12-27 13:42:21', '2022-12-27 13:42:21', NULL),
(71, 'SPAL INDUSTRIA', 'SPAL INDUSTRIA BRASILEIRA DE BEBIDAS S/A', '61.186.888/0093-01', '2611951302854', 35450000, 'BR 040', 'KM 572', 'DISTRITO INDUSTRIAL', 'Itabirito', 'Brasil', 'MG', 1, 1, '2022-12-27 13:43:02', '2022-12-27 13:43:02', NULL),
(72, 'SPAL INDUSTRIA', 'SPAL INDUSTRIA BRASILEIRA DE BEBIDAS S/A', '61.186.888/0093-01', '2611951302854', 35450000, 'BR 040', 'KM 572', 'DISTRITO INDUSTRIAL', 'Itabirito', 'Brasil', 'MG', 1, 1, '2022-12-27 13:43:02', '2022-12-27 13:43:02', NULL),
(73, 'LENARGE', 'LENARGE TRANSPORTES E SERVICOS LTDA', '02.870.124/0001-53', '5679953340051', 34730010, 'BR-381', '25', 'VILA AMELIA MOREIRA', 'Sabará', 'Brasil', 'MG', 1, 1, '2022-12-27 13:43:13', '2022-12-27 13:43:13', NULL),
(74, 'ESPECIAL QUIMICA', 'ESPECIAL QUIMICA SERVICOS COMERCIO IMPORTACAO E EXPORTACAO LTDA', '08.552.251/0001-90', '414006472113', 12760000, 'FIORI BIONDI', 'S/N', 'PINHEIROS', 'Lavrinhas', 'Brasil', 'SP', 1, 1, '2022-12-27 13:43:29', '2022-12-27 13:43:29', NULL),
(75, 'SANLOG', 'SANLOG SANEAMENTO E ENERGIA LTDA.', '33.704.144/0001-88', '0034519860016', 30140090, 'GONCALVES DIAS', '229', 'FUNCIONARIOS', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 13:45:06', '2022-12-27 13:45:06', NULL),
(76, 'ENCORPAR EMPREENDIMENTOS IMOBILIARIOS', 'ENCORPAR EMPREENDIMENTOS IMOBILIARIOS LTDA', '17.721.008/0001-40', 'ISENTO', 30140071, 'DOS AIMORES', '981', 'FUNCIONARIOS', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 13:45:15', '2022-12-27 13:45:15', NULL),
(77, 'LAMIPLAST', 'LAMIPLAST - INDUSTRIA E COMERCIO DE EMBALAGENS PLASTICAS LTDA', '06.117.796/0002-24', '0622776480155', 32470000, 'IZALTINO GERALDO DAMASCENO', '42', 'BELA VISTA', 'Mário Campos', 'Brasil', 'MG', 1, 1, '2022-12-27 13:45:23', '2022-12-27 13:45:23', NULL),
(78, 'COMISA', 'MINERACAO COMISA LTDA', '03.405.415/0001-33', '0903214470063', 35460000, 'FERNAO DIAS  BR 381 KM 464', 'S/N', 'ZONA RURAL', 'Brumadinho', 'Brasil', 'MG', 1, 1, '2022-12-27 13:45:41', '2022-12-27 13:45:41', NULL),
(79, 'LH SOLUCOES', 'LUIS HENRIQUE MOURA DA CRUZ 07042985621', '44.857.562/0001-21', 'ISENTO', 35670000, 'CRISTOVAO AMANCIO', '11', 'ARACAS', 'Mateus Leme', 'Brasil', 'MG', 1, 1, '2022-12-27 13:45:52', '2022-12-27 13:45:52', NULL),
(80, 'JALICE COMERCIO', 'JALICE COMERCIO E INDUSTRIA DE METAIS LTDA', '17.666.389/0001-01', '2233998890069', 35501201, 'CORONEL BRAGANCA', '2199', 'CATALAO', 'Divinópolis', 'Brasil', 'MG', 1, 1, '2022-12-27 13:46:05', '2022-12-27 13:46:05', NULL),
(81, 'MINAS LAMINACAO', 'MINAS LAMINACAO BENEFICIAMENTO E COMERCIO DE VIDROS S.A', '21.333.973/0001-12', '0024587940038', 32183080, 'SINDICALISTA LUCIO GUTERRES', '140', 'CHACARAS COTIA', 'Contagem', 'Brasil', 'MG', 1, 1, '2022-12-27 13:46:21', '2022-12-27 13:46:21', NULL),
(82, 'MINERACAO MORRO', 'MINERACAO MORRO DO IPE S.A.', '22.902.554/0001-17', '0027807550031', 35460000, 'FERNAO DIAS BR - 381 (PARTE)', 'S/N', 'ZONA RURAL', 'Brumadinho', 'Brasil', 'MG', 1, 1, '2022-12-27 13:46:38', '2022-12-27 13:46:38', NULL),
(83, 'ZONA DA MATA MINERACAO', 'ZONA DA MATA MINERACAO S.A.', '28.234.395/0002-97', '0031148960198', 36580000, 'JOSELI SILVA RESENDE', '5', 'CENTRO', 'Teixeiras', 'Brasil', 'MG', 1, 1, '2022-12-27 13:46:55', '2022-12-27 13:46:55', NULL),
(84, 'M TEMPER', 'M TEMPER VIDROS LTDA', '16.653.053/0001-41', '0027644480056', 32655036, 'OMAR CAMPOS GUIMARAES', '87', 'PETROPOLIS', 'Betim', 'Brasil', 'MG', 1, 1, '2022-12-27 13:47:04', '2022-12-27 13:47:04', NULL),
(85, 'ALDAIR LIMA', 'ALDAIR LIMA 03138861644', '45.000.568/0001-40', '0025170550081', 35670000, 'CINCO', '139', 'NOSSA SENHORA DE FATIMA', 'Mateus Leme', 'Brasil', 'MG', 1, 1, '2022-12-27 13:47:21', '2022-12-27 13:47:21', NULL),
(86, 'FERLIG FERRO', 'FERLIG FERRO LIGA LTDA - EM RECUPERACAO JUDICIAL', '22.482.228/0001-06', '4775365510093', 35537000, 'MG 270', 'S/N', 'RECREIO', 'Passa Tempo', 'Brasil', 'MG', 1, 1, '2022-12-27 13:47:43', '2022-12-27 13:47:43', NULL),
(87, 'GREEN METALS', 'GREEN METALS SOLUCOES AMBIENTAIS LTDA', '16.382.339/0004-82', '0023395890287', 35473000, 'FAZENDA SAO LUCAS', 'S/N', 'DE PINTOS', 'Belo Vale', 'Brasil', 'MG', 1, 1, '2022-12-27 13:47:54', '2022-12-27 13:47:54', NULL),
(88, 'SRK-BI', 'SUMIRIKO DO BRASIL INDUSTRIA DE BORRACHAS LTDA', '00.322.648/0001-84', '4079103000027', 35670000, 'PREFEITO JOSE SURDO', '1239', 'ESTANCIA CHAMPAGNAT', 'Mateus Leme', 'Brasil', 'MG', 1, 1, '2022-12-27 13:48:23', '2022-12-27 13:48:23', NULL),
(89, 'HOSPITAL MATER DEI', 'HOSPITAL MATER DEI S.A.', '16.676.520/0005-82', 'ISENTO', 30110064, 'DO CONTORNO', '9090', 'BARRO PRETO', 'Belo Horizonte', 'Brasil', 'MG', 1, 1, '2022-12-27 13:48:34', '2022-12-27 13:48:34', NULL),
(90, 'CROMOFLECH', 'CROMOFLECH - USINAGEM INDUSTRIAL LTDA', '21.787.924/0001-50', '0622629680060', 32689372, 'GRACYRA RESSE DE GOUVEIA', '1990', 'DISTRITO INDUSTRIAL JARDIM PIEMONT NORTE', 'Betim', 'Brasil', 'MG', 1, 1, '2022-12-27 13:48:45', '2022-12-27 13:48:45', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_client_contacts`
--

CREATE TABLE `sys_client_contacts` (
  `id_client_contact` int(10) UNSIGNED NOT NULL,
  `client_contact_name` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `client_contact_email` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `client_contact_phone` varchar(16) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_contact_main` int(11) NOT NULL,
  `client_contact_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `id_client` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_client_contacts`
--

INSERT INTO `sys_client_contacts` (`id_client_contact`, `client_contact_name`, `client_contact_email`, `client_contact_phone`, `client_contact_main`, `client_contact_description`, `created_by`, `id_client`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Erivelton Santos', 'erivelton.santos@sidmei.com.br', '(37) 32424-337_', 1, 'Comprador', 1, 2, '2022-12-27 11:24:12', '2022-12-27 11:24:12', NULL),
(2, 'Geraldo Oliveira', 'geraldo.oliveira@denso_ts.it', '(31) 35277-854_', 1, 'Comprador', 1, 3, '2022-12-27 11:26:09', '2022-12-27 11:26:09', NULL),
(3, 'Geraldo Oliveira', 'geraldo.oliveira@denso_ts.it', '(31) 35277-854_', 1, 'Comprador', 1, 3, '2022-12-27 11:26:09', '2022-12-27 11:26:18', '2022-12-27 11:26:18'),
(4, 'Felipe', 'felipe@adeelalimentos.com.br', '(37) 32373-110_', 1, 'Comprador', 1, 4, '2022-12-27 11:27:55', '2022-12-27 11:27:55', NULL),
(5, 'Grasiane', 'cristaulat@yahoo.com.br', '(31) 36532-554_', 1, 'Comprador', 1, 5, '2022-12-27 11:29:33', '2022-12-27 11:29:33', NULL),
(6, 'Euler', 'compras@camargosjunior.com', '(37) 32411-636_', 1, 'Comprador', 1, 6, '2022-12-27 11:37:30', '2022-12-27 11:37:30', NULL),
(7, 'João', 'vidropaivajg@icloud.com', '(31) 99995-4035', 1, 'Comprador', 1, 7, '2022-12-27 11:39:18', '2022-12-27 11:39:18', NULL),
(8, 'Jacir', 'compras@cil.com.br', '(37) 32491-900_', 1, 'Comprador', 1, 8, '2022-12-27 11:41:28', '2022-12-27 11:41:28', NULL),
(9, 'Silma', 'compras@peripan.com.br', '(37) 32494-200_', 1, 'Comprador', 1, 9, '2022-12-27 11:42:37', '2022-12-27 11:42:37', NULL),
(10, 'Geraldo', 'compraslat@furnabe.org.br', '(31) 38995-454_', 1, 'Comprador', 1, 10, '2022-12-27 11:43:49', '2022-12-27 11:43:49', NULL),
(11, 'José', 'joelmaarujo@dinamicatecidos.com.br', '(37) 91710-100_', 1, 'Comprador', 1, 11, '2022-12-27 11:46:04', '2022-12-27 11:46:04', NULL),
(12, 'Marcio', 'marcio.campos@plenaalimentos.com.br', '(31) 35193-400_', 1, 'Comprador', 1, 12, '2022-12-27 11:48:58', '2022-12-27 11:48:58', NULL),
(13, 'Camila', 'cfsilva@viasolo.com.br', '(31) 35119-009_', 1, 'Compradora', 1, 13, '2022-12-27 11:50:49', '2022-12-27 11:50:49', NULL),
(14, 'Rafael', 'producao@joagro.com.br', '(37) 99130-0344', 1, 'Comprador', 1, 14, '2022-12-27 11:53:03', '2022-12-27 11:53:03', NULL),
(15, 'Marcone', 'marcone.coelho@usiminas.com', '(31) 97120-5795', 1, 'Gestor do contrato', 1, 15, '2022-12-27 12:04:13', '2022-12-27 12:04:13', NULL),
(16, 'Marta', 'marta.mendonca@coteminas.com.br', '(31) 99441-1954', 1, 'Gestora do contrato', 1, 16, '2022-12-27 12:05:53', '2022-12-27 12:05:53', NULL),
(17, 'Rosana', 'rosana@moderna.ind.br', '(31) 32718-530_', 1, 'Compradora', 1, 18, '2022-12-27 12:09:28', '2022-12-27 12:09:28', NULL),
(18, 'Gleisson', 'kellen@lacerdafundidos.com.br', '(37) 99987-4032', 1, 'Supervisor de manutenção', 1, 19, '2022-12-27 12:11:41', '2022-12-27 12:11:41', NULL),
(19, 'Weiner', 'weiner.ramos@promagroup.com.br', '(31) 99585-0559', 1, 'Líder de produção', 1, 20, '2022-12-27 12:14:31', '2022-12-27 12:14:31', NULL),
(20, 'Pedro Henrique de Paula Costa', 'pedro.costa@sasoftwares.dev.br', '(31) 97177-8131', 1, 'Sócio', 1, 21, '2022-12-27 12:15:53', '2022-12-27 12:15:53', NULL),
(21, 'Fábio', 'nfe@intercast.com.br', '(37) 32497-090_', 1, 'Comprador', 1, 22, '2022-12-27 12:19:40', '2022-12-27 12:19:40', NULL),
(22, 'Adolfo', 'adolfo@kmclean.com.br', '(31) 99197-3682', 1, 'Comprador', 1, 23, '2022-12-27 12:21:34', '2022-12-27 12:21:34', NULL),
(23, 'Wesley', 'wesley.souza@ceva.com.br', '(31) 99173-9932', 1, 'Analista de utilidades', 1, 24, '2022-12-27 12:23:02', '2022-12-27 12:23:02', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_company`
--

CREATE TABLE `sys_company` (
  `id_company` int(10) UNSIGNED NOT NULL,
  `company_name` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `company_phone` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_smtp_port` int(11) NOT NULL,
  `company_smtp_host` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `company_email` varchar(180) COLLATE utf8_unicode_ci NOT NULL,
  `company_email_password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_cnpj` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_ie` int(11) NOT NULL,
  `company_service_charge` int(11) NOT NULL,
  `company_pis` int(11) NOT NULL,
  `company_cofins` int(11) NOT NULL,
  `company_irpj` int(11) NOT NULL,
  `company_csll` int(11) NOT NULL,
  `company_cep` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_street` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `company_city` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_number` int(11) NOT NULL,
  `company_district` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_state` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `company_country` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_company`
--

INSERT INTO `sys_company` (`id_company`, `company_name`, `company_phone`, `company_address`, `company_smtp_port`, `company_smtp_host`, `company_email`, `company_email_password`, `company_cnpj`, `company_ie`, `company_service_charge`, `company_pis`, `company_cofins`, `company_irpj`, `company_csll`, `company_cep`, `company_street`, `company_city`, `company_number`, `company_district`, `company_state`, `company_country`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Nero Química Produtos e Serviços', '3135351880', 'R. Oito, 197 - Londrina, Mateus Leme - MG, 35670-000', 587, 'smtp.gmail.com', 'suporte.gv@funorte.edu.br', 'glpi@123', '21.959.857/0001-03', 1, 1, 1, 1, 1, 1, '35670-000', 'R. Oito', 'Mateus Leme', 197, 'Londrina', 'MG', 'Brasil', '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_contracts`
--

CREATE TABLE `sys_contracts` (
  `id_contract` int(10) UNSIGNED NOT NULL,
  `contract_expiration` datetime NOT NULL,
  `contract_expiration_day` int(11) NOT NULL,
  `value_month_contract` double(8,2) DEFAULT NULL,
  `id_status` int(11) NOT NULL,
  `id_client` int(10) UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_contract_expense`
--

CREATE TABLE `sys_contract_expense` (
  `id_contract_expense` int(10) UNSIGNED NOT NULL,
  `name_expense_service` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `value_expense` int(11) NOT NULL,
  `date_expense` datetime DEFAULT NULL,
  `batch_expense` int(11) DEFAULT NULL,
  `contract_expense_order` int(11) DEFAULT NULL,
  `id_contract` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_contract_files`
--

CREATE TABLE `sys_contract_files` (
  `id_contract_file` int(10) UNSIGNED NOT NULL,
  `contract_file` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `id_contract` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_cost_center`
--

CREATE TABLE `sys_cost_center` (
  `id_cost_center` int(10) UNSIGNED NOT NULL,
  `cost_center_name` char(255) COLLATE utf8_unicode_ci NOT NULL,
  `cost_center_active` int(11) NOT NULL,
  `cost_center_spending_goal` double(21,4) NOT NULL,
  `cost_center_profit_goal` double(21,4) NOT NULL,
  `cost_center_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_cost_center`
--

INSERT INTO `sys_cost_center` (`id_cost_center`, `cost_center_name`, `cost_center_active`, `cost_center_spending_goal`, `cost_center_profit_goal`, `cost_center_description`, `created_at`, `updated_at`, `deleted_at`, `created_by`) VALUES
(1, 'Sistema', 1, 0.0000, 0.0000, 'Centro de custo do Sistema', NULL, NULL, NULL, NULL),
(2, 'Geral', 1, 0.0000, 0.0000, 'Centro de custo geral', NULL, '2022-12-27 14:12:22', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_departments`
--

CREATE TABLE `sys_departments` (
  `id_department` int(10) UNSIGNED NOT NULL,
  `department_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `department_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `department_active` int(11) NOT NULL,
  `id_cost_center` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_departments`
--

INSERT INTO `sys_departments` (`id_department`, `department_name`, `department_description`, `department_active`, `id_cost_center`, `created_at`, `updated_at`, `created_by`) VALUES
(1, 'Sistema', 'Sistema', 1, 1, NULL, NULL, NULL),
(2, 'Almoxarifado', 'Almoxarifado', 1, 2, NULL, '2022-12-27 14:11:37', NULL),
(3, 'Logistica', 'Logística dos produtos finais', 1, 2, '2022-12-27 14:13:11', '2022-12-27 14:13:11', NULL),
(4, 'Informática', 'Setor de informática', 1, 2, '2022-12-27 14:13:35', '2022-12-27 14:13:35', NULL),
(5, 'Financeiro', 'Setor financeiro', 1, 2, '2022-12-27 14:13:53', '2022-12-27 14:13:53', NULL),
(6, 'Diretoria', 'Diretoria', 1, 2, '2022-12-27 14:14:06', '2022-12-27 14:14:06', NULL),
(7, 'Produção', 'Setor de produção', 1, 2, '2022-12-27 14:15:09', '2022-12-27 14:15:09', NULL),
(8, 'Laboratório', 'Laboratório', 1, 2, '2022-12-27 14:15:24', '2022-12-27 14:15:24', NULL),
(9, 'Compras', 'Compras', 1, 2, '2022-12-27 14:17:34', '2022-12-27 14:17:34', NULL),
(10, 'RH', 'Recursos Humanos', 1, 2, '2022-12-27 14:17:47', '2022-12-27 14:17:47', NULL),
(11, 'Vendas', 'Vendas', 1, 2, '2022-12-27 14:19:10', '2022-12-27 14:19:10', NULL),
(12, 'Laboratório', 'Laboratório', 1, 2, '2022-12-27 14:23:43', '2022-12-27 14:23:43', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_logs`
--

CREATE TABLE `sys_logs` (
  `id_log` int(10) UNSIGNED NOT NULL,
  `id_user` int(10) UNSIGNED NOT NULL,
  `log_data` char(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_mail_models`
--

CREATE TABLE `sys_mail_models` (
  `id_mail_model` int(10) UNSIGNED NOT NULL,
  `mail_model_subject` char(255) COLLATE utf8_unicode_ci NOT NULL,
  `mail_model_body` varchar(4096) COLLATE utf8_unicode_ci NOT NULL,
  `mail_model_type` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_mail_models`
--

INSERT INTO `sys_mail_models` (`id_mail_model`, `mail_model_subject`, `mail_model_body`, `mail_model_type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Confirmação de cadastro', '<p>Email de confirma&ccedil;&atilde;o de cadastro teste.<br />\r\nacesse o link para criar sua senha: http://neroquimicaerp.test/resetPassword/**--user_token--**</p>', 1, '2022-12-27 01:23:21', '2022-12-27 13:51:11', NULL),
(2, 'Recuperação de senha', 'Email de recuperação de senha, seu token é: **--user_token--** <br /> acesse o link para desbloquear: http://186.248.195.195/resetPassword/**--user_token--**', 2, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(3, 'Cotação Neroquimica', 'Email de confirmação da cotação.', 3, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(4, 'Cópia de venda Neroquimica', 'Email de cópia da venda.', 4, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(5, 'Conta Bloqueada', 'Olá! **--user_fname--** por segurança bloqueamos sua conta após 5 tentativa invalidas e esse de recuperação de senha foi gerado automaticamente. <br /> seu token é: **--user_token--** <br /> acesse o link para desbloquear: http://186.248.195.194/resetPassword/**--user_token--**', 5, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_notification_types_users`
--

CREATE TABLE `sys_notification_types_users` (
  `id_notification_types_user` int(10) UNSIGNED NOT NULL,
  `id_user` int(10) UNSIGNED NOT NULL,
  `notification_type` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_productions`
--

CREATE TABLE `sys_productions` (
  `id_production` int(10) UNSIGNED NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `production_description` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `production_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `production_maxdate` datetime NOT NULL,
  `production_status` int(11) DEFAULT NULL,
  `id_stock` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_quotation` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_productions`
--

INSERT INTO `sys_productions` (`id_production`, `created_by`, `production_description`, `production_number`, `production_maxdate`, `production_status`, `id_stock`, `created_at`, `updated_at`, `deleted_at`, `id_quotation`) VALUES
(1, 1, NULL, 'NQPRD-73420430', '2022-12-31 00:00:00', 3, 4, '2022-12-30 11:31:55', '2022-12-30 11:33:09', NULL, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_production_compositions`
--

CREATE TABLE `sys_production_compositions` (
  `id_production_composition` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `id_product_batch` int(10) UNSIGNED NOT NULL,
  `id_new_product_batch` int(10) UNSIGNED DEFAULT NULL,
  `id_production_product` int(10) UNSIGNED NOT NULL,
  `production_composition_qty` double(12,6) NOT NULL,
  `production_composition_approved_qty` double(12,6) DEFAULT NULL,
  `production_composition_status` int(10) UNSIGNED NOT NULL,
  `id_stock_requisition` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_production_compositions`
--

INSERT INTO `sys_production_compositions` (`id_production_composition`, `id_product`, `id_product_batch`, `id_new_product_batch`, `id_production_product`, `production_composition_qty`, `production_composition_approved_qty`, `production_composition_status`, `id_stock_requisition`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, 2, 1, 10.000000, 10.000000, 3, 2, '2022-12-30 11:32:27', '2022-12-30 11:33:09', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_production_products`
--

CREATE TABLE `sys_production_products` (
  `id_production_product` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `id_packing` int(10) UNSIGNED DEFAULT NULL,
  `id_production` int(10) UNSIGNED NOT NULL,
  `production_product_status` int(11) DEFAULT NULL,
  `production_product_batch` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `production_product_qty` double(12,6) NOT NULL,
  `production_product_remaining_qty` double(12,6) NOT NULL,
  `production_product_description` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_product_batch` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_production_products`
--

INSERT INTO `sys_production_products` (`id_production_product`, `id_product`, `id_packing`, `id_production`, `production_product_status`, `production_product_batch`, `production_product_qty`, `production_product_remaining_qty`, `production_product_description`, `id_product_batch`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, 1, 3, 'NQPL-73420430', 10.000000, 0.000000, '', 3, '2022-12-30 11:31:55', '2022-12-30 11:33:09', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_products`
--

CREATE TABLE `sys_products` (
  `id_product` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `product_sku` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `product_ncm` int(11) NOT NULL,
  `product_cest` int(11) NOT NULL,
  `product_stock_low` double(21,4) NOT NULL,
  `id_product_type` int(10) UNSIGNED NOT NULL,
  `id_product_category` int(10) UNSIGNED NOT NULL,
  `product_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `product_unit` varchar(6) COLLATE utf8_unicode_ci NOT NULL,
  `product_active` int(11) NOT NULL,
  `product_ipi` double(21,2) DEFAULT NULL,
  `product_pis` int(10) UNSIGNED NOT NULL,
  `product_cfop` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_products`
--

INSERT INTO `sys_products` (`id_product`, `product_name`, `product_sku`, `product_ncm`, `product_cest`, `product_stock_low`, `id_product_type`, `id_product_category`, `product_description`, `product_unit`, `product_active`, `product_ipi`, `product_pis`, `product_cfop`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'FLOC AAPMX', 'NEQ 714', 39069049, 2806300, 10.0000, 1, 2, 'FLOC AAPMX', 'KG', 1, 0.00, 0, 5101, '2022-12-30 11:13:24', '2022-12-30 11:13:24', NULL),
(2, 'MATERIA PRIMA PARA TESTE', '12312', 12313212, 12313, 10.0000, 4, 2, 'ASAD', 'KG', 1, 0.00, 0, 0, '2022-12-30 11:14:02', '2022-12-30 11:14:02', NULL),
(3, 'MATERIA PRIMA PARA TESTE', '12312', 12313212, 12313, 10.0000, 4, 2, 'ASAD', 'KG', 1, 0.00, 0, 0, '2022-12-30 11:14:02', '2022-12-30 11:14:02', '2022-12-12 11:15:05');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_product_batches`
--

CREATE TABLE `sys_product_batches` (
  `id_product_batch` int(10) UNSIGNED NOT NULL,
  `product_batch_name` char(45) COLLATE utf8_unicode_ci NOT NULL,
  `product_batch_price` double(21,4) NOT NULL,
  `product_batch_qty` double(21,2) NOT NULL,
  `product_batch_act_qty` double(21,2) NOT NULL,
  `product_batch_validity` datetime NOT NULL,
  `product_batch_ipi` double(21,2) DEFAULT NULL,
  `product_batch_icms` double(21,2) DEFAULT NULL,
  `id_stock` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_product_batches`
--

INSERT INTO `sys_product_batches` (`id_product_batch`, `product_batch_name`, `product_batch_price`, `product_batch_qty`, `product_batch_act_qty`, `product_batch_validity`, `product_batch_ipi`, `product_batch_icms`, `id_stock`, `id_product`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'NQLT-F57F0', 12.5000, 10.00, 0.00, '2023-01-04 00:00:00', 0.00, 0.00, 4, 2, '2022-12-30 11:27:22', '2022-12-30 11:32:52', NULL),
(2, 'NQPL-734204302', 12.5000, 10.00, 0.00, '2023-01-04 00:00:00', 0.00, 0.00, 1, 2, '2022-12-30 11:32:52', '2022-12-30 11:33:04', NULL),
(3, 'NQPRD-73420430', 12.5000, 10.00, 10.00, '2023-01-04 00:00:00', NULL, NULL, 4, 1, '2022-12-30 11:33:09', '2022-12-30 11:33:09', NULL),
(4, 'NQPOV-60E675A5', 12.5000, 10.00, 10.00, '2023-01-04 00:00:00', NULL, NULL, 2, 1, '2022-12-30 11:34:27', '2022-12-30 11:34:27', NULL),
(5, 'NQPOV-A0D104AC', 12.5000, 10.00, 10.00, '2023-01-04 00:00:00', NULL, NULL, 2, 1, '2022-12-30 11:41:35', '2022-12-30 11:41:35', NULL),
(6, 'NQPOV-0183D56B', 12.5000, 10.00, 10.00, '2023-01-04 00:00:00', NULL, NULL, 2, 1, '2022-12-30 11:41:57', '2022-12-30 11:41:57', NULL),
(7, 'NQPOV-CF3AE8BA', 12.5000, 10.00, 10.00, '2023-01-04 00:00:00', NULL, NULL, 2, 1, '2022-12-30 11:42:25', '2022-12-30 11:42:25', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_product_categorys`
--

CREATE TABLE `sys_product_categorys` (
  `id_product_category` int(10) UNSIGNED NOT NULL,
  `product_category_name` char(255) COLLATE utf8_unicode_ci NOT NULL,
  `product_category_active` int(11) NOT NULL,
  `product_category_depreciation` double(6,4) NOT NULL,
  `product_category_lifespan` int(11) NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_product_categorys`
--

INSERT INTO `sys_product_categorys` (`id_product_category`, `product_category_name`, `product_category_active`, `product_category_depreciation`, `product_category_lifespan`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'teste', 1, 20.0000, 20, 1, '2022-12-27 01:23:21', '2022-12-30 11:13:15', '2022-12-30 11:13:15'),
(2, 'PRODUTO NÃO CONTÁBIL', 1, 0.0000, 0, 1, '2022-12-30 11:12:55', '2022-12-30 11:13:10', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_product_composition`
--

CREATE TABLE `sys_product_composition` (
  `id_product_composition` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `id_composition` int(10) UNSIGNED NOT NULL,
  `product_composition_qty` double(12,6) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_product_composition`
--

INSERT INTO `sys_product_composition` (`id_product_composition`, `id_product`, `id_composition`, `product_composition_qty`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1.000000, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_product_patrimony`
--

CREATE TABLE `sys_product_patrimony` (
  `id_product_patrimony` int(10) UNSIGNED NOT NULL,
  `product_patrimony_tag` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `product_patrimony_date` datetime NOT NULL,
  `product_patrimony_model` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `product_patrimony_brand` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `product_patrimony_serial` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `product_patrimony_specs` varchar(600) COLLATE utf8_unicode_ci NOT NULL,
  `product_patrimony_acessories` varchar(600) COLLATE utf8_unicode_ci NOT NULL,
  `product_patrimony_acquisition_date` datetime NOT NULL,
  `product_patrimony_price` double(21,4) NOT NULL,
  `product_patrimony_status` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `id_department` int(10) UNSIGNED NOT NULL,
  `id_product_batch` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_product_stocks`
--

CREATE TABLE `sys_product_stocks` (
  `id_product_stock` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `id_stock` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_product_stocks`
--

INSERT INTO `sys_product_stocks` (`id_product_stock`, `id_product`, `id_stock`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 4, NULL, NULL, NULL),
(2, 1, 1, NULL, NULL, NULL),
(3, 1, 2, NULL, NULL, NULL),
(4, 1, 3, NULL, NULL, NULL),
(5, 2, 4, NULL, NULL, NULL),
(6, 2, 1, NULL, NULL, NULL),
(7, 2, 2, NULL, NULL, NULL),
(8, 2, 3, NULL, NULL, NULL),
(9, 3, 4, NULL, NULL, NULL),
(10, 3, 1, NULL, NULL, NULL),
(11, 3, 2, NULL, NULL, NULL),
(12, 3, 3, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_product_taxes`
--

CREATE TABLE `sys_product_taxes` (
  `id_product_tax` int(10) UNSIGNED NOT NULL,
  `product_tax_state` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `product_tax_value` double(8,2) NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_product_taxes`
--

INSERT INTO `sys_product_taxes` (`id_product_tax`, `product_tax_state`, `product_tax_value`, `id_product`, `created_at`, `updated_at`) VALUES
(1, 'AC', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(2, 'AL', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(3, 'AP', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(4, 'AM', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(5, 'BA', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(6, 'CE', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(7, 'DF', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(8, 'ES', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(9, 'GO', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(10, 'MA', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(11, 'MT', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(12, 'MS', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(13, 'MG', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(14, 'PA', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(15, 'PB', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(16, 'PR', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(17, 'PE', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(18, 'PI', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(19, 'RJ', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(20, 'RN', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(21, 'RS', 20.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(22, 'RO', 17.50, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(23, 'RR', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(24, 'SC', 17.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(25, 'SP', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(26, 'SE', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(27, 'TO', 18.00, 1, '2022-12-30 11:13:24', '2022-12-30 11:13:24'),
(28, 'AC', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(29, 'AL', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(30, 'AP', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(31, 'AM', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(32, 'BA', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(33, 'CE', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(34, 'DF', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(35, 'ES', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(36, 'GO', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(37, 'MA', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(38, 'MT', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(39, 'MS', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(40, 'MG', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(41, 'PA', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(42, 'PB', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(43, 'PR', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(44, 'PE', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(45, 'PI', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(46, 'RJ', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(47, 'RN', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(48, 'RS', 20.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(49, 'RO', 17.50, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(50, 'RR', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(51, 'SC', 17.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(52, 'SP', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(53, 'SE', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(54, 'TO', 18.00, 2, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(55, 'AC', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(56, 'AL', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(57, 'AP', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(58, 'AM', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(59, 'BA', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(60, 'CE', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(61, 'DF', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(62, 'ES', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(63, 'GO', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(64, 'MA', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(65, 'MT', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(66, 'MS', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(67, 'MG', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(68, 'PA', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(69, 'PB', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(70, 'PR', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(71, 'PE', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(72, 'PI', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(73, 'RJ', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(74, 'RN', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(75, 'RS', 20.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(76, 'RO', 17.50, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(77, 'RR', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(78, 'SC', 17.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(79, 'SP', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(80, 'SE', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02'),
(81, 'TO', 18.00, 3, '2022-12-30 11:14:02', '2022-12-30 11:14:02');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_product_types`
--

CREATE TABLE `sys_product_types` (
  `id_product_type` int(10) UNSIGNED NOT NULL,
  `product_type_name` char(255) COLLATE utf8_unicode_ci NOT NULL,
  `product_type_active` int(11) NOT NULL,
  `product_type_composition` int(11) NOT NULL,
  `product_patrimony` int(11) NOT NULL,
  `is_service` int(11) NOT NULL,
  `product_consumption` int(11) NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `product_type_packing` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_product_types`
--

INSERT INTO `sys_product_types` (`id_product_type`, `product_type_name`, `product_type_active`, `product_type_composition`, `product_patrimony`, `is_service`, `product_consumption`, `created_by`, `created_at`, `updated_at`, `deleted_at`, `product_type_packing`) VALUES
(1, 'PRODUTO FINAL', 1, 1, 0, 0, 0, 1, '2022-12-27 01:23:21', '2022-12-27 14:54:32', NULL, 0),
(2, 'EMBALAGEM', 1, 0, 0, 0, 0, 1, '2022-12-27 01:23:21', '2022-12-27 14:54:40', NULL, 1),
(3, 'Patrimônio', 1, 0, 1, 0, 0, 1, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL, 0),
(4, 'MATÉRIA PRIMA', 1, 0, 0, 0, 0, 1, '2022-12-27 01:23:21', '2022-12-27 14:54:11', NULL, 0),
(5, 'SERVIÇO', 1, 0, 0, 1, 0, 1, '2022-12-27 01:23:21', '2022-12-27 14:54:21', NULL, 0),
(6, 'CONSUMO', 1, 0, 0, 0, 1, 1, '2022-12-27 01:23:21', '2022-12-27 14:54:58', NULL, 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_providers`
--

CREATE TABLE `sys_providers` (
  `id_provider` int(10) UNSIGNED NOT NULL,
  `provider_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_corporate_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_ie` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_cep` int(11) NOT NULL,
  `provider_address_street` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_address_number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `provider_address_district` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_address_city` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_address_state` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `provider_address_country` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_cnpj` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `provider_active` int(11) NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_providers`
--

INSERT INTO `sys_providers` (`id_provider`, `provider_name`, `provider_corporate_name`, `provider_ie`, `provider_cep`, `provider_address_street`, `provider_address_number`, `provider_address_district`, `provider_address_city`, `provider_address_state`, `provider_address_country`, `provider_cnpj`, `provider_active`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'teste', 'teste', '123', 31370210, 'Rua Arnoldo Wolff Gaensly', '514', 'Atuba', 'Curitiba', 'PR', 'Brasil', NULL, 1, 1, '2022-12-27 01:23:21', '2022-12-27 11:46:05', '2022-12-27 11:46:05'),
(2, 'AVANEX', 'AVANEX INDUSTRIA E COMERCIO LTDA', '251170683', 88545000, 'SC 114', 'SN', 'LAGEADINHO', 'Palmeira', 'SC', 'Brasil', '78.668.969/0001-22', 1, 1, '2022-12-27 11:55:57', '2022-12-27 11:55:57', NULL),
(3, 'MINA CENTRAL', 'MINERACAO USIMINAS S.A.', '0016101770311', 35685000, 'SAMAMBAIA', 'S/N', 'ZONA RURAL', 'Itatiaiuçu', 'MG', 'Brasil', '12.056.613/0004-72', 1, 1, '2022-12-27 11:59:25', '2022-12-27 11:59:25', NULL),
(4, 'BAUMINAS QUIMICA', 'BAUMINAS QUIMICA N/NE LTDA', '000064807', 23013090, 'LOC  ESTRADA DO PEDREGOSO', '3189', 'CAMPO GRANDE', 'Rio de Janeiro', 'RJ', 'Brasil', '23.647.365/0006-12', 1, 1, '2022-12-27 12:01:08', '2022-12-27 12:01:08', NULL),
(5, 'MINA CENTRAL', 'MINERACAO USIMINAS S.A.', '0016101770311', 35685000, 'SAMAMBAIA', NULL, 'ZONA RURAL', 'Itatiaiuçu', 'MG', 'Brasil', '12.056.613/0004-72', 1, 1, '2022-12-27 12:01:35', '2022-12-27 12:03:02', '2022-12-27 12:03:02'),
(6, 'TASSIMIN QUIMICA', 'TASSIMIN QUIMICA COMERCIAL EIRELI', '0679780050077', 32689302, 'TRANSBRASIL', '630', 'JARDIM PIEMONT', 'Betim', 'MG', 'Brasil', '01.302.613/0001-46', 1, 1, '2022-12-27 12:04:32', '2022-12-27 12:04:32', NULL),
(7, 'COSMOQUIMICA', 'COSMOQUIMICA INDUSTRIA E COMERCIO S.A.', '206040256110', 6422120, 'GUPE', '10497', 'JARDIM BELVAL', 'Barueri', 'SP', 'Brasil', '60.935.608/0004-82', 1, 1, '2022-12-27 12:06:43', '2022-12-27 12:08:39', NULL),
(8, 'KEMIRA CHEMICALS', 'KEMIRA CHEMICALS BRASIL LTDA.', '336568073111', 7215040, 'ESTRADA MUNICIPAL', '1156', 'JARDIM SANTO AFONSO', 'Guarulhos', 'SP', 'Brasil', '03.944.724/0006-96', 1, 1, '2022-12-27 12:11:26', '2022-12-27 12:11:26', NULL),
(9, 'THATHO METAL', 'TRATHO METAL QUIMICA LTDA', '188133518115', 7431000, 'PRESIDENTE DUTRA', 'S/N', 'PEROBAL', 'Arujá', 'SP', 'Brasil', '18.001.764/0001-67', 1, 1, '2022-12-27 12:13:20', '2022-12-27 12:13:20', NULL),
(10, 'SEE ALL SOFTWARES', 'PEDRO HENRIQUE DE PAULA COSTA 14224717646', '0035160540016', 30280260, 'FELIPE CAMARAO', '281', 'ESPLANADA', 'Belo Horizonte', 'MG', 'Brasil', '34.515.554/0001-43', 1, 1, '2022-12-27 12:15:04', '2022-12-27 12:15:04', NULL),
(11, 'MANUCHAR', 'MANUCHAR COMERCIO EXTERIOR LTDA', '253365937', 88780000, 'BR 101', 'S/N', 'ALTO ARROIO', 'Imbituba', 'SC', 'Brasil', '86.907.235/0003-49', 1, 1, '2022-12-27 12:16:31', '2022-12-27 12:16:44', '2022-12-27 12:16:44'),
(12, 'MANUCHAR', 'MANUCHAR COMERCIO EXTERIOR LTDA', '253365937', 88780000, 'BR 101', 'S/N', 'ALTO ARROIO', 'Imbituba', 'SC', 'Brasil', '86.907.235/0003-49', 1, 1, '2022-12-27 12:16:32', '2022-12-27 12:16:32', NULL),
(13, 'AVANEX', 'I9 QUIMICA EIRELI', 'ISENTO', 89045262, 'EMILIO GESKE', '94', 'VELHA', 'Blumenau', 'SC', 'Brasil', '35.375.191/0001-50', 1, 1, '2022-12-27 12:18:28', '2022-12-27 12:18:28', NULL),
(14, 'EXPRESSO GERALDO RIBEIRO', 'EXPRESSO GERALDO RIBEIRO TRANSPORTES LTDA', '0034617660054', 35680352, 'JOVE SOARES', '1811', 'GRACAS', 'Itaúna', 'MG', 'Brasil', '33.827.081/0001-57', 1, 1, '2022-12-27 12:19:23', '2022-12-27 12:19:23', NULL),
(15, 'VERA LUCIA', 'CONSTRUFACIL ATACADO E VAREJO LTDA', '3387225140007', 35681124, 'FARIA TAVARES', '49', 'PQ.JD.SANTANENSE', 'Itaúna', 'MG', 'Brasil', '02.236.923/0001-72', 1, 1, '2022-12-27 12:20:55', '2022-12-27 12:20:55', NULL),
(16, 'PADARIA ITAUNA', 'PADARIA E CONFEITARIA INTEGRAL LTDA', '3381114700041', 35680216, 'MOZART MACHADO', '91', 'DE LOURDES', 'Itaúna', 'MG', 'Brasil', '04.169.657/0001-38', 1, 1, '2022-12-27 12:21:41', '2022-12-27 12:21:41', NULL),
(17, 'AUTO POSTO EXCALIBUR', 'AUTO POSTO EXCALIBUR LTDA.', '3882443600065', 35680065, 'SAO JOAO', '4434', 'CENTRO', 'Itaúna', 'MG', 'Brasil', '05.749.673/0001-62', 1, 1, '2022-12-27 12:22:40', '2022-12-27 12:22:40', NULL),
(18, 'TRANPORTADORA JANUARIA', 'TRANSPORTADORA JANUARIA LTDA', '4336242370011', 39402198, 'DAS PALMEIRAS', '181', 'PALMEIRAS', 'Montes Claros', 'MG', 'Brasil', '17.294.356/0001-88', 1, 1, '2022-12-27 12:24:07', '2022-12-27 12:24:07', NULL),
(19, 'TERRA CONSULTORIA', 'TERRA APOIO ADMINISTRATIVO LTDA', 'ISENTO', 35681156, 'IDALINA DORNAS', '121', 'UNIVERSITARIO', 'Itaúna', 'MG', 'Brasil', '18.192.288/0001-09', 1, 1, '2022-12-27 12:24:38', '2022-12-27 12:24:38', NULL),
(20, 'FIDELIS EPI', 'FIDELIS COMERCIO E INDUSTRIA DE EQUIPAMENTOS DE PROTECAO INDIVIDUAL LTDA', '3389548170066', 35680257, 'MARDOQUEU GONCALVES', '251', 'PIEDADE', 'Itaúna', 'MG', 'Brasil', '00.907.348/0001-67', 1, 1, '2022-12-27 12:25:05', '2022-12-27 12:25:05', NULL),
(21, 'PLASTSOL DISTRIBUIDORA DE EMBALAGENS DESCARTAVEIS', 'J.MACEDO INDUSTRIA E COMERCIO DE EMBALAGENS LTDA', '3381430050000', 35680033, 'DONA COTA', '734', 'CENTRO', 'Itaúna', 'MG', 'Brasil', '04.643.600/0001-29', 1, 1, '2022-12-27 12:25:33', '2022-12-27 12:25:33', NULL),
(22, 'MART MINAS', 'MART MINAS DISTRIBUICAO LTDA', '2231523813084', 35680070, 'JACINTO FERREIRA', '491', 'VILA TAVARES', 'Itaúna', 'MG', 'Brasil', '04.737.552/0032-34', 1, 1, '2022-12-27 12:26:03', '2022-12-27 12:26:03', NULL),
(23, 'SALINOR', 'SALINOR - SALINAS DO NORDESTE S.A.', '200878638', 59500000, 'B PARTE', 'S/N', 'ALAGAMAR', 'Macau', 'RN', 'Brasil', '03.994.427/0003-02', 1, 1, '2022-12-27 12:26:18', '2022-12-27 12:26:18', NULL),
(24, 'NETCETERA', 'NETCETERA CONSULTORIA EM NEGOCIOS LTDA', '0010811650022', 35670000, 'GETULIO VARGAS', '528', 'CENTRO', 'Mateus Leme', 'MG', 'Brasil', '10.207.510/0001-98', 1, 1, '2022-12-27 12:26:45', '2022-12-27 12:26:45', NULL),
(25, 'CONECTA TRANSPORTES', 'CONECT CARGAS ITAUNA LTDA', '146036383113', 7224000, 'MONTEIRO', '439', 'CIDADE INDUSTRIAL SATELITE DE SAO PAULO', 'Guarulhos', 'SP', 'Brasil', '13.175.897/0002-17', 1, 1, '2022-12-27 12:27:10', '2022-12-27 12:27:10', NULL),
(26, 'SISTEMA ACS', 'DATACONSULT CONSULTORIA EMPRESARIAL LTDA', '0628397410014', 30190911, 'DOS GOITACAZES 333', '333', 'CENTRO', 'Belo Horizonte', 'MG', 'Brasil', '71.127.575/0001-18', 1, 1, '2022-12-27 12:27:51', '2022-12-27 12:27:51', NULL),
(27, 'WANDER VILLAÇA PF', 'WANDER ARAUJO VILLACA 03537189630', '07548350016', 31170210, 'DEPUTADO BERNARDINO DE SENA FIGUEIREDO', '945', 'CIDADE NOVA', 'Belo Horizonte', 'MG', 'Brasil', '24.309.622/0001-64', 1, 1, '2022-12-27 12:29:15', '2022-12-27 12:29:15', NULL),
(28, 'ALFA TRANSPORTES', 'ALFA TRANSPORTES LTDA', '000053171', 89511340, 'Avenida Engenheiro Lourenco Faoro', '3300', 'Industrial', 'Caçador', 'SC', 'Brasil', '82.110.818/0001-21', 1, 1, '2022-12-27 12:30:18', '2022-12-27 12:30:18', NULL),
(29, 'METALLOYS', 'METALLOYS & CHEMICALS COMERCIAL LTDA', '00133911578', 5630090, 'JOSE DE JESUS', '6', 'VILA SUZANA', 'São Paulo', 'SP', 'Brasil', '01.124.851/0005-32', 1, 1, '2022-12-27 12:30:52', '2022-12-27 12:30:52', NULL),
(30, 'K M CLEAN', 'K M CLEAN SERVICOS E COMERCIO LTDA', '0033118490012', 32672235, 'COLETORA ARTUR TRINDADE', '919', 'SENHORA DE FATIMA', 'Betim', 'MG', 'Brasil', '05.274.350/0001-60', 1, 1, '2022-12-27 12:31:28', '2022-12-27 12:31:28', NULL),
(31, 'NEON', 'NEON COMERCIAL REAGENTES ANALITICOS LTDA.', '672313766110', 8655805, 'ERNESTO JOAQUIM DE SOUZA', '575', 'CHACARA PRIMAVERA', 'Suzano', 'SP', 'Brasil', '00.327.149/0003-41', 1, 1, '2022-12-27 12:32:05', '2022-12-27 12:32:05', NULL),
(32, 'ICS QUIMICA', 'ICS QUIMICA COMERCIAL - EIRELI', '116943550116', 5021000, 'COTOXO', '611', 'VILA POMPEIA', 'São Paulo', 'SP', 'Brasil', '06.949.863/0001-96', 1, 1, '2022-12-27 12:42:19', '2022-12-27 12:42:19', NULL),
(33, 'METALLOYS', 'METALLOYS & CHEMICALS COMERCIAL LTDA', '00133911578', 5630090, 'JOSE DE JESUS', '6', 'VILA SUZANA', 'São Paulo', 'SP', 'Brasil', '01.124.851/0005-32', 1, 1, '2022-12-27 12:42:49', '2022-12-27 12:42:49', NULL),
(34, 'BIOMEDH', 'BIOMEDH MICROBIOTECNOLOGIA LTDA', '0622071930095', 31710080, 'SAO SEBASTIAO DO PARAISO', '174', 'ITAPOA', 'Belo Horizonte', 'MG', 'Brasil', '05.305.097/0001-64', 1, 1, '2022-12-27 12:43:21', '2022-12-27 12:43:21', NULL),
(35, 'DUSAL QUIMICA', 'DUSAL COMERCIO DE PRODUTOS QUIMICOS E SERVICOS LTDA', '0035333040095', 34735050, 'BEIRA-RIO', '500', 'DISTRITO INDUSTRIAL SIMAO DA CUNHA', 'Sabará', 'MG', 'Brasil', '34.734.685/0001-11', 1, 1, '2022-12-27 12:43:46', '2022-12-27 12:43:46', NULL),
(36, 'SANTA ISABEL', 'INDUSTRIA QUIMICA SANTA ISABEL LTDA', '616013618110', 7500000, 'PRESIDENTE DUTRA', 'SN', 'CACHOEIRA', 'Santa Isabel', 'SP', 'Brasil', '54.831.227/0001-08', 1, 1, '2022-12-27 12:44:27', '2022-12-27 12:44:27', NULL),
(37, 'QUIMESP', 'QUIMESP QUIMICA LTDA.', '336713204112', 7230060, 'MURILO', '48', 'VILA NOVA CUMBICA', 'Guarulhos', 'SP', 'Brasil', '53.393.690/0001-52', 1, 1, '2022-12-27 12:44:47', '2022-12-27 12:44:47', NULL),
(38, 'NERO QUIMICA', 'NERO QUIMICA PRODUTOS E SERVICOS LTDA', '0025170550081', 35670000, '8 (OITO)', '197', 'PLANALTO', 'Mateus Leme', 'MG', 'Brasil', '21.959.857/0001-03', 1, 1, '2022-12-27 12:45:08', '2022-12-27 12:45:08', NULL),
(39, 'BORETO & CARDOSO LTDA', 'BORETO & CARDOSO LTDA', '105242110111', 6530245, 'ALAGOAS', '30', 'RECANTO SILVESTRE (FAZENDINHA)', 'Santana de Parnaíba', 'SP', 'Brasil', '62.093.257/0001-92', 1, 1, '2022-12-27 12:49:04', '2022-12-27 12:49:04', NULL),
(40, 'PUREWATER', 'PUREWATER CONTROLE DE EFLUENTES LTDA', '116700772119', 4257130, 'JUPIRANGA', '43', 'PARQUE FONGARO', 'São Paulo', 'SP', 'Brasil', '05.940.314/0001-98', 1, 1, '2022-12-27 12:49:22', '2022-12-27 12:49:22', NULL),
(41, 'SENEGAL', 'SENAGAL-PRODUTOS DE LIMPEZA EM GERAL E AUTOMOTIVA LTDA', '3389870630088', 35681219, 'AMADEU VIEIRA PORTO', '310', 'SANTA MONICA', 'Itaúna', 'MG', 'Brasil', '02.713.514/0001-10', 1, 1, '2022-12-27 12:49:48', '2022-12-27 12:49:48', NULL),
(42, 'ROCHA PISCINAS', 'ROCHA PISCINAS COMERCIO LTDA', '0620010590004', 31310200, 'MAJOR LAGE', '135', 'PAMPULHA', 'Belo Horizonte', 'MG', 'Brasil', '17.212.671/0001-19', 1, 1, '2022-12-27 12:50:09', '2022-12-27 12:50:09', NULL),
(43, 'QUIMICA ANASTACIO', 'INDUSTRIA QUIMICA ANASTACIO S A', '0027196250044', 5425000, 'EUGENIO DE MEDEIROS', '303', 'PINHEIROS', 'São Paulo', 'SP', 'Brasil', '60.874.724/0004-39', 1, 1, '2022-12-27 12:50:24', '2022-12-27 12:50:24', NULL),
(44, 'J.MACEDO INDUSTRIA E COMERCIO DE EMBALAGENS LTDA', 'J.MACEDO INDUSTRIA E COMERCIO DE EMBALAGENS LTDA', '3381430050000', 35680033, 'DONA COTA', '734', 'CENTRO', 'Itaúna', 'MG', 'Brasil', '04.643.600/0001-29', 1, 1, '2022-12-27 12:51:26', '2022-12-27 12:51:26', NULL),
(45, 'AUTO POSTO EXCALIBUR', 'AUTO POSTO EXCALIBUR LTDA.', '3882443600065', 35680065, 'SAO JOAO', '4434', 'CENTRO', 'Itaúna', 'MG', 'Brasil', '05.749.673/0001-62', 1, 1, '2022-12-27 12:51:45', '2022-12-27 12:51:45', NULL),
(46, 'MAYIM BRASIL EIRELI', 'MAYIM BRASIL EIRELI', '0021473320097', 30390530, 'NOSSA SENHORA DE LOURDES', '100', 'OLHOS D\'AGUA', 'Belo Horizonte', 'MG', 'Brasil', '18.101.117/0001-27', 1, 1, '2022-12-27 12:52:06', '2022-12-27 12:52:06', NULL),
(47, 'AUTOMETAL MINAS CROMACAO, PINTURA E INJECAO DE PLASTICOS LTDA', 'AUTOMETAL MINAS CROMACAO, PINTURA E INJECAO DE PLASTICOS LTDA', '4077256860098', 35670000, 'MOACIR JARDIM', '355', 'N.S.DO ROSARIO', 'Mateus Leme', 'MG', 'Brasil', '02.232.278/0001-10', 1, 1, '2022-12-27 12:52:33', '2022-12-27 12:52:33', NULL),
(48, 'IMPERIO MANGUEIRAS', 'IMPERIO MANGUEIRAS LTDA', '0022814280015', 30820272, 'Avenida Abilio Machado', '460', 'Inconfidencia', 'Belo Horizonte', 'MG', 'Brasil', '19.442.465/0001-20', 1, 1, '2022-12-27 12:53:53', '2022-12-27 12:53:53', NULL),
(49, 'COMPASS MINERALS AMERICA DO SUL INDUSTRIA E COMERCIO S/A', 'ICL AMERICA DO SUL S.A.', '672062601115', 8686000, 'JORGE BEY MALUF', '2985', 'DIST IND ALTO TIETE', 'Suzano', 'SP', 'Brasil', '60.398.138/0003-84', 1, 1, '2022-12-27 12:55:01', '2022-12-27 12:55:01', NULL),
(50, 'BH ETIQUETAS LTDA', 'BH ETIQUETAS LTDA', '0622250940079', 30620060, 'DOS ATLETICANOS', '54', 'MILIONARIOS', 'Belo Horizonte', 'MG', 'Brasil', '05.550.526/0001-69', 1, 1, '2022-12-27 12:55:25', '2022-12-27 12:55:25', NULL),
(51, 'AKSO PRODUTOS ELETRONICOS LTDA', 'AKSO PRODUTOS ELETRONICOS LTDA', '0015844740009', 93032200, 'Rua Emilio h. Dexheimer', '357', 'Jardim America', 'São Leopoldo', 'RS', 'Brasil', '05.545.381/0001-08', 1, 1, '2022-12-27 12:55:46', '2022-12-27 12:55:46', NULL),
(52, 'EXATTA PRECISAO EM DOSAGEM', 'EXATTA BOMBAS LTDA', '254470645', 88133516, 'ROMALINO JOAO DA ROSA', '111', 'JARDIM ELDORADO', 'Palhoça', 'SC', 'Brasil', '05.319.720/0001-38', 1, 1, '2022-12-27 13:20:00', '2022-12-27 13:20:00', NULL),
(53, 'QUIMICA CENTRAL DO BRASIL LTDA', 'QUIMICA CENTRAL DO BRASIL LTDA', '283237554', 79108550, 'PRINCIPAL 01', '1246', 'NUCLEO INDUSTRIAL', 'Campo Grande', 'MS', 'Brasil', '05.272.759/0001-47', 1, 1, '2022-12-27 13:23:38', '2022-12-27 13:23:38', NULL),
(54, 'HANNA INSTRUMENTS', 'HANNA INSTRUMENTS BRASIL IMPORTACAO E EXPORTACAO LTDA.', '206323912114', 6460110, 'CAIAPOS', '596', 'TAMBORE', 'Barueri', 'SP', 'Brasil', '07.175.849/0001-45', 1, 1, '2022-12-27 13:24:41', '2022-12-27 13:24:41', NULL),
(55, 'CEVA VETERINARIA', 'CEVA SAUDE ANIMAL LTDA.', '7400680320079', 35675000, 'MG 050 KM 18,5', '2001', 'DISTRITO INDUSTRIAL', 'Juatuba', 'MG', 'Brasil', '07.086.487/0001-16', 1, 1, '2022-12-27 13:25:13', '2022-12-27 13:25:13', NULL),
(56, 'BETEL QUIMICA COMERCIO E SERVICO', 'BETEL QUIMICA COMERCIO E SERVICO LTDA', '0036331480099', 32654806, 'TRES', '575', 'DISTRITO INDUSTRIAL BANDEIRINHAS', 'Betim', 'MG', 'Brasil', '35.880.007/0001-20', 1, 1, '2022-12-27 13:25:39', '2022-12-27 13:25:39', NULL),
(57, 'PERIPAN INDUSTRIAL LTDA', 'PERIPAN INDUSTRIAL LTDA', '3383047440090', 35681779, 'DO HORTO', '940', 'DISTRITO INDUSTRIAL', 'Itaúna', 'MG', 'Brasil', '16.768.319/0001-00', 1, 1, '2022-12-27 13:25:59', '2022-12-27 13:25:59', NULL),
(58, 'GOCALFOS SAIS MINEIRAIS LTDA', 'GOCALFOS SAIS MINEIRAIS LTDA', '4939792060041', 33600000, 'MG 424', 'S/N', 'ZONA RURAL', 'Pedro Leopoldo', 'MG', 'Brasil', '01.373.731/0001-45', 1, 1, '2022-12-27 13:26:42', '2022-12-27 13:26:42', NULL),
(59, 'CAPUA EQUIPAMENTOS INDUSTRIAIS LTDA', 'CAPUA EQUIPAMENTOS INDUSTRIAIS LTDA', '400019665119', 13240000, 'MANOEL GEREZ NAVARRO', 'S/N', 'BAIRRO DOS SOARES', 'Jarinu', 'SP', 'Brasil', '11.724.562/0001-02', 1, 1, '2022-12-27 13:27:09', '2022-12-27 13:27:09', NULL),
(60, 'COPASA MG', 'COMPANHIA DE SANEAMENTO DE MINAS GERAIS COPASA MG', '0620001390014', 30330270, 'MAR DE ESPANHA', '525', 'SANTO ANTONIO', 'Belo Horizonte', 'MG', 'Brasil', '17.281.106/0001-03', 1, 1, '2022-12-27 13:27:48', '2022-12-27 13:27:48', NULL),
(61, 'MAYIM BRASIL EIRELI', 'MAYIM BRASIL EIRELI', '0021473320097', 30390530, 'NOSSA SENHORA DE LOURDES', '100', 'OLHOS D\'AGUA', 'Belo Horizonte', 'MG', 'Brasil', '18.101.117/0001-27', 1, 1, '2022-12-27 13:28:45', '2022-12-27 13:28:45', NULL),
(62, 'VITTA QUIMICA', 'VITTA QUIMICA INDUSTRIA E COMERCIO LTDA', '528152556114', 12412805, 'DOM JOAO VI', '600', 'SOCORRO', 'Pindamonhangaba', 'SP', 'Brasil', '10.745.687/0001-48', 1, 1, '2022-12-27 13:32:04', '2022-12-27 13:32:04', NULL),
(63, 'TQA', 'T.Q.A. INDUSTRIA E COMERCIO LTDA', '000046540', 12914970, 'BENEVENUTO MORETO', 'S/N', 'SETE BARRAS', 'Bragança Paulista', 'SP', 'Brasil', '01.221.461/0001-57', 1, 1, '2022-12-27 13:33:05', '2022-12-27 13:33:05', NULL),
(64, 'PHLOG', 'PHARMA LOG PRODUTOS FARMACEUTICOS EIRELI', '082797986', 83326010, 'MARINGA', '3592', 'ATUBA', 'Pinhais', 'PR', 'Brasil', '13.485.130/0001-03', 1, 1, '2022-12-27 13:34:24', '2022-12-27 13:34:24', NULL),
(65, 'TRANSPORTADORA AREIAS BRANCAS LTDA', 'TRANSPORTADORA AREIAS BRANCAS LTDA', '143764165110', 2179040, 'SARGENTO MANUEL CHAGAS', '70', 'PARQUE NOVO MUNDO', 'São Paulo', 'SP', 'Brasil', '05.011.217/0001-10', 1, 1, '2022-12-27 13:37:11', '2022-12-27 13:37:11', NULL),
(66, 'ALEX E LIMA AUTO PECAS LTDA', 'ALEX E LIMA AUTO PECAS LTDA', '3389815170097', 35680228, 'SAO JOAO', '4324', 'LOURDES', 'Itaúna', 'MG', 'Brasil', '01.408.518/0001-21', 1, 1, '2022-12-27 13:38:10', '2022-12-27 13:38:10', NULL),
(67, 'CASA RENA S/A', 'CASA RENA S/A', '3381236731081', 35670000, 'GUARACIABA PASSOS', '932', 'CENTRO', 'Mateus Leme', 'MG', 'Brasil', '21.253.729/0011-11', 1, 1, '2022-12-27 13:38:20', '2022-12-27 13:38:20', NULL),
(68, 'SODEXHO', 'SODEXO DO BRASIL COMERCIAL S.A.', '1869709100028', 31160270, 'ENGENHEIRO BERNARDO SAYAO', '80', 'IPIRANGA', 'Belo Horizonte', 'MG', 'Brasil', '49.930.514/0007-20', 1, 1, '2022-12-27 13:39:18', '2022-12-27 13:39:18', NULL),
(69, 'MARES DO SUL', 'TRANSPORTES MARES DO SUL LTDA', '252593952', 88812844, 'JOSE POTRIKUS', '419', 'LINHA BATISTA', 'Criciúma', 'SC', 'Brasil', '83.066.159/0001-36', 1, 1, '2022-12-27 13:43:45', '2022-12-27 13:43:45', NULL),
(70, 'FERO PROJETOS AMBIENTAIS LTDA', 'FERO PROJETOS AMBIENTAIS LTDA', 'ISENTO', 35675000, 'MG 050', '545', 'CANAAN', 'Juatuba', 'MG', 'Brasil', '02.860.758/0001-25', 1, 1, '2022-12-27 13:45:22', '2022-12-27 13:45:22', NULL),
(71, 'ARM PARAFUSOS E FERRAMENTAS', 'MATEUS LEME MAQUINAS E PARAFUSOS LTDA', '0010353950025', 35670000, 'PADRE VILACA', '690', 'NOSSA SRA DO ROSARIO', 'Mateus Leme', 'MG', 'Brasil', '08.746.785/0001-58', 1, 1, '2022-12-27 13:45:50', '2022-12-27 13:45:50', NULL),
(72, 'AUTO ELETRICA J M LTDA', 'AUTO ELETRICA J M LTDA', '3388163680080', 35680228, 'SAO JOAO', '4597', 'SANTIAGO', 'Itaúna', 'MG', 'Brasil', '42.905.018/0001-82', 1, 1, '2022-12-27 13:46:12', '2022-12-27 13:46:12', NULL),
(73, 'MEGA LUBRIFICANTES ITAUNA LTDA', 'ITALUB LUBRIFICANTES LTDA', '0023287690035', 35680215, 'DOUTOR DORINATO LIMA', '104', 'MORRO DO ENGENHO', 'Itaúna', 'MG', 'Brasil', '19.922.656/0001-90', 1, 1, '2022-12-27 13:46:32', '2022-12-27 13:46:32', NULL),
(74, 'JADLOG', 'JADLOG LOGISTICA S.A', '149744148111', 5157030, 'JORNALISTA PAULO ZINGG', '810', 'JARDIM JARAGUA', 'São Paulo', 'SP', 'Brasil', '04.884.082/0001-35', 1, 1, '2022-12-27 13:47:24', '2022-12-27 13:47:24', NULL),
(75, 'KANAL BOMBAS', 'KANAL BOMBAS DE AGUA, COMERCIO E PRESTACAO DE SERVICOS LTDA.', '3382079300020', 35681030, 'VENERO NOGUEIRA PEDROSA', '361', 'AEROPORTO', 'Itaúna', 'MG', 'Brasil', '07.084.244/0001-49', 1, 1, '2022-12-27 13:47:49', '2022-12-27 13:47:49', NULL),
(76, 'ENGEQUISA', 'ENGEQUISA ENGENHARIA QUIMICA, SANITARIA E AMBIENTAL LTDA', '0018287960029', 32670328, 'PROFESSOR CARLOS DE ASSIS', '199', 'CHACARA', 'Betim', 'MG', 'Brasil', '25.703.935/0001-65', 1, 1, '2022-12-27 13:48:07', '2022-12-27 13:48:07', NULL),
(77, 'EKIPCAR', 'NERIO PEREIRA DE FARIA', '3386648160094', 35680329, 'SANTANA', '58', 'GRACAS', 'Itaúna', 'MG', 'Brasil', '01.802.638/0001-09', 1, 1, '2022-12-27 13:49:40', '2022-12-27 13:49:40', NULL),
(78, 'ICAL', 'ICAL INDUSTRIA DE CALCINACAO LTDA EM RECUPERACAO JUDICIAL', '7630099040018', 33350000, 'MG 424', 'S/N', 'ZONA RURAL', 'São José da Lapa', 'MG', 'Brasil', '17.157.264/0001-56', 1, 1, '2022-12-27 13:49:57', '2022-12-27 13:49:57', NULL),
(79, 'CALIBRATEC', 'CALIBRATEC COMERCIO E CALIBRACOES DE INSTRUMENTOS DE MEDICAO LTDA', '1860915320080', 32110005, 'SEVERINO BALLESTEROS RODRIGUES', '2999', 'RESSACA', 'Contagem', 'MG', 'Brasil', '03.886.257/0001-80', 1, 1, '2022-12-27 13:50:22', '2022-12-27 13:50:22', NULL),
(80, 'SNF FLOEGER', 'SNF BRASIL COMERCIAL QUIMICA EIRELI', '336493037110', 7251280, 'BONSUCESSO ITAQUAQUECETUBA', '80', 'Vila Maria de Lourde', 'Guarulhos', 'SP', 'Brasil', '00.934.286/0001-82', 1, 1, '2022-12-27 13:51:07', '2022-12-27 13:51:07', NULL),
(81, 'FITACO', 'FITACO FITAS DE ACO PARA EMBALAGENS LTDA', '0024506320034', 32220040, 'PEDRO FRANCO DE ALMADA', '260', 'JARDIM INDUSTRIAL', 'Contagem', 'MG', 'Brasil', '21.248.983/0001-50', 1, 1, '2022-12-27 13:51:21', '2022-12-27 13:51:21', NULL),
(82, 'MATRYX', 'MATRYX INDUSTRIA E COMERCIO DE INSUMOS PARA TRATAMENTO DE AGUAS LTDA', '513119520117', 13148160, 'CONSTANTE PAVAN', '4486', 'BETEL', 'Paulínia', 'SP', 'Brasil', '05.658.506/0002-97', 1, 1, '2022-12-27 13:52:08', '2022-12-27 13:52:08', NULL),
(83, 'CASALAB', 'CASA DO LABORATORIO LTDA', '0621711230080', 30710270, 'BRASILIA', '272', 'CARLOS PRATES', 'Belo Horizonte', 'MG', 'Brasil', '04.962.301/0001-57', 1, 1, '2022-12-27 14:03:56', '2022-12-27 14:03:56', NULL),
(84, 'DELTA EQUIPAMENTOS', 'DELLTA EQUIPAMENTOS PARA LABORATORIO LTDA', '0628999390089', 31030010, 'CONSELHEIRO LAFAIETE', '808', 'SAGRADA FAMILIA', 'Belo Horizonte', 'MG', 'Brasil', '97.510.846/0001-03', 1, 1, '2022-12-27 14:04:29', '2022-12-27 14:04:29', NULL),
(85, 'MOREIRA E MOREIRA PNEUS LTDA', 'MOREIRA E MOREIRA PNEUS LTDA', '0017980580036', 35680488, 'LUZIA GONCALVES NOGUEIRA', '263', 'ELDORADO', 'Itaúna', 'MG', 'Brasil', '13.903.006/0001-10', 1, 1, '2022-12-27 14:04:47', '2022-12-27 14:04:47', NULL),
(86, 'JOSE ED', 'JOSE EDSON SOARES DE SOUSA', '145688261110', 3924045, 'JORGE GOMES', '92', 'JD. BRASILIA', 'São Paulo', 'SP', 'Brasil', '07.218.946/0001-78', 1, 1, '2022-12-27 14:05:11', '2022-12-27 14:05:11', NULL),
(87, 'MARPLAST INDUSTRIAL', 'MARPLAST INDUSTRIAL COMERCIAL E SERVICOS EM PLASTICOS LTDA', '331075654110', 8900000, 'MUNICIPAL JÚLIO LERÁRIO', '458', 'LAMBARI', 'Guararema', 'SP', 'Brasil', '04.346.297/0002-83', 1, 1, '2022-12-27 14:06:02', '2022-12-27 14:06:02', NULL),
(88, 'VERTEX', 'VERTEX INDUSTRIA E COMERCIO DE EMBALAGENS LTDA', '0628636830043', 35670000, 'DAS AZALEIAS', '340', 'DISTRITO INDUSTRIAL', 'Mateus Leme', 'MG', 'Brasil', '71.411.011/0001-02', 1, 1, '2022-12-27 14:06:17', '2022-12-27 14:06:17', NULL),
(89, 'DELLTA EQUIPAMENTOS', 'DELLTA EQUIPAMENTOS PARA LABORATORIO LTDA', '0628999390089', 31030010, 'CONSELHEIRO LAFAIETE', '808', 'SAGRADA FAMILIA', 'Belo Horizonte', 'MG', 'Brasil', '97.510.846/0001-03', 1, 1, '2022-12-27 14:06:44', '2022-12-27 14:06:44', NULL),
(90, 'PROMINENT', 'PROMINENT BRASIL LTDA', '635205573110', 9672070, 'Rua Alfredo Dumont Villares', '115', 'Taboao', 'São Bernardo do Campo', 'SP', 'Brasil', '38.875.381/0001-25', 1, 1, '2022-12-27 14:07:13', '2022-12-27 14:07:13', NULL),
(91, 'TAMBASA ATACADISTAS', 'TECIDOS E ARMARINHOS MIGUEL BARTOLOMEU S/A', '1860057420087', 32060514, 'MUNICIPAL MANOEL JACINTO COELHO JR', 'S/N', 'TAPERA', 'Contagem', 'MG', 'Brasil', '17.359.233/0001-88', 1, 1, '2022-12-27 14:07:35', '2022-12-27 14:07:35', NULL),
(92, 'TAMBASA ATACADISTAS', 'TECIDOS E ARMARINHOS MIGUEL BARTOLOMEU S/A', '1860057420087', 32060514, 'MUNICIPAL MANOEL JACINTO COELHO JR', 'S/N', 'TAPERA', 'Contagem', 'MG', 'Brasil', '17.359.233/0001-88', 1, 1, '2022-12-27 14:07:57', '2022-12-27 14:07:57', NULL),
(93, 'QUIMICA MODERNA', 'QUIMICA MODERNA INDUSTRIA E COMERCIO EIRELI', '206166301115', 6412080, 'TITICACA', '813', 'JARDIM REGINA ALICE', 'Barueri', 'SP', 'Brasil', '16.482.161/0001-07', 1, 1, '2022-12-27 14:08:18', '2022-12-27 14:08:18', NULL),
(94, 'AXCHEM BRASIL', 'AXCHEM BRASIL INDUSTRIA QUIMICA LTDA', '256190704', 89066300, 'FREDERICO JENSEN', '200', 'ITOUPAVAZINHA', 'Blumenau', 'SC', 'Brasil', '12.344.954/0001-09', 1, 1, '2022-12-27 14:08:31', '2022-12-27 14:08:31', NULL),
(95, 'ROCA BRASIL', 'ROCA SANITARIOS BRASIL LTDA', '0020867780061', 33040230, 'JOSE CALIXTO', '410', 'VILA OLGA', 'Santa Luzia', 'MG', 'Brasil', '75.801.902/0025-01', 1, 1, '2022-12-27 14:08:53', '2022-12-27 14:08:53', NULL),
(96, 'SÃO MARCOS BALANÇAS', 'MARCOS ANTONIO DE LIMA MOREIRA 10685777626', '0025657370023', 35661216, 'ANTONIO ROCHA', '771', 'DOM BOSCO', 'Pará de Minas', 'MG', 'Brasil', '22.542.712/0001-75', 1, 1, '2022-12-27 14:12:09', '2022-12-27 14:12:09', NULL),
(97, 'CENTRO AUTOMOTIVO N.SENHORA APARECIDA', 'CENTRO AUTOMOTIVO N. SENHORA APARECIDA LTDA', '0035601890005', 35680074, 'LEAO JOSE', '220', 'VILA TAVARES', 'Itaúna', 'MG', 'Brasil', '35.066.044/0001-07', 1, 1, '2022-12-27 14:12:31', '2022-12-27 14:12:31', NULL),
(98, 'DCE ELETRICA', 'DIONATHAN RIBEIRO DA SILVA 07706912698', '0027985710043', 35681159, 'SILVA JARDIM', '782', 'UNIVERSITARIO', 'Itaúna', 'MG', 'Brasil', '25.243.131/0001-20', 1, 1, '2022-12-27 14:13:00', '2022-12-27 14:13:00', NULL),
(99, 'CETRO SOLUCOES', 'CETRO SOLUCOES EM EMBALAGENS EIRELI', '209464711110', 17052080, 'NEWTON PRADO', '8-30', 'JARDIM ANA LUCIA', 'Bauru', 'SP', 'Brasil', '15.287.545/0001-06', 1, 1, '2022-12-27 14:20:05', '2022-12-27 14:20:05', NULL),
(100, 'DPE OPERADOR LOGISTICO', 'DPE OPERADOR LOGISTICO EIRELI', '0026933000044', 35680387, 'TUPINAMBAS', '84', 'PIEDADE', 'Itaúna', 'MG', 'Brasil', '08.723.608/0001-56', 1, 1, '2022-12-27 14:20:33', '2022-12-27 14:20:33', NULL),
(101, 'SELPACK', 'SELPACK INDUSTRIA E COMERCIO DE PLASTICOS LTDA', '165304663115', 13478724, 'DO MECANICO', '46', 'JARDIM WERNER PLAAS', 'Americana', 'SP', 'Brasil', '04.299.324/0001-23', 1, 1, '2022-12-27 14:20:43', '2022-12-27 14:20:43', NULL),
(102, 'MINERACAO USIMINAS', 'MINERACAO USIMINAS S.A.', '0016101770311', 35685000, 'SAMAMBAIA', 'S/N', 'ZONA RURAL', 'Itatiaiuçu', 'MG', 'Brasil', '12.056.613/0004-72', 1, 1, '2022-12-27 14:21:24', '2022-12-27 14:21:24', NULL),
(103, 'NEOBETEL', 'NEOBETEL EPI, EQUIPAMENTOS DE PROTECAO INDIVIDUAL LTDA', '0034319640039', 32681148, 'ALEXANDRIA', '53', 'DISTRITO INDUSTRIAL PAULO CAMILO NORTE', 'Betim', 'MG', 'Brasil', '25.464.260/0005-72', 1, 1, '2022-12-27 14:21:39', '2022-12-27 14:21:39', NULL),
(104, 'INCOPLAS', 'INCOPLAS COMERCIO E DISTRIBUIDORA LTDA', '0031206980036', 31872800, 'DO SANATORIO', '160', 'GRANJA WERNECK', 'Belo Horizonte', 'MG', 'Brasil', '08.283.097/0001-07', 1, 1, '2022-12-27 14:21:55', '2022-12-27 14:21:55', NULL),
(105, 'NERIO PEREIRA DE FARIA', 'NERIO PEREIRA DE FARIA', '3386648160094', 35680329, 'SANTANA', '58', 'GRACAS', 'Itaúna', 'MG', 'Brasil', '01.802.638/0001-09', 1, 1, '2022-12-27 14:25:45', '2022-12-27 14:25:45', NULL),
(106, 'PLASTSOL DISTRIBUIDORA DE EMBALAGENS DESCARTAVEIS', 'J J M V COMERCIO DE EMBALAGENS LTDA', '0038473520092', 35680045, 'ZEZE LIMA', '698', 'CENTRO', 'Itaúna', 'MG', 'Brasil', '38.660.405/0001-29', 1, 1, '2022-12-27 14:25:58', '2022-12-27 14:25:58', NULL),
(107, 'SAFM MINERACAO LTDA', 'SAFM MINERACAO LTDA', '0010851250025', 35458000, 'RETIRO NOVO', 'S/N', 'ZONA RURAL', 'Itabirito', 'MG', 'Brasil', '09.325.670/0002-33', 1, 1, '2022-12-27 14:26:08', '2022-12-27 14:26:08', NULL),
(108, 'DND QUIMICA EIRELI', 'DND - QUIMICA LTDA', '205070045113', 14860000, 'MARGINAL GIOVANI MARCARI', '1300', 'DISTRITO INDUSTRIAL', 'Barrinha', 'SP', 'Brasil', '08.672.606/0001-85', 1, 1, '2022-12-27 14:28:47', '2022-12-27 14:28:47', NULL),
(109, 'CADIPECAS DISTRIBUIDORA DE AUTO PECAS LTDA', 'CADIPECAS DISTRIBUIDORA DE AUTO PECAS LTDA', '0622923760068', 31155610, 'TENENTE SENA', '215', 'PALMARES', 'Belo Horizonte', 'MG', 'Brasil', '06.221.920/0001-16', 1, 1, '2022-12-27 14:29:06', '2022-12-27 14:29:06', NULL),
(110, 'HORIZON PLASTICOS COMERCIO E INDUSTRIA LTDA', 'HORIZON PLASTICOS COMERCIO E INDUSTRIA LTDA', '0040571970028', 30692662, 'JACARANDA', '173', 'TIROL', 'Belo Horizonte', 'MG', 'Brasil', '42.112.109/0001-60', 1, 1, '2022-12-27 14:29:25', '2022-12-27 14:29:25', NULL),
(111, 'PITANGUI TRANSPORTES E LOGISTICA LTDA', 'PITANGUI TRANSPORTES E LOGISTICA LTDA', '336727678113', 7222010, 'PATOS', '1015', 'CIDADE INDUSTRIAL SATELITE DE SAO PAULO', 'Guarulhos', 'SP', 'Brasil', '01.953.950/0001-01', 1, 1, '2022-12-27 14:30:04', '2022-12-27 14:30:04', NULL),
(112, 'EMEC BRASIL SISTEMAS DE TRATAMENTO DE AGUA LTDA', 'EMEC BRASIL SISTEMAS DE TRATAMENTO DE AGUA LTDA', '635448740111', 9850090, 'WADIA JAFET ASSAD', '179', 'DOS CASAS', 'São Bernardo do Campo', 'SP', 'Brasil', '04.196.290/0001-41', 1, 1, '2022-12-27 14:30:19', '2022-12-27 14:30:19', NULL),
(113, 'MAGAZINE LUIZA S/A', 'MAGAZINE LUIZA S/A', '0402992109650', 32183680, 'WILSON TAVARES RIBEIRO', '1400 B', 'CHACARAS REUNIDAS SANTA TEREZINHA', 'Contagem', 'MG', 'Brasil', '47.960.950/0913-30', 1, 1, '2022-12-27 14:30:42', '2022-12-27 14:30:42', NULL),
(114, 'DIONATHAN RIBEIRO DA SILVA', 'DIONATHAN RIBEIRO DA SILVA 07706912698', '0027985710043', 35681159, 'SILVA JARDIM', '782', 'UNIVERSITARIO', 'Itaúna', 'MG', 'Brasil', '25.243.131/0001-20', 1, 1, '2022-12-27 14:31:23', '2022-12-27 14:31:23', NULL),
(115, 'COMPANHIA BIOCHEMICALS DO BRASIL', 'COMPANHIA BIOCHEMICALS DO BRASIL', '278393615110', 6710700, 'ADIB AUADA', '35', 'JARDIM LAMBRETA', 'Cotia', 'SP', 'Brasil', '21.539.359/0001-01', 1, 1, '2022-12-27 14:31:38', '2022-12-27 14:31:38', NULL),
(116, 'GR INDUSTRIA E COMERCIO DE PRODUTOS QUIMICOS S.A', 'GR INDUSTRIA E COMERCIO DE PRODUTOS QUIMICOS S.A', '0029361510169', 36407380, 'BR-040', '23110', 'SANTA TEREZINHA', 'Conselheiro Lafaiete', 'MG', 'Brasil', '03.157.268/0003-91', 1, 1, '2022-12-27 14:31:52', '2022-12-27 14:31:52', NULL),
(117, 'MILAN EQUIPAMENTOS', 'MILAN EQUIPAMENTOS CIENTIFICOS LTDA', '1030150305', 83402090, 'JOSE BELEM', '265', 'JARDIM CARVALHO', 'Colombo', 'PR', 'Brasil', '75.121.434/0001-49', 1, 1, '2022-12-27 14:33:45', '2022-12-27 14:33:45', NULL),
(118, 'SMART PRODUTOS QUIMICOS LTDA', 'SMART PRODUTOS QUIMICOS LTDA', '310289966115', 14406100, 'ALBERTO PULICANO', '3201', 'DISTRITO INDUSTRIAL ANTONIO DELLA - TORRE', 'Franca', 'SP', 'Brasil', '13.469.470/0001-40', 1, 1, '2022-12-27 14:35:27', '2022-12-27 14:35:27', NULL),
(119, 'PROMA BRASIL AUTOMOTIVA JUATUBA', 'PROMA BRASIL AUTOMOTIVA LTDA', '1869118030192', 35675000, 'BR 262 KM 373', 'KM 373', 'DISTRITO INDUSTRIAL III', 'Juatuba', 'MG', 'Brasil', '00.353.808/0002-33', 1, 1, '2022-12-27 14:35:55', '2022-12-27 14:35:55', NULL),
(120, 'ESPECIAL QUIMICA', 'ESPECIAL QUIMICA SERVICOS COMERCIO IMPORTACAO E EXPORTACAO LTDA', '414006472113', 12760000, 'FIORI BIONDI', 'S/N', 'PINHEIROS', 'Lavrinhas', 'SP', 'Brasil', '08.552.251/0001-90', 1, 1, '2022-12-27 14:36:29', '2022-12-27 14:36:29', NULL),
(121, 'UNIVERSAL BATERIAS E FREIOS', 'LDL BATERIAS LTDA', '1862870520010', 32310210, 'JOSE FARIA DA ROCHA', '5578', 'CID JARDIM ELDORADO', 'Contagem', 'MG', 'Brasil', '06.219.955/0001-10', 1, 1, '2022-12-27 14:37:49', '2022-12-27 14:37:49', NULL),
(122, 'PROJESAN WATER & CO.', 'PROJESAN SANEAMENTO AMBIENTAL LTDA', '252097777', 89117455, 'VIDAL FLAVIO DIAS', '635', 'BELCHIOR BAIXO', 'Gaspar', 'SC', 'Brasil', '80.696.479/0001-81', 1, 1, '2022-12-27 14:38:09', '2022-12-27 14:38:09', NULL),
(123, 'CRP TECNOLOGIA', 'CRP SOLUCOES EM TECNOLOGIA LTDA', '0027994240054', 35670000, 'PADRE VILACA', '836', 'NOSSA SENHORA DO ROSARIO', 'Mateus Leme', 'MG', 'Brasil', '25.253.573/0001-58', 1, 1, '2022-12-27 14:38:22', '2022-12-27 14:38:22', NULL),
(124, 'MEDPLAS-SAUDE COMERCIO E DISTRIBUIDORA LTDA', 'MEDPLAS-SAUDE COMERCIO E DISTRIBUIDORA LTDA', '0623406420035', 30550690, 'TAPIRAPECO', '163', 'SALGADO FILHO', 'Belo Horizonte', 'MG', 'Brasil', '07.293.089/0001-70', 1, 1, '2022-12-27 14:38:41', '2022-12-27 14:38:41', NULL),
(125, 'ARTNOR - ARATROP NORDESTE', 'ART-NOR ARATROP NORDESTE INDUSTRIAL, COMERCIAL, IMPORTADORA E EXPORTADORA LTDA.', '241026377', 57820000, 'G, GLEBA A', 'S/N', 'NUCLEO INDUSTRIAL', 'Murici', 'AL', 'Brasil', '05.382.505/0001-81', 1, 1, '2022-12-27 14:39:47', '2022-12-27 14:39:47', NULL),
(126, 'GREEN COMERCIO DE PRODUTOS QUIMICOS LTDA', 'GREEN COMERCIO DE PRODUTOS QUIMICOS LTDA', '9079429373', 82305100, 'CURITIBA PONTA GROSSA BR-277', '3834', 'ORLEANS', 'Curitiba', 'PR', 'Brasil', '30.365.507/0001-00', 1, 1, '2022-12-27 14:40:08', '2022-12-27 14:40:08', NULL),
(127, 'ETHANOL QUIMICOS BRASIL', 'ETHANOL QUIMICOS BRASIL SLU LTDA', '399049551111', 14680000, 'ALBUQUERQUE LINS', '510', 'CENTRO', 'Jardinópolis', 'SP', 'Brasil', '01.678.475/0001-02', 1, 1, '2022-12-27 14:40:59', '2022-12-27 14:40:59', NULL),
(128, 'FERREIRA TRANSPORTES E SOLUCOES LOGISTICAS LTDA', 'FERREIRA TRANSPORTES E SOLUCOES LOGISTICAS LTDA', '0039524020033', 35680387, 'TUPINAMBAS', '94', 'PIEDADE', 'Itaúna', 'MG', 'Brasil', '40.604.785/0001-26', 1, 1, '2022-12-27 14:41:21', '2022-12-27 14:41:21', NULL),
(129, 'EDITORA QD LTDA', 'EDITORA QD LTDA', '109664357112', 2042011, 'LEONCIO DE MAGALHAES', '1289', 'JARDIM SAO PAULO(ZONA NORTE)', 'São Paulo', 'SP', 'Brasil', '47.880.091/0001-60', 1, 1, '2022-12-27 14:41:44', '2022-12-27 14:41:44', NULL),
(130, 'LUIDAR TINTAS', 'LUIDAR TINTAS LTDA', '0515206390381', 35680346, 'JOVE SOARES', '1240', 'GRACAS', 'Itaúna', 'MG', 'Brasil', '22.397.806/0004-40', 1, 1, '2022-12-27 14:42:17', '2022-12-27 14:42:17', NULL),
(131, 'TECIDOS E ARMARINHOS MIGUEL BARTOLOMEU S/A', 'TECIDOS E ARMARINHOS MIGUEL BARTOLOMEU S/A', '1860057420087', 32060514, 'MUNICIPAL MANOEL JACINTO COELHO JR', 'S/N', 'TAPERA', 'Contagem', 'MG', 'Brasil', '17.359.233/0001-88', 1, 1, '2022-12-27 14:42:43', '2022-12-27 14:42:43', NULL),
(132, 'JL PNEUS E ACESSORIOS LTDA', 'JL PNEUS E ACESSORIOS LTDA', '3388618460075', 35681159, 'SILVA JARDIM', '648', 'UNIVERSITARIO', 'Itaúna', 'MG', 'Brasil', '71.385.199/0001-61', 1, 1, '2022-12-27 14:43:04', '2022-12-27 14:43:04', NULL),
(133, 'VM EMBALAGENS', 'VM COMERCIO DE EMBALAGENS E REPRESENTACOES LTDA', '379446564117', 8593470, 'PRESIDENTE TANCREDO NEVES', '154', 'JARDIM HORTO DO IPE', 'Itaquaquecetuba', 'SP', 'Brasil', '40.776.110/0001-64', 1, 1, '2022-12-27 14:43:50', '2022-12-27 14:43:50', NULL),
(134, 'FORMULA ZERO', 'FORMULA ZERO LTDA', '0041777880033', 30535532, 'DOS ESPORTES', '720', 'CORACAO EUCARISTICO', 'Belo Horizonte', 'MG', 'Brasil', '43.618.986/0001-70', 1, 1, '2022-12-27 14:44:03', '2022-12-27 14:44:03', NULL),
(135, 'ALFA EMBALAGENS', 'GILSON MARTINS DA ROCHA LTDA', '0032505820015', 30525160, 'JOAO ALPHONSUS', '120', 'SANTA MARIA', 'Belo Horizonte', 'MG', 'Brasil', '31.162.475/0001-08', 1, 1, '2022-12-27 14:44:11', '2022-12-27 14:44:11', NULL),
(136, 'QGS - QUIMICA DO BRASIL LTDA', 'QGS - QUIMICA DO BRASIL LTDA', '1320067554', 93233100, 'RS-118', '6730', 'PASSO DE SAPUCAIA', 'Sapucaia do Sul', 'RS', 'Brasil', '93.284.131/0001-29', 1, 1, '2022-12-27 14:44:20', '2022-12-27 14:44:20', NULL),
(137, 'PRIME LACRES', 'PRIME LACRES BRASIL EIRELI', '147965095117', 2401400, 'VOLUNTARIOS DA PATRIA', '4857', 'SANTANA', 'São Paulo', 'SP', 'Brasil', '13.502.938/0001-51', 1, 1, '2022-12-27 14:44:29', '2022-12-27 14:44:29', NULL),
(138, 'COMPRESSORES PAMPULHA', 'COMPRESSORES PAMPULHA INDUSTRIA E COMERCIO LTDA', '0031749660091', 31720300, 'DOUTOR CRISTIANO GUIMARAES', '2795', 'PLANALTO', 'Belo Horizonte', 'MG', 'Brasil', '30.234.050/0001-02', 1, 1, '2022-12-27 14:44:43', '2022-12-27 14:44:43', NULL),
(139, 'AGUAVIVA TECNOLOGIA', 'FELDMAN TECNOLOGIA EIRELI', '9081929235', 82200260, 'ANTONIO CORREA BITTENCOURT', '326', 'AHU', 'Curitiba', 'PR', 'Brasil', '33.294.279/0001-12', 1, 1, '2022-12-27 14:45:31', '2022-12-27 14:45:31', NULL),
(140, 'SRK-HDB', 'S RIKO AUTOMOTIVE HOSE DO BRASIL LTDA', '7407225480000', 35675000, 'MG 050 KM 18,5 LOTE 13', 'S/N', 'D. I. RENATO AZEREDO', 'Juatuba', 'MG', 'Brasil', '02.236.908/0001-24', 1, 1, '2022-12-27 14:54:35', '2022-12-27 14:54:35', NULL),
(141, 'BRASISAL ALIMENTOS LTDA', 'BRASISAL ALIMENTOS LTDA', '200793659', 59623300, 'INDUSTRIAL DEHUEL VIEIRA DINIZ', '5000', 'SANTA JULIA', 'Mossoró', 'RN', 'Brasil', '02.142.031/0002-93', 1, 1, '2022-12-27 14:54:44', '2022-12-27 14:54:44', NULL),
(142, 'NSF PRODUTOS QUIMICOS', 'NSF PRODUTOS QUIMICOS LTDA', '0041017020051', 32654806, 'TRES', '575', 'DISTRITO INDUSTRIAL BANDEIRINHAS', 'Betim', 'MG', 'Brasil', '42.830.362/0001-50', 1, 1, '2022-12-27 14:54:55', '2022-12-27 14:54:55', NULL),
(143, 'GR POLIMEROS COMERCIAL LTDA', 'GR POLIMEROS COMERCIAL LTDA', '235051509114', 12630000, 'TRES', '10', 'EMBAU', 'Cachoeira Paulista', 'SP', 'Brasil', '32.077.431/0001-42', 1, 1, '2022-12-27 14:55:12', '2022-12-27 14:55:12', NULL),
(144, 'GARRA PNEUS', 'MIX PNEUS LTDA', '0010998820369', 32210120, 'JOSE MARIA DE LACERDA', '1900', 'CIDADE INDUSTRIAL', 'Contagem', 'MG', 'Brasil', '10.482.611/0004-10', 1, 1, '2022-12-27 14:55:47', '2022-12-27 14:55:47', NULL),
(145, 'CENTRO OESTE EPI', 'CENTRO OESTE EQUIPAMENTOS DE PROTECAO INDIVIDUAL LTDA', '0021491120037', 35670000, 'PADRE VILACA', '812', 'NOSSA SENHORA DO ROSARIO', 'Mateus Leme', 'MG', 'Brasil', '18.119.912/0001-42', 1, 1, '2022-12-27 14:57:50', '2022-12-27 14:57:50', NULL),
(146, 'CASA DAS CORTINAS E PERSIANAS', 'LINEA INDUSTRIA E CONFECCOES LTDA', '0673579150080', 32600325, 'AMAZONAS', '1275', 'BRASILEIA', 'Betim', 'MG', 'Brasil', '17.091.422/0001-12', 1, 1, '2022-12-27 14:57:59', '2022-12-27 14:57:59', NULL),
(147, 'CAPE SUDESTE', 'CAPE AGUAS SUDESTE  INDUSTRIA E COMERCIO LTDA', '672158130117', 8686000, 'JORGE BEY MALUF', '2985', 'VILA THEODORO', 'Suzano', 'SP', 'Brasil', '03.138.288/0001-53', 1, 1, '2022-12-27 14:58:09', '2022-12-27 14:58:09', NULL),
(148, 'PLASTSOL DISTRIBUIDORA DE EMBALAGENS DESCARTAVEIS', 'J J M V COMERCIO DE EMBALAGENS LTDA', '0038473520092', 35680045, 'ZEZE LIMA', '698', 'CENTRO', 'Itaúna', 'MG', 'Brasil', '38.660.405/0001-29', 1, 1, '2022-12-27 14:58:21', '2022-12-27 14:58:21', NULL),
(149, 'M CASSAB COMERCIO E INDUSTRIA LTDA', 'M CASSAB COMERCIO E INDUSTRIA LTDA', '400038562110', 13240000, 'MUNICIPAL ALBERTO TOFANIN', '5589', 'PINHAL', 'Jarinu', 'SP', 'Brasil', '49.698.723/0031-10', 1, 1, '2022-12-27 14:58:42', '2022-12-27 14:58:42', NULL),
(150, 'ARBRA COMERCIO & INDUSTRIA DE PLASTICOS LTDA', 'ARBRA COMERCIO & INDUSTRIA DE PLASTICOS LTDA', '0620112630064', 30550060, 'ITANAGE', '77', 'SALGADO FILHO', 'Belo Horizonte', 'MG', 'Brasil', '17.382.714/0001-04', 1, 1, '2022-12-27 14:58:56', '2022-12-27 14:58:56', NULL),
(151, 'SETTORI DO BRASIL INDUSTRIA DE OLEOS VEGETAIS', 'SETTORI DO BRASIL INDUSTRIA DE OLEOS VEGETAIS EIRELI', '1864759040059', 35830000, '1', '1.130', 'BOM JARDIM', 'Jaboticatubas', 'MG', 'Brasil', '21.035.571/0001-31', 1, 1, '2022-12-27 14:59:57', '2022-12-27 14:59:57', NULL),
(152, 'PROLINK', 'PROLINK INDUSTRIA QUIMICA LTDA', '323027830110', 15110000, 'MUNICIPAL GPI 445', 'SN', 'ZONA RURAL', 'Guapiaçu', 'SP', 'Brasil', '01.140.700/0001-44', 1, 1, '2022-12-27 15:00:14', '2022-12-27 15:00:14', NULL),
(153, 'CASALAB', 'CASALAB COMERCIO ATACADISTA DE EQUIPAMENTOS E SUPRIMENTOS LABORATORIAIS LTDA', '0011824450060', 30710270, 'BRASILIA', '272', 'CARLOS PRATES', 'Belo Horizonte', 'MG', 'Brasil', '10.843.341/0001-82', 1, 1, '2022-12-27 15:00:31', '2022-12-27 15:00:31', NULL),
(154, 'GR INDUSTRIA E COMERCIO DE PRODUTOS QUIMICOS S.A', 'GR INDUSTRIA E COMERCIO DE PRODUTOS QUIMICOS S.A', '0029361510169', 36407380, 'BR-040', '23110', 'SANTA TEREZINHA', 'Conselheiro Lafaiete', 'MG', 'Brasil', '03.157.268/0003-91', 1, 1, '2022-12-27 15:01:33', '2022-12-27 15:01:33', NULL),
(155, 'CARBON & CHEMICALS', 'CARBON & CHEMICALS COMERCIO DE PRODUTOS QUIMICOS LTDA', '278376047113', 6705435, 'SAO VICENTE', '1246', 'PARQUE RINCAO', 'Cotia', 'SP', 'Brasil', '17.872.170/0001-69', 1, 1, '2022-12-27 15:01:47', '2022-12-27 15:01:47', NULL),
(156, 'POSTO NEBLINA DOURADA LTDA', 'POSTO NEBLINA DOURADA LTDA', '4075736290021', 35670000, 'JOSE SURDO', '197', 'NOSSA SRA DO ROSARIO', 'Mateus Leme', 'MG', 'Brasil', '25.489.287/0001-96', 1, 1, '2022-12-27 15:02:02', '2022-12-27 15:02:02', NULL),
(157, 'NAKA MIX', 'NAKA MIX LTDA', '0026371370170', 35670000, 'PADRE VILACA', '518', 'CENTRO', 'Mateus Leme', 'MG', 'Brasil', '23.392.022/0002-20', 1, 1, '2022-12-27 15:02:36', '2022-12-27 15:02:36', NULL),
(158, 'CASA DAS BALAS FALEIRO LTDA', 'CASA DAS BALAS FALEIRO LTDA', '0016270610044', 35670000, 'PRESIDENTE TANCREDO NEVES', '26', 'CENTRO', 'Mateus Leme', 'MG', 'Brasil', '12.212.280/0001-80', 1, 1, '2022-12-27 15:02:51', '2022-12-27 15:02:51', NULL),
(159, 'LUGUI PAPELARIA E LANCHONETE', 'LUCAS MARTINS MOREIRA 15487574626', '0038283760017', 35670000, 'MARIA CRISTINA DE FARIA', '486', 'CONSENZA', 'Mateus Leme', 'MG', 'Brasil', '38.311.538/0001-90', 1, 1, '2022-12-27 15:03:04', '2022-12-27 15:03:04', NULL),
(160, 'DROGARIA E PERFUMARIA PADRE VILACA LTDA', 'DROGARIA E PERFUMARIA PADRE VILACA LTDA', '4079403220006', 35670000, 'PADRE VILACA', '1501', 'N S DO ROSARIO', 'Mateus Leme', 'MG', 'Brasil', '00.751.770/0001-76', 1, 1, '2022-12-27 15:03:28', '2022-12-27 15:03:28', NULL),
(161, 'ELETROFER', 'VPS SUPRIMENTOS INDUSTRIAIS EIRELI', '798054280112', 18055131, 'DOUTOR AMERICO FIGUEIREDO', '310-1', 'JARDIM SIMUS', 'Sorocaba', 'SP', 'Brasil', '12.606.132/0001-40', 1, 1, '2022-12-27 15:03:47', '2022-12-27 15:03:47', NULL),
(162, 'MANUSHOP', 'RAFAELA BELLARMINO MENDES 45305776864', '519081793117', 13920000, 'ANTONIA SILVA SPAGIARI', '25', 'JARDIM ANDRADE', 'Pedreira', 'SP', 'Brasil', '32.374.891/0001-32', 1, 1, '2022-12-27 15:03:57', '2022-12-27 15:03:57', NULL),
(163, 'CACAU SHOW', 'LIGIA MACIEL DE MENEZES', '0031884170153', 35670000, 'GETULIO VARGAS', '138', 'CENTRO', 'Mateus Leme', 'MG', 'Brasil', '30.404.718/0002-95', 1, 1, '2022-12-27 15:04:13', '2022-12-27 15:04:13', NULL),
(164, 'EBA COMERCIO LTDA', 'EBA COMERCIO LTDA', '0040449960030', 30160906, 'DA BAHIA', '1148', 'CENTRO', 'Belo Horizonte', 'MG', 'Brasil', '41.910.412/0001-46', 1, 1, '2022-12-27 15:04:26', '2022-12-27 15:04:26', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_provider_contacts`
--

CREATE TABLE `sys_provider_contacts` (
  `id_provider_contact` int(10) UNSIGNED NOT NULL,
  `provider_contact_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `provider_contact_email` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `provider_contact_phone` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `provider_contact_main` int(11) NOT NULL,
  `provider_contact_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `id_provider` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_provider_contacts`
--

INSERT INTO `sys_provider_contacts` (`id_provider_contact`, `provider_contact_name`, `provider_contact_email`, `provider_contact_phone`, `provider_contact_main`, `provider_contact_description`, `created_by`, `id_provider`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Larissa (Vendedor)', 'comercial@avanex.com.br', '(49) 99816-1448', 0, 'Vendedor', 1, 2, '2022-12-27 11:58:33', '2022-12-27 11:58:33', NULL),
(2, 'Fernanda (Vendedor)', 'fernanda.salles@bauminas.com.br', '(32) 99991-0864', 1, 'Vendedor', 1, 4, '2022-12-27 12:01:47', '2022-12-27 12:01:47', NULL),
(3, 'Camila (Vendedor)', 'comercial1@tassimin.com.br', '(31) 98477-1806', 1, 'Vendedor', 1, 6, '2022-12-27 12:05:12', '2022-12-27 12:05:12', NULL),
(4, 'Mayara (Vendedor)', 'mayara@cosmoquimica.com.br', '(11) 47724-900_', 1, 'VENDEDOR', 1, 7, '2022-12-27 12:07:27', '2022-12-27 12:07:27', NULL),
(5, 'Danilo (Vendedor)', 'danilo.pegoraro@kemira.com_', '(11) 97126-2880', 1, 'Vendedor', 1, 8, '2022-12-27 12:12:11', '2022-12-27 12:12:11', NULL),
(6, 'Mayara (Vendedor)', 'vendas@tratho.com.br', '(11) 25003-212_', 1, 'Vendedor', 1, 9, '2022-12-27 12:15:21', '2022-12-27 12:15:21', NULL),
(7, 'Luciano (Vendedor)', 'luciano.goncalves@manuchar.com.br_', '(21) 21061-373_', 1, 'Vendedor', 1, 12, '2022-12-27 12:17:28', '2022-12-27 12:17:28', NULL),
(8, 'Aldo (Vendedor)', 'aldo@btcdobrasil.com.br', '(47) 99822-026_', 1, 'Vendedor', 1, 13, '2022-12-27 12:18:56', '2022-12-27 12:18:56', NULL),
(9, 'Gustavo (Frete)', 'expressogeraldoribei@rogmail.com_', '(37) 99967-6461', 1, 'Vendedor', 1, 14, '2022-12-27 12:19:47', '2022-12-27 12:19:47', NULL),
(10, 'Fabiana (Vendedor)', 'bellamassa00@gmail.com', '(37) 32424-061_', 1, 'Vendedor', 1, 16, '2022-12-27 12:22:18', '2022-12-27 12:22:18', NULL),
(11, 'Alex Sander (Faturamento)', 'postosp@ggc.com', '(37) 32412-951_', 1, 'Vendedor', 1, 17, '2022-12-27 12:23:08', '2022-12-27 12:23:08', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_budgets`
--

CREATE TABLE `sys_purchase_budgets` (
  `id_purchase_budget` int(10) UNSIGNED NOT NULL,
  `id_purchase_request` int(10) UNSIGNED NOT NULL,
  `id_provider` int(10) UNSIGNED NOT NULL,
  `id_shipping` int(10) UNSIGNED NOT NULL,
  `purchase_budget_deliverytime` int(10) UNSIGNED NOT NULL,
  `purchase_budget_maxdate` datetime NOT NULL,
  `purchase_budget_shippingprice` double(7,2) NOT NULL,
  `purchase_budget_paymentterm` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_budget_pix_key` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_budget_paymentmethod` int(11) NOT NULL,
  `purchase_budget_paymentbank` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_budget_paymentagency` int(10) UNSIGNED DEFAULT NULL,
  `purchase_budget_paymentaccount` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_budget_approvedby` int(11) DEFAULT NULL,
  `purchase_budget_approved` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_budgets`
--

INSERT INTO `sys_purchase_budgets` (`id_purchase_budget`, `id_purchase_request`, `id_provider`, `id_shipping`, `purchase_budget_deliverytime`, `purchase_budget_maxdate`, `purchase_budget_shippingprice`, `purchase_budget_paymentterm`, `purchase_budget_pix_key`, `purchase_budget_paymentmethod`, `purchase_budget_paymentbank`, `purchase_budget_paymentagency`, `purchase_budget_paymentaccount`, `purchase_budget_approvedby`, `purchase_budget_approved`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 10, 2, 10, '2022-12-31 00:00:00', 50.00, '10/20/30', NULL, 2, NULL, NULL, NULL, 1, 1, '2022-12-30 11:20:07', '2022-12-30 11:20:34', NULL),
(2, 1, 13, 3, 10, '2022-12-31 00:00:00', 50.00, '10/20/30', NULL, 2, NULL, NULL, NULL, 1, 0, '2022-12-30 11:20:07', '2022-12-30 11:20:34', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_budget_products`
--

CREATE TABLE `sys_purchase_budget_products` (
  `id_purchase_budget_products` int(10) UNSIGNED NOT NULL,
  `id_purchase_budget` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `budget_product_price` double(24,4) NOT NULL,
  `budget_product_qty` double(14,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_budget_products`
--

INSERT INTO `sys_purchase_budget_products` (`id_purchase_budget_products`, `id_purchase_budget`, `id_product`, `budget_product_price`, `budget_product_qty`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 12.5000, 10.0000, NULL, NULL, NULL),
(2, 2, 2, 13.5000, 10.0000, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_invoice`
--

CREATE TABLE `sys_purchase_invoice` (
  `id_purchase_invoice` int(10) UNSIGNED NOT NULL,
  `id_purchase_order` int(10) UNSIGNED NOT NULL,
  `id_provider` int(10) UNSIGNED NOT NULL,
  `id_shipping` int(10) UNSIGNED NOT NULL,
  `purchase_invoice_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_serie` int(11) NOT NULL,
  `purchase_invoice_access_key` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_auth_protocol` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_nature` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_emission_date` datetime NOT NULL,
  `purchase_invoice_exit_date` datetime NOT NULL,
  `purchase_invoice_exit_hour` time NOT NULL,
  `purchase_invoice_bc_icms` double(28,6) NOT NULL,
  `purchase_invoice_val_icms` double(28,6) NOT NULL,
  `purchase_invoice_bc_icms_st` double(28,6) NOT NULL,
  `purchase_invoice_val_icms_st` double(28,6) NOT NULL,
  `purchase_invoice_total_products` double(28,6) NOT NULL,
  `purchase_invoice_shipping_price` double(28,6) NOT NULL,
  `purchase_invoice_security_price` double(28,6) NOT NULL,
  `purchase_invoice_discount` double(28,6) NOT NULL,
  `purchase_invoice_val_ipi` double(28,6) NOT NULL,
  `purchase_invoice_total` double(28,6) NOT NULL,
  `purchase_invoice_expenses` double(28,6) NOT NULL,
  `purchase_invoice_type_shipping` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_antt` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_invoice_vehicle_plate` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_invoice_volume` int(11) NOT NULL,
  `purchase_invoice_species` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_invoice_gross_weight` double(24,2) NOT NULL,
  `purchase_invoice_liquid_weight` double(24,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_invoice`
--

INSERT INTO `sys_purchase_invoice` (`id_purchase_invoice`, `id_purchase_order`, `id_provider`, `id_shipping`, `purchase_invoice_number`, `purchase_invoice_serie`, `purchase_invoice_access_key`, `purchase_invoice_auth_protocol`, `purchase_invoice_nature`, `purchase_invoice_emission_date`, `purchase_invoice_exit_date`, `purchase_invoice_exit_hour`, `purchase_invoice_bc_icms`, `purchase_invoice_val_icms`, `purchase_invoice_bc_icms_st`, `purchase_invoice_val_icms_st`, `purchase_invoice_total_products`, `purchase_invoice_shipping_price`, `purchase_invoice_security_price`, `purchase_invoice_discount`, `purchase_invoice_val_ipi`, `purchase_invoice_total`, `purchase_invoice_expenses`, `purchase_invoice_type_shipping`, `purchase_invoice_antt`, `purchase_invoice_vehicle_plate`, `purchase_invoice_volume`, `purchase_invoice_species`, `purchase_invoice_gross_weight`, `purchase_invoice_liquid_weight`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 10, 2, '02321', 1, '1203913810938103981309183109381', '190381903813901839', 'COMPRA', '2022-12-30 00:00:00', '2022-12-30 00:00:00', '08:21:00', 0.000000, 0.000000, 0.000000, 0.000000, 125.000000, 50.000000, 0.000000, 0.000000, 0.000000, 175.000000, 0.000000, '0-Rem (CIF)', '238', '829034', 9809, '284', 349.00, 10.00, '2022-12-30 11:27:22', '2022-12-30 11:27:22', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_invoice_products`
--

CREATE TABLE `sys_purchase_invoice_products` (
  `id_purchase_invoice_product` int(10) UNSIGNED NOT NULL,
  `id_purchase_invoice` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `id_product_batch` int(10) UNSIGNED NOT NULL,
  `purchase_invoice_product_total` double(28,6) NOT NULL,
  `purchase_invoice_product_qty` double(28,6) NOT NULL,
  `purchase_invoice_product_price` double(28,6) NOT NULL,
  `purchase_invoice_product_ncmsh` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_product_cst` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_product_cfop` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_invoice_product_alq_ipi` double(28,6) NOT NULL,
  `purchase_invoice_product_bcicms` double(28,6) NOT NULL,
  `purchase_invoice_product_alq_icms` double(28,6) NOT NULL,
  `purchase_invoice_product_val_icms` double(28,6) NOT NULL,
  `purchase_invoice_product_bcicms_st` double(28,6) NOT NULL,
  `purchase_invoice_product_alq_icms_st` double(28,6) NOT NULL,
  `purchase_invoice_product_val_icms_st` double(28,6) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_invoice_products`
--

INSERT INTO `sys_purchase_invoice_products` (`id_purchase_invoice_product`, `id_purchase_invoice`, `id_product`, `id_product_batch`, `purchase_invoice_product_total`, `purchase_invoice_product_qty`, `purchase_invoice_product_price`, `purchase_invoice_product_ncmsh`, `purchase_invoice_product_cst`, `purchase_invoice_product_cfop`, `purchase_invoice_product_alq_ipi`, `purchase_invoice_product_bcicms`, `purchase_invoice_product_alq_icms`, `purchase_invoice_product_val_icms`, `purchase_invoice_product_bcicms_st`, `purchase_invoice_product_alq_icms_st`, `purchase_invoice_product_val_icms_st`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 125.000000, 10.000000, 12.500000, '12313212', '12318', '123981', 0.000000, 0.000000, 0.000000, 0.000000, 0.000000, 0.000000, 0.000000, '2022-12-30 11:27:22', '2022-12-30 11:27:22', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_orders`
--

CREATE TABLE `sys_purchase_orders` (
  `id_purchase_order` int(10) UNSIGNED NOT NULL,
  `id_purchase_request` int(10) UNSIGNED NOT NULL,
  `id_purchase_budget` int(10) UNSIGNED NOT NULL,
  `id_status` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `purchase_order_justify` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_order_discount` double(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_orders`
--

INSERT INTO `sys_purchase_orders` (`id_purchase_order`, `id_purchase_request`, `id_purchase_budget`, `id_status`, `created_at`, `updated_at`, `deleted_at`, `purchase_order_justify`, `purchase_order_discount`) VALUES
(1, 1, 1, 5, '2022-12-30 11:20:34', '2022-12-30 11:27:22', NULL, NULL, 0.00);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_order_payments`
--

CREATE TABLE `sys_purchase_order_payments` (
  `id_purchase_order_payment` int(10) UNSIGNED NOT NULL,
  `id_purchase_order` int(10) UNSIGNED NOT NULL,
  `purchase_order_payment_number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_order_payment_value` double(10,2) NOT NULL,
  `purchase_order_payment_type` int(10) UNSIGNED DEFAULT NULL,
  `purchase_order_payment_user_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_order_payment_date` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_order_payments`
--

INSERT INTO `sys_purchase_order_payments` (`id_purchase_order_payment`, `id_purchase_order`, `purchase_order_payment_number`, `purchase_order_payment_value`, `purchase_order_payment_type`, `purchase_order_payment_user_name`, `purchase_order_payment_date`, `created_at`, `updated_at`) VALUES
(1, 1, '41.666666666666664', 41.67, NULL, NULL, '2023-01-10 00:00:00', '2022-12-30 11:21:04', '2022-12-30 11:21:04'),
(2, 1, '41.666666666666664', 41.67, NULL, NULL, '2023-01-20 00:00:00', '2022-12-30 11:21:04', '2022-12-30 11:21:04'),
(3, 1, '41.666666666666664', 41.67, NULL, NULL, '2023-01-30 00:00:00', '2022-12-30 11:21:04', '2022-12-30 11:21:04');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_reasons`
--

CREATE TABLE `sys_purchase_reasons` (
  `id_purchase_reason` int(10) UNSIGNED NOT NULL,
  `purchase_reason_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `purchase_reason_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_reasons`
--

INSERT INTO `sys_purchase_reasons` (`id_purchase_reason`, `purchase_reason_name`, `purchase_reason_description`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'REPOSIÇÃO DE ESTOQUE', 'COMPRA PARA REPOSIÇÃO DE ESTOQUE EM NÍVEL CRITICO', 1, '2022-12-30 11:17:13', '2022-12-30 11:17:13', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_requests`
--

CREATE TABLE `sys_purchase_requests` (
  `id_purchase_request` int(10) UNSIGNED NOT NULL,
  `purchase_request_maxdate` datetime NOT NULL,
  `id_stock` int(10) UNSIGNED NOT NULL,
  `purchase_request_buyer` int(10) UNSIGNED NOT NULL,
  `purchase_request_approved_by` int(10) UNSIGNED DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `purchase_request_approved` int(11) DEFAULT NULL,
  `purchase_request_justify_provider` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `purchase_request_status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_purchase_reason` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_requests`
--

INSERT INTO `sys_purchase_requests` (`id_purchase_request`, `purchase_request_maxdate`, `id_stock`, `purchase_request_buyer`, `purchase_request_approved_by`, `created_by`, `purchase_request_approved`, `purchase_request_justify_provider`, `purchase_request_status`, `created_at`, `updated_at`, `deleted_at`, `id_purchase_reason`) VALUES
(1, '2022-12-31 00:00:00', 4, 1, 1, 1, 1, 'SÓ TEM DOIS FORNECEDORES', 6, '2022-12-30 11:18:00', '2022-12-30 11:27:22', NULL, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_purchase_request_products`
--

CREATE TABLE `sys_purchase_request_products` (
  `id_purchase_request_product` int(10) UNSIGNED NOT NULL,
  `purchase_request_product_qty` double(5,2) NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `id_purchase_request` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_purchase_request_products`
--

INSERT INTO `sys_purchase_request_products` (`id_purchase_request_product`, `purchase_request_product_qty`, `id_product`, `id_purchase_request`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 10.00, 2, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_quotations`
--

CREATE TABLE `sys_quotations` (
  `id_quotation` int(10) UNSIGNED NOT NULL,
  `quotation_code` varchar(120) COLLATE utf8_unicode_ci DEFAULT NULL,
  `quotation_date` datetime DEFAULT NULL,
  `quotation_validation_date` datetime DEFAULT NULL,
  `quotation_financial_regime` int(11) DEFAULT NULL,
  `quotation_delivery_method` int(11) DEFAULT NULL,
  `quotation_delivery_time` int(11) DEFAULT NULL,
  `quotation_delivery_price` double(21,6) DEFAULT NULL,
  `quotation_payment_terms` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `quotation_payment_method` int(11) DEFAULT NULL,
  `quotation_payment_discount` double(7,4) DEFAULT NULL,
  `quotation_status` int(11) DEFAULT NULL,
  `quotation_type` int(11) NOT NULL,
  `id_shipping` int(10) UNSIGNED DEFAULT NULL,
  `id_client` int(10) UNSIGNED DEFAULT NULL,
  `id_seller` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_quotations`
--

INSERT INTO `sys_quotations` (`id_quotation`, `quotation_code`, `quotation_date`, `quotation_validation_date`, `quotation_financial_regime`, `quotation_delivery_method`, `quotation_delivery_time`, `quotation_delivery_price`, `quotation_payment_terms`, `quotation_payment_method`, `quotation_payment_discount`, `quotation_status`, `quotation_type`, `id_shipping`, `id_client`, `id_seller`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'NQCV-7DE41361', '2022-12-30 00:00:00', '2022-12-31 00:00:00', 0, 2, 10, 0.000000, '10', 2, 0.0000, 3, 0, 2, 21, 1, '2022-12-30 11:29:40', '2022-12-30 11:33:09', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_quotation_check`
--

CREATE TABLE `sys_quotation_check` (
  `id_quotation_check` int(10) UNSIGNED NOT NULL,
  `quotation_check_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `quotation_check_value` double(21,4) DEFAULT NULL,
  `quotation_check_crossed` int(11) DEFAULT NULL,
  `quotation_check_nominal` int(11) DEFAULT NULL,
  `quotation_check_person_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `quotation_check_maxdate` datetime DEFAULT NULL,
  `id_quotation` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_quotation_products`
--

CREATE TABLE `sys_quotation_products` (
  `id_quotation_product` int(10) UNSIGNED NOT NULL,
  `quotation_product_cest` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `quotation_product_cfop` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `quotation_product_purchase_price` double(21,5) NOT NULL,
  `quotation_product_dilution` double(6,3) NOT NULL,
  `quotation_product_seller_commission` double(6,3) NOT NULL,
  `quotation_product_admin_tax` double(6,3) NOT NULL,
  `quotation_product_packing_price` double(21,5) NOT NULL,
  `quotation_product_expenses` double(21,5) NOT NULL,
  `quotation_product_profit` double(21,5) NOT NULL,
  `quotation_product_profit_percentage` double(6,2) NOT NULL,
  `quotation_product_sale_price` double(21,5) NOT NULL,
  `quotation_product_csosn` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `quotation_product_quantity` double(21,4) NOT NULL,
  `quotation_product_shipping_price` double(21,4) NOT NULL,
  `quotation_product_total_price` double(21,4) NOT NULL,
  `quotation_product_gtin` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `quotation_product_icms` double(21,2) DEFAULT NULL,
  `quotation_product_ipi` double(21,2) DEFAULT NULL,
  `id_product_batch` int(10) UNSIGNED DEFAULT NULL,
  `id_quotation` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_quotation_products`
--

INSERT INTO `sys_quotation_products` (`id_quotation_product`, `quotation_product_cest`, `quotation_product_cfop`, `quotation_product_purchase_price`, `quotation_product_dilution`, `quotation_product_seller_commission`, `quotation_product_admin_tax`, `quotation_product_packing_price`, `quotation_product_expenses`, `quotation_product_profit`, `quotation_product_profit_percentage`, `quotation_product_sale_price`, `quotation_product_csosn`, `quotation_product_quantity`, `quotation_product_shipping_price`, `quotation_product_total_price`, `quotation_product_gtin`, `quotation_product_icms`, `quotation_product_ipi`, `id_product_batch`, `id_quotation`, `id_product`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '2806300', '5101', 13.00000, 0.000, 10.000, 10.000, 10.00000, 0.00000, 23.00000, 19.17, 120.00000, '1231', 10.0000, 50.0000, 97.0000, '21312', 18.00, 0.00, 3, 1, 1, NULL, '2022-12-30 11:42:25', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_routes`
--

CREATE TABLE `sys_routes` (
  `id_route` int(10) UNSIGNED NOT NULL,
  `route` varchar(90) COLLATE utf8_unicode_ci NOT NULL,
  `route_method` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `route_group` varchar(90) COLLATE utf8_unicode_ci NOT NULL,
  `route_name` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
  `route_menu` int(11) NOT NULL,
  `route_menu_class` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `route_menu_group` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `route_menu_icon` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_routes`
--

INSERT INTO `sys_routes` (`id_route`, `route`, `route_method`, `route_group`, `route_name`, `route_menu`, `route_menu_class`, `route_menu_group`, `route_menu_icon`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'all', 'all', 'Todas', 'Todas', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(2, 'bank_accounts.index', 'get', 'Contas Bancarias', 'Listagem', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(3, 'bank_accounts.create', 'get', 'Contas Bancarias', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(4, 'bank_accounts.destroy', 'delete', 'Contas Bancarias', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(5, 'bank_accounts.edit', 'get', 'Contas Bancarias', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(6, 'clients.index', 'get', 'Clientes', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(7, 'clients.create', 'get', 'Clientes', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(8, 'clients.destroy', 'delete', 'Clientes', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(9, 'client_contacts.index', 'get', 'Contatos do Cliente', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(10, 'clients.edit', 'get', 'Clientes', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(11, 'contracts.index', 'get', 'Contratos', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(12, 'contracts.create', 'get', 'Contratos', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(13, 'contracts.newFile', 'post', 'Contratos', 'Adicionar Arquivo', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(14, 'contracts.billings', 'get', 'Contratos', 'Pagamentos', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(15, 'contracts.close', 'post', 'Contratos', 'Fechar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(16, 'contracts.edit', 'get', 'Contratos', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(17, 'cost_center.index', 'get', 'Centro de Custo', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(18, 'cost_center.create', 'get', 'Centro de Custo', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(19, 'cost_center.destroy', 'delete', 'Centro de Custo', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(20, 'cost_center.edit', 'get', 'Centro de Custo', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(21, 'department.index', 'get', 'Departamento', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(22, 'department.create', 'get', 'Departamento', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(23, 'department.delete', 'delete', 'Departamento', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(24, 'department.edit', 'get', 'Departamento', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(25, 'financial.index', 'get', 'Financeiro', 'Visualizar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(26, 'mailModels.edit', 'get', 'Modelo de Email', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(27, 'product_category.index', 'get', 'Categorias', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(28, 'product_category.create', 'get', 'Categorias', 'Cadastrar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(29, 'product_composition.create', 'get', 'Composições', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(30, 'product_patrimony.index', 'get', 'Patrimonio', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(31, 'product_patrimony.edit', 'get', 'Patrimonio', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(32, 'product_type.index', 'get', 'Tipos de Produtos', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(33, 'product_type.create', 'get', 'Tipos de Produtos', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(34, 'product_type.destroy', 'delete', 'Tipos de Produtos', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(35, 'product_type.edit', 'get', 'Tipos de Produtos', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(36, 'production.index', 'get', 'Produção', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(37, 'production.create', 'get', 'Produção', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(38, 'production.viewProduction', 'get', 'Produção', 'Iniciar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(39, 'products.index', 'get', 'Produtos', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(40, 'products.create', 'get', 'Produtos', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(41, 'products.destroy', 'delete', 'Produtos', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(42, 'products.edit', 'get', 'Produtos', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(43, 'provider_rates.index', 'get', 'Avaliar Fornecedores', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(44, 'providers.index', 'get', 'Fornecedores', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(45, 'providers.create', 'get', 'Fornecedores', 'Cadastrar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(46, 'providers.delete', 'delete', 'Fornecedores', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(47, 'providers.edit', 'get', 'Fornecedores', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(48, 'purchase_budget.index', 'get', 'Orçamento de Compra', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(49, 'purchase_budget.createApprovementBudget', 'get', 'Orçamento de Compra', 'Gerar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(50, 'purchase_order.index', 'get', 'Ordem de Compra', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(51, 'purchase_reason.index', 'get', 'Motivo de Compra', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(52, 'purchase_reason.create', 'get', 'Motivo de Compra', 'Cadastrar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(53, 'purchase_reason.destroy', 'delete', 'Motivo de Compra', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(54, 'purchase_reason.edit', 'get', 'Motivo de compra', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(55, 'purchase_request.index', 'get', 'Solicitação de Compra', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(56, 'purchase_request.indexToApprove', 'get', 'Aprovar Solicitação de Compra', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(57, 'purchase_request.create', 'get', 'Solcitação de Compra', 'Cadastrar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(58, 'purchase_request.destroy', 'delete', 'Solicitação de Compra', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(59, 'quotations.index', 'get', 'Cotação', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(60, 'quotations.create', 'get', 'Cotação', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(61, 'quotations.destroy', 'delete', 'Cotação', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(62, 'quotations.edit', 'get', 'Cotação', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(63, 'sales.index', 'get', 'Vendas', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(64, 'sales.cancelNF', 'delte', 'Nota Fiscal', 'Cancelar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(65, 'sales.createNF', 'get', 'Nota Fiscal', 'Gerar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(66, 'sales.editNF', 'get', 'Nota Fiscal', 'Carta de Correção', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(67, 'services.index', 'get', 'Serviços', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(68, 'services.create', 'get', 'Serviços', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(69, 'services.edit', 'get', 'Serviços', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(70, 'shipping_rates.index', 'get', 'Avaliação da Entrega', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(71, 'shippings.index', 'get', 'Transportadora', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(72, 'shippings.create', 'get', 'Transportadora', 'Cadastrar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(73, 'shippings.destroy', 'delete', 'Transportadora', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(74, 'shippings.edit', 'get', 'Transportadora', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(75, 'sped.create', 'get', 'SPED', 'Gerar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(76, 'stock_product.index', 'get', 'Estoque de Produtos', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(77, 'stock_request.create', 'get', 'Solicitação de Estoque', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(78, 'stock_request.approve', 'get', 'Solicitação de Estoque', 'Aprovar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(79, 'stock_request.indexrequest', 'get', 'Solicitação de Estoque', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(80, 'stock_request.delete', 'delete', 'Solicitação de Estoque', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(81, 'stock_user.index', 'get', 'Permissão de Estoque', 'Configurar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(82, 'stocks.index', 'get', 'Estoques', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(83, 'stocks.delete', 'delete', 'Estoques', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(84, 'system_config.index', 'get', 'Sistema', 'Configurar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(85, 'tippings.index', 'get', 'Tombamento', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(86, 'tippings.create', 'get', 'Tombamento', 'Gerar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(87, 'transations.create', 'get', 'Transações', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(88, 'transations.index', 'get', 'Transações', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(89, 'transations.destroy', 'get', 'Transações', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(90, 'transations.edit', 'get', 'Transações', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(91, 'users.index', 'get', 'Usuarios', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(92, 'users.create', 'get', 'Usuarios', 'Cadastrar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(93, 'users.destroy', 'delete', 'Usuarios', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(94, 'users.edit', 'get', 'Usuarios', 'Editar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(95, 'sales.indexNFSingle', 'get', 'Nota Fiscal', 'Notas Avulsas', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(96, 'sales.indexNFServices', 'get', 'Nota Fiscal', 'Notas de Serviço', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(97, 'financial.calendar', 'get', 'Financeiro', 'Calendario', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(98, 'cashbook_register.index', 'get', 'Registro Financeiro', 'Listar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(99, 'cashbook_register.create', 'get', 'Registro Financeiro', 'Criar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(100, 'cashbook_register.destroy', 'get', 'Registro Financeiro', 'Deletar', 0, NULL, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sales`
--

CREATE TABLE `sys_sales` (
  `id_sale` int(10) UNSIGNED NOT NULL,
  `sale_code` varchar(120) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_date` datetime DEFAULT NULL,
  `sale_validation_date` datetime DEFAULT NULL,
  `sale_financial_regime` int(11) DEFAULT NULL,
  `sale_delivery_method` int(11) DEFAULT NULL,
  `sale_delivery_time` int(11) DEFAULT NULL,
  `sale_delivery_price` double(21,6) DEFAULT NULL,
  `sale_payment_terms` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_payment_method` int(11) DEFAULT NULL,
  `sale_payment_discount` double(7,4) DEFAULT NULL,
  `sale_status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_shipping_code` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_type` int(11) NOT NULL,
  `id_client` int(10) UNSIGNED DEFAULT NULL,
  `id_shipping` int(10) UNSIGNED DEFAULT NULL,
  `id_quotation` int(10) UNSIGNED DEFAULT NULL,
  `id_seller` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_service` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_sales`
--

INSERT INTO `sys_sales` (`id_sale`, `sale_code`, `sale_date`, `sale_validation_date`, `sale_financial_regime`, `sale_delivery_method`, `sale_delivery_time`, `sale_delivery_price`, `sale_payment_terms`, `sale_payment_method`, `sale_payment_discount`, `sale_status`, `sale_shipping_code`, `sale_type`, `id_client`, `id_shipping`, `id_quotation`, `id_seller`, `created_at`, `updated_at`, `deleted_at`, `id_service`) VALUES
(1, 'NQOV-7DE41361', '2022-12-30 08:31:55', '2022-12-31 00:00:00', 0, 2, 10, 0.000000, '10', 2, 0.0000, 'Aguardando NF', NULL, 0, 21, 2, 1, 1, '2022-12-30 11:31:55', '2022-12-30 11:33:09', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sale_billet`
--

CREATE TABLE `sys_sale_billet` (
  `id_sale_billet` int(10) UNSIGNED NOT NULL,
  `sale_billet_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `sale_billet_recipient` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_billet_payer` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_billet_number_barcode` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_billet_value` double(21,4) DEFAULT NULL,
  `sale_billet_maxdate` datetime DEFAULT NULL,
  `id_sale` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sale_invoice`
--

CREATE TABLE `sys_sale_invoice` (
  `id_sale_invoice` int(10) UNSIGNED NOT NULL,
  `sale_invoice_code` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `sale_invoice_description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_nature` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_expenses` double(21,6) DEFAULT NULL,
  `sale_invoice_weight` double(21,6) DEFAULT NULL,
  `sale_invoice_liquid_weight` double(21,6) DEFAULT NULL,
  `sale_invoice_nfe_key` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_delivery_method` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_volume` double(21,6) DEFAULT NULL,
  `sale_invoice_delivery_time` int(11) DEFAULT NULL,
  `sale_invoice_payment_terms` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_status_desc` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_pdf` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_xml` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_serie` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_access_key` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_auth_date` datetime DEFAULT NULL,
  `sale_invoice_protocol` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_cancel_date` datetime DEFAULT NULL,
  `sale_invoice_cst_icms` int(11) DEFAULT NULL,
  `sale_invoice_cst_ipi` int(11) DEFAULT NULL,
  `sale_invoice_type` int(11) NOT NULL DEFAULT '0',
  `sale_invoice_cancel_code` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_sale` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sale_invoice_correction`
--

CREATE TABLE `sys_sale_invoice_correction` (
  `id_sale_invoice_correction` int(10) UNSIGNED NOT NULL,
  `sale_invoice_correction_code` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sale_invoice_correction_number` int(11) DEFAULT NULL,
  `sale_invoice_correction_description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_sale_invoice` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sale_products`
--

CREATE TABLE `sys_sale_products` (
  `id_sale_product` int(10) UNSIGNED NOT NULL,
  `sale_product_cest` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `sale_product_cfop` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `sale_product_purchase_price` double(21,5) NOT NULL,
  `sale_product_dilution` double(6,3) NOT NULL,
  `sale_product_seller_commission` double(6,3) NOT NULL,
  `sale_product_admin_tax` double(6,3) NOT NULL,
  `sale_product_packing_price` double(21,5) NOT NULL,
  `sale_product_expenses` double(21,5) NOT NULL,
  `sale_product_profit` double(21,5) NOT NULL,
  `sale_product_profit_percentage` double(6,2) NOT NULL,
  `sale_product_sale_price` double(21,5) NOT NULL,
  `sale_product_csosn` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `sale_product_quantity` double(21,4) NOT NULL,
  `sale_product_shipping_price` double(21,4) NOT NULL,
  `sale_product_total_price` double(21,4) NOT NULL,
  `sale_product_gtin` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `sale_product_icms` double(21,2) DEFAULT NULL,
  `sale_product_ipi` double(21,2) DEFAULT NULL,
  `id_product_batch` int(10) UNSIGNED DEFAULT NULL,
  `id_sale` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_sale_products`
--

INSERT INTO `sys_sale_products` (`id_sale_product`, `sale_product_cest`, `sale_product_cfop`, `sale_product_purchase_price`, `sale_product_dilution`, `sale_product_seller_commission`, `sale_product_admin_tax`, `sale_product_packing_price`, `sale_product_expenses`, `sale_product_profit`, `sale_product_profit_percentage`, `sale_product_sale_price`, `sale_product_csosn`, `sale_product_quantity`, `sale_product_shipping_price`, `sale_product_total_price`, `sale_product_gtin`, `sale_product_icms`, `sale_product_ipi`, `id_product_batch`, `id_sale`, `id_product`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '2806300', '5101', 13.00000, 0.000, 10.000, 10.000, 10.00000, 0.00000, 23.00000, 19.17, 120.00000, '1231', 10.0000, 50.0000, 97.0000, '21312', 18.00, 0.00, 7, 1, 1, '2022-12-30 11:31:55', '2022-12-30 11:42:25', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sale_service_expenses`
--

CREATE TABLE `sys_sale_service_expenses` (
  `id_sale_service_expense` int(10) UNSIGNED NOT NULL,
  `sale_service_expense_quantity` double(21,4) NOT NULL,
  `sale_service_expense_seller_commission` double(6,3) NOT NULL,
  `sale_service_expense_admin_tax` double(6,3) NOT NULL,
  `sale_service_expense_packing_price` double(21,5) NOT NULL,
  `sale_service_expense_expenses` double(21,5) NOT NULL,
  `sale_service_expense_total_price` double(21,5) NOT NULL,
  `id_product_batch` int(10) UNSIGNED DEFAULT NULL,
  `id_sale` int(10) UNSIGNED NOT NULL,
  `id_service_expense` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_services`
--

CREATE TABLE `sys_services` (
  `id_service` int(10) UNSIGNED NOT NULL,
  `service_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `service_description` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `service_percentage` int(11) NOT NULL,
  `service_taxes` double(8,2) NOT NULL,
  `service_inss` double(8,2) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_service_expenses`
--

CREATE TABLE `sys_service_expenses` (
  `id_service_expense` int(10) UNSIGNED NOT NULL,
  `id_service` int(10) UNSIGNED DEFAULT NULL,
  `id_product` int(10) UNSIGNED DEFAULT NULL,
  `service_expense_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `service_expense_qty` int(11) NOT NULL,
  `service_expense_medium` int(11) NOT NULL,
  `service_expense_total` double(8,2) NOT NULL,
  `service_expense_unit` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_shippings`
--

CREATE TABLE `sys_shippings` (
  `id_shipping` int(10) UNSIGNED NOT NULL,
  `shipping_name` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_corporate_name` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_cnpj` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `shipping_ie` char(30) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_cep` int(11) NOT NULL,
  `shipping_address_street` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_address_number` int(11) NOT NULL,
  `shipping_address_district` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_address_city` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_address_state` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_address_country` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_active` int(11) NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_shippings`
--

INSERT INTO `sys_shippings` (`id_shipping`, `shipping_name`, `shipping_corporate_name`, `shipping_cnpj`, `shipping_ie`, `shipping_cep`, `shipping_address_street`, `shipping_address_number`, `shipping_address_district`, `shipping_address_city`, `shipping_address_state`, `shipping_address_country`, `shipping_active`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'teste', 'teste', NULL, '123', 31370210, 'Rua Arnoldo Wolff Gaensly', 514, 'Atuba', 'Curitiba', 'PR', 'Brasil', 1, 1, '2022-12-27 01:23:21', '2022-12-27 14:03:46', '2022-12-27 14:03:46'),
(2, 'ALFA TRANSPORTES LTDA', 'ALFA TRANSPORTES LTDA', '82.110.818/0003-93', '000053147', 7230650, 'Rua Antônio Utrilla', 349, 'Cidade Industrial Satélite de São Paulo', 'Guarulhos', 'SP', 'Brasil', 1, 1, '2022-12-27 15:07:05', '2022-12-27 15:07:05', NULL),
(3, 'CONECT CARGAS', 'CONECT CARGAS ITAUNA LTDA', '13.175.897/0002-17', '146036383113', 7224000, 'Avenida Monteiro', 439, 'Cidade Industrial Satélite de São Paulo', 'Guarulhos', 'SP', 'Brasil', 1, 1, '2022-12-27 15:10:18', '2022-12-27 15:10:18', NULL),
(4, 'DPE', 'DPE OPERADOR LOGISTICO EIRELI', '08.723.608/0001-56', '0026933000044', 35680387, 'Rua Tupinambás', 84, 'Piedade', 'Itaúna', 'MG', 'Brasil', 1, 1, '2022-12-27 15:12:59', '2022-12-27 15:12:59', NULL),
(5, 'DPE', 'DPE OPERADOR LOGISTICO EIRELI', '08.723.608/0001-56', '0026933000044', 35680387, 'Rua Tupinambás', 84, 'Piedade', 'Itaúna', 'MG', 'Brasil', 1, 1, '2022-12-27 15:12:59', '2022-12-27 15:14:29', '2022-12-27 15:14:29'),
(6, 'DPE', 'DPE OPERADOR LOGISTICO EIRELI', '08.723.608/0001-56', '0026933000044', 35680387, 'Rua Tupinambás', 84, 'Piedade', 'Itaúna', 'MG', 'Brasil', 1, 1, '2022-12-27 15:12:59', '2022-12-27 15:14:25', '2022-12-27 15:14:25');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_shipping_contacts`
--

CREATE TABLE `sys_shipping_contacts` (
  `id_shipping_contact` int(10) UNSIGNED NOT NULL,
  `shipping_contact_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_contact_email` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `shipping_contact_phone` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `shipping_contact_main` int(11) NOT NULL,
  `shipping_contact_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `id_shipping` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sped`
--

CREATE TABLE `sys_sped` (
  `id_sped` int(10) UNSIGNED NOT NULL,
  `sped_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `sped_block_k` int(11) NOT NULL,
  `id_user` int(10) UNSIGNED NOT NULL,
  `sped_reference_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_status`
--

CREATE TABLE `sys_status` (
  `id_status` int(10) UNSIGNED NOT NULL,
  `status_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_status`
--

INSERT INTO `sys_status` (`id_status`, `status_description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Aguardando Confirmação', '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(2, 'Ativo', '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(3, 'Inativo', '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(4, 'Aguardando dados de pagamento', '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL),
(5, 'NF Gerada', '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_stock`
--

CREATE TABLE `sys_stock` (
  `id_stock` int(10) UNSIGNED NOT NULL,
  `stock_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `stock_description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `id_department` int(10) UNSIGNED NOT NULL,
  `stock_active` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_stock`
--

INSERT INTO `sys_stock` (`id_stock`, `stock_name`, `stock_description`, `id_department`, `stock_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Produção', 'Estoque de produção', 1, 1, NULL, NULL, NULL),
(2, 'Venda', 'Estoque de venda', 1, 1, NULL, NULL, NULL),
(3, 'Estoque de descarte', 'Descarte', 1, 1, NULL, NULL, NULL),
(4, 'Almoxarifado Central', 'Almoxarifado', 2, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_stock_requisitions`
--

CREATE TABLE `sys_stock_requisitions` (
  `id_stock_requisition` int(10) UNSIGNED NOT NULL,
  `stock_requisition_origin` int(10) UNSIGNED NOT NULL,
  `stock_requisition_requester` int(10) UNSIGNED NOT NULL,
  `stock_requisition_destiny` int(10) UNSIGNED NOT NULL,
  `stock_requisition_obs` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_production` int(11) DEFAULT NULL,
  `stock_requisition_status` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_stock_requisitions`
--

INSERT INTO `sys_stock_requisitions` (`id_stock_requisition`, `stock_requisition_origin`, `stock_requisition_requester`, `stock_requisition_destiny`, `stock_requisition_obs`, `is_production`, `stock_requisition_status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 4, 1, 4, 'erwerw', 0, 1, '2022-12-27 14:26:47', '2022-12-27 14:29:04', '2022-12-27 14:29:04'),
(2, 4, 1, 1, 'Solicitação de materia prima para a produção do item: (NEQ 714) FLOC AAPMX', 1, 2, '2022-12-30 11:32:27', '2022-12-30 11:32:52', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_stock_requisition_products`
--

CREATE TABLE `sys_stock_requisition_products` (
  `id_stock_requisition_product` int(10) UNSIGNED NOT NULL,
  `id_product` int(10) UNSIGNED NOT NULL,
  `stock_requisition_product_qty` double(12,5) NOT NULL,
  `id_stock_requisition` int(10) UNSIGNED NOT NULL,
  `id_product_batch` int(10) UNSIGNED DEFAULT NULL,
  `stock_requisition_approved_qty` double(12,5) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_stock_requisition_products`
--

INSERT INTO `sys_stock_requisition_products` (`id_stock_requisition_product`, `id_product`, `stock_requisition_product_qty`, `id_stock_requisition`, `id_product_batch`, `stock_requisition_approved_qty`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 10.00000, 2, 1, 10.00000, '2022-12-30 11:32:27', '2022-12-30 11:32:52', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_stock_user_accesses`
--

CREATE TABLE `sys_stock_user_accesses` (
  `id_stock_user_access` int(10) UNSIGNED NOT NULL,
  `id_stock` int(10) UNSIGNED NOT NULL,
  `id_user` int(10) UNSIGNED NOT NULL,
  `stock_user_access_permission` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_stock_user_accesses`
--

INSERT INTO `sys_stock_user_accesses` (`id_stock_user_access`, `id_stock`, `id_user`, `stock_user_access_permission`, `created_at`, `updated_at`, `deleted_at`) VALUES
(13, 4, 1, 3, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_sub_routes`
--

CREATE TABLE `sys_sub_routes` (
  `id_sub_route` int(10) UNSIGNED NOT NULL,
  `id_route` int(10) UNSIGNED NOT NULL,
  `route` varchar(90) COLLATE utf8_unicode_ci NOT NULL,
  `route_method` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_sub_routes`
--

INSERT INTO `sys_sub_routes` (`id_sub_route`, `id_route`, `route`, `route_method`, `created_at`, `updated_at`) VALUES
(1, 3, 'bank_accounts.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(2, 5, 'bank_accounts.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(3, 7, 'clients.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(4, 10, 'clients.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(5, 7, 'client_contacts.index', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(6, 7, 'client_contacts.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(7, 14, 'contracts.billingsStore', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(8, 13, 'contracts.changeMainFile', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(9, 13, 'contracts.renew', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(10, 12, 'contracts.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(11, 16, 'contracts.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(12, 15, 'contracts.closeContract', 'delete', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(13, 15, 'contracts.closeDocument', 'delete', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(14, 18, 'cost_center.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(15, 20, 'cost_center.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(16, 22, 'department.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(17, 24, 'department.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(18, 96, 'financial.storeCashbook', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(19, 96, 'financial.removeCashbook', 'delete', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(20, 26, 'mailModels.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(21, 28, 'product_category.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(22, 29, 'product_composition.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(23, 31, 'product_patrimony.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(24, 30, 'product_patrimony.writeOff', 'delete', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(25, 33, 'product_type.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(26, 35, 'product_type.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(27, 38, 'production.endProduction', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(28, 37, 'production.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(29, 40, 'products.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(30, 42, 'products.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(31, 45, 'providers.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(32, 47, 'providers.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(33, 45, 'provider_contacts.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(34, 45, 'provider_contacts.index', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(35, 50, 'purchase_order.barcode', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(36, 52, 'purchase_reason.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(37, 54, 'purchase_reason.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(38, 57, 'purchase_request.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(39, 60, 'quotations.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(40, 60, 'quotations.startOrder', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(41, 60, 'quotations.copy', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(42, 60, 'quotations.storeCheck', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(43, 62, 'quotations.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(44, 66, 'sales.consultCorrectionNF', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(45, 66, 'sales.correctionNF', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(46, 63, 'sales.finalizeShipping', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(47, 63, 'sales.generateBillet', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(48, 63, 'sales.startShipping', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(49, 68, 'services.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(50, 72, 'shippings.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(51, 74, 'shippings.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(52, 72, 'shipping_contacts.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(53, 72, 'shipping_contacts.index', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(54, 75, 'sped.generateSped', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(55, 77, 'stock_request.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(56, 80, 'stock_user.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(57, 81, 'stocks.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(58, 81, 'stocks.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(59, 83, 'system_config.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(60, 85, 'tippings.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(61, 86, 'transations.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(62, 87, 'transations.show', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(63, 89, 'transations.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(64, 91, 'users.store', 'postl', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(65, 93, 'users.update', 'put', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(66, 65, 'sales.generateNF', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(67, 65, 'sales.mirrorNF', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(68, 78, 'stock_request.approvestore', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(69, 95, 'sales.listNFServices', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(70, 94, 'sales.listNFSingle', 'get', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(71, 98, 'cashbook_register.store', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21'),
(72, 5, 'bank_accounts.newTransfer', 'post', '2022-12-27 01:23:21', '2022-12-27 01:23:21');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_tax_icms`
--

CREATE TABLE `sys_tax_icms` (
  `id_tax_icms` int(10) UNSIGNED NOT NULL,
  `tax_icms_state` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tax_icms_aliquot` double(22,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_tax_icms`
--

INSERT INTO `sys_tax_icms` (`id_tax_icms`, `tax_icms_state`, `tax_icms_aliquot`, `created_at`, `updated_at`) VALUES
(1, 'AC', 17.00, '2022-12-27 01:23:21', NULL),
(2, 'AL', 18.00, '2022-12-27 01:23:21', NULL),
(3, 'AP', 18.00, '2022-12-27 01:23:21', NULL),
(4, 'AM', 18.00, '2022-12-27 01:23:21', NULL),
(5, 'BA', 18.00, '2022-12-27 01:23:21', NULL),
(6, 'CE', 18.00, '2022-12-27 01:23:21', NULL),
(7, 'DF', 18.00, '2022-12-27 01:23:21', NULL),
(8, 'ES', 17.00, '2022-12-27 01:23:21', NULL),
(9, 'GO', 17.00, '2022-12-27 01:23:21', NULL),
(10, 'MA', 18.00, '2022-12-27 01:23:21', NULL),
(11, 'MT', 17.00, '2022-12-27 01:23:21', NULL),
(12, 'MS', 17.00, '2022-12-27 01:23:21', NULL),
(13, 'MG', 18.00, '2022-12-27 01:23:21', NULL),
(14, 'PA', 17.00, '2022-12-27 01:23:21', NULL),
(15, 'PB', 18.00, '2022-12-27 01:23:21', NULL),
(16, 'PR', 18.00, '2022-12-27 01:23:21', NULL),
(17, 'PE', 18.00, '2022-12-27 01:23:21', NULL),
(18, 'PI', 18.00, '2022-12-27 01:23:21', NULL),
(19, 'RJ', 18.00, '2022-12-27 01:23:21', NULL),
(20, 'RN', 18.00, '2022-12-27 01:23:21', NULL),
(21, 'RS', 20.00, '2022-12-27 01:23:21', NULL),
(22, 'RO', 17.50, '2022-12-27 01:23:21', NULL),
(23, 'RR', 17.00, '2022-12-27 01:23:21', NULL),
(24, 'SC', 17.00, '2022-12-27 01:23:21', NULL),
(25, 'SP', 18.00, '2022-12-27 01:23:21', NULL),
(26, 'SE', 18.00, '2022-12-27 01:23:21', NULL),
(27, 'TO', 18.00, '2022-12-27 01:23:21', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_users`
--

CREATE TABLE `sys_users` (
  `id_user` int(10) UNSIGNED NOT NULL,
  `user_f_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `user_s_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `user_cpf` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `user_email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `user_attempts` int(11) DEFAULT NULL,
  `user_img` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_verify_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_api_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `id_status` int(10) UNSIGNED DEFAULT NULL,
  `id_department` int(10) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_users`
--

INSERT INTO `sys_users` (`id_user`, `user_f_name`, `user_s_name`, `user_cpf`, `user_email`, `username`, `password`, `user_attempts`, `user_img`, `user_verify_token`, `user_api_token`, `created_by`, `id_status`, `id_department`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'root', 'roor', '123456789', 'super@admin.com', 'root', '$2y$10$th1v/li/xWXm9y00huax2.Mpr5W6Ehqk1wGJqQbUj8CPssATsWD6y', 0, NULL, NULL, '1234123', 1, 2, NULL, NULL, '2022-12-27 01:23:21', '2022-12-27 01:23:28');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sys_users_access`
--

CREATE TABLE `sys_users_access` (
  `id_users_access` int(10) UNSIGNED NOT NULL,
  `id_user` int(10) UNSIGNED NOT NULL,
  `id_route` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Extraindo dados da tabela `sys_users_access`
--

INSERT INTO `sys_users_access` (`id_users_access`, `id_user`, `id_route`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '2022-12-27 01:23:21', '2022-12-27 01:23:21', NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `bank_account_transations`
--
ALTER TABLE `bank_account_transations`
  ADD PRIMARY KEY (`id_bank_account_transation`),
  ADD KEY `bank_account_transations_id_bank_account_foreign` (`id_bank_account`),
  ADD KEY `bank_account_transations_id_cashbook_register_foreign` (`id_cashbook_register`);

--
-- Índices para tabela `mail_model_variables`
--
ALTER TABLE `mail_model_variables`
  ADD PRIMARY KEY (`id_mail_model_variables`);

--
-- Índices para tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id_notification`),
  ADD KEY `notifications_id_user_foreign` (`id_user`);

--
-- Índices para tabela `notification_types`
--
ALTER TABLE `notification_types`
  ADD PRIMARY KEY (`id_notification_type`);

--
-- Índices para tabela `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Índices para tabela `provider_rates`
--
ALTER TABLE `provider_rates`
  ADD PRIMARY KEY (`id_provider_rate`),
  ADD KEY `provider_rates_created_by_foreign` (`created_by`),
  ADD KEY `provider_rates_id_provider_foreign` (`id_provider`);

--
-- Índices para tabela `shipping_rates`
--
ALTER TABLE `shipping_rates`
  ADD PRIMARY KEY (`id_shipping_rate`),
  ADD KEY `shipping_rates_created_by_foreign` (`created_by`),
  ADD KEY `shipping_rates_id_shipping_foreign` (`id_shipping`);

--
-- Índices para tabela `sys_bank_accounts`
--
ALTER TABLE `sys_bank_accounts`
  ADD PRIMARY KEY (`id_bank_account`);

--
-- Índices para tabela `sys_billets`
--
ALTER TABLE `sys_billets`
  ADD PRIMARY KEY (`id_billet`),
  ADD KEY `sys_billets_id_sale_foreign` (`id_sale`),
  ADD KEY `sys_billets_id_purchase_order_foreign` (`id_purchase_order`),
  ADD KEY `sys_billets_id_cashbook_foreign` (`id_cashbook`);

--
-- Índices para tabela `sys_cashbooks`
--
ALTER TABLE `sys_cashbooks`
  ADD PRIMARY KEY (`id_cashbook`),
  ADD KEY `sys_cashbooks_id_sale_foreign` (`id_sale`),
  ADD KEY `sys_cashbooks_id_purchase_order_foreign` (`id_purchase_order`);

--
-- Índices para tabela `sys_cashbook_registers`
--
ALTER TABLE `sys_cashbook_registers`
  ADD PRIMARY KEY (`id_cashbook_register`),
  ADD KEY `sys_cashbook_registers_id_cashbook_foreign` (`id_cashbook`),
  ADD KEY `sys_cashbook_registers_id_bank_account_foreign` (`id_bank_account`),
  ADD KEY `sys_cashbook_registers_id_billet_foreign` (`id_billet`),
  ADD KEY `sys_cashbook_registers_id_check_foreign` (`id_check`);

--
-- Índices para tabela `sys_checks`
--
ALTER TABLE `sys_checks`
  ADD PRIMARY KEY (`id_check`),
  ADD KEY `sys_checks_id_sale_foreign` (`id_sale`),
  ADD KEY `sys_checks_id_purchase_order_foreign` (`id_purchase_order`),
  ADD KEY `sys_checks_id_cashbook_foreign` (`id_cashbook`);

--
-- Índices para tabela `sys_clients`
--
ALTER TABLE `sys_clients`
  ADD PRIMARY KEY (`id_client`),
  ADD KEY `sys_clients_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_client_contacts`
--
ALTER TABLE `sys_client_contacts`
  ADD PRIMARY KEY (`id_client_contact`),
  ADD KEY `sys_client_contacts_id_client_foreign` (`id_client`),
  ADD KEY `sys_client_contacts_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_company`
--
ALTER TABLE `sys_company`
  ADD PRIMARY KEY (`id_company`);

--
-- Índices para tabela `sys_contracts`
--
ALTER TABLE `sys_contracts`
  ADD PRIMARY KEY (`id_contract`),
  ADD KEY `sys_contracts_id_client_foreign` (`id_client`);

--
-- Índices para tabela `sys_contract_expense`
--
ALTER TABLE `sys_contract_expense`
  ADD PRIMARY KEY (`id_contract_expense`),
  ADD KEY `sys_contract_expense_id_contract_foreign` (`id_contract`),
  ADD KEY `sys_contract_expense_id_product_foreign` (`id_product`);

--
-- Índices para tabela `sys_contract_files`
--
ALTER TABLE `sys_contract_files`
  ADD PRIMARY KEY (`id_contract_file`),
  ADD KEY `sys_contract_files_id_contract_foreign` (`id_contract`);

--
-- Índices para tabela `sys_cost_center`
--
ALTER TABLE `sys_cost_center`
  ADD PRIMARY KEY (`id_cost_center`),
  ADD KEY `sys_cost_center_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_departments`
--
ALTER TABLE `sys_departments`
  ADD PRIMARY KEY (`id_department`),
  ADD KEY `sys_departments_id_cost_center_foreign` (`id_cost_center`),
  ADD KEY `sys_departments_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_logs`
--
ALTER TABLE `sys_logs`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `sys_logs_id_user_foreign` (`id_user`);

--
-- Índices para tabela `sys_mail_models`
--
ALTER TABLE `sys_mail_models`
  ADD PRIMARY KEY (`id_mail_model`);

--
-- Índices para tabela `sys_notification_types_users`
--
ALTER TABLE `sys_notification_types_users`
  ADD PRIMARY KEY (`id_notification_types_user`),
  ADD KEY `sys_notification_types_users_id_user_foreign` (`id_user`);

--
-- Índices para tabela `sys_productions`
--
ALTER TABLE `sys_productions`
  ADD PRIMARY KEY (`id_production`),
  ADD KEY `sys_productions_created_by_foreign` (`created_by`),
  ADD KEY `sys_productions_id_stock_foreign` (`id_stock`),
  ADD KEY `sys_productions_id_quotation_foreign` (`id_quotation`);

--
-- Índices para tabela `sys_production_compositions`
--
ALTER TABLE `sys_production_compositions`
  ADD PRIMARY KEY (`id_production_composition`),
  ADD KEY `sys_production_compositions_id_production_product_foreign` (`id_production_product`),
  ADD KEY `sys_production_compositions_id_product_foreign` (`id_product`),
  ADD KEY `sys_production_compositions_id_stock_requisition_foreign` (`id_stock_requisition`),
  ADD KEY `sys_production_compositions_id_product_batch_foreign` (`id_product_batch`),
  ADD KEY `sys_production_compositions_id_new_product_batch_foreign` (`id_new_product_batch`);

--
-- Índices para tabela `sys_production_products`
--
ALTER TABLE `sys_production_products`
  ADD PRIMARY KEY (`id_production_product`),
  ADD KEY `sys_production_products_id_product_batch_foreign` (`id_product_batch`),
  ADD KEY `sys_production_products_id_production_foreign` (`id_production`),
  ADD KEY `sys_production_products_id_product_foreign` (`id_product`),
  ADD KEY `sys_production_products_id_packing_foreign` (`id_packing`);

--
-- Índices para tabela `sys_products`
--
ALTER TABLE `sys_products`
  ADD PRIMARY KEY (`id_product`),
  ADD KEY `sys_products_id_product_type_foreign` (`id_product_type`),
  ADD KEY `sys_products_id_product_category_foreign` (`id_product_category`);

--
-- Índices para tabela `sys_product_batches`
--
ALTER TABLE `sys_product_batches`
  ADD PRIMARY KEY (`id_product_batch`),
  ADD KEY `sys_product_batches_id_stock_foreign` (`id_stock`),
  ADD KEY `sys_product_batches_id_product_foreign` (`id_product`);

--
-- Índices para tabela `sys_product_categorys`
--
ALTER TABLE `sys_product_categorys`
  ADD PRIMARY KEY (`id_product_category`),
  ADD KEY `sys_product_categorys_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_product_composition`
--
ALTER TABLE `sys_product_composition`
  ADD PRIMARY KEY (`id_product_composition`),
  ADD KEY `sys_product_composition_id_product_foreign` (`id_product`),
  ADD KEY `sys_product_composition_id_composition_foreign` (`id_composition`);

--
-- Índices para tabela `sys_product_patrimony`
--
ALTER TABLE `sys_product_patrimony`
  ADD PRIMARY KEY (`id_product_patrimony`),
  ADD KEY `sys_product_patrimony_id_product_foreign` (`id_product`),
  ADD KEY `sys_product_patrimony_id_department_foreign` (`id_department`),
  ADD KEY `sys_product_patrimony_id_product_batch_foreign` (`id_product_batch`);

--
-- Índices para tabela `sys_product_stocks`
--
ALTER TABLE `sys_product_stocks`
  ADD PRIMARY KEY (`id_product_stock`),
  ADD KEY `sys_product_stocks_id_product_foreign` (`id_product`),
  ADD KEY `sys_product_stocks_id_stock_foreign` (`id_stock`);

--
-- Índices para tabela `sys_product_taxes`
--
ALTER TABLE `sys_product_taxes`
  ADD PRIMARY KEY (`id_product_tax`),
  ADD KEY `sys_product_taxes_id_product_foreign` (`id_product`);

--
-- Índices para tabela `sys_product_types`
--
ALTER TABLE `sys_product_types`
  ADD PRIMARY KEY (`id_product_type`),
  ADD KEY `sys_product_types_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_providers`
--
ALTER TABLE `sys_providers`
  ADD PRIMARY KEY (`id_provider`),
  ADD KEY `sys_providers_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_provider_contacts`
--
ALTER TABLE `sys_provider_contacts`
  ADD PRIMARY KEY (`id_provider_contact`),
  ADD KEY `sys_provider_contacts_id_provider_foreign` (`id_provider`),
  ADD KEY `sys_provider_contacts_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_purchase_budgets`
--
ALTER TABLE `sys_purchase_budgets`
  ADD PRIMARY KEY (`id_purchase_budget`),
  ADD KEY `sys_purchase_budgets_id_provider_foreign` (`id_provider`),
  ADD KEY `sys_purchase_budgets_id_shipping_foreign` (`id_shipping`),
  ADD KEY `sys_purchase_budgets_id_purchase_request_foreign` (`id_purchase_request`);

--
-- Índices para tabela `sys_purchase_budget_products`
--
ALTER TABLE `sys_purchase_budget_products`
  ADD PRIMARY KEY (`id_purchase_budget_products`),
  ADD KEY `sys_purchase_budget_products_id_purchase_budget_foreign` (`id_purchase_budget`),
  ADD KEY `sys_purchase_budget_products_id_product_foreign` (`id_product`);

--
-- Índices para tabela `sys_purchase_invoice`
--
ALTER TABLE `sys_purchase_invoice`
  ADD PRIMARY KEY (`id_purchase_invoice`),
  ADD KEY `sys_purchase_invoice_id_purchase_order_foreign` (`id_purchase_order`),
  ADD KEY `sys_purchase_invoice_id_provider_foreign` (`id_provider`),
  ADD KEY `sys_purchase_invoice_id_shipping_foreign` (`id_shipping`);

--
-- Índices para tabela `sys_purchase_invoice_products`
--
ALTER TABLE `sys_purchase_invoice_products`
  ADD PRIMARY KEY (`id_purchase_invoice_product`),
  ADD KEY `sys_purchase_invoice_products_id_purchase_invoice_foreign` (`id_purchase_invoice`),
  ADD KEY `sys_purchase_invoice_products_id_product_foreign` (`id_product`);

--
-- Índices para tabela `sys_purchase_orders`
--
ALTER TABLE `sys_purchase_orders`
  ADD PRIMARY KEY (`id_purchase_order`),
  ADD KEY `sys_purchase_orders_id_purchase_request_foreign` (`id_purchase_request`),
  ADD KEY `sys_purchase_orders_id_status_foreign` (`id_status`),
  ADD KEY `sys_purchase_orders_id_purchase_budget_foreign` (`id_purchase_budget`);

--
-- Índices para tabela `sys_purchase_order_payments`
--
ALTER TABLE `sys_purchase_order_payments`
  ADD PRIMARY KEY (`id_purchase_order_payment`),
  ADD KEY `sys_purchase_order_payments_id_purchase_order_foreign` (`id_purchase_order`);

--
-- Índices para tabela `sys_purchase_reasons`
--
ALTER TABLE `sys_purchase_reasons`
  ADD PRIMARY KEY (`id_purchase_reason`),
  ADD KEY `sys_purchase_reasons_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_purchase_requests`
--
ALTER TABLE `sys_purchase_requests`
  ADD PRIMARY KEY (`id_purchase_request`),
  ADD KEY `sys_purchase_requests_id_stock_foreign` (`id_stock`),
  ADD KEY `sys_purchase_requests_purchase_request_buyer_foreign` (`purchase_request_buyer`),
  ADD KEY `sys_purchase_requests_created_by_foreign` (`created_by`),
  ADD KEY `sys_purchase_requests_purchase_request_approved_by_foreign` (`purchase_request_approved_by`),
  ADD KEY `sys_purchase_requests_id_purchase_reason_foreign` (`id_purchase_reason`);

--
-- Índices para tabela `sys_purchase_request_products`
--
ALTER TABLE `sys_purchase_request_products`
  ADD PRIMARY KEY (`id_purchase_request_product`),
  ADD KEY `sys_purchase_request_products_id_product_foreign` (`id_product`),
  ADD KEY `sys_purchase_request_products_id_purchase_request_foreign` (`id_purchase_request`);

--
-- Índices para tabela `sys_quotations`
--
ALTER TABLE `sys_quotations`
  ADD PRIMARY KEY (`id_quotation`),
  ADD KEY `sys_quotations_id_shipping_foreign` (`id_shipping`),
  ADD KEY `sys_quotations_id_client_foreign` (`id_client`),
  ADD KEY `sys_quotations_id_seller_foreign` (`id_seller`);

--
-- Índices para tabela `sys_quotation_check`
--
ALTER TABLE `sys_quotation_check`
  ADD PRIMARY KEY (`id_quotation_check`),
  ADD KEY `sys_quotation_check_id_quotation_foreign` (`id_quotation`);

--
-- Índices para tabela `sys_quotation_products`
--
ALTER TABLE `sys_quotation_products`
  ADD PRIMARY KEY (`id_quotation_product`),
  ADD KEY `sys_quotation_products_id_product_batch_foreign` (`id_product_batch`),
  ADD KEY `sys_quotation_products_id_quotation_foreign` (`id_quotation`),
  ADD KEY `sys_quotation_products_id_product_foreign` (`id_product`);

--
-- Índices para tabela `sys_routes`
--
ALTER TABLE `sys_routes`
  ADD PRIMARY KEY (`id_route`);

--
-- Índices para tabela `sys_sales`
--
ALTER TABLE `sys_sales`
  ADD PRIMARY KEY (`id_sale`),
  ADD KEY `sys_sales_id_client_foreign` (`id_client`),
  ADD KEY `sys_sales_id_shipping_foreign` (`id_shipping`),
  ADD KEY `sys_sales_id_quotation_foreign` (`id_quotation`),
  ADD KEY `sys_sales_id_seller_foreign` (`id_seller`),
  ADD KEY `sys_sales_id_service_foreign` (`id_service`);

--
-- Índices para tabela `sys_sale_billet`
--
ALTER TABLE `sys_sale_billet`
  ADD PRIMARY KEY (`id_sale_billet`),
  ADD KEY `sys_sale_billet_id_sale_foreign` (`id_sale`);

--
-- Índices para tabela `sys_sale_invoice`
--
ALTER TABLE `sys_sale_invoice`
  ADD PRIMARY KEY (`id_sale_invoice`),
  ADD KEY `sys_sale_invoice_id_sale_foreign` (`id_sale`);

--
-- Índices para tabela `sys_sale_invoice_correction`
--
ALTER TABLE `sys_sale_invoice_correction`
  ADD PRIMARY KEY (`id_sale_invoice_correction`),
  ADD KEY `sys_sale_invoice_correction_id_sale_invoice_foreign` (`id_sale_invoice`);

--
-- Índices para tabela `sys_sale_products`
--
ALTER TABLE `sys_sale_products`
  ADD PRIMARY KEY (`id_sale_product`),
  ADD KEY `sys_sale_products_id_product_batch_foreign` (`id_product_batch`),
  ADD KEY `sys_sale_products_id_sale_foreign` (`id_sale`),
  ADD KEY `sys_sale_products_id_product_foreign` (`id_product`);

--
-- Índices para tabela `sys_sale_service_expenses`
--
ALTER TABLE `sys_sale_service_expenses`
  ADD PRIMARY KEY (`id_sale_service_expense`),
  ADD KEY `sys_sale_service_expenses_id_product_batch_foreign` (`id_product_batch`),
  ADD KEY `sys_sale_service_expenses_id_sale_foreign` (`id_sale`),
  ADD KEY `sys_sale_service_expenses_id_service_expense_foreign` (`id_service_expense`);

--
-- Índices para tabela `sys_services`
--
ALTER TABLE `sys_services`
  ADD PRIMARY KEY (`id_service`);

--
-- Índices para tabela `sys_service_expenses`
--
ALTER TABLE `sys_service_expenses`
  ADD PRIMARY KEY (`id_service_expense`),
  ADD KEY `sys_service_expenses_id_product_foreign` (`id_product`),
  ADD KEY `sys_service_expenses_id_service_foreign` (`id_service`);

--
-- Índices para tabela `sys_shippings`
--
ALTER TABLE `sys_shippings`
  ADD PRIMARY KEY (`id_shipping`),
  ADD KEY `sys_shippings_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_shipping_contacts`
--
ALTER TABLE `sys_shipping_contacts`
  ADD PRIMARY KEY (`id_shipping_contact`),
  ADD KEY `sys_shipping_contacts_id_shipping_foreign` (`id_shipping`),
  ADD KEY `sys_shipping_contacts_created_by_foreign` (`created_by`);

--
-- Índices para tabela `sys_sped`
--
ALTER TABLE `sys_sped`
  ADD PRIMARY KEY (`id_sped`),
  ADD KEY `sys_sped_id_user_foreign` (`id_user`);

--
-- Índices para tabela `sys_status`
--
ALTER TABLE `sys_status`
  ADD PRIMARY KEY (`id_status`);

--
-- Índices para tabela `sys_stock`
--
ALTER TABLE `sys_stock`
  ADD PRIMARY KEY (`id_stock`),
  ADD KEY `sys_stock_id_department_foreign` (`id_department`);

--
-- Índices para tabela `sys_stock_requisitions`
--
ALTER TABLE `sys_stock_requisitions`
  ADD PRIMARY KEY (`id_stock_requisition`),
  ADD KEY `sys_stock_requisitions_stock_requisition_origin_foreign` (`stock_requisition_origin`),
  ADD KEY `sys_stock_requisitions_stock_requisition_destiny_foreign` (`stock_requisition_destiny`),
  ADD KEY `sys_stock_requisitions_stock_requisition_requester_foreign` (`stock_requisition_requester`);

--
-- Índices para tabela `sys_stock_requisition_products`
--
ALTER TABLE `sys_stock_requisition_products`
  ADD PRIMARY KEY (`id_stock_requisition_product`),
  ADD KEY `sys_stock_requisition_products_id_product_foreign` (`id_product`),
  ADD KEY `sys_stock_requisition_products_id_stock_requisition_foreign` (`id_stock_requisition`),
  ADD KEY `sys_stock_requisition_products_id_product_batch_foreign` (`id_product_batch`);

--
-- Índices para tabela `sys_stock_user_accesses`
--
ALTER TABLE `sys_stock_user_accesses`
  ADD PRIMARY KEY (`id_stock_user_access`),
  ADD KEY `sys_stock_user_accesses_id_stock_foreign` (`id_stock`),
  ADD KEY `sys_stock_user_accesses_id_user_foreign` (`id_user`);

--
-- Índices para tabela `sys_sub_routes`
--
ALTER TABLE `sys_sub_routes`
  ADD PRIMARY KEY (`id_sub_route`),
  ADD KEY `sys_sub_routes_id_route_foreign` (`id_route`);

--
-- Índices para tabela `sys_tax_icms`
--
ALTER TABLE `sys_tax_icms`
  ADD PRIMARY KEY (`id_tax_icms`);

--
-- Índices para tabela `sys_users`
--
ALTER TABLE `sys_users`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `sys_users_created_by_foreign` (`created_by`),
  ADD KEY `sys_users_id_status_foreign` (`id_status`),
  ADD KEY `sys_users_id_department_foreign` (`id_department`);

--
-- Índices para tabela `sys_users_access`
--
ALTER TABLE `sys_users_access`
  ADD PRIMARY KEY (`id_users_access`),
  ADD KEY `sys_users_access_id_user_foreign` (`id_user`),
  ADD KEY `sys_users_access_id_route_foreign` (`id_route`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `bank_account_transations`
--
ALTER TABLE `bank_account_transations`
  MODIFY `id_bank_account_transation` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `mail_model_variables`
--
ALTER TABLE `mail_model_variables`
  MODIFY `id_mail_model_variables` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de tabela `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id_notification` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `notification_types`
--
ALTER TABLE `notification_types`
  MODIFY `id_notification_type` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `provider_rates`
--
ALTER TABLE `provider_rates`
  MODIFY `id_provider_rate` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `shipping_rates`
--
ALTER TABLE `shipping_rates`
  MODIFY `id_shipping_rate` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_bank_accounts`
--
ALTER TABLE `sys_bank_accounts`
  MODIFY `id_bank_account` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_billets`
--
ALTER TABLE `sys_billets`
  MODIFY `id_billet` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `sys_cashbooks`
--
ALTER TABLE `sys_cashbooks`
  MODIFY `id_cashbook` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `sys_cashbook_registers`
--
ALTER TABLE `sys_cashbook_registers`
  MODIFY `id_cashbook_register` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_checks`
--
ALTER TABLE `sys_checks`
  MODIFY `id_check` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_clients`
--
ALTER TABLE `sys_clients`
  MODIFY `id_client` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT de tabela `sys_client_contacts`
--
ALTER TABLE `sys_client_contacts`
  MODIFY `id_client_contact` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `sys_company`
--
ALTER TABLE `sys_company`
  MODIFY `id_company` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_contracts`
--
ALTER TABLE `sys_contracts`
  MODIFY `id_contract` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_contract_expense`
--
ALTER TABLE `sys_contract_expense`
  MODIFY `id_contract_expense` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_contract_files`
--
ALTER TABLE `sys_contract_files`
  MODIFY `id_contract_file` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_cost_center`
--
ALTER TABLE `sys_cost_center`
  MODIFY `id_cost_center` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `sys_departments`
--
ALTER TABLE `sys_departments`
  MODIFY `id_department` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `sys_logs`
--
ALTER TABLE `sys_logs`
  MODIFY `id_log` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_mail_models`
--
ALTER TABLE `sys_mail_models`
  MODIFY `id_mail_model` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `sys_notification_types_users`
--
ALTER TABLE `sys_notification_types_users`
  MODIFY `id_notification_types_user` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_productions`
--
ALTER TABLE `sys_productions`
  MODIFY `id_production` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_production_compositions`
--
ALTER TABLE `sys_production_compositions`
  MODIFY `id_production_composition` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_production_products`
--
ALTER TABLE `sys_production_products`
  MODIFY `id_production_product` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_products`
--
ALTER TABLE `sys_products`
  MODIFY `id_product` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `sys_product_batches`
--
ALTER TABLE `sys_product_batches`
  MODIFY `id_product_batch` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `sys_product_categorys`
--
ALTER TABLE `sys_product_categorys`
  MODIFY `id_product_category` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `sys_product_composition`
--
ALTER TABLE `sys_product_composition`
  MODIFY `id_product_composition` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_product_patrimony`
--
ALTER TABLE `sys_product_patrimony`
  MODIFY `id_product_patrimony` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_product_stocks`
--
ALTER TABLE `sys_product_stocks`
  MODIFY `id_product_stock` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `sys_product_taxes`
--
ALTER TABLE `sys_product_taxes`
  MODIFY `id_product_tax` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT de tabela `sys_product_types`
--
ALTER TABLE `sys_product_types`
  MODIFY `id_product_type` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `sys_providers`
--
ALTER TABLE `sys_providers`
  MODIFY `id_provider` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT de tabela `sys_provider_contacts`
--
ALTER TABLE `sys_provider_contacts`
  MODIFY `id_provider_contact` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `sys_purchase_budgets`
--
ALTER TABLE `sys_purchase_budgets`
  MODIFY `id_purchase_budget` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `sys_purchase_budget_products`
--
ALTER TABLE `sys_purchase_budget_products`
  MODIFY `id_purchase_budget_products` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `sys_purchase_invoice`
--
ALTER TABLE `sys_purchase_invoice`
  MODIFY `id_purchase_invoice` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_purchase_invoice_products`
--
ALTER TABLE `sys_purchase_invoice_products`
  MODIFY `id_purchase_invoice_product` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_purchase_orders`
--
ALTER TABLE `sys_purchase_orders`
  MODIFY `id_purchase_order` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_purchase_order_payments`
--
ALTER TABLE `sys_purchase_order_payments`
  MODIFY `id_purchase_order_payment` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `sys_purchase_reasons`
--
ALTER TABLE `sys_purchase_reasons`
  MODIFY `id_purchase_reason` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_purchase_requests`
--
ALTER TABLE `sys_purchase_requests`
  MODIFY `id_purchase_request` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_purchase_request_products`
--
ALTER TABLE `sys_purchase_request_products`
  MODIFY `id_purchase_request_product` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_quotations`
--
ALTER TABLE `sys_quotations`
  MODIFY `id_quotation` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_quotation_check`
--
ALTER TABLE `sys_quotation_check`
  MODIFY `id_quotation_check` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_quotation_products`
--
ALTER TABLE `sys_quotation_products`
  MODIFY `id_quotation_product` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_routes`
--
ALTER TABLE `sys_routes`
  MODIFY `id_route` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT de tabela `sys_sales`
--
ALTER TABLE `sys_sales`
  MODIFY `id_sale` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_sale_billet`
--
ALTER TABLE `sys_sale_billet`
  MODIFY `id_sale_billet` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_sale_invoice`
--
ALTER TABLE `sys_sale_invoice`
  MODIFY `id_sale_invoice` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_sale_invoice_correction`
--
ALTER TABLE `sys_sale_invoice_correction`
  MODIFY `id_sale_invoice_correction` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_sale_products`
--
ALTER TABLE `sys_sale_products`
  MODIFY `id_sale_product` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_sale_service_expenses`
--
ALTER TABLE `sys_sale_service_expenses`
  MODIFY `id_sale_service_expense` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_services`
--
ALTER TABLE `sys_services`
  MODIFY `id_service` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_service_expenses`
--
ALTER TABLE `sys_service_expenses`
  MODIFY `id_service_expense` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_shippings`
--
ALTER TABLE `sys_shippings`
  MODIFY `id_shipping` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `sys_shipping_contacts`
--
ALTER TABLE `sys_shipping_contacts`
  MODIFY `id_shipping_contact` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_sped`
--
ALTER TABLE `sys_sped`
  MODIFY `id_sped` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sys_status`
--
ALTER TABLE `sys_status`
  MODIFY `id_status` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `sys_stock`
--
ALTER TABLE `sys_stock`
  MODIFY `id_stock` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `sys_stock_requisitions`
--
ALTER TABLE `sys_stock_requisitions`
  MODIFY `id_stock_requisition` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `sys_stock_requisition_products`
--
ALTER TABLE `sys_stock_requisition_products`
  MODIFY `id_stock_requisition_product` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_stock_user_accesses`
--
ALTER TABLE `sys_stock_user_accesses`
  MODIFY `id_stock_user_access` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `sys_sub_routes`
--
ALTER TABLE `sys_sub_routes`
  MODIFY `id_sub_route` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT de tabela `sys_tax_icms`
--
ALTER TABLE `sys_tax_icms`
  MODIFY `id_tax_icms` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de tabela `sys_users`
--
ALTER TABLE `sys_users`
  MODIFY `id_user` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `sys_users_access`
--
ALTER TABLE `sys_users_access`
  MODIFY `id_users_access` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `bank_account_transations`
--
ALTER TABLE `bank_account_transations`
  ADD CONSTRAINT `bank_account_transations_id_bank_account_foreign` FOREIGN KEY (`id_bank_account`) REFERENCES `sys_bank_accounts` (`id_bank_account`),
  ADD CONSTRAINT `bank_account_transations_id_cashbook_register_foreign` FOREIGN KEY (`id_cashbook_register`) REFERENCES `sys_cashbook_registers` (`id_cashbook_register`);

--
-- Limitadores para a tabela `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `provider_rates`
--
ALTER TABLE `provider_rates`
  ADD CONSTRAINT `provider_rates_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `provider_rates_id_provider_foreign` FOREIGN KEY (`id_provider`) REFERENCES `sys_providers` (`id_provider`);

--
-- Limitadores para a tabela `shipping_rates`
--
ALTER TABLE `shipping_rates`
  ADD CONSTRAINT `shipping_rates_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `shipping_rates_id_shipping_foreign` FOREIGN KEY (`id_shipping`) REFERENCES `sys_shippings` (`id_shipping`);

--
-- Limitadores para a tabela `sys_billets`
--
ALTER TABLE `sys_billets`
  ADD CONSTRAINT `sys_billets_id_cashbook_foreign` FOREIGN KEY (`id_cashbook`) REFERENCES `sys_cashbooks` (`id_cashbook`),
  ADD CONSTRAINT `sys_billets_id_purchase_order_foreign` FOREIGN KEY (`id_purchase_order`) REFERENCES `sys_purchase_orders` (`id_purchase_order`),
  ADD CONSTRAINT `sys_billets_id_sale_foreign` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`);

--
-- Limitadores para a tabela `sys_cashbooks`
--
ALTER TABLE `sys_cashbooks`
  ADD CONSTRAINT `sys_cashbooks_id_purchase_order_foreign` FOREIGN KEY (`id_purchase_order`) REFERENCES `sys_purchase_orders` (`id_purchase_order`),
  ADD CONSTRAINT `sys_cashbooks_id_sale_foreign` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`);

--
-- Limitadores para a tabela `sys_cashbook_registers`
--
ALTER TABLE `sys_cashbook_registers`
  ADD CONSTRAINT `sys_cashbook_registers_id_bank_account_foreign` FOREIGN KEY (`id_bank_account`) REFERENCES `sys_bank_accounts` (`id_bank_account`),
  ADD CONSTRAINT `sys_cashbook_registers_id_billet_foreign` FOREIGN KEY (`id_billet`) REFERENCES `sys_billets` (`id_billet`),
  ADD CONSTRAINT `sys_cashbook_registers_id_cashbook_foreign` FOREIGN KEY (`id_cashbook`) REFERENCES `sys_cashbooks` (`id_cashbook`),
  ADD CONSTRAINT `sys_cashbook_registers_id_check_foreign` FOREIGN KEY (`id_check`) REFERENCES `sys_checks` (`id_check`);

--
-- Limitadores para a tabela `sys_checks`
--
ALTER TABLE `sys_checks`
  ADD CONSTRAINT `sys_checks_id_cashbook_foreign` FOREIGN KEY (`id_cashbook`) REFERENCES `sys_cashbooks` (`id_cashbook`),
  ADD CONSTRAINT `sys_checks_id_purchase_order_foreign` FOREIGN KEY (`id_purchase_order`) REFERENCES `sys_purchase_orders` (`id_purchase_order`),
  ADD CONSTRAINT `sys_checks_id_sale_foreign` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`);

--
-- Limitadores para a tabela `sys_clients`
--
ALTER TABLE `sys_clients`
  ADD CONSTRAINT `sys_clients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_client_contacts`
--
ALTER TABLE `sys_client_contacts`
  ADD CONSTRAINT `sys_client_contacts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_client_contacts_id_client_foreign` FOREIGN KEY (`id_client`) REFERENCES `sys_clients` (`id_client`);

--
-- Limitadores para a tabela `sys_contracts`
--
ALTER TABLE `sys_contracts`
  ADD CONSTRAINT `sys_contracts_id_client_foreign` FOREIGN KEY (`id_client`) REFERENCES `sys_clients` (`id_client`);

--
-- Limitadores para a tabela `sys_contract_expense`
--
ALTER TABLE `sys_contract_expense`
  ADD CONSTRAINT `sys_contract_expense_id_contract_foreign` FOREIGN KEY (`id_contract`) REFERENCES `sys_contracts` (`id_contract`),
  ADD CONSTRAINT `sys_contract_expense_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`);

--
-- Limitadores para a tabela `sys_contract_files`
--
ALTER TABLE `sys_contract_files`
  ADD CONSTRAINT `sys_contract_files_id_contract_foreign` FOREIGN KEY (`id_contract`) REFERENCES `sys_contracts` (`id_contract`);

--
-- Limitadores para a tabela `sys_cost_center`
--
ALTER TABLE `sys_cost_center`
  ADD CONSTRAINT `sys_cost_center_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_departments`
--
ALTER TABLE `sys_departments`
  ADD CONSTRAINT `sys_departments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_departments_id_cost_center_foreign` FOREIGN KEY (`id_cost_center`) REFERENCES `sys_cost_center` (`id_cost_center`);

--
-- Limitadores para a tabela `sys_logs`
--
ALTER TABLE `sys_logs`
  ADD CONSTRAINT `sys_logs_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_notification_types_users`
--
ALTER TABLE `sys_notification_types_users`
  ADD CONSTRAINT `sys_notification_types_users_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_productions`
--
ALTER TABLE `sys_productions`
  ADD CONSTRAINT `sys_productions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_productions_id_quotation_foreign` FOREIGN KEY (`id_quotation`) REFERENCES `sys_quotations` (`id_quotation`),
  ADD CONSTRAINT `sys_productions_id_stock_foreign` FOREIGN KEY (`id_stock`) REFERENCES `sys_stock` (`id_stock`);

--
-- Limitadores para a tabela `sys_production_compositions`
--
ALTER TABLE `sys_production_compositions`
  ADD CONSTRAINT `sys_production_compositions_id_new_product_batch_foreign` FOREIGN KEY (`id_new_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_production_compositions_id_product_batch_foreign` FOREIGN KEY (`id_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_production_compositions_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_production_compositions_id_production_product_foreign` FOREIGN KEY (`id_production_product`) REFERENCES `sys_production_products` (`id_production_product`),
  ADD CONSTRAINT `sys_production_compositions_id_stock_requisition_foreign` FOREIGN KEY (`id_stock_requisition`) REFERENCES `sys_stock_requisitions` (`id_stock_requisition`);

--
-- Limitadores para a tabela `sys_production_products`
--
ALTER TABLE `sys_production_products`
  ADD CONSTRAINT `sys_production_products_id_packing_foreign` FOREIGN KEY (`id_packing`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_production_products_id_product_batch_foreign` FOREIGN KEY (`id_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_production_products_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_production_products_id_production_foreign` FOREIGN KEY (`id_production`) REFERENCES `sys_productions` (`id_production`);

--
-- Limitadores para a tabela `sys_products`
--
ALTER TABLE `sys_products`
  ADD CONSTRAINT `sys_products_id_product_category_foreign` FOREIGN KEY (`id_product_category`) REFERENCES `sys_product_categorys` (`id_product_category`),
  ADD CONSTRAINT `sys_products_id_product_type_foreign` FOREIGN KEY (`id_product_type`) REFERENCES `sys_product_types` (`id_product_type`);

--
-- Limitadores para a tabela `sys_product_batches`
--
ALTER TABLE `sys_product_batches`
  ADD CONSTRAINT `sys_product_batches_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_product_batches_id_stock_foreign` FOREIGN KEY (`id_stock`) REFERENCES `sys_stock` (`id_stock`);

--
-- Limitadores para a tabela `sys_product_categorys`
--
ALTER TABLE `sys_product_categorys`
  ADD CONSTRAINT `sys_product_categorys_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_product_composition`
--
ALTER TABLE `sys_product_composition`
  ADD CONSTRAINT `sys_product_composition_id_composition_foreign` FOREIGN KEY (`id_composition`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_product_composition_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`);

--
-- Limitadores para a tabela `sys_product_patrimony`
--
ALTER TABLE `sys_product_patrimony`
  ADD CONSTRAINT `sys_product_patrimony_id_department_foreign` FOREIGN KEY (`id_department`) REFERENCES `sys_departments` (`id_department`),
  ADD CONSTRAINT `sys_product_patrimony_id_product_batch_foreign` FOREIGN KEY (`id_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_product_patrimony_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`);

--
-- Limitadores para a tabela `sys_product_stocks`
--
ALTER TABLE `sys_product_stocks`
  ADD CONSTRAINT `sys_product_stocks_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_product_stocks_id_stock_foreign` FOREIGN KEY (`id_stock`) REFERENCES `sys_stock` (`id_stock`);

--
-- Limitadores para a tabela `sys_product_taxes`
--
ALTER TABLE `sys_product_taxes`
  ADD CONSTRAINT `sys_product_taxes_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`);

--
-- Limitadores para a tabela `sys_product_types`
--
ALTER TABLE `sys_product_types`
  ADD CONSTRAINT `sys_product_types_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_providers`
--
ALTER TABLE `sys_providers`
  ADD CONSTRAINT `sys_providers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_provider_contacts`
--
ALTER TABLE `sys_provider_contacts`
  ADD CONSTRAINT `sys_provider_contacts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_provider_contacts_id_provider_foreign` FOREIGN KEY (`id_provider`) REFERENCES `sys_providers` (`id_provider`);

--
-- Limitadores para a tabela `sys_purchase_budgets`
--
ALTER TABLE `sys_purchase_budgets`
  ADD CONSTRAINT `sys_purchase_budgets_id_provider_foreign` FOREIGN KEY (`id_provider`) REFERENCES `sys_providers` (`id_provider`),
  ADD CONSTRAINT `sys_purchase_budgets_id_purchase_request_foreign` FOREIGN KEY (`id_purchase_request`) REFERENCES `sys_purchase_requests` (`id_purchase_request`),
  ADD CONSTRAINT `sys_purchase_budgets_id_shipping_foreign` FOREIGN KEY (`id_shipping`) REFERENCES `sys_shippings` (`id_shipping`);

--
-- Limitadores para a tabela `sys_purchase_budget_products`
--
ALTER TABLE `sys_purchase_budget_products`
  ADD CONSTRAINT `sys_purchase_budget_products_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_purchase_budget_products_id_purchase_budget_foreign` FOREIGN KEY (`id_purchase_budget`) REFERENCES `sys_purchase_budgets` (`id_purchase_budget`);

--
-- Limitadores para a tabela `sys_purchase_invoice`
--
ALTER TABLE `sys_purchase_invoice`
  ADD CONSTRAINT `sys_purchase_invoice_id_provider_foreign` FOREIGN KEY (`id_provider`) REFERENCES `sys_providers` (`id_provider`),
  ADD CONSTRAINT `sys_purchase_invoice_id_purchase_order_foreign` FOREIGN KEY (`id_purchase_order`) REFERENCES `sys_purchase_orders` (`id_purchase_order`),
  ADD CONSTRAINT `sys_purchase_invoice_id_shipping_foreign` FOREIGN KEY (`id_shipping`) REFERENCES `sys_shippings` (`id_shipping`);

--
-- Limitadores para a tabela `sys_purchase_invoice_products`
--
ALTER TABLE `sys_purchase_invoice_products`
  ADD CONSTRAINT `sys_purchase_invoice_products_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_purchase_invoice_products_id_purchase_invoice_foreign` FOREIGN KEY (`id_purchase_invoice`) REFERENCES `sys_purchase_invoice` (`id_purchase_invoice`);

--
-- Limitadores para a tabela `sys_purchase_orders`
--
ALTER TABLE `sys_purchase_orders`
  ADD CONSTRAINT `sys_purchase_orders_id_purchase_budget_foreign` FOREIGN KEY (`id_purchase_budget`) REFERENCES `sys_purchase_budgets` (`id_purchase_budget`),
  ADD CONSTRAINT `sys_purchase_orders_id_purchase_request_foreign` FOREIGN KEY (`id_purchase_request`) REFERENCES `sys_purchase_requests` (`id_purchase_request`),
  ADD CONSTRAINT `sys_purchase_orders_id_status_foreign` FOREIGN KEY (`id_status`) REFERENCES `sys_status` (`id_status`);

--
-- Limitadores para a tabela `sys_purchase_order_payments`
--
ALTER TABLE `sys_purchase_order_payments`
  ADD CONSTRAINT `sys_purchase_order_payments_id_purchase_order_foreign` FOREIGN KEY (`id_purchase_order`) REFERENCES `sys_purchase_orders` (`id_purchase_order`);

--
-- Limitadores para a tabela `sys_purchase_reasons`
--
ALTER TABLE `sys_purchase_reasons`
  ADD CONSTRAINT `sys_purchase_reasons_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_purchase_requests`
--
ALTER TABLE `sys_purchase_requests`
  ADD CONSTRAINT `sys_purchase_requests_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_purchase_requests_id_purchase_reason_foreign` FOREIGN KEY (`id_purchase_reason`) REFERENCES `sys_purchase_reasons` (`id_purchase_reason`),
  ADD CONSTRAINT `sys_purchase_requests_id_stock_foreign` FOREIGN KEY (`id_stock`) REFERENCES `sys_stock` (`id_stock`),
  ADD CONSTRAINT `sys_purchase_requests_purchase_request_approved_by_foreign` FOREIGN KEY (`purchase_request_approved_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_purchase_requests_purchase_request_buyer_foreign` FOREIGN KEY (`purchase_request_buyer`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_purchase_request_products`
--
ALTER TABLE `sys_purchase_request_products`
  ADD CONSTRAINT `sys_purchase_request_products_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_purchase_request_products_id_purchase_request_foreign` FOREIGN KEY (`id_purchase_request`) REFERENCES `sys_purchase_requests` (`id_purchase_request`);

--
-- Limitadores para a tabela `sys_quotations`
--
ALTER TABLE `sys_quotations`
  ADD CONSTRAINT `sys_quotations_id_client_foreign` FOREIGN KEY (`id_client`) REFERENCES `sys_clients` (`id_client`),
  ADD CONSTRAINT `sys_quotations_id_seller_foreign` FOREIGN KEY (`id_seller`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_quotations_id_shipping_foreign` FOREIGN KEY (`id_shipping`) REFERENCES `sys_shippings` (`id_shipping`);

--
-- Limitadores para a tabela `sys_quotation_check`
--
ALTER TABLE `sys_quotation_check`
  ADD CONSTRAINT `sys_quotation_check_id_quotation_foreign` FOREIGN KEY (`id_quotation`) REFERENCES `sys_quotations` (`id_quotation`);

--
-- Limitadores para a tabela `sys_quotation_products`
--
ALTER TABLE `sys_quotation_products`
  ADD CONSTRAINT `sys_quotation_products_id_product_batch_foreign` FOREIGN KEY (`id_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_quotation_products_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_quotation_products_id_quotation_foreign` FOREIGN KEY (`id_quotation`) REFERENCES `sys_quotations` (`id_quotation`);

--
-- Limitadores para a tabela `sys_sales`
--
ALTER TABLE `sys_sales`
  ADD CONSTRAINT `sys_sales_id_client_foreign` FOREIGN KEY (`id_client`) REFERENCES `sys_clients` (`id_client`),
  ADD CONSTRAINT `sys_sales_id_quotation_foreign` FOREIGN KEY (`id_quotation`) REFERENCES `sys_quotations` (`id_quotation`),
  ADD CONSTRAINT `sys_sales_id_seller_foreign` FOREIGN KEY (`id_seller`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_sales_id_service_foreign` FOREIGN KEY (`id_service`) REFERENCES `sys_services` (`id_service`),
  ADD CONSTRAINT `sys_sales_id_shipping_foreign` FOREIGN KEY (`id_shipping`) REFERENCES `sys_shippings` (`id_shipping`);

--
-- Limitadores para a tabela `sys_sale_billet`
--
ALTER TABLE `sys_sale_billet`
  ADD CONSTRAINT `sys_sale_billet_id_sale_foreign` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`);

--
-- Limitadores para a tabela `sys_sale_invoice`
--
ALTER TABLE `sys_sale_invoice`
  ADD CONSTRAINT `sys_sale_invoice_id_sale_foreign` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`);

--
-- Limitadores para a tabela `sys_sale_invoice_correction`
--
ALTER TABLE `sys_sale_invoice_correction`
  ADD CONSTRAINT `sys_sale_invoice_correction_id_sale_invoice_foreign` FOREIGN KEY (`id_sale_invoice`) REFERENCES `sys_sale_invoice` (`id_sale_invoice`);

--
-- Limitadores para a tabela `sys_sale_products`
--
ALTER TABLE `sys_sale_products`
  ADD CONSTRAINT `sys_sale_products_id_product_batch_foreign` FOREIGN KEY (`id_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_sale_products_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_sale_products_id_sale_foreign` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`);

--
-- Limitadores para a tabela `sys_sale_service_expenses`
--
ALTER TABLE `sys_sale_service_expenses`
  ADD CONSTRAINT `sys_sale_service_expenses_id_product_batch_foreign` FOREIGN KEY (`id_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_sale_service_expenses_id_sale_foreign` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`),
  ADD CONSTRAINT `sys_sale_service_expenses_id_service_expense_foreign` FOREIGN KEY (`id_service_expense`) REFERENCES `sys_service_expenses` (`id_service_expense`);

--
-- Limitadores para a tabela `sys_service_expenses`
--
ALTER TABLE `sys_service_expenses`
  ADD CONSTRAINT `sys_service_expenses_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_service_expenses_id_service_foreign` FOREIGN KEY (`id_service`) REFERENCES `sys_services` (`id_service`);

--
-- Limitadores para a tabela `sys_shippings`
--
ALTER TABLE `sys_shippings`
  ADD CONSTRAINT `sys_shippings_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_shipping_contacts`
--
ALTER TABLE `sys_shipping_contacts`
  ADD CONSTRAINT `sys_shipping_contacts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_shipping_contacts_id_shipping_foreign` FOREIGN KEY (`id_shipping`) REFERENCES `sys_shippings` (`id_shipping`);

--
-- Limitadores para a tabela `sys_sped`
--
ALTER TABLE `sys_sped`
  ADD CONSTRAINT `sys_sped_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_stock`
--
ALTER TABLE `sys_stock`
  ADD CONSTRAINT `sys_stock_id_department_foreign` FOREIGN KEY (`id_department`) REFERENCES `sys_departments` (`id_department`);

--
-- Limitadores para a tabela `sys_stock_requisitions`
--
ALTER TABLE `sys_stock_requisitions`
  ADD CONSTRAINT `sys_stock_requisitions_stock_requisition_destiny_foreign` FOREIGN KEY (`stock_requisition_destiny`) REFERENCES `sys_stock` (`id_stock`),
  ADD CONSTRAINT `sys_stock_requisitions_stock_requisition_origin_foreign` FOREIGN KEY (`stock_requisition_origin`) REFERENCES `sys_stock` (`id_stock`),
  ADD CONSTRAINT `sys_stock_requisitions_stock_requisition_requester_foreign` FOREIGN KEY (`stock_requisition_requester`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_stock_requisition_products`
--
ALTER TABLE `sys_stock_requisition_products`
  ADD CONSTRAINT `sys_stock_requisition_products_id_product_batch_foreign` FOREIGN KEY (`id_product_batch`) REFERENCES `sys_product_batches` (`id_product_batch`),
  ADD CONSTRAINT `sys_stock_requisition_products_id_product_foreign` FOREIGN KEY (`id_product`) REFERENCES `sys_products` (`id_product`),
  ADD CONSTRAINT `sys_stock_requisition_products_id_stock_requisition_foreign` FOREIGN KEY (`id_stock_requisition`) REFERENCES `sys_stock_requisitions` (`id_stock_requisition`);

--
-- Limitadores para a tabela `sys_stock_user_accesses`
--
ALTER TABLE `sys_stock_user_accesses`
  ADD CONSTRAINT `sys_stock_user_accesses_id_stock_foreign` FOREIGN KEY (`id_stock`) REFERENCES `sys_stock` (`id_stock`),
  ADD CONSTRAINT `sys_stock_user_accesses_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `sys_users` (`id_user`);

--
-- Limitadores para a tabela `sys_sub_routes`
--
ALTER TABLE `sys_sub_routes`
  ADD CONSTRAINT `sys_sub_routes_id_route_foreign` FOREIGN KEY (`id_route`) REFERENCES `sys_routes` (`id_route`);

--
-- Limitadores para a tabela `sys_users`
--
ALTER TABLE `sys_users`
  ADD CONSTRAINT `sys_users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `sys_users` (`id_user`),
  ADD CONSTRAINT `sys_users_id_department_foreign` FOREIGN KEY (`id_department`) REFERENCES `sys_departments` (`id_department`),
  ADD CONSTRAINT `sys_users_id_status_foreign` FOREIGN KEY (`id_status`) REFERENCES `sys_status` (`id_status`);

--
-- Limitadores para a tabela `sys_users_access`
--
ALTER TABLE `sys_users_access`
  ADD CONSTRAINT `sys_users_access_id_route_foreign` FOREIGN KEY (`id_route`) REFERENCES `sys_routes` (`id_route`),
  ADD CONSTRAINT `sys_users_access_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `sys_users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
