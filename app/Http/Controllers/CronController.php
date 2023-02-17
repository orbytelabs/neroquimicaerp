-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 17/02/2023 às 12:22
-- Versão do servidor: 5.7.40-0ubuntu0.18.04.1
-- Versão do PHP: 8.1.14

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
-- Estrutura para tabela `sys_queue_invoices`
--

CREATE TABLE `sys_queue_invoices` (
  `id_queue_invoice` int(10) UNSIGNED NOT NULL,
  `queue_invoice_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `queue_invoice_description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_nature` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_expenses` decimal(24,6) DEFAULT NULL,
  `queue_invoice_weight` decimal(24,6) DEFAULT NULL,
  `queue_invoice_liquid_weight` decimal(24,6) DEFAULT NULL,
  `queue_invoice_nfe_key` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_delivery_method` int(11) DEFAULT NULL,
  `queue_invoice_volume` decimal(24,6) DEFAULT NULL,
  `queue_invoice_delivery_time` int(11) DEFAULT NULL,
  `queue_invoice_payment_terms` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_status_desc` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_pdf` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_xml` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_serie` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_access_key` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_auth_date` datetime DEFAULT NULL,
  `queue_invoice_protocol` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `queue_invoice_cst_icms` int(11) DEFAULT NULL,
  `queue_invoice_cst_ipi` int(11) DEFAULT NULL,
  `queue_invoice_status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_sale` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `sys_queue_invoices`
--

INSERT INTO `sys_queue_invoices` (`id_queue_invoice`, `queue_invoice_id`, `queue_invoice_description`, `queue_invoice_nature`, `queue_invoice_expenses`, `queue_invoice_weight`, `queue_invoice_liquid_weight`, `queue_invoice_nfe_key`, `queue_invoice_delivery_method`, `queue_invoice_volume`, `queue_invoice_delivery_time`, `queue_invoice_payment_terms`, `queue_invoice_status_desc`, `queue_invoice_pdf`, `queue_invoice_xml`, `queue_invoice_number`, `queue_invoice_serie`, `queue_invoice_access_key`, `queue_invoice_auth_date`, `queue_invoice_protocol`, `queue_invoice_cst_icms`, `queue_invoice_cst_ipi`, `queue_invoice_status`, `id_sale`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'NQNF-C6F78QRT', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Negada', NULL, '2023-02-10 09:37:23', '2023-02-10 09:56:38', NULL),
(2, 'NQNF-D6528', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Autorizada', NULL, '2023-02-13 11:41:12', '2023-02-13 11:41:22', NULL),
(3, 'NQOV-472FCDAA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Autorizada', NULL, '2023-02-13 13:21:37', '2023-02-13 13:21:47', NULL),
(4, 'NQOV-0769EBD9', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Autorizada', NULL, '2023-02-14 14:23:14', '2023-02-14 14:23:28', NULL),
(5, 'NQOV-EF17A6DC', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Autorizada', NULL, '2023-02-15 10:43:32', '2023-02-15 10:43:59', NULL),
(6, 'NQNF-A66E3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Autorizada', NULL, '2023-02-16 09:52:18', '2023-02-16 09:52:29', NULL),
(7, 'NQNF-E548B', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Autorizada', NULL, '2023-02-16 11:02:21', '2023-02-16 11:02:32', NULL),
(8, 'NQOV-0B7D38DD1d82c3aac66c1efa9df7e9941f3f3789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EmProcessoDeAutorizacao', NULL, '2023-02-17 08:59:11', '2023-02-17 09:12:04', NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `sys_queue_invoices`
--
ALTER TABLE `sys_queue_invoices`
  ADD PRIMARY KEY (`id_queue_invoice`),
  ADD KEY `id_sale` (`id_sale`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `sys_queue_invoices`
--
ALTER TABLE `sys_queue_invoices`
  MODIFY `id_queue_invoice` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `sys_queue_invoices`
--
ALTER TABLE `sys_queue_invoices`
  ADD CONSTRAINT `sys_queue_invoices_ibfk_1` FOREIGN KEY (`id_sale`) REFERENCES `sys_sales` (`id_sale`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
