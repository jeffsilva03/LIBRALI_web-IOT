-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql100.infinityfree.com
-- Generation Time: Dec 12, 2025 at 12:29 PM
-- Server version: 10.6.22-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40602793_librali`
--

-- --------------------------------------------------------

--
-- Table structure for table `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id` int(11) NOT NULL,
  `inscricao_id` int(11) NOT NULL,
  `pontuacao` decimal(5,2) NOT NULL,
  `total_questoes` int(11) NOT NULL DEFAULT 10,
  `aprovado` tinyint(1) NOT NULL DEFAULT 0,
  `respostas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL
) ;

--
-- Dumping data for table `avaliacoes`
--

INSERT INTO `avaliacoes` (`id`, `inscricao_id`, `pontuacao`, `total_questoes`, `aprovado`, `respostas`, `tempo_gasto`, `tentativa`, `data_avaliacao`) VALUES
(1, 5, '1.00', 10, 0, '[{\"questao_id\":1,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"},{\"questao_id\":5,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":10,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Praticar devagar no in\\u00edcio ajuda a memorizar corretamente as configura\\u00e7\\u00f5es das m\\u00e3os. A velocidade vem naturalmente com a pr\\u00e1tica.\"},{\"questao_id\":8,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto portugu\\u00eas.\"},{\"questao_id\":34,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Praticar devagar no in\\u00edcio ajuda a memorizar corretamente as configura\\u00e7\\u00f5es das m\\u00e3os. A velocidade vem naturalmente com a pr\\u00e1tica.\"},{\"questao_id\":6,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Os n\\u00fameros 16-19 s\\u00e3o formados pela combina\\u00e7\\u00e3o do 10 + o n\\u00famero correspondente da unidade (6, 7, 8, 9).\"},{\"questao_id\":29,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":9,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Para uma boa execu\\u00e7\\u00e3o, \\u00e9 importante ter clareza nos movimentos, precis\\u00e3o na configura\\u00e7\\u00e3o das m\\u00e3os e posicionamento correto.\"},{\"questao_id\":32,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto portugu\\u00eas.\"},{\"questao_id\":31,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"A palma da m\\u00e3o deve estar voltada para frente (para a pessoa que est\\u00e1 observando) na maioria das letras.\"}]', 0, 1, '2025-11-07 11:54:06'),
(2, 5, '2.00', 10, 0, '[{\"questao_id\":1,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true},{\"questao_id\":34,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false},{\"questao_id\":3,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false},{\"questao_id\":31,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false},{\"questao_id\":5,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false},{\"questao_id\":8,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false},{\"questao_id\":33,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false},{\"questao_id\":30,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true},{\"questao_id\":10,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false},{\"questao_id\":4,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false}]', 0, 2, '2025-11-07 12:00:21'),
(3, 3, '0.00', 10, 0, '[{\"questao_id\":73,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A datilologia deve ser feita na altura do ombro com a palma voltada para o interlocutor. Este posicionamento permite melhor visualiza\\u00e7\\u00e3o, clareza na comunica\\u00e7\\u00e3o e conforto para ambos os comunicadores.\"},{\"questao_id\":79,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Em Libras, a linha do tempo \\u00e9 espacial e segue a l\\u00f3gica: PASSADO \\u00e9 indicado atr\\u00e1s\\/sobre o ombro (ONTEM), PRESENTE pr\\u00f3ximo ao corpo (HOJE, AGORA), e FUTURO \\u00e0 frente do corpo (AMANH\\u00c3). Esta organiza\\u00e7\\u00e3o espacial \\u00e9 consistente.\"},{\"questao_id\":71,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A express\\u00e3o facial e corporal s\\u00e3o elementos gramaticais essenciais em Libras, n\\u00e3o apenas complementares. Elas transmitem o sentimento adequado e tornam a comunica\\u00e7\\u00e3o natural e expressiva nas sauda\\u00e7\\u00f5es.\"},{\"questao_id\":78,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O espa\\u00e7o tridimensional em Libras tem fun\\u00e7\\u00e3o lingu\\u00edstica: pontos espec\\u00edficos no espa\\u00e7o representam localiza\\u00e7\\u00f5es reais (casa aqui, escola ali, hospital l\\u00e1), e movimentos entre esses pontos indicam trajet\\u00f3rias e dire\\u00e7\\u00f5es de deslocamento.\"},{\"questao_id\":75,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Marcadores temporais (MANH\\u00c3, TARDE, NOITE, hor\\u00e1rios) s\\u00e3o essenciais para situar as atividades no tempo e dar clareza \\u00e0 narrativa da rotina di\\u00e1ria. Eles organizam a sequ\\u00eancia de eventos e facilitam a compreens\\u00e3o.\"},{\"questao_id\":77,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Aproximadamente 70-80% da comunica\\u00e7\\u00e3o emocional em Libras vem da express\\u00e3o facial, que \\u00e9 um elemento GRAMATICAL essencial, n\\u00e3o apenas complementar. A express\\u00e3o facial diferencia significados e \\u00e9 obrigat\\u00f3ria em muitas estruturas.\"},{\"questao_id\":72,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"O sinal-nome \\u00e9 um sinal espec\\u00edfico que identifica uma pessoa na comunidade surda. Ele \\u00e9 geralmente dado por uma pessoa surda e baseado em caracter\\u00edsticas marcantes da pessoa, complementando ou substituindo a soletra\\u00e7\\u00e3o do nome.\"},{\"questao_id\":76,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A intensidade emocional em Libras \\u00e9 expressa atrav\\u00e9s da amplitude do movimento, express\\u00e3o facial mais marcada e proximidade ao cora\\u00e7\\u00e3o. AMAR \\u00e9 uma vers\\u00e3o intensificada de GOSTAR, com movimento mais amplo e emo\\u00e7\\u00e3o mais forte.\"},{\"questao_id\":80,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Uma narrativa completa em Libras deve integrar m\\u00faltiplos elementos: marcadores temporais (S\\u00c1BADO, DOMINGO), lugares (PARQUE, CASA), emo\\u00e7\\u00f5es com express\\u00e3o facial adequada, sequ\\u00eancia l\\u00f3gica de eventos (PRIMEIRO, DEPOIS, FINALMENTE) e uso consistente do espa\\u00e7o.\"},{\"questao_id\":74,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A leitura eficiente de datilologia vem de reconhecer padr\\u00f5es gerais das palavras, n\\u00e3o letras isoladas. O c\\u00e9rebro processa palavras completas mais rapidamente do que letras individuais, similar \\u00e0 leitura em portugu\\u00eas.\"}]', 0, 1, '2025-11-07 17:06:37'),
(4, 3, '0.00', 10, 0, '[{\"questao_id\":77,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Aproximadamente 70-80% da comunica\\u00e7\\u00e3o emocional em Libras vem da express\\u00e3o facial, que \\u00e9 um elemento GRAMATICAL essencial, n\\u00e3o apenas complementar. A express\\u00e3o facial diferencia significados e \\u00e9 obrigat\\u00f3ria em muitas estruturas.\"},{\"questao_id\":73,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A datilologia deve ser feita na altura do ombro com a palma voltada para o interlocutor. Este posicionamento permite melhor visualiza\\u00e7\\u00e3o, clareza na comunica\\u00e7\\u00e3o e conforto para ambos os comunicadores.\"},{\"questao_id\":71,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A express\\u00e3o facial e corporal s\\u00e3o elementos gramaticais essenciais em Libras, n\\u00e3o apenas complementares. Elas transmitem o sentimento adequado e tornam a comunica\\u00e7\\u00e3o natural e expressiva nas sauda\\u00e7\\u00f5es.\"},{\"questao_id\":75,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Marcadores temporais (MANH\\u00c3, TARDE, NOITE, hor\\u00e1rios) s\\u00e3o essenciais para situar as atividades no tempo e dar clareza \\u00e0 narrativa da rotina di\\u00e1ria. Eles organizam a sequ\\u00eancia de eventos e facilitam a compreens\\u00e3o.\"},{\"questao_id\":76,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A intensidade emocional em Libras \\u00e9 expressa atrav\\u00e9s da amplitude do movimento, express\\u00e3o facial mais marcada e proximidade ao cora\\u00e7\\u00e3o. AMAR \\u00e9 uma vers\\u00e3o intensificada de GOSTAR, com movimento mais amplo e emo\\u00e7\\u00e3o mais forte.\"},{\"questao_id\":74,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A leitura eficiente de datilologia vem de reconhecer padr\\u00f5es gerais das palavras, n\\u00e3o letras isoladas. O c\\u00e9rebro processa palavras completas mais rapidamente do que letras individuais, similar \\u00e0 leitura em portugu\\u00eas.\"},{\"questao_id\":79,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Em Libras, a linha do tempo \\u00e9 espacial e segue a l\\u00f3gica: PASSADO \\u00e9 indicado atr\\u00e1s\\/sobre o ombro (ONTEM), PRESENTE pr\\u00f3ximo ao corpo (HOJE, AGORA), e FUTURO \\u00e0 frente do corpo (AMANH\\u00c3). Esta organiza\\u00e7\\u00e3o espacial \\u00e9 consistente.\"},{\"questao_id\":72,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"O sinal-nome \\u00e9 um sinal espec\\u00edfico que identifica uma pessoa na comunidade surda. Ele \\u00e9 geralmente dado por uma pessoa surda e baseado em caracter\\u00edsticas marcantes da pessoa, complementando ou substituindo a soletra\\u00e7\\u00e3o do nome.\"},{\"questao_id\":80,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Uma narrativa completa em Libras deve integrar m\\u00faltiplos elementos: marcadores temporais (S\\u00c1BADO, DOMINGO), lugares (PARQUE, CASA), emo\\u00e7\\u00f5es com express\\u00e3o facial adequada, sequ\\u00eancia l\\u00f3gica de eventos (PRIMEIRO, DEPOIS, FINALMENTE) e uso consistente do espa\\u00e7o.\"},{\"questao_id\":78,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O espa\\u00e7o tridimensional em Libras tem fun\\u00e7\\u00e3o lingu\\u00edstica: pontos espec\\u00edficos no espa\\u00e7o representam localiza\\u00e7\\u00f5es reais (casa aqui, escola ali, hospital l\\u00e1), e movimentos entre esses pontos indicam trajet\\u00f3rias e dire\\u00e7\\u00f5es de deslocamento.\"}]', 0, 2, '2025-11-07 17:12:08'),
(5, 3, '8.00', 10, 1, '[{\"questao_id\":76,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A intensidade emocional em Libras \\u00e9 expressa atrav\\u00e9s da amplitude do movimento, express\\u00e3o facial mais marcada e proximidade ao cora\\u00e7\\u00e3o. AMAR \\u00e9 uma vers\\u00e3o intensificada de GOSTAR, com movimento mais amplo e emo\\u00e7\\u00e3o mais forte.\"},{\"questao_id\":78,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O espa\\u00e7o tridimensional em Libras tem fun\\u00e7\\u00e3o lingu\\u00edstica: pontos espec\\u00edficos no espa\\u00e7o representam localiza\\u00e7\\u00f5es reais (casa aqui, escola ali, hospital l\\u00e1), e movimentos entre esses pontos indicam trajet\\u00f3rias e dire\\u00e7\\u00f5es de deslocamento.\"},{\"questao_id\":75,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Marcadores temporais (MANH\\u00c3, TARDE, NOITE, hor\\u00e1rios) s\\u00e3o essenciais para situar as atividades no tempo e dar clareza \\u00e0 narrativa da rotina di\\u00e1ria. Eles organizam a sequ\\u00eancia de eventos e facilitam a compreens\\u00e3o.\"},{\"questao_id\":77,\"resposta_usuario\":3,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Aproximadamente 70-80% da comunica\\u00e7\\u00e3o emocional em Libras vem da express\\u00e3o facial, que \\u00e9 um elemento GRAMATICAL essencial, n\\u00e3o apenas complementar. A express\\u00e3o facial diferencia significados e \\u00e9 obrigat\\u00f3ria em muitas estruturas.\"},{\"questao_id\":71,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A express\\u00e3o facial e corporal s\\u00e3o elementos gramaticais essenciais em Libras, n\\u00e3o apenas complementares. Elas transmitem o sentimento adequado e tornam a comunica\\u00e7\\u00e3o natural e expressiva nas sauda\\u00e7\\u00f5es.\"},{\"questao_id\":72,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"O sinal-nome \\u00e9 um sinal espec\\u00edfico que identifica uma pessoa na comunidade surda. Ele \\u00e9 geralmente dado por uma pessoa surda e baseado em caracter\\u00edsticas marcantes da pessoa, complementando ou substituindo a soletra\\u00e7\\u00e3o do nome.\"},{\"questao_id\":73,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A datilologia deve ser feita na altura do ombro com a palma voltada para o interlocutor. Este posicionamento permite melhor visualiza\\u00e7\\u00e3o, clareza na comunica\\u00e7\\u00e3o e conforto para ambos os comunicadores.\"},{\"questao_id\":79,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Em Libras, a linha do tempo \\u00e9 espacial e segue a l\\u00f3gica: PASSADO \\u00e9 indicado atr\\u00e1s\\/sobre o ombro (ONTEM), PRESENTE pr\\u00f3ximo ao corpo (HOJE, AGORA), e FUTURO \\u00e0 frente do corpo (AMANH\\u00c3). Esta organiza\\u00e7\\u00e3o espacial \\u00e9 consistente.\"},{\"questao_id\":74,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A leitura eficiente de datilologia vem de reconhecer padr\\u00f5es gerais das palavras, n\\u00e3o letras isoladas. O c\\u00e9rebro processa palavras completas mais rapidamente do que letras individuais, similar \\u00e0 leitura em portugu\\u00eas.\"},{\"questao_id\":80,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Uma narrativa completa em Libras deve integrar m\\u00faltiplos elementos: marcadores temporais (S\\u00c1BADO, DOMINGO), lugares (PARQUE, CASA), emo\\u00e7\\u00f5es com express\\u00e3o facial adequada, sequ\\u00eancia l\\u00f3gica de eventos (PRIMEIRO, DEPOIS, FINALMENTE) e uso consistente do espa\\u00e7o.\"}]', 1, 3, '2025-11-07 17:13:28'),
(6, 5, '6.00', 10, 0, '[{\"questao_id\":34,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Praticar devagar no in\\u00edcio ajuda a memorizar corretamente as configura\\u00e7\\u00f5es das m\\u00e3os. A velocidade vem naturalmente com a pr\\u00e1tica.\"},{\"questao_id\":31,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"A palma da m\\u00e3o deve estar voltada para frente (para a pessoa que est\\u00e1 observando) na maioria das letras.\"},{\"questao_id\":5,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":27,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"Usa-se a m\\u00e3o dominante (direita para destros, esquerda para canhotos).\"},{\"questao_id\":25,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"},{\"questao_id\":8,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto portugu\\u00eas.\"},{\"questao_id\":9,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"Para uma boa execu\\u00e7\\u00e3o, \\u00e9 importante ter clareza nos movimentos, precis\\u00e3o na configura\\u00e7\\u00e3o das m\\u00e3os e posicionamento correto.\"},{\"questao_id\":2,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O alfabeto manual deve ser feito na altura do peito para melhor visualiza\\u00e7\\u00e3o.\"},{\"questao_id\":4,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"No n\\u00famero 6, o polegar fica aberto (estendido), enquanto no W do alfabeto o polegar fica fechado.\"},{\"questao_id\":29,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"}]', 0, 3, '2025-11-07 17:16:37'),
(7, 5, '2.00', 10, 0, '[{\"questao_id\":28,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"No n\\u00famero 6, o polegar fica aberto (estendido), enquanto no W do alfabeto o polegar fica fechado.\"},{\"questao_id\":6,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Os n\\u00fameros 16-19 s\\u00e3o formados pela combina\\u00e7\\u00e3o do 10 + o n\\u00famero correspondente da unidade (6, 7, 8, 9).\"},{\"questao_id\":1,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"},{\"questao_id\":26,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual deve ser feito na altura do peito para melhor visualiza\\u00e7\\u00e3o.\"},{\"questao_id\":5,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":31,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"A palma da m\\u00e3o deve estar voltada para frente (para a pessoa que est\\u00e1 observando) na maioria das letras.\"},{\"questao_id\":8,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto portugu\\u00eas.\"},{\"questao_id\":33,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Para uma boa execu\\u00e7\\u00e3o, \\u00e9 importante ter clareza nos movimentos, precis\\u00e3o na configura\\u00e7\\u00e3o das m\\u00e3os e posicionamento correto.\"},{\"questao_id\":4,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"No n\\u00famero 6, o polegar fica aberto (estendido), enquanto no W do alfabeto o polegar fica fechado.\"},{\"questao_id\":27,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Usa-se a m\\u00e3o dominante (direita para destros, esquerda para canhotos).\"}]', 0, 4, '2025-11-07 17:17:29'),
(8, 5, '2.00', 10, 0, '[{\"questao_id\":3,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Usa-se a m\\u00e3o dominante (direita para destros, esquerda para canhotos).\"},{\"questao_id\":29,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":31,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"A palma da m\\u00e3o deve estar voltada para frente (para a pessoa que est\\u00e1 observando) na maioria das letras.\"},{\"questao_id\":2,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual deve ser feito na altura do peito para melhor visualiza\\u00e7\\u00e3o.\"},{\"questao_id\":1,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"},{\"questao_id\":6,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Os n\\u00fameros 16-19 s\\u00e3o formados pela combina\\u00e7\\u00e3o do 10 + o n\\u00famero correspondente da unidade (6, 7, 8, 9).\"},{\"questao_id\":27,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"Usa-se a m\\u00e3o dominante (direita para destros, esquerda para canhotos).\"},{\"questao_id\":26,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual deve ser feito na altura do peito para melhor visualiza\\u00e7\\u00e3o.\"},{\"questao_id\":9,\"resposta_usuario\":-1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Para uma boa execu\\u00e7\\u00e3o, \\u00e9 importante ter clareza nos movimentos, precis\\u00e3o na configura\\u00e7\\u00e3o das m\\u00e3os e posicionamento correto.\"},{\"questao_id\":25,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"}]', 0, 5, '2025-11-07 17:17:57'),
(9, 6, '8.00', 10, 1, '[{\"questao_id\":79,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Em Libras, a linha do tempo \\u00e9 espacial e segue a l\\u00f3gica: PASSADO \\u00e9 indicado atr\\u00e1s\\/sobre o ombro (ONTEM), PRESENTE pr\\u00f3ximo ao corpo (HOJE, AGORA), e FUTURO \\u00e0 frente do corpo (AMANH\\u00c3). Esta organiza\\u00e7\\u00e3o espacial \\u00e9 consistente.\"},{\"questao_id\":73,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A datilologia deve ser feita na altura do ombro com a palma voltada para o interlocutor. Este posicionamento permite melhor visualiza\\u00e7\\u00e3o, clareza na comunica\\u00e7\\u00e3o e conforto para ambos os comunicadores.\"},{\"questao_id\":78,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O espa\\u00e7o tridimensional em Libras tem fun\\u00e7\\u00e3o lingu\\u00edstica: pontos espec\\u00edficos no espa\\u00e7o representam localiza\\u00e7\\u00f5es reais (casa aqui, escola ali, hospital l\\u00e1), e movimentos entre esses pontos indicam trajet\\u00f3rias e dire\\u00e7\\u00f5es de deslocamento.\"},{\"questao_id\":80,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Uma narrativa completa em Libras deve integrar m\\u00faltiplos elementos: marcadores temporais (S\\u00c1BADO, DOMINGO), lugares (PARQUE, CASA), emo\\u00e7\\u00f5es com express\\u00e3o facial adequada, sequ\\u00eancia l\\u00f3gica de eventos (PRIMEIRO, DEPOIS, FINALMENTE) e uso consistente do espa\\u00e7o.\"},{\"questao_id\":71,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A express\\u00e3o facial e corporal s\\u00e3o elementos gramaticais essenciais em Libras, n\\u00e3o apenas complementares. Elas transmitem o sentimento adequado e tornam a comunica\\u00e7\\u00e3o natural e expressiva nas sauda\\u00e7\\u00f5es.\"},{\"questao_id\":77,\"resposta_usuario\":3,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Aproximadamente 70-80% da comunica\\u00e7\\u00e3o emocional em Libras vem da express\\u00e3o facial, que \\u00e9 um elemento GRAMATICAL essencial, n\\u00e3o apenas complementar. A express\\u00e3o facial diferencia significados e \\u00e9 obrigat\\u00f3ria em muitas estruturas.\"},{\"questao_id\":74,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A leitura eficiente de datilologia vem de reconhecer padr\\u00f5es gerais das palavras, n\\u00e3o letras isoladas. O c\\u00e9rebro processa palavras completas mais rapidamente do que letras individuais, similar \\u00e0 leitura em portugu\\u00eas.\"},{\"questao_id\":76,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A intensidade emocional em Libras \\u00e9 expressa atrav\\u00e9s da amplitude do movimento, express\\u00e3o facial mais marcada e proximidade ao cora\\u00e7\\u00e3o. AMAR \\u00e9 uma vers\\u00e3o intensificada de GOSTAR, com movimento mais amplo e emo\\u00e7\\u00e3o mais forte.\"},{\"questao_id\":72,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"O sinal-nome \\u00e9 um sinal espec\\u00edfico que identifica uma pessoa na comunidade surda. Ele \\u00e9 geralmente dado por uma pessoa surda e baseado em caracter\\u00edsticas marcantes da pessoa, complementando ou substituindo a soletra\\u00e7\\u00e3o do nome.\"},{\"questao_id\":75,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Marcadores temporais (MANH\\u00c3, TARDE, NOITE, hor\\u00e1rios) s\\u00e3o essenciais para situar as atividades no tempo e dar clareza \\u00e0 narrativa da rotina di\\u00e1ria. Eles organizam a sequ\\u00eancia de eventos e facilitam a compreens\\u00e3o.\"}]', 0, 1, '2025-11-07 17:25:22'),
(10, 5, '5.00', 10, 0, '[1,1,2,1,1,1,2,2,2,1]', 1, 6, '2025-12-03 17:32:36'),
(11, 5, '7.00', 10, 1, '[{\"questao_id\":6,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Os n\\u00fameros 16-19 s\\u00e3o formados pela combina\\u00e7\\u00e3o do 10 + o n\\u00famero correspondente da unidade (6, 7, 8, 9).\"},{\"questao_id\":29,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":32,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto portugu\\u00eas.\"},{\"questao_id\":33,\"resposta_usuario\":1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Para uma boa execu\\u00e7\\u00e3o, \\u00e9 importante ter clareza nos movimentos, precis\\u00e3o na configura\\u00e7\\u00e3o das m\\u00e3os e posicionamento correto.\"},{\"questao_id\":7,\"resposta_usuario\":1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"A palma da m\\u00e3o deve estar voltada para frente (para a pessoa que est\\u00e1 observando) na maioria das letras.\"},{\"questao_id\":5,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":8,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto portugu\\u00eas.\"},{\"questao_id\":25,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"},{\"questao_id\":27,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"Usa-se a m\\u00e3o dominante (direita para destros, esquerda para canhotos).\"},{\"questao_id\":4,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"No n\\u00famero 6, o polegar fica aberto (estendido), enquanto no W do alfabeto o polegar fica fechado.\"}]', 1, 7, '2025-12-03 17:39:32'),
(12, 5, '7.00', 10, 1, '[{\"questao_id\":32,\"resposta_usuario\":1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto portugu\\u00eas.\"},{\"questao_id\":25,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"},{\"questao_id\":1,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Cada letra do alfabeto manual possui uma configura\\u00e7\\u00e3o espec\\u00edfica dos dedos e da m\\u00e3o.\"},{\"questao_id\":6,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Os n\\u00fameros 16-19 s\\u00e3o formados pela combina\\u00e7\\u00e3o do 10 + o n\\u00famero correspondente da unidade (6, 7, 8, 9).\"},{\"questao_id\":5,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O alfabeto manual \\u00e9 usado principalmente para soletrar nomes pr\\u00f3prios e palavras que n\\u00e3o possuem sinal espec\\u00edfico em Libras.\"},{\"questao_id\":28,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"No n\\u00famero 6, o polegar fica aberto (estendido), enquanto no W do alfabeto o polegar fica fechado.\"},{\"questao_id\":31,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"A palma da m\\u00e3o deve estar voltada para frente (para a pessoa que est\\u00e1 observando) na maioria das letras.\"},{\"questao_id\":27,\"resposta_usuario\":2,\"resposta_correta\":2,\"correta\":true,\"explicacao\":\"Usa-se a m\\u00e3o dominante (direita para destros, esquerda para canhotos).\"},{\"questao_id\":2,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O alfabeto manual deve ser feito na altura do peito para melhor visualiza\\u00e7\\u00e3o.\"},{\"questao_id\":34,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Praticar devagar no in\\u00edcio ajuda a memorizar corretamente as configura\\u00e7\\u00f5es das m\\u00e3os. A velocidade vem naturalmente com a pr\\u00e1tica.\"}]', 1, 8, '2025-12-03 17:39:47'),
(13, 4, '3.00', 8, 0, '[{\"questao_id\":44,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Em Libras, o tempo \\u00e9 marcado atrav\\u00e9s de marcadores temporais lexicais como ONTEM, AMANH\\u00c3, J\\u00c1, e n\\u00e3o por flex\\u00e3o verbal obrigat\\u00f3ria.\"},{\"questao_id\":43,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Express\\u00f5es n\\u00e3o-manuais incluem movimentos de sobrancelhas, olhos, boca e cabe\\u00e7a que carregam informa\\u00e7\\u00e3o gramatical essencial.\"},{\"questao_id\":41,\"resposta_usuario\":0,\"resposta_correta\":0,\"correta\":true,\"explicacao\":\"Libras \\u00e9 uma l\\u00edngua visual-espacial que utiliza o espa\\u00e7o tridimensional, enquanto o portugu\\u00eas \\u00e9 uma l\\u00edngua oral-auditiva que utiliza sons.\"},{\"questao_id\":45,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"As interrogativas em Libras s\\u00e3o marcadas principalmente pelas sobrancelhas levantadas acompanhadas de express\\u00e3o facial adequada.\"},{\"questao_id\":17,\"resposta_usuario\":1,\"resposta_correta\":0,\"correta\":false,\"explicacao\":\"Libras \\u00e9 uma l\\u00edngua visual-espacial que utiliza o espa\\u00e7o tridimensional, enquanto o portugu\\u00eas \\u00e9 uma l\\u00edngua oral-auditiva que utiliza sons.\"},{\"questao_id\":22,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Topicaliza\\u00e7\\u00e3o \\u00e9 uma estrat\\u00e9gia comum em Libras onde o t\\u00f3pico \\u00e9 colocado no in\\u00edcio da frase para dar \\u00eanfase, como em \'LIVRO, EU COMPRAR\'.\"},{\"questao_id\":18,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Libras permite maior flexibilidade sint\\u00e1tica, sendo comum a ordem SOV (Sujeito-Objeto-Verbo) e constru\\u00e7\\u00f5es com topicaliza\\u00e7\\u00e3o.\"},{\"questao_id\":21,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"As interrogativas em Libras s\\u00e3o marcadas principalmente pelas sobrancelhas levantadas acompanhadas de express\\u00e3o facial adequada.\"}]', 2, 1, '2025-12-03 17:44:08'),
(14, 4, '2.00', 10, 0, '[{\"questao_id\":34,\"resposta_usuario\":0,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Em Libras, os verbos incorporam informa\\u00e7\\u00f5es de pessoa e n\\u00famero atrav\\u00e9s do movimento e direcionamento no espa\\u00e7o, como DAR[1\\u21922] (eu dou para voc\\u00ea).\"},{\"questao_id\":31,\"resposta_usuario\":1,\"resposta_correta\":0,\"correta\":false,\"explicacao\":\"Libras \\u00e9 uma l\\u00edngua visual-espacial que utiliza o espa\\u00e7o tridimensional, enquanto o portugu\\u00eas \\u00e9 uma l\\u00edngua oral-auditiva que utiliza sons.\"},{\"questao_id\":45,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"O espa\\u00e7o tridimensional \\u00e9 fundamental em Libras para organizar informa\\u00e7\\u00f5es gramaticais, estabelecer referentes, rela\\u00e7\\u00f5es sint\\u00e1ticas e manter coes\\u00e3o discursiva.\"},{\"questao_id\":39,\"resposta_usuario\":2,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Nuances sem\\u00e2nticas em Libras s\\u00e3o expressas atrav\\u00e9s de varia\\u00e7\\u00f5es sutis em m\\u00faltiplos par\\u00e2metros: movimento, localiza\\u00e7\\u00e3o, orienta\\u00e7\\u00e3o da m\\u00e3o e express\\u00f5es n\\u00e3o-manuais, criando significados refinados.\"},{\"questao_id\":41,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Como qualquer l\\u00edngua natural, Libras apresenta varia\\u00e7\\u00f5es regionais manifestadas atrav\\u00e9s de diferen\\u00e7as em sinais espec\\u00edficos, reflexo da diversidade cultural brasileira.\"},{\"questao_id\":42,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A comunidade surda \\u00e9 respons\\u00e1vel pela cria\\u00e7\\u00e3o, preserva\\u00e7\\u00e3o e evolu\\u00e7\\u00e3o natural da Libras, desenvolvendo novos sinais, adapta\\u00e7\\u00f5es e mantendo a vitalidade lingu\\u00edstica.\"},{\"questao_id\":33,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Express\\u00f5es n\\u00e3o-manuais incluem movimentos de sobrancelhas, olhos, boca e cabe\\u00e7a que carregam informa\\u00e7\\u00e3o gramatical essencial.\"},{\"questao_id\":37,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Em Libras, m\\u00faltiplas informa\\u00e7\\u00f5es podem ser expressas simultaneamente atrav\\u00e9s de diferentes articuladores: m\\u00e3os, rosto, corpo, criando camadas de significado que l\\u00ednguas orais expressam linearmente.\"},{\"questao_id\":35,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Topicaliza\\u00e7\\u00e3o \\u00e9 uma estrat\\u00e9gia comum em Libras onde o t\\u00f3pico \\u00e9 colocado no in\\u00edcio da frase para dar \\u00eanfase, como em \\\"LIVRO, EU COMPRAR\\\".\"},{\"questao_id\":40,\"resposta_usuario\":-1,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"A identidade surda \\u00e9 caracterizada pelo compartilhamento da l\\u00edngua de sinais, cultura visual, experi\\u00eancias e valores comunit\\u00e1rios, n\\u00e3o apenas pela quest\\u00e3o auditiva.\"}]', 2, 2, '2025-12-03 17:51:26'),
(15, 4, '7.00', 10, 0, '[{\"questao_id\":33,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Express\\u00f5es n\\u00e3o-manuais incluem movimentos de sobrancelhas, olhos, boca e cabe\\u00e7a que carregam informa\\u00e7\\u00e3o gramatical essencial.\"},{\"questao_id\":43,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Em Libras, o tempo \\u00e9 marcado atrav\\u00e9s de marcadores temporais lexicais como ONTEM, AMANH\\u00c3, J\\u00c1, sem flex\\u00e3o verbal obrigat\\u00f3ria como no portugu\\u00eas.\"},{\"questao_id\":45,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O espa\\u00e7o tridimensional \\u00e9 fundamental em Libras para organizar informa\\u00e7\\u00f5es gramaticais, estabelecer referentes, rela\\u00e7\\u00f5es sint\\u00e1ticas e manter coes\\u00e3o discursiva.\"},{\"questao_id\":39,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Nuances sem\\u00e2nticas em Libras s\\u00e3o expressas atrav\\u00e9s de varia\\u00e7\\u00f5es sutis em m\\u00faltiplos par\\u00e2metros: movimento, localiza\\u00e7\\u00e3o, orienta\\u00e7\\u00e3o da m\\u00e3o e express\\u00f5es n\\u00e3o-manuais, criando significados refinados.\"},{\"questao_id\":42,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A comunidade surda \\u00e9 respons\\u00e1vel pela cria\\u00e7\\u00e3o, preserva\\u00e7\\u00e3o e evolu\\u00e7\\u00e3o natural da Libras, desenvolvendo novos sinais, adapta\\u00e7\\u00f5es e mantendo a vitalidade lingu\\u00edstica.\"},{\"questao_id\":38,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O espa\\u00e7o neutro em frente ao sinalizador tem fun\\u00e7\\u00e3o lingu\\u00edstica espec\\u00edfica para organizar referentes, estabelecer rela\\u00e7\\u00f5es gramaticais e manter coes\\u00e3o no discurso.\"},{\"questao_id\":44,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"As interrogativas em Libras s\\u00e3o marcadas principalmente pelas sobrancelhas levantadas combinadas com express\\u00e3o facial adequada, elementos gramaticais obrigat\\u00f3rios.\"},{\"questao_id\":31,\"resposta_usuario\":1,\"resposta_correta\":0,\"correta\":false,\"explicacao\":\"Libras \\u00e9 uma l\\u00edngua visual-espacial que utiliza o espa\\u00e7o tridimensional, enquanto o portugu\\u00eas \\u00e9 uma l\\u00edngua oral-auditiva que utiliza sons.\"},{\"questao_id\":34,\"resposta_usuario\":1,\"resposta_correta\":2,\"correta\":false,\"explicacao\":\"Em Libras, os verbos incorporam informa\\u00e7\\u00f5es de pessoa e n\\u00famero atrav\\u00e9s do movimento e direcionamento no espa\\u00e7o, como DAR[1\\u21922] (eu dou para voc\\u00ea).\"},{\"questao_id\":32,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Libras permite maior flexibilidade sint\\u00e1tica, sendo comum a ordem SOV (Sujeito-Objeto-Verbo) e constru\\u00e7\\u00f5es com topicaliza\\u00e7\\u00e3o.\"}]', 3, 3, '2025-12-03 17:54:47'),
(16, 4, '9.00', 10, 1, '[{\"questao_id\":42,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A comunidade surda \\u00e9 respons\\u00e1vel pela cria\\u00e7\\u00e3o, preserva\\u00e7\\u00e3o e evolu\\u00e7\\u00e3o natural da Libras, desenvolvendo novos sinais, adapta\\u00e7\\u00f5es e mantendo a vitalidade lingu\\u00edstica.\"},{\"questao_id\":43,\"resposta_usuario\":0,\"resposta_correta\":1,\"correta\":false,\"explicacao\":\"Em Libras, o tempo \\u00e9 marcado atrav\\u00e9s de marcadores temporais lexicais como ONTEM, AMANH\\u00c3, J\\u00c1, sem flex\\u00e3o verbal obrigat\\u00f3ria como no portugu\\u00eas.\"},{\"questao_id\":36,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Classificadores s\\u00e3o configura\\u00e7\\u00f5es de m\\u00e3o que representam categorias de objetos por sua forma, tamanho ou fun\\u00e7\\u00e3o, permitindo criar descri\\u00e7\\u00f5es precisas e novos sinais.\"},{\"questao_id\":33,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Express\\u00f5es n\\u00e3o-manuais incluem movimentos de sobrancelhas, olhos, boca e cabe\\u00e7a que carregam informa\\u00e7\\u00e3o gramatical essencial.\"},{\"questao_id\":44,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"As interrogativas em Libras s\\u00e3o marcadas principalmente pelas sobrancelhas levantadas combinadas com express\\u00e3o facial adequada, elementos gramaticais obrigat\\u00f3rios.\"},{\"questao_id\":45,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O espa\\u00e7o tridimensional \\u00e9 fundamental em Libras para organizar informa\\u00e7\\u00f5es gramaticais, estabelecer referentes, rela\\u00e7\\u00f5es sint\\u00e1ticas e manter coes\\u00e3o discursiva.\"},{\"questao_id\":37,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Em Libras, m\\u00faltiplas informa\\u00e7\\u00f5es podem ser expressas simultaneamente atrav\\u00e9s de diferentes articuladores: m\\u00e3os, rosto, corpo, criando camadas de significado que l\\u00ednguas orais expressam linearmente.\"},{\"questao_id\":38,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"O espa\\u00e7o neutro em frente ao sinalizador tem fun\\u00e7\\u00e3o lingu\\u00edstica espec\\u00edfica para organizar referentes, estabelecer rela\\u00e7\\u00f5es gramaticais e manter coes\\u00e3o no discurso.\"},{\"questao_id\":40,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"A identidade surda \\u00e9 caracterizada pelo compartilhamento da l\\u00edngua de sinais, cultura visual, experi\\u00eancias e valores comunit\\u00e1rios, n\\u00e3o apenas pela quest\\u00e3o auditiva.\"},{\"questao_id\":35,\"resposta_usuario\":1,\"resposta_correta\":1,\"correta\":true,\"explicacao\":\"Topicaliza\\u00e7\\u00e3o \\u00e9 uma estrat\\u00e9gia comum em Libras onde o t\\u00f3pico \\u00e9 colocado no in\\u00edcio da frase para dar \\u00eanfase, como em \\\"LIVRO, EU COMPRAR\\\".\"}]', 3, 4, '2025-12-03 18:36:02');

-- --------------------------------------------------------

--
-- Table structure for table `certificados`
--

CREATE TABLE `certificados` (
  `id` int(11) NOT NULL,
  `inscricao_id` int(11) NOT NULL,
  `avaliacao_id` int(11) DEFAULT NULL,
  `codigo_validacao` varchar(100) NOT NULL,
  `data_emissao` timestamp NOT NULL DEFAULT current_timestamp(),
  `url_pdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificados`
--

INSERT INTO `certificados` (`id`, `inscricao_id`, `avaliacao_id`, `codigo_validacao`, `data_emissao`, `url_pdf`) VALUES
(1, 3, 5, 'CERT-2025-000003-2FF1', '2025-11-07 17:13:28', NULL),
(2, 6, 9, 'CERT-2025-000006-A58B', '2025-11-07 17:25:22', NULL),
(3, 5, 11, 'CERT-2025-000005-7403', '2025-12-03 17:39:32', NULL),
(4, 5, 12, 'CERT-2025-000005-3602', '2025-12-03 17:39:47', NULL),
(5, 4, 16, 'CERT-2025-000004-228E', '2025-12-03 18:36:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `configuracoes_avaliacao`
--

CREATE TABLE `configuracoes_avaliacao` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `total_questoes` int(11) NOT NULL DEFAULT 10,
  `nota_minima` decimal(4,2) NOT NULL DEFAULT 7.00,
  `tempo_limite` int(11) DEFAULT NULL COMMENT 'Tempo em minutos',
  `tentativas_permitidas` int(11) DEFAULT NULL COMMENT 'NULL = ilimitado',
  `mostrar_gabarito` tinyint(1) NOT NULL DEFAULT 1,
  `aleatorizar_questoes` tinyint(1) NOT NULL DEFAULT 1,
  `data_atualizacao` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configuracoes_avaliacao`
--

INSERT INTO `configuracoes_avaliacao` (`id`, `curso_id`, `total_questoes`, `nota_minima`, `tempo_limite`, `tentativas_permitidas`, `mostrar_gabarito`, `aleatorizar_questoes`, `data_atualizacao`) VALUES
(1, 1, 10, '7.00', 30, NULL, 1, 1, '2025-12-03 17:51:22'),
(2, 2, 10, '7.00', 30, NULL, 1, 1, '2025-12-03 17:51:22'),
(3, 3, 10, '7.00', 45, NULL, 1, 1, '2025-12-03 17:56:02');

-- --------------------------------------------------------

--
-- Table structure for table `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text NOT NULL,
  `descricao_curta` varchar(500) DEFAULT NULL,
  `nivel` enum('basico','intermediario','avancado') NOT NULL DEFAULT 'basico',
  `carga_horaria` int(11) DEFAULT NULL COMMENT 'Carga horária em minutos',
  `thumbnail` varchar(255) DEFAULT NULL,
  `cor_destaque` varchar(7) DEFAULT '#ffffff',
  `ordem_exibicao` int(11) DEFAULT 0,
  `publicado` tinyint(1) NOT NULL DEFAULT 0,
  `destaque` tinyint(1) NOT NULL DEFAULT 0,
  `total_modulos` int(11) DEFAULT 0,
  `criado_por` int(11) DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cursos`
--

INSERT INTO `cursos` (`id`, `titulo`, `descricao`, `descricao_curta`, `nivel`, `carga_horaria`, `thumbnail`, `cor_destaque`, `ordem_exibicao`, `publicado`, `destaque`, `total_modulos`, `criado_por`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'Libras Básico', 'Aprenda os fundamentos da Língua Brasileira de Sinais. Curso completo para iniciantes com alfabeto manual, números, cumprimentos, família e objetos do cotidiano.', 'Fundamentos da Língua Brasileira de Sinais para iniciantes', 'basico', 10, NULL, '#3498db', 1, 1, 1, 5, 1, '2025-10-23 12:41:17', '2025-11-07 17:19:05'),
(2, 'Libras Intermediário', 'Desenvolva habilidades de conversação em Libras com foco em diálogos práticos do dia a dia.', 'Conversação prática em Libras para o dia a dia', 'intermediario', 20, NULL, '#27ae60', 2, 1, 0, 6, 1, '2025-10-23 12:41:17', '2025-11-07 17:18:52'),
(3, 'Libras Avançado', 'Compreenda a estrutura gramatical da Libras e suas diferenças em relação ao português.', 'Estrutura gramatical avançada da Libras', 'avancado', NULL, NULL, '#9b59b6', 3, 1, 0, 1, 1, '2025-10-23 12:41:17', '2025-11-06 13:20:32');

-- --------------------------------------------------------

--
-- Table structure for table `cursos_kids`
--

CREATE TABLE `cursos_kids` (
  `id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text NOT NULL,
  `descricao_curta` varchar(500) DEFAULT NULL,
  `faixa_etaria` enum('4-6','7-9','10-12','4-12') NOT NULL DEFAULT '4-12',
  `duracao_minutos` int(11) DEFAULT NULL COMMENT 'Duração total estimada em minutos',
  `thumbnail` varchar(255) DEFAULT NULL,
  `cor_destaque` varchar(7) DEFAULT '#ff6b6b',
  `icone_curso` varchar(100) DEFAULT 'hands' COMMENT 'Ícone representativo do curso',
  `ordem_exibicao` int(11) DEFAULT 0,
  `publicado` tinyint(1) NOT NULL DEFAULT 0,
  `destaque` tinyint(1) NOT NULL DEFAULT 1,
  `total_modulos` int(11) DEFAULT 2 COMMENT 'Cursos kids têm apenas 2 módulos',
  `dificuldade_visual` enum('facil','muito_facil') NOT NULL DEFAULT 'muito_facil',
  `usa_gamificacao` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Se usa elementos de jogo',
  `criado_por` int(11) DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cursos_kids`
--

INSERT INTO `cursos_kids` (`id`, `titulo`, `descricao`, `descricao_curta`, `faixa_etaria`, `duracao_minutos`, `thumbnail`, `cor_destaque`, `icone_curso`, `ordem_exibicao`, `publicado`, `destaque`, `total_modulos`, `dificuldade_visual`, `usa_gamificacao`, `criado_por`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'Meus Primeiros Sinais', 'Uma aventura divertida para crianças aprenderem Libras! Conheça o LibrasBot e descubra um mundo novo de comunicação através de jogos, animações e atividades super legais. Perfeito para pequenos exploradores da linguagem!', 'Aventura divertida para aprender Libras com jogos e animações!', '4-12', 30, 'curso_kids_primeiros_sinais.png', '#ff6b6b', NULL, 1, 1, 1, 2, 'muito_facil', 1, 1, '2025-11-25 13:22:59', '2025-12-05 02:37:56');

-- --------------------------------------------------------

--
-- Table structure for table `desafios_diarios`
--

CREATE TABLE `desafios_diarios` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `data_desafio` date NOT NULL,
  `palavra_id` int(11) NOT NULL,
  `completado` tinyint(1) NOT NULL DEFAULT 0,
  `acertou` tinyint(1) DEFAULT NULL,
  `tentativas` int(11) DEFAULT 0,
  `data_completado` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `desafios_diarios`
--

INSERT INTO `desafios_diarios` (`id`, `usuario_id`, `data_desafio`, `palavra_id`, `completado`, `acertou`, `tentativas`, `data_completado`) VALUES
(1, 2, '2025-11-06', 1, 1, 1, 1, '2025-11-06 12:38:54'),
(2, 3, '2025-11-06', 49, 0, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `desafios_historico`
--

CREATE TABLE `desafios_historico` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `palavra_id` int(11) NOT NULL,
  `resposta_usuario` varchar(100) NOT NULL,
  `acertou` tinyint(1) NOT NULL,
  `tempo_resposta` int(11) DEFAULT NULL COMMENT 'Tempo em segundos',
  `data_desafio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `desafios_historico`
--

INSERT INTO `desafios_historico` (`id`, `usuario_id`, `palavra_id`, `resposta_usuario`, `acertou`, `tempo_resposta`, `data_desafio`) VALUES
(1, 2, 1, 'OLÁ', 1, NULL, '2025-11-06 12:38:54');

-- --------------------------------------------------------

--
-- Table structure for table `desafios_ofensivas`
--

CREATE TABLE `desafios_ofensivas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `ofensiva_atual` int(11) DEFAULT 0,
  `ofensiva_maxima` int(11) DEFAULT 0,
  `ultima_atividade` date DEFAULT NULL,
  `total_acertos` int(11) DEFAULT 0,
  `total_erros` int(11) DEFAULT 0,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `desafios_ofensivas`
--

INSERT INTO `desafios_ofensivas` (`id`, `usuario_id`, `ofensiva_atual`, `ofensiva_maxima`, `ultima_atividade`, `total_acertos`, `total_erros`, `data_criacao`, `data_atualizacao`) VALUES
(1, 2, 1, 1, '2025-11-06', 1, 0, '2025-11-06 12:38:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inscricoes`
--

CREATE TABLE `inscricoes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `data_inscricao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_conclusao` timestamp NULL DEFAULT NULL,
  `progresso_percentual` decimal(5,2) DEFAULT 0.00,
  `status` enum('em_andamento','concluido','pausado') NOT NULL DEFAULT 'em_andamento',
  `ultima_atividade` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inscricoes`
--

INSERT INTO `inscricoes` (`id`, `usuario_id`, `curso_id`, `data_inscricao`, `data_conclusao`, `progresso_percentual`, `status`, `ultima_atividade`) VALUES
(1, 1, 3, '2025-10-23 17:33:42', NULL, '0.00', 'em_andamento', NULL),
(2, 1, 2, '2025-10-23 18:01:37', NULL, '0.00', 'em_andamento', NULL),
(3, 2, 2, '2025-10-24 11:13:26', '2025-11-07 17:13:28', '100.00', 'concluido', '2025-10-30 18:17:16'),
(4, 2, 3, '2025-10-24 11:25:48', '2025-12-03 18:36:02', '100.00', 'concluido', NULL),
(5, 2, 1, '2025-10-30 19:10:53', '2025-12-03 17:39:47', '20.00', 'em_andamento', NULL),
(6, 5, 2, '2025-11-07 17:24:25', '2025-11-07 17:25:22', '100.00', 'concluido', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inscricoes_kids`
--

CREATE TABLE `inscricoes_kids` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `curso_kids_id` int(11) NOT NULL,
  `data_inscricao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_conclusao` timestamp NULL DEFAULT NULL,
  `progresso_percentual` decimal(5,2) DEFAULT 0.00,
  `status` enum('em_andamento','concluido','pausado') NOT NULL DEFAULT 'em_andamento',
  `estrelas_ganhas` int(11) DEFAULT 0 COMMENT 'Sistema de recompensas para crianças',
  `badges_conquistadas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Badges/medalhas conquistadas'
) ;

--
-- Dumping data for table `inscricoes_kids`
--

INSERT INTO `inscricoes_kids` (`id`, `usuario_id`, `curso_kids_id`, `data_inscricao`, `data_conclusao`, `progresso_percentual`, `status`, `estrelas_ganhas`, `badges_conquistadas`, `tempo_total_estudo`, `ultima_atividade`) VALUES
(1, 2, 1, '2025-11-28 19:40:52', NULL, '0.00', 'em_andamento', 0, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `logs_admin`
--

CREATE TABLE `logs_admin` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `acao` varchar(100) NOT NULL,
  `tabela_afetada` varchar(50) DEFAULT NULL,
  `registro_id` int(11) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `data_hora` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `modulos`
--

CREATE TABLE `modulos` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `numero_modulo` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `duracao_estimada` int(11) DEFAULT NULL COMMENT 'Duração em minutos',
  `tipo_conteudo` varchar(50) DEFAULT 'video_texto',
  `ordem` int(11) DEFAULT 0,
  `publicado` tinyint(1) NOT NULL DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modulos`
--

INSERT INTO `modulos` (`id`, `curso_id`, `numero_modulo`, `titulo`, `descricao`, `duracao_estimada`, `tipo_conteudo`, `ordem`, `publicado`, `data_criacao`, `data_atualizacao`) VALUES
(1, 1, 1, 'Introdução ao Alfabeto Manual', 'Aprenda as letras do alfabeto em Libras de A a Z - A base fundamental da comunicação em Língua Brasileira de Sinais', 45, 'video_texto', 1, 1, '2025-10-23 12:41:17', NULL),
(2, 1, 2, 'Números em Libras', 'Aprenda a representar números de 0 a 100 em Libras - Essencial para idade, quantidades, datas e valores', 35, 'video_texto', 2, 1, '2025-10-23 12:41:17', NULL),
(3, 1, 3, 'Cumprimentos e Apresentações Pessoais', 'Aprenda os sinais essenciais para cumprimentar pessoas e se apresentar em Libras', 50, 'sinais_praticos', 3, 1, '2025-10-23 12:41:17', NULL),
(4, 1, 4, 'Família e Relacionamentos', 'Aprenda os sinais para falar sobre família, relacionamentos e pessoas importantes', 55, 'vocabulario_tematico', 4, 1, '2025-10-23 12:41:17', NULL),
(5, 1, 5, 'Cores e Objetos do Cotidiano', 'Aprenda a nomear cores e objetos essenciais do dia a dia', 60, 'vocabulario_visual', 5, 1, '2025-10-23 12:41:17', NULL),
(6, 2, 1, 'Saudações e Cumprimentos', 'Aprenda as principais formas de cumprimentar e se apresentar em Libras', 35, 'video_texto_exercicio', 1, 1, '2025-10-23 18:32:07', NULL),
(7, 3, 1, 'Estrutura Gramatical da Libras', 'Compreenda os fundamentos gramaticais que diferenciam Libras do português', 45, 'texto_video_exercicio', 1, 1, '2025-10-23 18:32:07', NULL),
(9, 2, 2, 'Alfabeto e Soletração', 'Prática do alfabeto manual (datilologia) e técnicas de soletração para nomes e palavras.', 40, 'video_texto', 2, 1, '2025-11-06 13:17:41', NULL),
(10, 2, 3, 'Diálogos do Cotidiano', 'Pratique conversas sobre rotina, trabalho, estudos e atividades diárias em Libras', 50, 'sinais_praticos', 3, 1, '2025-11-07 11:38:13', NULL),
(11, 2, 4, 'Expressando Sentimentos e Emoções', 'Aprenda a expressar emoções, sentimentos e estados de espírito em Libras', 45, 'vocabulario_tematico', 4, 1, '2025-11-07 11:38:13', NULL),
(12, 2, 5, 'Lugares e Direções', 'Aprenda a indicar locais, dar e receber direções, falar sobre deslocamentos', 55, 'espacial_visual', 5, 1, '2025-11-07 11:38:13', NULL),
(13, 2, 6, 'Tempo, Calendário e Eventos', 'Domine expressões temporais, dias da semana, meses, datas e eventos em Libras', 60, 'temporal_organizacional', 6, 1, '2025-11-07 11:38:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `modulos_kids`
--

CREATE TABLE `modulos_kids` (
  `id` int(11) NOT NULL,
  `curso_kids_id` int(11) NOT NULL,
  `numero_modulo` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `duracao_estimada` int(11) DEFAULT 15 COMMENT 'Duração em minutos - reduzida para crianças',
  `tipo_conteudo` varchar(50) DEFAULT 'video_animado',
  `tem_jogo` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Se o módulo tem mini-jogo',
  `cor_modulo` varchar(7) DEFAULT '#ffd93d',
  `personagem_guia` varchar(100) DEFAULT 'LibrasBot' COMMENT 'Personagem que guia a criança',
  `ordem` int(11) DEFAULT 0,
  `publicado` tinyint(1) NOT NULL DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modulos_kids`
--

INSERT INTO `modulos_kids` (`id`, `curso_kids_id`, `numero_modulo`, `titulo`, `descricao`, `duracao_estimada`, `tipo_conteudo`, `tem_jogo`, `cor_modulo`, `personagem_guia`, `ordem`, `publicado`, `data_criacao`, `data_atualizacao`) VALUES
(1, 1, 1, 'Olá, Mundo dos Sinais!', 'Vamos conhecer o LibrasBot e aprender nossos primeiros sinais: OLÁ, TCHAU, OBRIGADO(A) e DESCULPA. Com animações coloridas e mini-jogos super divertidos!', 15, 'video_animado_interativo', 1, '#ffd93d', 'LibrasBot', 1, 1, '2025-11-25 13:22:59', '2025-12-05 02:42:50'),
(2, 1, 2, ' Minha Família Especial', 'Descubra como fazer os sinais da sua família: MAMÃE, PAPAI, IRMÃO, IRMÃ, VOVÔ e VOVÓ. Com o LibrasBot, você vai criar uma árvore genealógica em Libras!', 15, 'video_animado_interativo', 1, '#74c0fc', 'LibrasBot', 2, 1, '2025-11-25 13:22:59', '2025-12-05 02:43:14');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `nome` varchar(150) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`, `nome`, `ativo`, `data_cadastro`) VALUES
(1, 'testr@gmail.com', 'teste', 1, '2025-12-05 02:27:54');

-- --------------------------------------------------------

--
-- Table structure for table `palavras_desafio`
--

CREATE TABLE `palavras_desafio` (
  `id` int(11) NOT NULL,
  `palavra` varchar(100) NOT NULL,
  `categoria` varchar(50) DEFAULT 'geral',
  `dificuldade` enum('facil','medio','dificil') DEFAULT 'facil',
  `ativa` tinyint(1) NOT NULL DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `palavras_desafio`
--

INSERT INTO `palavras_desafio` (`id`, `palavra`, `categoria`, `dificuldade`, `ativa`, `data_criacao`) VALUES
(1, 'OLÁ', 'cumprimentos', 'facil', 1, '2025-11-06 12:25:55'),
(2, 'OBRIGADO', 'cumprimentos', 'facil', 1, '2025-11-06 12:25:55'),
(3, 'BOM DIA', 'cumprimentos', 'facil', 1, '2025-11-06 12:25:55'),
(4, 'BOA TARDE', 'cumprimentos', 'facil', 1, '2025-11-06 12:25:55'),
(5, 'BOA NOITE', 'cumprimentos', 'facil', 1, '2025-11-06 12:25:55'),
(6, 'TCHAU', 'cumprimentos', 'facil', 1, '2025-11-06 12:25:55'),
(7, 'SIM', 'basico', 'facil', 1, '2025-11-06 12:25:55'),
(8, 'NÃO', 'basico', 'facil', 1, '2025-11-06 12:25:55'),
(9, 'POR FAVOR', 'cortesia', 'facil', 1, '2025-11-06 12:25:55'),
(10, 'DESCULPA', 'cortesia', 'facil', 1, '2025-11-06 12:25:55'),
(11, 'MÃE', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(12, 'PAI', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(13, 'IRMÃO', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(14, 'IRMÃ', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(15, 'AVÓ', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(16, 'AVÔ', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(17, 'FILHO', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(18, 'FILHA', 'familia', 'facil', 1, '2025-11-06 12:25:55'),
(19, 'AZUL', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(20, 'VERMELHO', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(21, 'AMARELO', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(22, 'VERDE', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(23, 'PRETO', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(24, 'BRANCO', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(25, 'ROSA', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(26, 'LARANJA', 'cores', 'facil', 1, '2025-11-06 12:25:55'),
(27, 'CASA', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(28, 'ESCOLA', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(29, 'TRABALHO', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(30, 'HOSPITAL', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(31, 'LIVRO', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(32, 'CADERNO', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(33, 'MESA', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(34, 'CADEIRA', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(35, 'COMPUTADOR', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(36, 'TELEFONE', 'objetos', 'medio', 1, '2025-11-06 12:25:55'),
(37, 'ÁGUA', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(38, 'LEITE', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(39, 'PÃO', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(40, 'CAFÉ', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(41, 'ARROZ', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(42, 'FEIJÃO', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(43, 'CARNE', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(44, 'FRUTA', 'alimentos', 'medio', 1, '2025-11-06 12:25:55'),
(45, 'ESTUDAR', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(46, 'TRABALHAR', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(47, 'DORMIR', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(48, 'COMER', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(49, 'BEBER', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(50, 'ESCREVER', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(51, 'LER', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(52, 'FALAR', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(53, 'OUVIR', 'verbos', 'dificil', 1, '2025-11-06 12:25:55'),
(54, 'VER', 'verbos', 'dificil', 1, '2025-11-06 12:25:55');

-- --------------------------------------------------------

--
-- Table structure for table `progresso_modulos`
--

CREATE TABLE `progresso_modulos` (
  `id` int(11) NOT NULL,
  `inscricao_id` int(11) NOT NULL,
  `modulo_id` int(11) NOT NULL,
  `concluido` tinyint(1) NOT NULL DEFAULT 0,
  `tempo_gasto` int(11) DEFAULT 0 COMMENT 'Tempo em minutos',
  `data_inicio` timestamp NULL DEFAULT NULL,
  `data_conclusao` timestamp NULL DEFAULT NULL,
  `ultima_visualizacao` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `progresso_modulos`
--

INSERT INTO `progresso_modulos` (`id`, `inscricao_id`, `modulo_id`, `concluido`, `tempo_gasto`, `data_inicio`, `data_conclusao`, `ultima_visualizacao`) VALUES
(1, 3, 6, 0, 0, '2025-10-24 11:24:56', NULL, '2025-10-30 18:17:16'),
(4, 4, 7, 1, 0, NULL, '2025-10-30 18:55:15', NULL),
(0, 5, 5, 1, 0, NULL, '2025-12-05 14:51:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `progresso_modulos_kids`
--

CREATE TABLE `progresso_modulos_kids` (
  `id` int(11) NOT NULL,
  `inscricao_kids_id` int(11) NOT NULL,
  `modulo_kids_id` int(11) NOT NULL,
  `completado` tinyint(1) NOT NULL DEFAULT 0,
  `pontuacao` int(11) DEFAULT 0 COMMENT 'Pontuação obtida no módulo',
  `estrelas_modulo` int(11) DEFAULT 0 COMMENT 'Estrelas ganhas neste módulo (0-3)',
  `jogos_completados` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Status dos mini-jogos'
) ;

--
-- Dumping data for table `progresso_modulos_kids`
--

INSERT INTO `progresso_modulos_kids` (`id`, `inscricao_kids_id`, `modulo_kids_id`, `completado`, `pontuacao`, `estrelas_modulo`, `jogos_completados`, `tempo_gasto`, `data_inicio`, `data_conclusao`, `ultima_visualizacao`) VALUES
(1, 1, 1, 0, 0, 0, NULL, NULL, '2025-11-28 19:40:54', NULL, '2025-12-06 11:27:56'),
(2, 1, 2, 0, 0, 0, NULL, NULL, '2025-12-05 02:45:22', NULL, '2025-12-06 11:28:09');

-- --------------------------------------------------------

--
-- Table structure for table `questoes_avaliacao`
--

CREATE TABLE `questoes_avaliacao` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `tipo` enum('multipla_escolha','verdadeiro_falso','dissertativa') NOT NULL DEFAULT 'multipla_escolha',
  `pergunta` text NOT NULL,
  `opcao_a` varchar(500) DEFAULT NULL,
  `opcao_b` varchar(500) DEFAULT NULL,
  `opcao_c` varchar(500) DEFAULT NULL,
  `opcao_d` varchar(500) DEFAULT NULL,
  `resposta_correta` int(11) NOT NULL COMMENT '0=A, 1=B, 2=C, 3=D',
  `explicacao` text DEFAULT NULL,
  `ordem` int(11) DEFAULT 0,
  `ativa` tinyint(1) NOT NULL DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questoes_avaliacao`
--

INSERT INTO `questoes_avaliacao` (`id`, `curso_id`, `tipo`, `pergunta`, `opcao_a`, `opcao_b`, `opcao_c`, `opcao_d`, `resposta_correta`, `explicacao`, `ordem`, `ativa`, `data_criacao`) VALUES
(1, 1, 'multipla_escolha', 'Qual é a principal característica do alfabeto manual em Libras?', 'Cada letra tem um movimento específico', 'Cada letra tem uma configuração específica das mãos', 'Todas as letras são iguais', 'O alfabeto não existe em Libras', 1, 'Cada letra do alfabeto manual possui uma configuração específica dos dedos e da mão.', 1, 1, '2025-12-03 17:51:22'),
(2, 1, 'multipla_escolha', 'Em que altura deve ser posicionada a mão ao fazer o alfabeto manual?', 'Na altura da cabeça', 'Na altura do peito', 'Na altura da cintura', 'Qualquer altura', 1, 'O alfabeto manual deve ser feito na altura do peito para melhor visualização.', 2, 1, '2025-12-03 17:51:22'),
(3, 1, 'multipla_escolha', 'Para que serve principalmente o alfabeto manual em Libras?', 'Para todas as conversas', 'Para nomes próprios e palavras sem sinal específico', 'Apenas para números', 'Não tem utilidade prática', 1, 'O alfabeto manual é usado principalmente para soletrar nomes próprios e palavras que não possuem sinal específico em Libras.', 3, 1, '2025-12-03 17:51:22'),
(4, 1, 'multipla_escolha', 'Qual é a orientação correta da palma da mão no alfabeto manual?', 'Sempre para baixo', 'Sempre para cima', 'Geralmente para frente (para quem está vendo)', 'Para qualquer lado', 2, 'A palma da mão deve estar voltada para frente (para a pessoa que está observando) na maioria das letras.', 4, 1, '2025-12-03 17:51:22'),
(5, 1, 'multipla_escolha', 'Quantas letras tem o alfabeto manual em Libras?', '24 letras', '25 letras', '26 letras', '27 letras', 2, 'O alfabeto manual em Libras possui 26 letras, de A a Z, assim como o alfabeto português.', 5, 1, '2025-12-03 17:51:22'),
(6, 1, 'multipla_escolha', 'Como são formados os números de 16 a 19 em Libras?', 'São todos únicos', '10 + número da unidade', 'Não existem esses números', 'São iguais aos números de 6 a 9', 1, 'Os números 16-19 são formados pela combinação do 10 + o número correspondente da unidade (6, 7, 8, 9).', 6, 1, '2025-12-03 17:51:22'),
(7, 1, 'multipla_escolha', 'O número 6 em Libras se diferencia do W do alfabeto porque:', 'São exatamente iguais', 'O 6 tem o polegar aberto, o W fechado', 'O W tem movimento, o 6 não', 'Não existe diferença', 1, 'No número 6, o polegar fica aberto (estendido), enquanto no W do alfabeto o polegar fica fechado.', 7, 1, '2025-12-03 17:51:22'),
(8, 1, 'multipla_escolha', 'Como se forma o número 100 em Libras?', 'Apenas a configuração do 1', 'Configuração do 1 + letra C', 'Dois punhos fechados', 'Não existe esse número', 1, 'O número 100 é formado pela configuração do número 1 seguida da configuração da letra C.', 8, 1, '2025-12-03 17:51:22'),
(9, 1, 'multipla_escolha', 'Para números como 25 ou 37, qual é a ordem correta?', 'Unidade primeiro, depois dezena', 'Dezena primeiro, depois unidade', 'Ambos ao mesmo tempo', 'Não há ordem específica', 1, 'Para números compostos, primeiro se faz a dezena, depois a unidade. Exemplo: 25 = sinal de 20 + sinal de 5.', 9, 1, '2025-12-03 17:51:22'),
(10, 1, 'multipla_escolha', 'Em que situações usamos números no dia a dia em Libras?', 'Apenas para matemática', 'Idade, quantidades, valores e horários', 'Só para contar objetos', 'Apenas em situações formais', 1, 'Usamos números para expressar idade, quantidades, datas, valores monetários, horários e muitas outras situações cotidianas.', 10, 1, '2025-12-03 17:51:22'),
(11, 1, 'multipla_escolha', 'Além dos sinais manuais, o que é fundamental nos cumprimentos em Libras?', 'A velocidade da execução', 'A expressão facial e o contato visual', 'O local onde a pessoa está', 'A distância entre as pessoas', 1, 'A expressão facial e o contato visual são elementos fundamentais em Libras para transmitir adequadamente o sentimento dos cumprimentos.', 11, 1, '2025-12-03 17:51:22'),
(12, 1, 'multipla_escolha', 'Como apresentamos nosso nome em Libras?', 'Apenas usando sinais específicos', 'Soletração com alfabeto manual', 'Apontando para nós mesmos', 'Escrevendo no ar', 1, 'Nomes próprios são sempre apresentados através da soletração com o alfabeto manual, podendo ser acompanhados de um sinal-nome.', 12, 1, '2025-12-03 17:51:22'),
(13, 1, 'multipla_escolha', 'Qual a importância de praticar devagar no início do aprendizado?', 'Não tem importância', 'Para decorar melhor as configurações das mãos', 'Para cansar menos as mãos', 'Apenas para impressionar', 1, 'Praticar devagar no início ajuda a memorizar corretamente as configurações das mãos. A velocidade vem naturalmente com a prática.', 13, 1, '2025-12-03 17:51:22'),
(14, 1, 'multipla_escolha', 'O que deve ser observado para uma boa execução dos sinais?', 'Apenas a velocidade', 'Apenas a posição dos dedos', 'Clareza, precisão e posicionamento correto', 'Fazer movimentos grandes', 2, 'Para uma boa execução, é importante ter clareza nos movimentos, precisão na configuração das mãos e posicionamento correto.', 14, 1, '2025-12-03 17:51:22'),
(15, 1, 'multipla_escolha', 'Em cumprimentos formais, qual deve ser a postura?', 'Relaxada e informal', 'Ereta e respeitosa', 'Não faz diferença', 'Sempre igual aos informais', 1, 'Cumprimentos formais requerem postura mais ereta e respeitosa, adaptando o nível de formalidade ao contexto.', 15, 1, '2025-12-03 17:51:22'),
(16, 2, 'multipla_escolha', 'Qual é o elemento MAIS importante ao fazer saudações em Libras, além do sinal manual?', 'A velocidade da execução do sinal', 'A expressão facial e corporal adequada', 'O local onde a pessoa está', 'A distância entre os interlocutores', 1, 'A expressão facial e corporal são elementos gramaticais essenciais em Libras, não apenas complementares. Elas transmitem o sentimento adequado e tornam a comunicação natural e expressiva nas saudações.', 1, 1, '2025-12-03 17:51:22'),
(17, 2, 'multipla_escolha', 'O que é um \"sinal-nome\" na comunidade surda?', 'O nome escrito em português em um crachá', 'Uma forma específica de cumprimentar pessoas', 'Um sinal pessoal que identifica uma pessoa, dado por um surdo', 'Um número de identificação da comunidade', 2, 'O sinal-nome é um sinal específico que identifica uma pessoa na comunidade surda. Ele é geralmente dado por uma pessoa surda e baseado em características marcantes da pessoa, complementando ou substituindo a soletração do nome.', 2, 1, '2025-12-03 17:51:22'),
(18, 2, 'multipla_escolha', 'Na datilologia (soletração manual), qual é o posicionamento correto da mão?', 'Na altura da cintura com palma para baixo', 'Na altura do ombro com palma voltada para o interlocutor', 'Acima da cabeça com palma para cima', 'Qualquer posição é aceitável', 1, 'A datilologia deve ser feita na altura do ombro com a palma voltada para o interlocutor. Este posicionamento permite melhor visualização, clareza na comunicação e conforto para ambos os comunicadores.', 3, 1, '2025-12-03 17:51:22'),
(19, 2, 'multipla_escolha', 'Qual é a estratégia MAIS eficiente para melhorar a leitura de datilologia (palavras soletradas)?', 'Memorizar cada letra individualmente e isoladamente', 'Focar no padrão geral da palavra, não em letras isoladas', 'Sempre pedir para a pessoa soletrar mais devagar', 'Evitar praticar sozinho e só aprender em grupo', 1, 'A leitura eficiente de datilologia vem de reconhecer padrões gerais das palavras, não letras isoladas. O cérebro processa palavras completas mais rapidamente do que letras individuais, similar à leitura em português.', 4, 1, '2025-12-03 17:51:22'),
(20, 2, 'multipla_escolha', 'Ao descrever sua rotina diária em Libras, qual elemento é ESSENCIAL incluir para dar clareza?', 'Apenas os verbos de ação principais', 'Marcadores temporais como manhã, tarde e noite', 'Somente as atividades que você gosta', 'Descrição detalhada de cada objeto usado', 1, 'Marcadores temporais (MANHÃ, TARDE, NOITE, horários) são essenciais para situar as atividades no tempo e dar clareza à narrativa da rotina diária. Eles organizam a sequência de eventos e facilitam a compreensão.', 5, 1, '2025-12-03 17:51:22'),
(21, 2, 'multipla_escolha', 'Como se expressa a diferença de intensidade entre GOSTAR e AMAR em Libras?', 'São sinais completamente diferentes sem relação entre si', 'AMAR tem maior amplitude de movimento e expressão facial mais intensa', 'A diferença está apenas na velocidade de execução', 'Não existe diferença, são sinais idênticos', 1, 'A intensidade emocional em Libras é expressa através da amplitude do movimento, expressão facial mais marcada e proximidade ao coração. AMAR é uma versão intensificada de GOSTAR, com movimento mais amplo e emoção mais forte.', 6, 1, '2025-12-03 17:51:22'),
(22, 2, 'multipla_escolha', 'Qual porcentagem aproximada da comunicação emocional em Libras vem da expressão facial?', '20-30% da comunicação emocional', '40-50% da comunicação emocional', '70-80% da comunicação emocional', '95-100% da comunicação emocional', 2, 'Aproximadamente 70-80% da comunicação emocional em Libras vem da expressão facial, que é um elemento GRAMATICAL essencial, não apenas complementar. A expressão facial diferencia significados e é obrigatória em muitas estruturas.', 7, 1, '2025-12-03 17:51:22'),
(23, 2, 'multipla_escolha', 'Como o espaço tridimensional é usado para dar direções em Libras?', 'Não é usado, apenas sinais manuais isolados', 'O espaço representa locais reais e trajetórias de deslocamento', 'Apenas para tornar os sinais mais bonitos visualmente', 'Somente em situações formais ou acadêmicas', 1, 'O espaço tridimensional em Libras tem função linguística: pontos específicos no espaço representam localizações reais (casa aqui, escola ali, hospital lá), e movimentos entre esses pontos indicam trajetórias e direções de deslocamento.', 8, 1, '2025-12-03 17:51:22'),
(24, 2, 'multipla_escolha', 'Como a linha do tempo funciona espacialmente em Libras?', 'Futuro é indicado atrás, passado à frente', 'Passado é indicado atrás, futuro à frente', 'Não existe conceito espacial de tempo em Libras', 'Tempo é sempre indicado no centro do espaço', 1, 'Em Libras, a linha do tempo é espacial e segue a lógica: PASSADO é indicado atrás/sobre o ombro (ONTEM), PRESENTE próximo ao corpo (HOJE, AGORA), e FUTURO à frente do corpo (AMANHÃ). Esta organização espacial é consistente.', 9, 1, '2025-12-03 17:51:22'),
(25, 2, 'multipla_escolha', 'Ao dar direções em Libras, qual é a técnica mais eficaz?', 'Usar apenas palavras, sem gestos', 'Combinar sinais manuais com uso consistente do espaço', 'Desenhar o mapa no ar com o dedo', 'Apontar vagamente para a direção', 1, 'A técnica mais eficaz é combinar sinais manuais específicos (SEGUIR, VIRAR, PARAR) com o uso consistente do espaço tridimensional, criando um \"mapa mental\" claro para o interlocutor.', 10, 1, '2025-12-03 17:51:22'),
(26, 2, 'multipla_escolha', 'Qual a importância de estabelecer pontos de referência espaciais durante uma narrativa?', 'Não tem importância, é apenas decorativo', 'Permite organizar pessoas, objetos e ações no espaço de forma clara', 'Só é usado em apresentações formais', 'Serve apenas para confundir o interlocutor', 1, 'Estabelecer pontos de referência espaciais permite organizar pessoas, objetos e ações no espaço de forma clara e consistente, facilitando a compreensão e acompanhamento da narrativa pelo interlocutor.', 11, 1, '2025-12-03 17:51:22'),
(27, 2, 'multipla_escolha', 'Como são tipicamente sinalizados os dias da semana na comunidade surda?', 'Sempre soletrados por completo', 'Frequentemente usando números 2-6 para dias úteis', 'Apenas com gestos corporais', 'Não existe forma padronizada', 1, 'Na comunidade surda, é muito comum usar os números 2-6 para representar os dias úteis (segunda a sexta), sendo uma forma prática e amplamente aceita.', 12, 1, '2025-12-03 17:51:22'),
(28, 2, 'multipla_escolha', 'Ao contar uma história sobre seu fim de semana em Libras, quais elementos você DEVE incluir para uma narrativa completa?', 'Apenas os eventos principais sem contexto', 'Marcadores temporais, emoções expressas, lugares visitados e sequência lógica', 'Somente descrição física das pessoas envolvidas', 'Apenas o início e o fim da história', 1, 'Uma narrativa completa em Libras deve integrar múltiplos elementos: marcadores temporais (SÁBADO, DOMINGO), lugares (PARQUE, CASA), emoções com expressão facial adequada, sequência lógica de eventos (PRIMEIRO, DEPOIS, FINALMENTE) e uso consistente do espaço.', 13, 1, '2025-12-03 17:51:22'),
(29, 2, 'multipla_escolha', 'Para marcar diferentes períodos do dia em Libras, qual é o elemento mais importante?', 'Apenas o sinal manual específico', 'A combinação do sinal com elementos visuais naturais (sol, lua)', 'Somente números de hora', 'Não existe diferenciação', 1, 'Os períodos do dia em Libras combinam sinais específicos com elementos visuais naturais: MANHÃ (sol nascendo), TARDE (sol alto), NOITE (escuridão, lua), criando associações icônicas claras.', 14, 1, '2025-12-03 17:51:22'),
(30, 2, 'multipla_escolha', 'Qual a função dos marcadores de frequência (TODO DIA, ÀS VEZES, NUNCA) em narrativas?', 'São apenas informativos, não essenciais', 'Estabelecem a regularidade e padrões das ações descritas', 'Servem apenas para ocupar tempo na conversa', 'São usados apenas em contextos formais', 1, 'Os marcadores de frequência são essenciais para estabelecer a regularidade e padrões das ações descritas, dando contexto e profundidade às narrativas sobre hábitos e rotinas.', 15, 1, '2025-12-03 17:51:22'),
(31, 3, 'multipla_escolha', 'Qual é a principal diferença entre a modalidade da Libras e do português?', 'Libras é visual-espacial, português é oral-auditivo', 'Libras é mais simples que o português', 'Não há diferenças significativas', 'Libras não tem gramática própria', 0, 'Libras é uma língua visual-espacial que utiliza o espaço tridimensional, enquanto o português é uma língua oral-auditiva que utiliza sons.', 1, 1, '2025-12-03 17:51:22'),
(32, 3, 'multipla_escolha', 'Qual ordem sintática é comum em Libras?', 'Sempre SVO (como o português)', 'SOV e topicalização', 'Apenas OSV', 'Não há ordem fixa', 1, 'Libras permite maior flexibilidade sintática, sendo comum a ordem SOV (Sujeito-Objeto-Verbo) e construções com topicalização.', 2, 1, '2025-12-03 17:51:22'),
(33, 3, 'multipla_escolha', 'O que são expressões não-manuais em Libras?', 'Gestos feitos com os pés', 'Movimentos de sobrancelhas, olhos, boca e cabeça com função gramatical', 'Sinais feitos sem as mãos', 'Expressões faciais apenas decorativas', 1, 'Expressões não-manuais incluem movimentos de sobrancelhas, olhos, boca e cabeça que carregam informação gramatical essencial.', 3, 1, '2025-12-03 17:51:22'),
(34, 3, 'multipla_escolha', 'Como funciona a flexão verbal em Libras?', 'Igual ao português, com terminações', 'Não existe flexão verbal', 'Verbos incorporam informações através do movimento e direcionamento no espaço', 'Apenas através de sinais auxiliares', 2, 'Em Libras, os verbos incorporam informações de pessoa e número através do movimento e direcionamento no espaço, como DAR[1→2] (eu dou para você).', 4, 1, '2025-12-03 17:51:22'),
(35, 3, 'multipla_escolha', 'O que é topicalização em Libras?', 'Um tipo de sinal manual', 'Colocar o tópico no início da frase para dar ênfase', 'Uma regra de português', 'Um movimento das mãos', 1, 'Topicalização é uma estratégia comum em Libras onde o tópico é colocado no início da frase para dar ênfase, como em \"LIVRO, EU COMPRAR\".', 5, 1, '2025-12-03 17:51:22'),
(36, 3, 'multipla_escolha', 'O que são classificadores em Libras?', 'Sinais que organizam vocabulário por temas', 'Configurações de mão que representam categorias de objetos por forma, tamanho ou função', 'Regras para classificar dificuldade de sinais', 'Sinais usados apenas por professores', 1, 'Classificadores são configurações de mão que representam categorias de objetos por sua forma, tamanho ou função, permitindo criar descrições precisas e novos sinais.', 6, 1, '2025-12-03 17:51:22'),
(37, 3, 'multipla_escolha', 'Como a simultaneidade funciona em Libras, diferente das línguas orais?', 'Não existe simultaneidade em Libras', 'Múltiplas informações podem ser expressas ao mesmo tempo através de diferentes articuladores', 'É igual às línguas orais', 'Só existe em situações específicas', 1, 'Em Libras, múltiplas informações podem ser expressas simultaneamente através de diferentes articuladores: mãos, rosto, corpo, criando camadas de significado que línguas orais expressam linearmente.', 7, 1, '2025-12-03 17:51:22'),
(38, 3, 'multipla_escolha', 'Qual a função linguística do espaço neutro em frente ao sinalizador?', 'Não tem função específica', 'É usado para organizar referentes e relações gramaticais', 'Serve apenas para descanso das mãos', 'É proibido usar este espaço', 1, 'O espaço neutro em frente ao sinalizador tem função linguística específica para organizar referentes, estabelecer relações gramaticais e manter coesão no discurso.', 8, 1, '2025-12-03 17:51:22'),
(39, 3, 'multipla_escolha', 'Como as nuances semânticas são expressas em sinais complexos?', 'Através de mudanças na configuração de mão apenas', 'Combinando variações em movimento, localização, orientação e expressão não-manual', 'Não existem nuances em Libras', 'Apenas através de repetição do sinal', 1, 'Nuances semânticas em Libras são expressas através de variações sutis em múltiplos parâmetros: movimento, localização, orientação da mão e expressões não-manuais, criando significados refinados.', 9, 1, '2025-12-03 17:51:22'),
(40, 3, 'multipla_escolha', 'O que caracteriza a identidade surda em relação à língua?', 'Apenas deficiência auditiva', 'Compartilhamento de língua, cultura e experiências visuais', 'Uso de aparelhos auditivos', 'Isolamento social', 1, 'A identidade surda é caracterizada pelo compartilhamento da língua de sinais, cultura visual, experiências e valores comunitários, não apenas pela questão auditiva.', 10, 1, '2025-12-03 17:51:22'),
(41, 3, 'multipla_escolha', 'Como as variações regionais se manifestam em Libras?', 'Não existem variações regionais', 'Através de diferenças em alguns sinais específicos, como nas línguas orais', 'Apenas na velocidade de sinalização', 'Somente em sinais antigos', 1, 'Como qualquer língua natural, Libras apresenta variações regionais manifestadas através de diferenças em sinais específicos, reflexo da diversidade cultural brasileira.', 11, 1, '2025-12-03 17:51:22'),
(42, 3, 'multipla_escolha', 'Qual o papel da comunidade surda na manutenção e evolução da Libras?', 'Não influencia a língua', 'É responsável pela criação, preservação e evolução natural da língua', 'Apenas usa a língua sem modificá-la', 'Só pessoas ouvintes desenvolvem a língua', 1, 'A comunidade surda é responsável pela criação, preservação e evolução natural da Libras, desenvolvendo novos sinais, adaptações e mantendo a vitalidade linguística.', 12, 1, '2025-12-03 17:51:22'),
(43, 3, 'multipla_escolha', 'Como funciona a marcação de tempo em Libras comparada ao português?', 'Apenas através de flexão verbal como português', 'Marcadores temporais lexicais (ONTEM, AMANHÃ) sem flexão verbal obrigatória', 'Não existe marcação de tempo', 'Igual ao português em todos aspectos', 1, 'Em Libras, o tempo é marcado através de marcadores temporais lexicais como ONTEM, AMANHÃ, JÁ, sem flexão verbal obrigatória como no português.', 13, 1, '2025-12-03 17:51:22'),
(44, 3, 'multipla_escolha', 'Como as interrogativas são marcadas em Libras?', 'Apenas pela ordem das palavras', 'Sobrancelhas levantadas combinadas com expressão facial específica', 'Usando apenas sinais específicos', 'Não há forma de fazer perguntas', 1, 'As interrogativas em Libras são marcadas principalmente pelas sobrancelhas levantadas combinadas com expressão facial adequada, elementos gramaticais obrigatórios.', 14, 1, '2025-12-03 17:51:22'),
(45, 3, 'multipla_escolha', 'Qual a importância do espaço de sinalização na organização gramatical?', 'Apenas estética visual', 'Fundamental para organizar informações gramaticais como referentes e relações sintáticas', 'Não tem importância linguística', 'Só para sinais grandes', 1, 'O espaço tridimensional é fundamental em Libras para organizar informações gramaticais, estabelecer referentes, relações sintáticas e manter coesão discursiva.', 15, 1, '2025-12-03 17:51:22');

-- --------------------------------------------------------

--
-- Table structure for table `recursos_extras`
--

CREATE TABLE `recursos_extras` (
  `id` int(11) NOT NULL,
  `modulo_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `tipo` enum('pdf','video','link','aplicativo','material_interativo') NOT NULL,
  `url` varchar(500) NOT NULL,
  `autor` varchar(100) DEFAULT NULL,
  `ordem` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recursos_extras`
--

INSERT INTO `recursos_extras` (`id`, `modulo_id`, `titulo`, `descricao`, `tipo`, `url`, `autor`, `ordem`) VALUES
(1, 1, 'Material Oficial INES - Alfabeto Manual', 'Material oficial do Instituto Nacional de Educação de Surdos', 'pdf', 'https://www.gov.br/ines/pt-br/central-de-conteudos/publicacoes-1/todas-as-publicacoes/alfabeto-manual-e-configuracao-de-maos', NULL, 1),
(2, 1, 'Hand Talk App - Tradutor de Libras', 'Aplicativo premiado pela ONU com dicionário completo de Libras', 'aplicativo', 'https://www.handtalk.me/', NULL, 2),
(3, 1, 'Vídeo: Alfabeto Manual Completo', 'Tutorial detalhado com todas as letras do alfabeto manual', 'video', 'https://www.youtube.com/watch?v=TjLGLOPSL9U', NULL, 3),
(4, 1, 'Academia de Libras - Alfabeto Interativo', 'Material educacional completo sobre alfabeto manual', 'link', 'https://academiadelibras.com/blog/alfabeto-de-libras/', NULL, 4),
(5, 2, 'Vídeo TNH1 - Alfabeto e Números', 'Série especial \'Surdos: mãos que falam\' com foco em números', 'video', 'https://www.tnh1.com.br/noticia/nid/videoaula-02-basico-em-libras-sobre-alfabeto-e-numeros/', NULL, 1),
(6, 2, 'Portal Libras Salvador - Números e Tempo', 'Material completo sobre números, calendário e períodos de tempo', 'material_interativo', 'https://librasalvador.com.br/numeros-calendario-periodos-tempo', NULL, 2),
(7, 2, 'App Librazuka - Números Interativo', 'Aplicativo com módulos de números e jogos para fixação', 'aplicativo', 'https://play.google.com/store/apps/details?id=com.librazuka', NULL, 3),
(8, 2, 'Blog Léo Viturinno - Dicas de Números', 'Professor surdo especialista com dicas e materiais complementares', 'link', 'http://www.leoviturinno.com/', 'Léo Viturinno', 4),
(9, 3, 'Dicionário Libras - Cumprimentos', 'Seção específica do Hand Talk sobre cumprimentos e cortesia', 'link', 'https://www.handtalk.me/br/dicionario/cumprimentos', NULL, 1),
(10, 3, 'Guia Cultural Surdo - FENEIS', 'Informações sobre cultura e etiqueta na comunidade surda', 'pdf', 'https://www.feneis.org.br/', NULL, 2),
(11, 3, 'Cartilha de Primeiros Sinais', 'Material com sinais essenciais para iniciantes', 'link', 'https://www.libras.com.br/sinais-basicos', NULL, 3),
(12, 4, 'Dicionário Temático - Família', 'Seção específica com todos os sinais relacionados à família', 'link', 'https://www.handtalk.me/br/dicionario/familia', NULL, 1),
(13, 4, 'Genealogia em Libras - Material INES', 'Material educativo sobre parentesco e árvore genealógica', 'pdf', 'https://www.gov.br/ines/pt-br/central-de-conteudos/publicacoes-1', NULL, 2),
(14, 4, 'Cultura Familiar Surda', 'Artigos sobre dinâmicas familiares na comunidade surda', 'link', 'https://www.feneis.org.br/page/artigos.asp', NULL, 3),
(15, 4, 'Vídeos Educativos - Família', 'Coleção de vídeos mostrando sinais de família em contexto', 'link', 'https://www.libras.com.br/videos-familia', NULL, 4),
(16, 5, 'Dicionário Visual - Cores', 'Seção específica com todas as cores e suas variações', 'link', 'https://www.handtalk.me/br/dicionario/cores', NULL, 1),
(17, 5, 'Catálogo de Objetos Domésticos', 'Material ilustrado com objetos organizados por ambiente', 'pdf', 'https://www.libras.com.br/objetos-casa', NULL, 2),
(18, 5, 'Classificadores em Libras - INES', 'Material técnico sobre formação de sinais para objetos', 'pdf', 'https://www.gov.br/ines/pt-br/central-de-conteudos/publicacoes-1', NULL, 3),
(19, 5, 'App Libras Cotidiano', 'Aplicativo com realidade aumentada para identificar objetos e suas cores', 'aplicativo', 'https://www.librasapp.com.br/', NULL, 4),
(20, 6, 'Cartão de Vocabulário - Saudações', 'Material em PDF com vocabulário de saudações', 'pdf', 'recursos/curso2/vocabulario_saudacoes.pdf', NULL, 1),
(21, 6, 'Vídeo Extra: Expressões Faciais na Comunicação', 'Vídeo complementar sobre expressões faciais', 'video', 'videos/curso2/extras/expressoes_faciais.mp4', NULL, 2),
(22, 6, 'Quiz Rápido - Reconhecimento de Sinais', 'Quiz interativo para praticar', 'link', 'quiz.php?curso=2&modulo=1&tipo=reconhecimento', NULL, 3),
(23, 7, 'Artigo Acadêmico: Gramática da Libras', 'Artigo detalhado sobre gramática da Libras (45 páginas)', 'pdf', 'recursos/curso3/gramatica_libras_academico.pdf', 'Prof. Dr. Ricardo Nakamura', 1),
(24, 7, 'Exercícios Avançados de Análise Sintática', 'Exercícios práticos avançados', 'link', 'exercicios.php?curso=3&modulo=1&nivel=avancado', NULL, 2),
(49, 1, 'Material Oficial INES - Alfabeto Manual', 'Material oficial do Instituto Nacional de Educação de Surdos sobre alfabeto manual e configuração de mãos', 'pdf', 'https://www.gov.br/ines/pt-br/central-de-conteudos/publicacoes-1/todas-as-publicacoes/alfabeto-manual-e-configuracao-de-maos', NULL, 1),
(50, 1, 'Hand Talk App - Tradutor de Libras', 'Aplicativo premiado pela ONU com dicionário completo de Libras', 'aplicativo', 'https://www.handtalk.me/', NULL, 2),
(51, 1, 'Vídeo: Alfabeto Manual Completo', 'Tutorial detalhado com todas as letras do alfabeto manual', 'video', 'https://www.youtube.com/watch?v=TjLGLOPSL9U', NULL, 3),
(52, 1, 'Academia de Libras - Alfabeto Interativo', 'Material educacional completo sobre alfabeto manual', 'link', 'https://academiadelibras.com/blog/alfabeto-de-libras/', NULL, 4),
(53, 2, 'Vídeo TNH1 - Alfabeto e Números', 'Série especial \'Surdos: mãos que falam\' com foco em números', 'video', 'https://www.tnh1.com.br/noticia/nid/videoaula-02-basico-em-libras-sobre-alfabeto-e-numeros/', NULL, 1),
(54, 2, 'Portal Libras Salvador - Números e Tempo', 'Material completo sobre números, calendário e períodos de tempo', 'material_interativo', 'https://librasalvador.com.br/numeros-calendario-periodos-tempo', NULL, 2),
(55, 2, 'App Librazuka - Números Interativo', 'Aplicativo com módulos de números e jogos para fixação', 'aplicativo', 'https://play.google.com/store/apps/details?id=com.librazuka', NULL, 3),
(56, 2, 'Blog Léo Viturinno - Dicas de Números', 'Professor surdo especialista com dicas e materiais complementares', '', 'http://www.leoviturinno.com/', NULL, 4),
(57, 3, 'Dicionário Libras - Cumprimentos', 'Seção específica do Hand Talk sobre cumprimentos e cortesia', 'link', 'https://www.handtalk.me/br/dicionario/cumprimentos', NULL, 1),
(58, 3, 'Guia Cultural Surdo - FENEIS', 'Informações sobre cultura e etiqueta na comunidade surda', 'pdf', 'https://www.feneis.org.br/', NULL, 2),
(59, 3, 'Cartilha de Primeiros Sinais', 'Material com sinais essenciais para iniciantes', 'link', 'https://www.libras.com.br/sinais-basicos', NULL, 3),
(60, 4, 'Dicionário Temático - Família', 'Seção específica com todos os sinais relacionados à família', 'link', 'https://www.handtalk.me/br/dicionario/familia', NULL, 1),
(61, 4, 'Genealogia em Libras - Material INES', 'Material educativo sobre parentesco e árvore genealógica', 'pdf', 'https://www.gov.br/ines/pt-br/central-de-conteudos/publicacoes-1', NULL, 2),
(62, 4, 'Cultura Familiar Surda', 'Artigos sobre dinâmicas familiares na comunidade surda', 'link', 'https://www.feneis.org.br/page/artigos.asp', NULL, 3),
(63, 4, 'Vídeos Educativos - Família', 'Coleção de vídeos mostrando sinais de família em contexto', 'link', 'https://www.libras.com.br/videos-familia', NULL, 4),
(64, 5, 'Dicionário Visual - Cores', 'Seção específica com todas as cores e suas variações', 'link', 'https://www.handtalk.me/br/dicionario/cores', NULL, 1),
(65, 5, 'Catálogo de Objetos Domésticos', 'Material ilustrado com objetos organizados por ambiente', 'pdf', 'https://www.libras.com.br/objetos-casa', NULL, 2),
(66, 5, 'Classificadores em Libras - INES', 'Material técnico sobre formação de sinais para objetos', 'pdf', 'https://www.gov.br/ines/pt-br/central-de-conteudos/publicacoes-1', NULL, 3),
(67, 5, 'App Libras Cotidiano', 'Aplicativo com realidade aumentada para identificar objetos e suas cores', 'aplicativo', 'https://www.librasapp.com.br/', NULL, 4),
(68, 6, 'Cartão de Vocabulário - Saudações', 'Material imprimível com vocabulário de saudações', 'pdf', 'recursos/curso2/vocabulario_saudacoes.pdf', NULL, 1),
(69, 6, 'Vídeo Extra: Expressões Faciais na Comunicação', 'Importância das expressões faciais em Libras', 'video', 'videos/curso2/extras/expressoes_faciais.mp4', NULL, 2),
(70, 6, 'Quiz Rápido - Reconhecimento de Sinais', 'Quiz interativo para praticar reconhecimento', 'link', 'quiz.php?curso=2&modulo=1&tipo=reconhecimento', NULL, 3),
(71, 7, 'Artigo Acadêmico: Gramática da Libras', 'Artigo detalhado sobre gramática da Libras - 45 páginas', 'pdf', 'recursos/curso3/gramatica_libras_academico.pdf', 'Prof. Dr. Ricardo Nakamura', 1),
(72, 7, 'Exercícios Avançados de Análise Sintática', 'Exercícios práticos avançados de análise gramatical', 'link', 'exercicios.php?curso=3&modulo=1&nivel=avancado', NULL, 2),
(78, 9, 'Aplicativo: Datilologia Treino', 'App para praticar soletração e reconhecimento de palavras', 'aplicativo', 'https://exemplo.com/app-datilologia', NULL, 1),
(79, 9, 'Vídeo: Erros Comuns na Datilologia', 'Identificando e corrigindo os erros mais frequentes na soletração', 'video', 'videos/curso2/modulo2/erros_comuns.mp4', 'Prof. João Santos', 2),
(80, 9, 'Quiz: Velocidade de Leitura', 'Teste sua capacidade de ler datilologia em diferentes velocidades', 'link', 'quiz/curso2/velocidade_leitura.html', NULL, 3),
(81, 9, 'PDF: Dicas de Professores Surdos', 'Conselhos de professores surdos sobre como melhorar a datilologia', 'pdf', 'recursos/curso2/modulo2/dicas_professores.pdf', 'Comunidade Surda Brasil', 4),
(82, 10, 'Série de Vídeos: Conversas Reais', '10 vídeos com diálogos autênticos entre surdos', 'video', 'videos/curso2/modulo3/serie_conversas/', 'Produção LibraLi', 1),
(83, 10, 'Workbook: Diálogos para Praticar', 'Caderno com 50 situações de diálogo para role-play', 'pdf', 'recursos/curso2/modulo3/workbook_dialogos.pdf', 'Equipe Pedagógica', 2),
(84, 10, 'Simulador de Conversação', 'Pratique conversas com IA que responde em Libras', 'link', 'simulador/conversacao.html', NULL, 3),
(85, 10, 'Podcast em Libras: Histórias do Dia a Dia', 'Narrativas de surdos sobre situações cotidianas', 'video', 'videos/curso2/modulo3/podcast/', 'Canal Libras 360', 4),
(86, 11, 'Guia: Expressões Faciais e Emoções', 'Manual ilustrado com fotos de expressões faciais em Libras', 'pdf', 'recursos/curso2/modulo4/guia_expressoes.pdf', 'Dra. Ana Rodrigues', 1),
(87, 11, 'Vídeo: Atuando Emoções', 'Workshop sobre como expressar emoções de forma autêntica', 'video', 'videos/curso2/modulo4/workshop_emocoes.mp4', 'Teatro Surdo Brasil', 2),
(88, 11, 'Jogo: Reconheça a Emoção', 'Jogo interativo para identificar emoções em vídeos', 'link', 'jogos/curso2/reconheca_emocao.html', NULL, 3),
(89, 11, 'Artigo: Emoções na Cultura Surda', 'Texto sobre como emoções são expressas na comunidade surda', 'pdf', 'recursos/curso2/modulo4/artigo_cultura_emocoes.pdf', 'Prof. Dr. Carlos Mendes', 4),
(90, 12, 'Mapa Interativo: Sinalizando Caminhos', 'Pratique dar direções em um mapa virtual da cidade', 'link', 'mapa/interativo_caminhos.html', NULL, 1),
(91, 12, 'Vídeo: Tour pela Cidade', 'Passeio virtual com narração em Libras descrevendo lugares', 'video', 'videos/curso2/modulo5/tour_cidade.mp4', 'Guia Turístico Acessível', 2),
(92, 12, 'Flashcards: Vocabulário de Lugares', 'Cartas ilustradas com sinais de 100 lugares diferentes', 'pdf', 'recursos/curso2/modulo5/flashcards_lugares.pdf', NULL, 3),
(93, 12, 'Quiz: Entenda as Direções', 'Teste compreensão auditiva de instruções de direção', 'link', 'quiz/curso2/direcoes.html', NULL, 4),
(94, 13, 'Calendário Visual em Libras', 'Calendário anual com todos os dias e meses sinalizados', 'pdf', 'recursos/curso2/modulo6/calendario_visual.pdf', 'Design LibraLi', 1),
(95, 13, 'App: Agenda em Libras', 'Aplicativo de agenda com interface em Libras', 'aplicativo', 'https://exemplo.com/agenda-libras', NULL, 2),
(96, 13, 'Vídeo: História do Tempo em Libras', 'Como as expressões temporais evoluíram em Libras', 'video', 'videos/curso2/modulo6/historia_tempo.mp4', 'Historiador Surdo', 3),
(97, 13, 'Exercícios: Marcação Temporal', 'Atividades práticas para dominar expressões de tempo', 'pdf', 'recursos/curso2/modulo6/exercicios_temporais.pdf', 'Prof. Sandra Lima', 4),
(98, 13, 'Quiz: Linha do Tempo', 'Teste seu entendimento sobre passado, presente e futuro', 'link', 'quiz/curso2/linha_tempo.html', NULL, 5);

-- --------------------------------------------------------

--
-- Table structure for table `secoes_modulo`
--

CREATE TABLE `secoes_modulo` (
  `id` int(11) NOT NULL,
  `modulo_id` int(11) NOT NULL,
  `tipo` enum('introducao','video','texto','exercicio','resumo','recurso_extra') NOT NULL,
  `titulo` varchar(200) DEFAULT NULL,
  `conteudo` longtext DEFAULT NULL,
  `url_video` varchar(500) DEFAULT NULL,
  `duracao_video` varchar(20) DEFAULT NULL,
  `canal_video` varchar(100) DEFAULT NULL,
  `ordem` int(11) DEFAULT 0,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `secoes_modulo`
--

INSERT INTO `secoes_modulo` (`id`, `modulo_id`, `tipo`, `titulo`, `conteudo`, `url_video`, `duracao_video`, `canal_video`, `ordem`, `data_criacao`) VALUES
(1, 1, 'introducao', 'Bem-vindo ao Alfabeto Manual!', 'O alfabeto manual é a base da comunicação em Libras. Cada letra tem uma configuração específica das mãos. É um recurso utilizado para soletrar palavras que não tenham um sinal específico em Libras, especialmente nomes próprios, cidades, siglas e termos técnicos. Vamos aprender juntos as 26 letras + Ç!', NULL, NULL, NULL, 1, '2025-10-23 18:32:07'),
(2, 1, 'video', 'Alfabeto Completo A-Z em Libras', 'Vídeo educativo completo mostrando todas as letras do alfabeto manual em Libras', 'https://youtu.be/4oLj2Bxc3vM?si=o-m8YXAjlA7SFnUr', '4:23', 'Academia de Libras', 2, '2025-10-23 18:32:07'),
(3, 1, 'video', 'Alfabeto em LIBRAS para Crianças', 'Tutorial completo do alfabeto manual para crianças', 'https://youtu.be/lan4BHFIAA4?si=5JS6nwsXoUyl19s5', '1:44', 'Infantix', 3, '2025-10-23 18:32:07'),
(4, 1, 'video', 'Letras A-G', 'As primeiras letras do alfabeto são fundamentais. Observe atentamente a posição dos dedos e a orientação da mão. A letra A é feita com punho fechado e polegar ao lado. B com mão aberta, dedos unidos e polegar dobrado. C forma uma curva com os dedos.', 'https://youtu.be/1o3RWInA3yM?si=KFQdzAKLZ3YgmtCA', '12:14', 'Neto Libras', 4, '2025-10-23 18:32:07'),
(5, 1, 'texto', 'Aspectos Técnicos Importantes', 'O alfabeto manual, também conhecido como datilologia, utiliza 26 configurações de mão correspondentes às letras do alfabeto português. Das 64 configurações de mão existentes na Libras, 26 são dedicadas ao alfabeto manual. É essencial para a intercomunicação entre línguas oral e de sinais.', NULL, NULL, NULL, 5, '2025-10-23 18:32:07'),
(6, 1, 'resumo', 'Resumo do Módulo', 'Aprendemos as 26 letras do alfabeto manual + Ç. Cada letra tem uma configuração específica das mãos. A prática constante é fundamental para memorização. O alfabeto é usado para nomes próprios e palavras sem sinal específico. É um empréstimo linguístico do português para Libras. Não devemos usar apenas alfabeto manual em conversas - seria cansativo.', NULL, NULL, NULL, 6, '2025-10-23 18:32:07'),
(7, 2, 'introducao', 'Números em Libras', 'Os números em Libras seguem padrões específicos e são fundamentais para comunicação do dia a dia. Usamos números para expressar idade, quantidades, datas, valores monetários e muito mais. Vamos aprender desde o zero até cem de forma progressiva, entendendo os padrões de formação.', NULL, NULL, NULL, 1, '2025-10-23 18:32:07'),
(8, 2, 'video', 'Aprenda os números em Libras', 'Aula completa sobre números em Libras pelo professor Neto', 'https://youtu.be/NFEyjq0OrP0?si=eVgMBTmixHq5BX3C', '13:43', 'Neto Libras', 2, '2025-10-23 18:32:07'),
(9, 2, 'video', 'Documentário: Uma História em Muitas Mãos', 'Obra que retrata as dificuldades vivenciadas no dia a dia pelos surdos', 'https://youtu.be/PwtZW6SOyyA?si=-RF70TtvgxhCAx4q', '1:02:37', 'Maringá Histórica', 3, '2025-10-23 18:32:07'),
(10, 2, 'texto', 'Números 0-10', 'Os números básicos são fundamentais para qualquer conversação. Cada número tem uma configuração específica das mãos. O número 6 em Libras é diferente do W do alfabeto manual. É muito importante não confundir!', NULL, NULL, NULL, 4, '2025-10-23 18:32:07'),
(11, 2, 'texto', 'Números 11-20', 'A partir do 11, começamos a ver padrões interessantes de formação dos números. Existe uma lógica específica que facilita o aprendizado. Números 11-15: Base do número + movimento específico. Números 16-19: Sinal de 10 + número da unidade. Número 20: Configuração específica diferente dos padrões anteriores.', NULL, NULL, NULL, 5, '2025-10-23 18:32:07'),
(12, 2, 'texto', 'Números 21-100', 'Para números maiores, combinamos dezenas e unidades. Há padrões específicos para 30, 40, 50 até 100. Para números como 25, 37, 84: primeiro a dezena, depois a unidade. Exemplo: 25 = sinal de 20 + sinal de 5.', NULL, NULL, NULL, 6, '2025-10-23 18:32:07'),
(13, 2, 'resumo', 'Resumo do Módulo', 'Números 0-10: cada um tem configuração específica. Números 11-20: seguem padrões de formação. Números 21-99: combinam dezenas e unidades. Número 100: configuração específica (1 + C). Números são essenciais para comunicação diária. Diferença importante entre número 6 e letra W.', NULL, NULL, NULL, 7, '2025-10-23 18:32:07'),
(14, 3, 'introducao', 'Primeiros Contatos em Libras', 'Os cumprimentos são fundamentais em qualquer língua. Em Libras, além dos sinais específicos, a expressão facial e o contato visual são elementos cruciais. Neste módulo, você aprenderá como se apresentar, cumprimentar e iniciar conversas básicas de forma respeitosa e natural.', NULL, NULL, NULL, 1, '2025-10-23 18:32:07'),
(15, 3, 'texto', 'Cumprimentos Básicos', 'Os cumprimentos variam conforme o período do dia e o nível de formalidade. Cada cumprimento tem sua configuração específica e deve ser acompanhado de expressão facial adequada. Principais sinais: OLÁ, BOM DIA, BOA TARDE, BOA NOITE, TCHAU, ATÉ LOGO.', NULL, NULL, NULL, 2, '2025-10-23 18:32:07'),
(16, 3, 'texto', 'Apresentações Pessoais', 'Apresentar-se é fundamental para estabelecer conexões. Combine o alfabeto manual para nomes próprios com sinais específicos para informações pessoais. Estrutura: 1. Cumprimento inicial. 2. Apresentação do nome. 3. Informação adicional opcional. 4. Pergunta recíproca. 5. Expressão de prazer em conhecer.', NULL, NULL, NULL, 3, '2025-10-23 18:32:07'),
(17, 3, 'texto', 'Perguntas Básicas de Conhecimento', 'Após as apresentações, é comum fazer perguntas básicas para conhecer melhor a pessoa. Principais perguntas: QUAL SEU NOME?, ONDE VOCÊ MORA?, QUANTOS ANOS VOCÊ TEM?, O QUE VOCÊ FAZ?, VOCÊ É SURDO?, VOCÊ SABE LIBRAS?', NULL, NULL, NULL, 4, '2025-10-23 18:32:07'),
(18, 3, 'texto', 'Respostas e Reações Básicas', 'Saber responder adequadamente e demonstrar compreensão é tão importante quanto fazer perguntas. Respostas comuns: SIM, NÃO, NÃO SEI, ENTENDI, NÃO ENTENDI, PODE REPETIR? Expressões de reação: QUE LEGAL!, QUE PENA, INTERESSANTE, OBRIGADO/OBRIGADA, POR FAVOR, DESCULPA.', NULL, NULL, NULL, 5, '2025-10-23 18:32:07'),
(19, 3, 'resumo', 'Resumo do Módulo', 'Cumprimentos variam conforme período do dia e formalidade. Apresentações combinam sinais específicos com alfabeto manual. Expressão facial e contato visual são fundamentais. Perguntas básicas ajudam a manter conversas fluindo. Respostas adequadas demonstram engajamento. Diferentes contextos requerem adaptações na comunicação. Cortesia e respeito são universais em qualquer língua.', NULL, NULL, NULL, 6, '2025-10-23 18:32:07'),
(20, 4, 'introducao', 'Falando Sobre Pessoas Importantes', 'A família e os relacionamentos são temas centrais em qualquer conversa. Em Libras, existe um vocabulário específico e rico para descrever parentescos, tipos de relacionamento e características pessoais. Este módulo fornecerá as ferramentas para você falar sobre as pessoas mais importantes em sua vida.', NULL, NULL, NULL, 1, '2025-10-23 18:32:08'),
(21, 4, 'texto', 'Núcleo Familiar Básico', 'Começamos com os membros principais da família nuclear. Sinais principais: FAMÍLIA, PAI, MÃE, FILHO, FILHA, IRMÃO, IRMÃ, BEBÊ. Observe a diferença entre marcadores masculinos e femininos. Combine com números para indicar quantidade de irmãos.', NULL, NULL, NULL, 2, '2025-10-23 18:32:08'),
(22, 4, 'texto', 'Família Estendida', 'A família estendida inclui avós, tios, primos e outros parentes. Sinais principais: AVÔ, AVÓ, TIO, TIA, PRIMO, PRIMA, SOBRINHO, SOBRINHA. Muitos destes sinais combinam o grau de parentesco com marcadores de geração.', NULL, NULL, NULL, 3, '2025-10-23 18:32:08'),
(23, 4, 'texto', 'Estados Civis e Relacionamentos', 'Para falar sobre relacionamentos românticos e estados civis. Sinais principais: SOLTEIRO/SOLTEIRA, NAMORADO/NAMORADA, NOIVO/NOIVA, CASADO/CASADA, DIVORCIADO. Use ao responder sobre estado civil. Combine com expressões de felicidade ou tristeza.', NULL, NULL, NULL, 4, '2025-10-23 18:32:08'),
(24, 4, 'texto', 'Características e Descrições Pessoais', 'Características físicas: ALTO, BAIXO, GORDO, MAGRO, JOVEM, VELHO, BONITO, CABELO LONGO/CURTO. Características de personalidade: LEGAL, CHATO, INTELIGENTE, ENGRAÇADO, SÉRIO, CARINHOSO, BRAVO, FELIZ.', NULL, NULL, NULL, 5, '2025-10-23 18:32:08'),
(25, 4, 'texto', 'Expressões de Sentimento Familiar', 'Sentimentos positivos: AMOR, CARINHO, ORGULHO, SAUDADE, ALEGRIA, GRATIDÃO. Sentimentos complexos: PREOCUPAÇÃO, CIÚME, TRISTEZA, RAIVA, DECEPÇÃO, PERDÃO. Combine sinais com expressão facial correspondente.', NULL, NULL, NULL, 6, '2025-10-23 18:32:08'),
(26, 4, 'resumo', 'Resumo do Módulo', 'Vocabulário familiar básico inclui pai, mãe, irmãos e filhos. Família estendida usa combinações de sinais de parentesco. Estados civis e relacionamentos têm sinais específicos. Características físicas e de personalidade enriquecem descrições. Sentimentos sobre família requerem expressão facial adequada. Narrativas familiares combinam vocabulário com emoção. Respeito e sensibilidade são fundamentais ao falar de família.', NULL, NULL, NULL, 7, '2025-10-23 18:32:08'),
(27, 5, 'introducao', 'Descrevendo o Mundo Visual', 'Cores e objetos são elementos fundamentais para descrever nosso ambiente e experiências diárias. Em Libras, muitos sinais de cores têm origem em objetos da natureza, enquanto objetos do cotidiano frequentemente incorporam sua forma ou função no sinal. Este vocabulário é essencial para conversas descritivas e narrativas do dia a dia.', NULL, NULL, NULL, 1, '2025-10-23 18:32:08'),
(28, 5, 'texto', 'Cores Básicas', 'As cores em Libras frequentemente derivam de associações com elementos naturais. Cores primárias: VERMELHO (movimento no lábio inferior), AZUL (movimento em A balançando), AMARELO (movimento em A tocando a orelha), VERDE (movimento em V balançando), BRANCO (movimento tocando o peito), PRETO (indicador passando pela sobrancelha), MARROM (movimento em M deslizando), ROSA (combinação de vermelho + claro).', NULL, NULL, NULL, 2, '2025-10-23 18:32:08'),
(29, 5, 'texto', 'Objetos da Casa - Cozinha', 'A cozinha é um ambiente central da casa com muitos objetos específicos. Objetos principais: GELADEIRA, FOGÃO, MICRO-ONDAS, PIA, MESA, CADEIRA, PRATO, COPO, COLHER, GARFO, FACA. Os sinais frequentemente incorporam a função ou forma característica do objeto.', NULL, NULL, NULL, 3, '2025-10-23 18:32:08'),
(30, 5, 'texto', 'Objetos da Casa - Sala e Quarto', 'Sala: SOFÁ, TELEVISÃO, TELEFONE, LIVRO, MESA DE CENTRO. Quarto: CAMA, TRAVESSEIRO, COBERTOR, GUARDA-ROUPA, ESPELHO. Banheiro: CHUVEIRO, PIA, VASO SANITÁRIO, TOALHA, SABONETE.', NULL, NULL, NULL, 4, '2025-10-23 18:32:08'),
(31, 5, 'texto', 'Objetos Pessoais e Acessórios', 'Vestuário: ROUPA, CAMISA, CALÇA, SAPATO, MEIA, CHAPÉU, ÓCULOS. Acessórios: BOLSA, RELÓGIO, COLAR, BRINCO, ANEL. Itens pessoais que usamos diariamente têm sinais que refletem sua localização no corpo ou sua função específica.', NULL, NULL, NULL, 5, '2025-10-23 18:32:08'),
(32, 5, 'texto', 'Objetos de Trabalho e Estudo', 'Material escolar: LÁPIS, CANETA, PAPEL, CADERNO, LIVRO, MOCHILA, QUADRO, GIZ. Tecnologia: COMPUTADOR, CELULAR, INTERNET, E-MAIL. Para ambientes profissionais e educacionais.', NULL, NULL, NULL, 6, '2025-10-23 18:32:08'),
(33, 5, 'texto', 'Transportes e Veículos', 'Meios de transporte são importantes para falar sobre deslocamentos e viagens. Transportes: CARRO, ÔNIBUS, BICICLETA, MOTO, AVIÃO, TREM, BARCO, METRÔ. Os sinais capturam características distintivas de cada veículo.', NULL, NULL, NULL, 7, '2025-10-23 18:32:08'),
(34, 5, 'resumo', 'Resumo do Módulo', 'Cores em Libras frequentemente derivam de associações naturais. Objetos domésticos incorporam forma ou função em seus sinais. Vestuário e acessórios relacionam-se com posição no corpo. Material escolar e tecnologia refletem suas funções específicas. Transportes capturam características distintivas de movimento. Combinação objeto + cor enriquece descrições. Vocabulário visual é essencial para narrativas detalhadas.', NULL, NULL, NULL, 8, '2025-10-23 18:32:08'),
(35, 6, 'introducao', 'Primeiros Contatos em Libras', 'As saudações são fundamentais para qualquer interação social. Em Libras, além dos sinais específicos, a expressão facial e corporal são muito importantes para transmitir o sentimento adequado.', NULL, NULL, NULL, 1, '2025-10-23 18:32:08'),
(36, 6, 'video', 'Saudações Básicas', 'Vídeo com demonstração das principais saudações em Libras', 'videos/curso2/modulo1/saudacoes_basicas.mp4', '12:30', NULL, 2, '2025-10-23 18:32:08'),
(37, 6, 'video', 'Cumprimentos do Dia', 'Aprenda a cumprimentar de acordo com o horário: bom dia, boa tarde, boa noite.', 'videos/curso2/modulo1/cumprimentos_dia.mp4', '6:15', NULL, 3, '2025-10-23 18:32:08'),
(38, 6, 'texto', 'Apresentação Pessoal', 'Quando nos apresentamos, usamos estruturas específicas. O nome próprio é sempre soletrado, mas muitas pessoas da comunidade surda também têm um \'sinal-nome\'. Exemplos: MEU NOME + [soletração do nome], EU CHAMAR + [sinal-nome ou soletração], PRAZER CONHECER VOCÊ.', NULL, NULL, NULL, 4, '2025-10-23 18:32:08'),
(39, 7, 'introducao', 'A Gramática Visual-Espacial', 'A Libras possui uma gramática própria, diferente do português. É uma língua visual-espacial que utiliza o espaço tridimensional para organizar informações gramaticais. Conceitos-chave: Modalidade visual-espacial, Simultaneidade vs. linearidade, Uso do espaço gramatical, Expressões não-manuais.', NULL, NULL, NULL, 1, '2025-10-23 18:32:09'),
(40, 7, 'video', 'Demonstração Prática da Gramática', 'Vídeo demonstrando os conceitos gramaticais na prática', 'videos/curso3/modulo1/gramatica_pratica.mp4', '18:20', NULL, 2, '2025-10-23 18:32:09'),
(41, 7, 'texto', 'Ordem Sintática', 'Diferentemente do português (SVO), a Libras permite maior flexibilidade sintática, sendo comum as ordens SOV e topicalização. Exemplos: Português: \'Eu comprei um livro\'. Libras: EU LIVRO COMPRAR (SOV). Libras: LIVRO, EU COMPRAR (Topicalização).', NULL, NULL, NULL, 3, '2025-10-23 18:32:09'),
(42, 7, 'texto', 'Expressões Não-Manuais', 'Sobrancelhas, olhos, boca e movimentos da cabeça carregam informação gramatical essencial. Funções: Interrogativas (sobrancelhas levantadas), Negação (balançar a cabeça), Afirmação (movimentos de cabeça para baixo), Intensidade (abertura da boca).', NULL, NULL, NULL, 4, '2025-10-23 18:32:09'),
(43, 7, 'texto', 'Libras vs. Português: Diferenças Estruturais', 'Flexão Verbal: Português - Verbos flexionam por pessoa, número, tempo, modo. Libras - Verbos incorporam informações através do movimento e direcionamento no espaço (DAR[1→2] / DAR[2→1]). Marcação de Tempo: Português - Flexão verbal obrigatória. Libras - Marcadores temporais lexicais (ONTEM, AMANHÃ, JÁ).', NULL, NULL, NULL, 5, '2025-10-23 18:32:09'),
(44, 1, 'introducao', 'Bem-vindo ao Alfabeto Manual!', 'O alfabeto manual é a base da comunicação em Libras. Cada letra tem uma configuração específica das mãos. É um recurso utilizado para soletrar palavras que não tenham um sinal específico em Libras, especialmente nomes próprios, cidades, siglas e termos técnicos. Vamos aprender juntos as 26 letras + Ç!', NULL, NULL, NULL, 1, '2025-10-30 19:10:30'),
(45, 1, 'video', 'Alfabeto Completo A-Z em Libras', 'Vídeo educativo completo mostrando todas as letras do alfabeto manual em Libras', 'https://youtu.be/4oLj2Bxc3vM?si=o-m8YXAjlA7SFnUr', '4:23', 'Academia de Libras', 2, '2025-10-30 19:10:30'),
(46, 1, 'video', 'Alfabeto em LIBRAS para Crianças', 'Tutorial completo do alfabeto manual para crianças', 'https://youtu.be/lan4BHFIAA4?si=5JS6nwsXoUyl19s5', '1:44', 'Infantix', 3, '2025-10-30 19:10:30'),
(47, 1, 'video', 'Letras A-G - Tutorial Detalhado', 'As primeiras letras do alfabeto são fundamentais. Observe atentamente a posição dos dedos e a orientação da mão.\r\n\r\n**Dicas Importantes:**\r\n- Mantenha a mão na altura do peito\r\n- Use sempre a mão dominante\r\n- Faça movimentos claros e pausados\r\n- Letra A: punho fechado, polegar ao lado do indicador\r\n- Letra G: indicador e polegar apontados lateralmente\r\n- Letra H: dois dedos estendidos horizontalmente\r\n- Letra I: dedo mínimo estendido\r\n- J: movimento do dedo mínimo desenhando a letra J\r\n- Z: dedo indicador desenha a letra Z no ar', 'https://youtu.be/1o3RWInA3yM?si=KFQdzAKLZ3YgmtCA', '12:14', 'Neto Libras', 4, '2025-10-30 19:10:30'),
(48, 1, 'exercicio', 'Pratique o Alfabeto', '**Instruções:** Tente formar seu nome usando o alfabeto manual que acabou de aprender. Depois pratique com nomes de familiares e amigos.\r\n\r\n**Palavras Sugeridas para Prática:**\r\n- SEU NOME\r\n- BRASIL\r\n- LIBRAS\r\n- FAMÍLIA\r\n- ESCOLA\r\n\r\n**Dicas de Prática:**\r\n- Mantenha a mão na altura do peito\r\n- Use a mão dominante\r\n- Faça movimentos claros e pausados\r\n- Pratique em frente ao espelho\r\n- Não se preocupe com a velocidade no início', NULL, NULL, NULL, 5, '2025-10-30 19:10:30'),
(49, 1, 'texto', 'Aspectos Técnicos Importantes', 'O alfabeto manual, também conhecido como **datilologia**, utiliza 26 configurações de mão correspondentes às letras do alfabeto português. Das 64 configurações de mão existentes na Libras, 26 são dedicadas ao alfabeto manual. \r\n\r\nÉ essencial para a intercomunicação entre línguas oral e de sinais. O alfabeto é um **empréstimo linguístico** do português para Libras.\r\n\r\n**Importante:** Não devemos usar apenas alfabeto manual em conversas - seria cansativo e não é assim que os surdos se comunicam naturalmente.', NULL, NULL, NULL, 6, '2025-10-30 19:10:30'),
(50, 1, 'resumo', 'Resumo do Módulo', '**Pontos Principais:**\r\n\r\n✓ Aprendemos as 26 letras do alfabeto manual + Ç\r\n✓ Cada letra tem uma configuração específica das mãos\r\n✓ A prática constante é fundamental para memorização\r\n✓ O alfabeto é usado para nomes próprios e palavras sem sinal específico\r\n✓ É um empréstimo linguístico do português para Libras\r\n✓ Não devemos usar apenas alfabeto manual em conversas - seria cansativo\r\n\r\n**Próximo Passo:** No próximo módulo, aprenderemos números em Libras!', NULL, NULL, NULL, 7, '2025-10-30 19:10:30'),
(51, 2, 'introducao', 'Números em Libras', 'Os números em Libras seguem padrões específicos e são fundamentais para comunicação do dia a dia. Usamos números para expressar **idade, quantidades, datas, valores monetários** e muito mais. Vamos aprender desde o zero até cem de forma progressiva, entendendo os padrões de formação.', NULL, NULL, NULL, 1, '2025-10-30 19:10:30'),
(52, 2, 'video', 'Aprenda os números em Libras', 'Aula completa sobre números em Libras pelo professor Neto', 'https://youtu.be/NFEyjq0OrP0?si=eVgMBTmixHq5BX3C', '13:43', 'Neto Libras', 2, '2025-10-30 19:10:30'),
(53, 2, 'video', 'Documentário: Uma História em Muitas Mãos', 'Obra que retrata as dificuldades vivenciadas no dia a dia pelos surdos', 'https://youtu.be/PwtZW6SOyyA?si=-RF70TtvgxhCAx4q', '1:02:37', 'Maringá Histórica', 3, '2025-10-30 19:10:30'),
(54, 2, 'texto', 'Números 0-10', 'Os números básicos são fundamentais para qualquer conversação. Cada número tem uma configuração específica das mãos.\r\n\r\n**Configurações:**\r\n- **0:** Mão fechada com todos os dedos formando um círculo\r\n- **1:** Dedo indicador apontando para cima\r\n- **2:** Dedos indicador e médio em V\r\n- **3:** Três dedos estendidos\r\n- **4:** Quatro dedos estendidos (exceto polegar)\r\n- **5:** Mão aberta, todos os dedos estendidos\r\n- **6:** Dedos mínimo e polegar tocando-se\r\n- **7:** Dedos indicador e polegar tocando-se\r\n- **8:** Dedos médio e polegar tocando-se\r\n- **9:** Dedos anelar e polegar tocando-se\r\n- **10:** Punho fechado balançando\r\n\r\n**⚠️ IMPORTANTE:** O número 6 em Libras é diferente do W do alfabeto manual!', NULL, NULL, NULL, 4, '2025-10-30 19:10:30'),
(55, 2, 'texto', 'Números 11-20', 'A partir do 11, começamos a ver padrões interessantes de formação dos números.\r\n\r\n**Padrões:**\r\n- **Números 11-15:** Base do número + movimento específico\r\n- **Números 16-19:** Sinal de 10 + número da unidade\r\n- **Número 20:** Configuração específica diferente\r\n\r\n**Exemplos:**\r\n- **11:** Dedo indicador com movimento de balanceio\r\n- **15:** Configuração específica com movimento\r\n- **16:** Sinal de 10 + sinal de 6\r\n- **20:** Dedos indicador e polegar tocando-se em movimento', NULL, NULL, NULL, 5, '2025-10-30 19:10:30'),
(56, 2, 'texto', 'Números 21-100', 'Para números maiores, combinamos dezenas e unidades.\r\n\r\n**Padrões de Dezenas:**\r\n- **30:** Três dedos balançando\r\n- **40:** Quatro dedos balançando\r\n- **50:** Mão aberta balançando\r\n- **60-90:** Dezena + movimento de balanceio\r\n- **100:** Dedo indicador formando \"1\" + sinal de \"C\"\r\n\r\n**Formação de Números Compostos:**\r\nPara números como 25, 37, 84: **primeiro a dezena, depois a unidade**\r\nExemplo: 25 = sinal de 20 + sinal de 5', NULL, NULL, NULL, 6, '2025-10-30 19:10:30'),
(57, 2, 'exercicio', 'Aplicações Práticas dos Números', '**Pratique estas situações:**\r\n\r\n1. **Idade:** EU IDADE 25 ANOS\r\n2. **Quantidade:** EU TER 3 IRMÃOS\r\n3. **Valores:** CUSTAR 15 REAIS\r\n4. **Tempo:** ENCONTRAR 2 HORAS\r\n\r\n**Exercícios:**\r\n- Sinalize sua idade\r\n- Diga quantos irmãos você tem\r\n- Sinalize o número da sua casa\r\n- Pratique números de telefone\r\n\r\n**Dica:** Use datilologia para cada dígito do telefone!', NULL, NULL, NULL, 7, '2025-10-30 19:10:30'),
(58, 2, 'texto', 'Contexto Cultural', '**Importância Cultural dos Números**\r\n\r\nNa comunidade surda, os números têm papel fundamental não apenas para informações práticas, mas também para **identidade**. Muitos surdos são identificados por números (como na escola), e a precisão na sinalização de números é valorizada. \r\n\r\nÉ importante respeitar as variações regionais que podem existir.', NULL, NULL, NULL, 8, '2025-10-30 19:10:30'),
(59, 2, 'resumo', 'Resumo do Módulo', '**Pontos Principais:**\r\n\r\n✓ Números 0-10: cada um tem configuração específica\r\n✓ Números 11-20: seguem padrões de formação\r\n✓ Números 21-99: combinam dezenas e unidades\r\n✓ Número 100: configuração específica (1 + C)\r\n✓ Números são essenciais para comunicação diária\r\n✓ Diferença importante entre número 6 e letra W\r\n\r\n**Próximo Passo:** Aprenderemos saudações e cumprimentos básicos!', NULL, NULL, NULL, 9, '2025-10-30 19:10:30'),
(60, 3, 'introducao', 'Primeiros Contatos em Libras', 'Os cumprimentos são fundamentais em qualquer língua. Em Libras, além dos sinais específicos, a **expressão facial e o contato visual** são elementos cruciais. Neste módulo, você aprenderá como se apresentar, cumprimentar e iniciar conversas básicas de forma respeitosa e natural.', NULL, NULL, NULL, 1, '2025-10-30 19:10:30'),
(61, 3, 'texto', 'Cumprimentos Básicos', 'Os cumprimentos variam conforme o período do dia e o nível de formalidade.\r\n\r\n**Sinais Principais:**\r\n- **OLÁ:** Mão aberta balançando de um lado para outro\r\n- **BOM DIA:** Combinação dos sinais BOM + DIA\r\n- **BOA TARDE:** Combinação dos sinais BOA + TARDE\r\n- **BOA NOITE:** Combinação dos sinais BOA + NOITE\r\n- **TCHAU:** Mão aberta balançando em despedida\r\n- **ATÉ LOGO:** Combinação dos sinais ATÉ + LOGO\r\n\r\n**Dicas Importantes:**\r\n✓ Mantenha contato visual durante o cumprimento\r\n✓ Use expressão facial amigável e sorriso\r\n✓ A postura corporal deve ser aberta e receptiva\r\n✓ Cumprimentos formais requerem postura mais ereta\r\n✓ Em grupos, cumprimente cada pessoa individualmente', NULL, NULL, NULL, 2, '2025-10-30 19:10:30'),
(62, 3, 'texto', 'Apresentações Pessoais', 'Apresentar-se é fundamental para estabelecer conexões.\r\n\r\n**Sinais Principais:**\r\n- **MEU NOME:** Apontar para si + NOME (ou usar alfabeto manual)\r\n- **EU SOU:** Apontar para si + PESSOA/IDENTIDADE\r\n- **PRAZER EM CONHECER:** Expressão de satisfação\r\n- **COMO VAI?:** Expressão interrogativa + VOCÊ\r\n- **TUDO BEM:** Sinal de positivo + expressão tranquila\r\n- **E VOCÊ?:** Inversão da pergunta apontando para o interlocutor\r\n\r\n**Estrutura de Apresentação:**\r\n1. Cumprimento inicial (Olá/Bom dia)\r\n2. Apresentação do nome (Meu nome é...)\r\n3. Informação adicional opcional (Sou estudante/trabalho...)\r\n4. Pergunta recíproca (E você? Como se chama?)\r\n5. Expressão de prazer em conhecer', NULL, NULL, NULL, 3, '2025-10-30 19:10:30'),
(63, 3, 'texto', 'Perguntas Básicas de Conhecimento', 'Após as apresentações, é comum fazer perguntas básicas para conhecer melhor a pessoa.\r\n\r\n**Perguntas Essenciais:**\r\n- **QUAL SEU NOME?:** Interrogação + VOCÊ + NOME\r\n- **ONDE VOCÊ MORA?:** ONDE + VOCÊ + CASA/MORAR\r\n- **QUANTOS ANOS VOCÊ TEM?:** IDADE + VOCÊ + QUANTOS\r\n- **O QUE VOCÊ FAZ?:** TRABALHO/ESTUDO + VOCÊ + O QUE\r\n- **VOCÊ É SURDO?:** VOCÊ + SURDO + INTERROGAÇÃO\r\n- **VOCÊ SABE LIBRAS?:** VOCÊ + SABER + LIBRAS\r\n\r\n**Observações:**\r\n⚠️ Use expressão facial interrogativa para perguntas\r\n⚠️ Aguarde a resposta antes de fazer nova pergunta\r\n⚠️ Seja respeitoso com informações pessoais', NULL, NULL, NULL, 4, '2025-10-30 19:10:30'),
(64, 3, 'texto', 'Respostas e Reações Básicas', 'Saber responder adequadamente e demonstrar compreensão é tão importante quanto fazer perguntas.\r\n\r\n**Respostas Comuns:**\r\n- **SIM:** Sinal afirmativo com a cabeça\r\n- **NÃO:** Balançar a cabeça negativamente + dedo indicador\r\n- **NÃO SEI:** Expressão de dúvida + ombros\r\n- **ENTENDI:** Sinal de compreensão\r\n- **NÃO ENTENDI:** Expressão de confusão + sinal negativo\r\n- **PODE REPETIR?:** Pedido educado de repetição\r\n\r\n**Expressões de Reação:**\r\n- **QUE LEGAL!:** Expressão de entusiasmo\r\n- **QUE PENA:** Expressão de pesar\r\n- **INTERESSANTE:** Demonstração de curiosidade\r\n- **OBRIGADO/OBRIGADA:** Gratidão sincera\r\n- **POR FAVOR:** Pedido educado\r\n- **DESCULPA:** Pedido de desculpas', NULL, NULL, NULL, 5, '2025-10-30 19:10:30'),
(65, 3, 'exercicio', 'Simulações de Primeiro Encontro', '**Pratique estas situações:**\r\n\r\n**1. Primeiro Dia de Aula:**\r\n\"Olá! Meu nome é [soletrar]. Sou novo aqui. Como você se chama?\"\r\n\r\n**2. Evento da Comunidade Surda:**\r\n\"Boa noite! Eu sou ouvinte, estou aprendendo Libras. Prazer em conhecer!\"\r\n\r\n**3. Ambiente de Trabalho:**\r\n\"Bom dia! Meu nome é [soletrar], trabalho no departamento de [área]. E você?\"\r\n\r\n**Dicas de Prática:**\r\n- Pratique a sequência completa: cumprimento + apresentação + pergunta\r\n- Observe sua expressão facial no espelho\r\n- Mantenha contato visual imaginário\r\n- Pratique diferentes níveis de formalidade\r\n- Grave-se em vídeo para autoavaliação', NULL, NULL, NULL, 6, '2025-10-30 19:10:30'),
(66, 3, 'texto', 'Aspectos Culturais da Comunidade Surda', '**Etiqueta Social em Libras**\r\n\r\nA comunicação em Libras valoriza muito o **contato visual e a expressão facial**. Desviar o olhar durante uma conversa pode ser interpretado como desinteresse. \r\n\r\nAlém disso, é comum na comunidade surda **tocar levemente no ombro** da pessoa para chamar atenção antes de iniciar uma conversa.\r\n\r\n**Apresentações na Comunidade Surda:**\r\nFrequentemente incluem informações sobre a condição auditiva (surdo, ouvinte, filho de surdos, etc.) e o nível de fluência em Libras. Isso ajuda a estabelecer o contexto comunicativo adequado.', NULL, NULL, NULL, 7, '2025-10-30 19:10:30'),
(67, 3, 'resumo', 'Resumo do Módulo', '**Pontos Principais:**\r\n\r\n✓ Cumprimentos variam conforme período do dia e formalidade\r\n✓ Apresentações combinam sinais específicos com alfabeto manual\r\n✓ Expressão facial e contato visual são fundamentais\r\n✓ Perguntas básicas ajudam a manter conversas fluindo\r\n✓ Respostas adequadas demonstram engajamento\r\n✓ Diferentes contextos requerem adaptações na comunicação\r\n✓ Cortesia e respeito são universais em qualquer língua\r\n\r\n**Próximo Passo:** Aprenderemos sobre família e relacionamentos!', NULL, NULL, NULL, 8, '2025-10-30 19:10:30'),
(68, 4, 'introducao', 'Falando Sobre Pessoas Importantes', 'A família e os relacionamentos são temas centrais em qualquer conversa. Em Libras, existe um vocabulário específico e rico para descrever **parentescos, tipos de relacionamento e características pessoais**. Este módulo fornecerá as ferramentas para você falar sobre as pessoas mais importantes em sua vida.', NULL, NULL, NULL, 1, '2025-10-30 19:10:30'),
(69, 4, 'texto', 'Núcleo Familiar Básico', 'Começamos com os membros principais da família nuclear.\r\n\r\n**Sinais Principais:**\r\n- **FAMÍLIA:** Mãos em F, movimento circular envolvendo pessoas\r\n- **PAI:** Polegar na testa (sinal masculino)\r\n- **MÃE:** Polegar no queixo (sinal feminino)\r\n- **FILHO:** Movimento de pequeno + pessoa masculina\r\n- **FILHA:** Movimento de pequeno + pessoa feminina\r\n- **IRMÃO:** Combinação de masculino + igual/junto\r\n- **IRMÃ:** Combinação de feminino + igual/junto\r\n- **BEBÊ:** Movimento de embalar nos braços\r\n\r\n**Dicas Importantes:**\r\n✓ Observe a diferença entre marcadores masculinos (testa) e femininos (queixo)\r\n✓ O sinal de PAI e MÃE pode variar regionalmente\r\n✓ Use expressão facial para indicar afeto ou proximidade\r\n✓ Combine com números para indicar quantidade de irmãos', NULL, NULL, NULL, 2, '2025-10-30 19:10:30'),
(70, 4, 'texto', 'Família Estendida', 'A família estendida inclui avós, tios, primos e outros parentes.\r\n\r\n**Sinais Principais:**\r\n- **AVÔ:** Sinal de PAI + movimento de antigo/velho\r\n- **AVÓ:** Sinal de MÃE + movimento de antigo/velho\r\n- **TIO:** Sinal específico para irmão do pai/mãe masculino\r\n- **TIA:** Sinal específico para irmã do pai/mãe feminino\r\n- **PRIMO:** Relação familiar lateral masculina\r\n- **PRIMA:** Relação familiar lateral feminina\r\n- **SOBRINHO:** Filho de irmão/irmã masculino\r\n- **SOBRINHA:** Filha de irmão/irmã feminina\r\n\r\n**Observações:**\r\n⚠️ Alguns sinais variam entre regiões do Brasil\r\n⚠️ É comum usar alfabeto manual para parentescos complexos\r\n⚠️ Combine com sinais de idade para especificar melhor', NULL, NULL, NULL, 3, '2025-10-30 19:10:30'),
(71, 4, 'texto', 'Estados Civis e Relacionamentos', 'Para falar sobre relacionamentos românticos e estados civis.\r\n\r\n**Sinais Principais:**\r\n- **SOLTEIRO/SOLTEIRA:** Pessoa única, independente\r\n- **NAMORADO/NAMORADA:** Relacionamento romântico não-oficial\r\n- **NOIVO/NOIVA:** Comprometido para casamento\r\n- **CASADO/CASADA:** União oficial, aliança\r\n- **DIVORCIADO/DIVORCIADA:** Separação oficial, ruptura\r\n\r\n**Contexto de Uso:**\r\n✓ Use ao responder sobre estado civil\r\n✓ Combine com expressões de felicidade ou tristeza\r\n✓ Seja respeitoso ao perguntar sobre relacionamentos\r\n✓ Adapte o nível de formalidade ao contexto', NULL, NULL, NULL, 4, '2025-10-30 19:10:30'),
(72, 4, 'texto', 'Características e Descrições Pessoais', '**Características Físicas:**\r\n- ALTO / BAIXO\r\n- GORDO / MAGRO\r\n- JOVEM / VELHO\r\n- BONITO\r\n- CABELO LONGO / CABELO CURTO\r\n\r\n**Características de Personalidade:**\r\n- LEGAL / CHATO\r\n- INTELIGENTE\r\n- ENGRAÇADO / SÉRIO\r\n- CARINHOSO / BRAVO\r\n- FELIZ / TRISTE\r\n\r\n**Dica:** Combine sinais com expressão facial correspondente para enfatizar características!', NULL, NULL, NULL, 5, '2025-10-30 19:10:30'),
(73, 4, 'texto', 'Expressões de Sentimento Familiar', '**Sentimentos Positivos:**\r\n- **AMOR:** Sentimento profundo de afeto\r\n- **CARINHO:** Demonstração de cuidado\r\n- **ORGULHO:** Sentimento de satisfação familiar\r\n- **SAUDADE:** Falta de pessoa querida\r\n- **ALEGRIA:** Felicidade compartilhada\r\n- **GRATIDÃO:** Reconhecimento por cuidado recebido\r\n\r\n**Sentimentos Complexos:**\r\n- **PREOCUPAÇÃO:** Cuidado ansioso\r\n- **CIÚME:** Sentimento de possessividade\r\n- **TRISTEZA:** Pesar por situações familiares\r\n- **RAIVA:** Irritação com comportamentos\r\n- **DECEPÇÃO:** Frustração com expectativas\r\n- **PERDÃO:** Reconciliação após conflitos\r\n\r\n**Dicas de Expressão:**\r\n✓ Combine sinais com expressão facial correspondente\r\n✓ A intensidade do sentimento reflete na força do sinal\r\n✓ Seja autêntico nas demonstrações emocionais', NULL, NULL, NULL, 6, '2025-10-30 19:10:30'),
(74, 4, 'exercicio', 'Apresentando Sua Família', '**Estrutura Sugerida:**\r\n1. Apresentação geral: \"Minha família é...\"\r\n2. Membros principais: pais, irmãos, cônjuge\r\n3. Características de cada pessoa\r\n4. Relacionamento com cada um\r\n5. Tradições ou atividades familiares\r\n6. Sentimentos sobre a família\r\n\r\n**Atividades:**\r\n- Descrever cada membro da família com 3 características\r\n- Contar uma história feliz envolvendo família\r\n- Explicar tradições familiares importantes\r\n- Falar sobre planos futuros com a família\r\n- Expressar gratidão por suporte familiar\r\n\r\n**Dicas:**\r\n✓ Use fotos como apoio visual durante a prática\r\n✓ Varie entre descrições físicas e de personalidade\r\n✓ Inclua sentimentos genuínos em sua narrativa\r\n✓ Seja sensível ao falar sobre perdas ou conflitos', NULL, NULL, NULL, 7, '2025-10-30 19:10:30'),
(75, 4, 'texto', 'Família na Cultura Surda', '**Conceito Expandido de Família**\r\n\r\nNa comunidade surda, a \"família\" frequentemente se estende além dos laços sanguíneos para incluir a **comunidade surda como família linguística e cultural**. \r\n\r\nÉ comum surdos se referirem a outros surdos como \"família surda\", especialmente quando compartilham experiências educacionais ou comunitárias similares.\r\n\r\n**Dinâmicas Familiares:**\r\nFamílias com membros surdos desenvolvem dinâmicas comunicativas únicas. É importante entender que nem todos os surdos têm famílias fluentes em Libras, e isso pode afetar as relações familiares. Demonstre sensibilidade ao abordar estes temas.', NULL, NULL, NULL, 8, '2025-10-30 19:10:30'),
(76, 4, 'resumo', 'Resumo do Módulo', '**Pontos Principais:**\r\n\r\n✓ Vocabulário familiar básico inclui pai, mãe, irmãos e filhos\r\n✓ Família estendida usa combinações de sinais de parentesco\r\n✓ Estados civis e relacionamentos têm sinais específicos\r\n✓ Características físicas e de personalidade enriquecem descrições\r\n✓ Sentimentos sobre família requerem expressão facial adequada\r\n✓ Narrativas familiares combinam vocabulário com emoção\r\n✓ Respeito e sensibilidade são fundamentais ao falar de família\r\n\r\n**Próximo Passo:** Exploraremos cores, objetos do cotidiano e ambientes!', NULL, NULL, NULL, 9, '2025-10-30 19:10:30'),
(77, 5, 'introducao', 'Descrevendo o Mundo Visual', 'Cores e objetos são elementos fundamentais para descrever nosso ambiente e experiências diárias. Em Libras, muitos sinais de cores têm origem em objetos da natureza, enquanto objetos do cotidiano frequentemente incorporam sua **forma ou função** no sinal. Este vocabulário é essencial para conversas descritivas e narrativas do dia a dia.', NULL, NULL, NULL, 1, '2025-10-30 19:10:30'),
(78, 5, 'texto', 'Cores Básicas', 'As cores em Libras frequentemente derivam de associações com elementos naturais.\r\n\r\n**Cores Primárias:**\r\n- **VERMELHO:** Movimento no lábio inferior (associação com sangue/vermelhidão)\r\n- **AZUL:** Movimento em A balançando (origem no sinal de mar/céu)\r\n- **AMARELO:** Movimento em A tocando a orelha (associação com ouro)\r\n- **VERDE:** Movimento em V balançando (origem em vegetação)\r\n- **BRANCO:** Movimento tocando o peito (pureza/limpeza)\r\n- **PRETO:** Indicador passando pela sobrancelha (escuridão)\r\n- **MARROM:** Movimento em M deslizando (terra/madeira)\r\n- **ROSA:** Combinação de vermelho + claro\r\n\r\n**Dicas Importantes:**\r\n✓ Muitas cores derivam de associações com a natureza\r\n✓ A intensidade do movimento pode indicar tons claros ou escuros\r\n✓ Combine com objetos para especificar melhor\r\n✓ Algumas cores variam regionalmente\r\n✓ Use expressão facial para enfatizar preferências', NULL, NULL, NULL, 2, '2025-10-30 19:10:30'),
(79, 5, 'texto', 'Objetos da Casa - Cozinha', 'A cozinha é um ambiente central da casa com muitos objetos específicos.\r\n\r\n**Objetos Principais:**\r\n- **GELADEIRA:** Movimento de abrir porta + frio\r\n- **FOGÃO:** Movimento de acender + calor\r\n- **MICRO-ONDAS:** Movimento de colocar + tempo rápido\r\n- **PIA:** Formato retangular + água correndo\r\n- **MESA:** Superfície plana com as mãos\r\n- **CADEIRA:** Formato de assento + sentar\r\n- **PRATO:** Formato circular nas mãos\r\n- **COPO:** Formato cilíndrico + movimento de beber\r\n- **COLHER:** Movimento de comer + formato curvo\r\n- **GARFO:** Movimento de espetar + comer\r\n- **FACA:** Movimento de cortar\r\n\r\n💡 Os sinais frequentemente incorporam a função ou forma característica do objeto!', NULL, NULL, NULL, 3, '2025-10-30 19:10:30'),
(80, 5, 'texto', 'Objetos da Casa - Outros Ambientes', '**Sala:**\r\n- SOFÁ, TELEVISÃO, TELEFONE, LIVRO, MESA DE CENTRO\r\n\r\n**Quarto:**\r\n- CAMA, TRAVESSEIRO, COBERTOR, GUARDA-ROUPA, ESPELHO\r\n\r\n**Banheiro:**\r\n- CHUVEIRO, PIA, VASO SANITÁRIO, TOALHA, SABONETE\r\n\r\n**Observação:** Outros ambientes da casa têm objetos característicos que facilitam a descrição de rotinas e atividades domésticas.', NULL, NULL, NULL, 4, '2025-10-30 19:10:30'),
(81, 5, 'texto', 'Objetos Pessoais e Acessórios', '**Vestuário:**\r\n- **ROUPA:** Movimento geral de vestir\r\n- **CAMISA:** Movimento de vestir parte superior\r\n- **CALÇA:** Movimento de vestir parte inferior\r\n- **SAPATO:** Formato + pés\r\n- **MEIA:** Movimento de calçar + pés\r\n- **CHAPÉU:** Movimento de colocar na cabeça\r\n- **ÓCULOS:** Formato sobre os olhos\r\n\r\n**Acessórios:**\r\n- **BOLSA:** Formato + carregar no ombro\r\n- **RELÓGIO:** Ponteiro + pulso\r\n- **COLAR:** Movimento ao redor do pescoço\r\n- **BRINCO:** Movimento nas orelhas\r\n- **ANEL:** Movimento circular no dedo\r\n\r\n💡 Itens pessoais que usamos diariamente têm sinais que refletem sua localização no corpo ou sua função específica!', NULL, NULL, NULL, 5, '2025-10-30 19:10:30'),
(82, 5, 'texto', 'Objetos de Trabalho e Estudo', '**Material Escolar:**\r\n- LÁPIS, CANETA, PAPEL, CADERNO, LIVRO\r\n- MOCHILA, QUADRO, GIZ\r\n\r\n**Tecnologia:**\r\n- **COMPUTADOR:** Movimento de digitar\r\n- **CELULAR:** Formato + falar/mexer\r\n- **INTERNET:** Movimento de conexão/rede\r\n- **E-MAIL:** Movimento de enviar carta digital\r\n\r\n**Observação:** Ambientes profissionais e educacionais têm objetos específicos importantes para comunicação sobre atividades acadêmicas e profissionais.', NULL, NULL, NULL, 6, '2025-10-30 19:10:30'),
(83, 5, 'texto', 'Transportes e Veículos', 'Meios de transporte são importantes para falar sobre deslocamentos e viagens.\r\n\r\n**Transportes:**\r\n- **CARRO:** Movimento de dirigir volante\r\n- **ÔNIBUS:** Veículo grande + muitas pessoas\r\n- **BICICLETA:** Movimento de pedalar\r\n- **MOTO:** Movimento de acelerar + menor\r\n- **AVIÃO:** Formato das asas + voar\r\n- **TREM:** Movimento longo + trilhos\r\n- **BARCO:** Movimento sobre ondas\r\n- **METRÔ:** Trem subterrâneo\r\n\r\n💡 Os sinais capturam características distintivas de cada veículo!', NULL, NULL, NULL, 7, '2025-10-30 19:10:30'),
(84, 5, 'exercicio', 'Descrições do Ambiente', '**Pratique estas situações:**\r\n\r\n**1. Descrevendo sua Casa:**\r\n\"Minha casa tem sofá marrom, televisão preta e mesa branca na sala.\"\r\n\r\n**2. Falando sobre Roupas:**\r\n\"Hoje estou usando camisa azul, calça preta e sapato marrom.\"\r\n\r\n**3. Explicando Rotina de Trabalho:**\r\n\"Todo dia uso computador, papel e caneta no escritório.\"\r\n\r\n**4. Planejando Viagem:**\r\n\"Vou de avião, levar mala azul com roupas de verão.\"\r\n\r\n**Estruturas de Prática:**\r\n✓ Objeto + cor: \"sofá vermelho\", \"carro azul\"\r\n✓ Local + objetos: \"na cozinha tem geladeira, fogão e mesa\"\r\n✓ Posse + descrição: \"meu livro é verde e grosso\"\r\n✓ Preferência + justificativa: \"gosto de roupa azul porque é bonita\"\r\n✓ Comparação: \"meu carro é menor que o ônibus\"\r\n✓ Localização: \"óculos está em cima da mesa\"', NULL, NULL, NULL, 8, '2025-10-30 19:10:30'),
(85, 5, 'texto', 'Classificadores e Formação de Sinais', '**Aspectos Técnicos**\r\n\r\nMuitos sinais de objetos em Libras são formados através de **classificadores** - configurações de mão que representam categorias de objetos por sua forma, tamanho ou função. \r\n\r\nEste é um aspecto fundamental da gramática visual da língua que permite criar novos sinais e descrições precisas.\r\n\r\n**Percepção Visual na Cultura Surda:**\r\nA comunidade surda desenvolve uma percepção visual extremamente apurada. Descrições detalhadas de cores, formas e objetos são valorizadas como forma de compartilhar experiências visuais ricas. É comum surdos notarem detalhes que pessoas ouvintes podem ignorar.', NULL, NULL, NULL, 9, '2025-10-30 19:10:30'),
(86, 5, 'resumo', 'Resumo do Módulo', '**Pontos Principais:**\r\n\r\n✓ Cores em Libras frequentemente derivam de associações naturais\r\n✓ Objetos domésticos incorporam forma ou função em seus sinais\r\n✓ Vestuário e acessórios relacionam-se com posição no corpo\r\n✓ Material escolar e tecnologia refletem suas funções específicas\r\n✓ Transportes capturam características distintivas de movimento\r\n✓ Combinação objeto + cor enriquece descrições\r\n✓ Vocabulário visual é essencial para narrativas detalhadas\r\n\r\n**Próximo Passo:** Com o vocabulário básico estabelecido (alfabeto, números, cumprimentos, família e objetos), você está preparado para começar a formar frases mais complexas e iniciar conversas reais com a comunidade surda!', NULL, NULL, NULL, 10, '2025-10-30 19:10:30'),
(87, 6, 'introducao', 'Primeiros Contatos em Libras', 'As saudações são fundamentais para qualquer interação social. Em Libras, além dos sinais específicos, a **expressão facial e corporal** são muito importantes para transmitir o sentimento adequado.', NULL, NULL, NULL, 1, '2025-10-30 19:10:30'),
(88, 6, 'video', 'Saudações Básicas', 'Vídeo com demonstração das principais saudações em Libras', 'videos/curso2/modulo1/saudacoes_basicas.mp4', '12:30', 'Librali', 2, '2025-10-30 19:10:30'),
(89, 6, 'video', 'Cumprimentos do Dia', 'Aprenda a cumprimentar de acordo com o horário: bom dia, boa tarde, boa noite.', 'videos/curso2/modulo1/cumprimentos_dia.mp4', '6:15', 'Librali', 3, '2025-10-30 19:10:30'),
(90, 6, 'texto', 'Apresentação Pessoal', 'Quando nos apresentamos, usamos estruturas específicas. O nome próprio é sempre soletrado, mas muitas pessoas da comunidade surda também têm um **\"sinal-nome\"**.\r\n\r\n**Exemplos de Estruturas:**\r\n- MEU NOME + [soletração do nome]\r\n- EU CHAMAR + [sinal-nome ou soletração]\r\n- PRAZER CONHECER VOCÊ\r\n\r\n**Vocabulário do Módulo:**\r\n- **OLÁ:** Mão aberta, movimento de aceno\r\n- **BOM DIA:** BOM + DIA (movimento circular próximo ao rosto)\r\n- **NOME:** Dedos indicador e médio tocam os lábios e depois a testa\r\n- **PRAZER:** Mão em P, movimento circular no peito', NULL, NULL, NULL, 4, '2025-10-30 19:10:30'),
(91, 6, 'exercicio', 'Pratique sua Apresentação', '**Instruções:** Grave um vídeo de 30 segundos se apresentando em Libras.\r\n\r\n**Estrutura Sugerida:**\r\nOLÁ, MEU NOME [soletrar]. EU TER [idade] ANO. EU MORAR [cidade]. PRAZER!\r\n\r\n**Simulação de Encontro:**\r\nImagine que você está em um evento da comunidade surda e vai conhecer pessoas novas.\r\n\r\n**Roteiro:**\r\n1. Cumprimente adequadamente (considerando o horário)\r\n2. Apresente-se (nome, de onde é)\r\n3. Pergunte o nome da pessoa\r\n4. Faça uma pergunta simples (onde mora, trabalha, etc.)\r\n5. Encerre educadamente', NULL, NULL, NULL, 5, '2025-10-30 19:10:30'),
(92, 6, 'resumo', 'Resumo do Módulo', '**Pontos Principais:**\r\n\r\n✓ Saudações variam conforme horário e contexto\r\n✓ Expressões faciais e corporais são fundamentais\r\n✓ Nome próprio é soletrado, mas pode ter sinal-nome\r\n✓ Estrutura de apresentação deve ser natural e respeitosa\r\n\r\n**Continue Praticando!**', NULL, NULL, NULL, 6, '2025-10-30 19:10:30'),
(93, 7, 'introducao', 'A Gramática Visual-Espacial', 'A Libras possui uma **gramática própria**, diferente do português. É uma língua visual-espacial que utiliza o espaço tridimensional para organizar informações gramaticais.\r\n\r\n**Conceitos-Chave:**\r\n- Modalidade visual-espacial\r\n- Simultaneidade vs. linearidade\r\n- Uso do espaço gramatical\r\n- Expressões não-manuais', NULL, NULL, NULL, 1, '2025-10-30 19:10:31'),
(94, 7, 'video', 'Demonstração Prática da Gramática', 'Vídeo demonstrando os conceitos gramaticais na prática', 'videos/curso3/modulo1/gramatica_pratica.mp4', '18:20', 'Librali', 2, '2025-10-30 19:10:31'),
(95, 7, 'texto', 'Ordem Sintática', '**Princípios Fundamentais**\r\n\r\nDiferentemente do português (SVO), a Libras permite maior flexibilidade sintática, sendo comum as ordens **SOV** e **topicalização**.\r\n\r\n**Exemplos:**\r\n- **Português:** \"Eu comprei um livro\" (SVO)\r\n- **Libras:** EU LIVRO COMPRAR (SOV)\r\n- **Libras:** LIVRO, EU COMPRAR (Topicalização)\r\n\r\nA ordem mais comum em Libras é colocar o **objeto antes do verbo**, diferente do português.', NULL, NULL, NULL, 3, '2025-10-30 19:10:31'),
(96, 7, 'texto', 'Expressões Não-Manuais', 'Sobrancelhas, olhos, boca e movimentos da cabeça carregam **informação gramatical essencial**.\r\n\r\n**Funções:**\r\n- **Interrogativas:** Sobrancelhas levantadas\r\n- **Negação:** Balançar a cabeça\r\n- **Afirmação:** Movimentos de cabeça para baixo\r\n- **Intensidade:** Abertura da boca\r\n\r\n⚠️ **IMPORTANTE:** As expressões não-manuais não são apenas emocionais, elas têm função GRAMATICAL em Libras!', NULL, NULL, NULL, 4, '2025-10-30 19:10:31'),
(97, 7, 'texto', 'Libras vs. Português: Diferenças Estruturais', '**Flexão Verbal:**\r\n- **Português:** Verbos flexionam por pessoa, número, tempo, modo\r\n- **Libras:** Verbos incorporam informações através do movimento e direcionamento no espaço\r\n- **Exemplo:** DAR[1→2] / DAR[2→1]\r\n\r\n**Marcação de Tempo:**\r\n- **Português:** Flexão verbal obrigatória (Estudei / Estudo / Estudarei)\r\n- **Libras:** Marcadores temporais lexicais (ONTEM ESTUDAR / ESTUDAR / AMANHÃ ESTUDAR)\r\n\r\n💡 Em Libras, o tempo é marcado por palavras específicas (ONTEM, HOJE, AMANHÃ), não pela conjugação do verbo!', NULL, NULL, NULL, 5, '2025-10-30 19:10:31'),
(98, 7, 'exercicio', 'Aplicação dos Conceitos', '**Exercício 1 - Análise de Frases:**\r\nAnalise a estrutura das frases em Libras abaixo:\r\n- ONTEM EU CINEMA IR\r\n- CASA NOVA, EU GOSTAR\r\n- VOCÊ NOME O-QUE?\r\n\r\n**Exercício 2 - Tradução Estrutural:**\r\nTraduza considerando a estrutura da Libras:\r\n- \"Minha irmã estuda medicina\"\r\n- \"Você gosta de futebol?\"\r\n- \"Ele não entendeu a explicação\"\r\n\r\n**Objetivo:** Identificar ordem sintática e elementos gramaticais', NULL, NULL, NULL, 6, '2025-10-30 19:10:31'),
(99, 7, 'resumo', 'Resumo do Módulo', '**Pontos Principais:**\r\n\r\n✓ Libras tem gramática própria, diferente do português\r\n✓ Ordem sintática mais comum: SOV (Sujeito-Objeto-Verbo)\r\n✓ Topicalização é muito usada\r\n✓ Expressões não-manuais têm função gramatical\r\n✓ Tempo é marcado por palavras, não por conjugação verbal\r\n✓ Verbos se direcionam no espaço para indicar pessoa\r\n\r\n**Este é um módulo avançado!** Continue estudando e praticando para dominar a gramática da Libras.', NULL, NULL, NULL, 7, '2025-10-30 19:10:31'),
(111, 9, 'introducao', 'Datilologia: A Arte de Soletrar', 'A datilologia (soletração manual) é uma habilidade essencial em Libras. Usada para nomes próprios, palavras sem sinal específico, termos técnicos e estrangeirismos. Neste módulo, você aperfeiçoará sua velocidade e clareza na soletração, além de aprender a ler palavras soletradas por outros.', NULL, NULL, NULL, 1, '2025-11-07 11:38:14'),
(112, 9, 'video', 'Alfabeto Manual - Revisão Completa', 'Revisão detalhada de todas as 26 letras do alfabeto manual com foco em detalhes técnicos', 'https://youtu.be/4oLj2Bxc3vM', '4:23', 'Academia de Libras', 2, '2025-11-07 11:38:14'),
(113, 9, 'video', 'Técnicas de Soletração Rápida', 'Aprenda técnicas para melhorar velocidade e legibilidade na datilologia', 'https://youtu.be/exemplo_tecnicas_soletrar', '15:20', 'Libras Profissional', 3, '2025-11-07 11:38:14'),
(114, 9, 'texto', 'Aspectos Técnicos da Datilologia', 'POSICIONAMENTO: Mão na altura do ombro, levemente à frente do corpo. Palma voltada para o interlocutor. CLAREZA: Cada letra deve ser bem definida antes de passar para a próxima. Evite movimentos bruscos ou rápidos demais. RITMO: Mantenha velocidade constante e confortável. Faça pequenas pausas entre palavras. ESPAÇO: Use o espaço à sua frente de forma organizada. Palavras diferentes podem ocupar pontos diferentes no espaço.', NULL, NULL, NULL, 4, '2025-11-07 11:38:14'),
(115, 9, 'texto', 'Soletração de Nomes Próprios', 'Nomes próprios são SEMPRE soletrados em Libras. Soletre devagar na primeira vez. Pode acelerar em repetições. Sobrenomes longos podem ser abreviados. Exemplo: SILVA pode ser apenas S. Nomes compostos: soletre cada parte separadamente. Exemplo: JOÃO PAULO = J-O-Ã-O (pausa) P-A-U-L-O.', NULL, NULL, NULL, 5, '2025-11-07 11:38:14'),
(116, 9, 'texto', 'Palavras Sem Sinal Específico', 'Algumas situações exigem soletração: Termos técnicos especializados (ex: endoscopia, algoritmo). Nomes de marcas e produtos (ex: NIKE, SAMSUNG). Palavras estrangeiras sem equivalente (ex: bluetooth, download). Siglas (ex: ONU, FGTS, INSS). Neologismos recentes. DICA: Comunidade surda pode criar sinais novos para palavras muito usadas.', NULL, NULL, NULL, 6, '2025-11-07 11:38:14'),
(117, 9, 'exercicio', 'Pratique Soletração', 'Exercício 1: Soletre seu nome completo, endereço e profissão. Exercício 2: Soletre 10 nomes de pessoas famosas. Exercício 3: Soletre 5 marcas de produtos que você usa. Exercício 4: Pratique ler datilologia: peça para alguém soletrar palavras e você identificá-las. Exercício 5: Aumente gradualmente a velocidade mantendo clareza.', NULL, NULL, NULL, 7, '2025-11-07 11:38:14');
INSERT INTO `secoes_modulo` (`id`, `modulo_id`, `tipo`, `titulo`, `conteudo`, `url_video`, `duracao_video`, `canal_video`, `ordem`, `data_criacao`) VALUES
(118, 9, 'texto', 'Leitura de Datilologia', 'Ler soletração de outros é uma habilidade distinta. TÉCNICAS: Foque no movimento geral, não em cada letra isolada. Cérebro reconhece padrões de palavras. Peça repetição educadamente se não entender. Contexto ajuda a deduzir palavras. SINAIS ÚTEIS: NÃO ENTENDI, PODE REPETIR? (mão em R, movimento giratório). MAIS DEVAGAR POR FAVOR (mãos indicando desaceleração). ENTENDI (sinal de compreensão).', NULL, NULL, NULL, 8, '2025-11-07 11:38:14'),
(119, 9, 'resumo', 'Resumo do Módulo', 'Datilologia é soletração usando alfabeto manual. Usada para nomes próprios e palavras sem sinal. Posicionamento correto: altura do ombro, palma para frente. Clareza é mais importante que velocidade. Prática regular desenvolve fluência. Leitura de datilologia requer prática específica. Contexto auxilia compreensão. Sempre ok pedir repetição quando não entender.', NULL, NULL, NULL, 9, '2025-11-07 11:38:14'),
(120, 10, 'introducao', 'Conversas do Dia a Dia', 'A comunicação cotidiana envolve expressar rotinas, atividades, preferências e experiências. Neste módulo, você aprenderá vocabulário e estruturas para manter conversas naturais sobre temas do dia a dia, desenvolvendo fluência em situações práticas e reais.', NULL, NULL, NULL, 1, '2025-11-07 11:38:14'),
(121, 10, 'video', 'Diálogo: Conversando sobre o Dia', 'Vídeo demonstrativo de uma conversa completa sobre atividades diárias', 'https://youtu.be/exemplo_dialogo_dia', '12:15', 'Conversação em Libras', 2, '2025-11-07 11:38:14'),
(122, 10, 'texto', 'Rotina Diária', 'ACORDAR: Mãos fechadas se abrindo próximo aos olhos. LEVANTAR: Dedos indicador e médio \"levantando\" da palma da outra mão. TOMAR BANHO: Mãos simulando chuveiro sobre a cabeça. ESCOVAR DENTES: Movimento de escovação próximo à boca. PENTEAR CABELO: Movimento de pentear. CAFÉ DA MANHÃ: CAFÉ + MANHÃ. ALMOÇO: Mão simulando colocar comida na boca, contexto meio-dia. JANTAR: Similar ao almoço, contexto noite. DORMIR: Mãos juntas ao lado da cabeça inclinada.', NULL, NULL, NULL, 3, '2025-11-07 11:38:14'),
(123, 10, 'texto', 'Atividades de Trabalho e Estudo', 'TRABALHAR: Mãos em T, movimento alternado batendo. ESTUDAR: Mão em 5, movimento ondulatório na frente do rosto. LER: Mão em V, movimento vertical como lendo. ESCREVER: Mão simulando escrever. REUNIÃO: Mãos em 5 unindo-se. APRESENTAÇÃO: Mãos abertas mostrando algo. COMPUTADOR: Mão em C tocando o braço. INTERNET: Dedos entrelaçados em movimento. E-MAIL: Letra E + movimento de envio. TELEFONE: Mão em Y próximo ao ouvido.', NULL, NULL, NULL, 4, '2025-11-07 11:38:14'),
(124, 10, 'texto', 'Lazer e Entretenimento', 'ASSISTIR TV: Dedos indicador e médio apontando para os olhos + movimento para frente. FILME/CINEMA: Mão em 5, movimento de projeção. MÚSICA: Mãos indicando ondas sonoras. DANÇAR: Dedos indicador e médio \"dançando\" na palma. JOGAR: Movimento de controle de videogame OU contexto específico. FUTEBOL: Movimento de chutar. VIAJAR: Mão em V, movimento de deslocamento. PARQUE: P em círculo. PRAIA: Ondas com as mãos. PISCINA: Movimento de natação.', NULL, NULL, NULL, 5, '2025-11-07 11:38:14'),
(125, 10, 'texto', 'Preferências e Opiniões', 'GOSTAR: Mão no peito, movimento circular (positivo). NÃO GOSTAR: Expressão negativa + movimento de afastar. PREFERIR: Mão escolhendo entre opções. AMAR: Mãos cruzadas no peito. ODIAR: Expressão forte negativa, empurrar. LEGAL: Polegar para cima. CHATO: Mão em C girando no nariz. INTERESSANTE: Dedos beliscando o queixo. IMPORTANTE: Mão em I, movimento de destaque. DIFÍCIL: Dedos entrecruzados. FÁCIL: Dedos deslizando suavemente.', NULL, NULL, NULL, 6, '2025-11-07 11:38:14'),
(126, 10, 'exercicio', 'Diálogo Prático 1: Sua Rotina', 'Crie um diálogo contando sua rotina diária. Estrutura sugerida: (1) Que horas você acorda? (2) O que faz pela manhã? (3) Onde você trabalha/estuda? (4) O que faz na hora do almoço? (5) Como é sua tarde? (6) O que gosta de fazer à noite? (7) Que horas costuma dormir? Grave-se ou pratique com parceiro.', NULL, NULL, NULL, 7, '2025-11-07 11:38:14'),
(127, 10, 'exercicio', 'Diálogo Prático 2: Fim de Semana', 'Simule uma conversa sobre planos de fim de semana: Pessoa A: O QUE VOCÊ VAI FAZER SÁBADO? Pessoa B: EU IR CINEMA VER FILME. VOCÊ? Pessoa A: EU PENSAR IR PRAIA, MAS SE CHOVER EU FICAR CASA. Pessoa B: QUE FILME VOCÊ GOSTAR? Pessoa A: EU GOSTAR AÇÃO. VOCÊ? Continue o diálogo abordando horários, local de encontro, etc.', NULL, NULL, NULL, 8, '2025-11-07 11:38:14'),
(128, 10, 'resumo', 'Resumo do Módulo', 'Vocabulário de rotina permite descrever dia a dia. Verbos de ação são fundamentais para narrativas. Expressões de preferência personalizam conversas. Estruturas de diálogo seguem lógica pergunta-resposta. Contexto temporal situa atividades no tempo. Prática de diálogos desenvolve fluência natural. Combine sinais com expressões faciais adequadas. Conversas reais fortalecem aprendizado.', NULL, NULL, NULL, 9, '2025-11-07 11:38:14'),
(129, 11, 'introducao', 'O Universo Emocional em Libras', 'Emoções e sentimentos são aspectos fundamentais da comunicação humana. Em Libras, a expressão facial não é apenas complementar - é GRAMATICAL e essencial. Neste módulo, você aprenderá a expressar e reconhecer toda a gama de emoções humanas, desenvolvendo empatia e conexão genuína nas suas conversas.', NULL, NULL, NULL, 1, '2025-11-07 11:38:14'),
(130, 11, 'video', 'Expressões Faciais: A Gramática Visual', 'Entenda como as expressões faciais funcionam como elementos gramaticais em Libras', 'https://youtu.be/exemplo_expressoes_faciais', '18:30', 'Emoções em Libras', 2, '2025-11-07 11:38:14'),
(131, 11, 'texto', 'Emoções Básicas', 'FELIZ: Sorriso + mãos abertas subindo. TRISTE: Expressão triste + mãos descendo no rosto. BRAVO/COM RAIVA: Sobrancelhas franzidas + mão em garra. MEDO: Expressão assustada + mãos se protegendo. SURPRESO: Olhos arregalados + boca aberta + mãos indicando choque. NOJO: Expressão de repulsa + mão afastando. VERGONHA: Rubor + mãos cobrindo rosto. NOTA: Expressão facial é 70% do sinal emocional!', NULL, NULL, NULL, 3, '2025-11-07 11:38:14'),
(132, 11, 'texto', 'Sentimentos Complexos', 'ANSIOSO: Mãos tremendo + expressão preocupada. NERVOSO: Similar, mas mais intenso. CALMO/TRANQUILO: Mãos descendo suavemente + expressão serena. FRUSTRADO: Expressão de decepção + movimento de impotência. ALIVIADO: Expressão relaxada + suspiro visível. CONFUSO: Mão girando próximo à cabeça + expressão perplexa. ORGULHOSO: Peito estufado + expressão satisfeita. CIUMENTO: Expressão de desconfiança + sinal específico. INVEJA: Olhar de lado + expressão característica.', NULL, NULL, NULL, 4, '2025-11-07 11:38:14'),
(133, 11, 'texto', 'Intensidade Emocional', 'Intensidade é expressa através de: EXPRESSÃO FACIAL: Mais intensa = emoção mais forte. AMPLITUDE DO MOVIMENTO: Maior amplitude = maior intensidade. VELOCIDADE: Mais rápido = mais intenso. REPETIÇÃO: Repetir sinal intensifica. Exemplos: GOSTAR vs AMAR (amar é mais intenso). TRISTE vs MUITO TRISTE (expressão mais marcada). FELIZ vs SUPER FELIZ (movimento mais amplo).', NULL, NULL, NULL, 5, '2025-11-07 11:38:14'),
(134, 11, 'texto', 'Expressando Necessidades e Desejos', 'QUERER: Mãos como garras puxando para si. PRECISAR: Dedo indicador batendo no ombro + urgência facial. DESEJO: Similar a querer, mais longo. TER VONTADE: Expressão de desejo + sinal. NÃO QUERER: Expressão negativa + empurrar. ESPERO QUE: Mãos em prece + expressão esperançosa. TOMARA: Similar, expectativa. SONHAR/TER SONHO: Mão na cabeça + olhos sonhadores.', NULL, NULL, NULL, 6, '2025-11-07 11:38:14'),
(135, 11, 'texto', 'Estados de Espírito', 'ANIMADO: Energia + movimento vibrante. DESANIMADO: Ombros caídos + expressão abatida. CANSADO: Mãos indicando peso + suspiro. ESTRESSADO: Mãos na cabeça + tensão facial. ENTEDIADO: Expressão de tédio + movimento monótono. MOTIVADO: Punho cerrado + energia. INSPIRADO: Mão na cabeça + olhos brilhantes. DEPRIMIDO: Expressão muito triste + corpo cabisbaixo. BEM/MAL: Polegar para cima/baixo + expressão correspondente.', NULL, NULL, NULL, 7, '2025-11-07 11:38:14'),
(136, 11, 'exercicio', 'Reconhecimento de Emoções', 'Exercício 1: Assista vídeos de surdos conversando e identifique as emoções expressas. Exercício 2: Pratique cada emoção no espelho, observe suas expressões faciais. Exercício 3: Conte uma história pessoal enfatizando as emoções envolvidas. Exercício 4: Role-play: Simule situações emocionais (receber notícia boa, má, surpresa). Exercício 5: Compare intensidades: mostre feliz, muito feliz, extremamente feliz.', NULL, NULL, NULL, 8, '2025-11-07 11:38:14'),
(137, 11, 'resumo', 'Resumo do Módulo', 'Expressões faciais são elementos gramaticais essenciais em Libras. Emoções básicas têm sinais e expressões específicas. Sentimentos complexos combinam múltiplos elementos. Intensidade emocional é expressa através de amplitude, velocidade e repetição. Estados de espírito descrevem condição emocional prolongada. Prática com espelho ajuda a desenvolver expressividade. Empatia e conexão dependem de expressão emocional autêntica. Contexto e cultura influenciam expressão emocional.', NULL, NULL, NULL, 9, '2025-11-07 11:38:14'),
(138, 12, 'introducao', 'Navegando pelo Espaço em Libras', 'O uso do espaço tridimensional é uma característica única e fundamental da Libras. Neste módulo, você aprenderá a indicar locais, dar e entender direções, descrever posições relativas e falar sobre deslocamentos. Esta habilidade é essencial para autonomia e comunicação efetiva em situações práticas.', NULL, NULL, NULL, 1, '2025-11-07 11:38:14'),
(139, 12, 'video', 'Uso do Espaço de Sinalização', 'Como o espaço tridimensional funciona como elemento linguístico em Libras', 'https://youtu.be/exemplo_espaco_sinalizacao', '20:15', 'Gramática Visual', 2, '2025-11-07 11:38:14'),
(140, 12, 'texto', 'Lugares Essenciais', 'CASA: Mãos formando telhado. ESCOLA: Mãos batendo (contexto educacional). TRABALHO: Mãos em T batendo alternadamente. HOSPITAL: Cruz na manga ou movimento de cruz. FARMÁCIA: Mão simulando mistura em pilão. SUPERMERCADO: Carrinho de compras. BANCO: Dinheiro + lugar. CORREIO: Selo + lugar. IGREJA: Cruz + lugar ou mãos em oração. RESTAURANTE: R + movimento de comer. SHOPPING: S + contexto de compras. AEROPORTO: Avião + lugar.', NULL, NULL, NULL, 3, '2025-11-07 11:38:14'),
(141, 12, 'texto', 'Direções e Localização', 'AQUI: Apontar para o chão próximo. ALI: Apontar direção específica. LÁ: Apontar distância maior. PERTO: Mãos próximas. LONGE: Mãos se afastando. DIREITA: Apontar/mover para direita. ESQUERDA: Apontar/mover para esquerda. FRENTE: Indicar à frente. ATRÁS: Indicar atrás. EM CIMA: Mão sobre outra. EMBAIXO: Mão sob outra. DENTRO: Mão entrando em espaço. FORA: Mão saindo de espaço. AO LADO: Mãos lado a lado.', NULL, NULL, NULL, 4, '2025-11-07 11:38:14'),
(142, 12, 'texto', 'Dando Direções', 'SEGUIR EM FRENTE: Mão movendo para frente. VIRAR À DIREITA: Mão girando à direita. VIRAR À ESQUERDA: Mão girando à esquerda. VOLTAR: Movimento de retorno. PARAR: Mão fazendo sinal de pare. CONTINUAR: Movimento de prosseguir. ATRAVESSAR: Mão cruzando sobre outra. SUBIR: Movimento para cima. DESCER: Movimento para baixo. NA ESQUINA: Dedos formando esquina. NO SEMÁFORO: Sinal de trânsito + cor. DEPOIS DE: Sequência temporal.', NULL, NULL, NULL, 5, '2025-11-07 11:38:14'),
(143, 12, 'texto', 'Transporte e Deslocamento', 'IR: Dedos indicador \"indo\" para local. VIR: Movimento de aproximação. VOLTAR: Movimento circular de retorno. CARRO: Mãos simulando direção. ÔNIBUS: Movimento característico. METRÔ: M + movimento de trem. TREM: Movimento nos trilhos. AVIÃO: Mão em I-L-Y planando. BICICLETA: Movimen to de pedalar. A PÉ: Dedos \"caminhando\". TÁXI: T + contexto. MOTO: Mãos acelerando guidão.', NULL, NULL, NULL, 6, '2025-11-07 11:38:14'),
(144, 12, 'exercicio', 'Prática: Dando Direções', 'Exercício 1: Descreva o caminho da sua casa até o trabalho/escola. Exercício 2: Explique como chegar a um ponto turístico da sua cidade. Exercício 3: Pratique entender direções: peça para alguém descrever um caminho e você desenhar o mapa. Exercício 4: Role-play: Um é turista perdido, outro dá direções. Exercício 5: Descreva a localização de objetos em uma sala usando referências espaciais.', NULL, NULL, NULL, 7, '2025-11-07 11:38:14'),
(145, 12, 'texto', 'Expressões Úteis para Localização', 'ONDE?: Expressão interrogativa + dedo girando. COMO CHEGAR?: COMO + CHEGAR + expressão pergunta. QUAL CAMINHO?: QUAL + CAMINHO + interrogação. TÁ LONGE?: LONGE + expressão pergunta. QUANTOS MINUTOS?: QUANTO + MINUTO. PODE MOSTRAR?: PODER + MOSTRAR + pergunta. EU ESTOU PERDIDO: EU + PERDIDO + expressão confusa. VOCÊ CONHECE?: VOCÊ + CONHECER + pergunta.', NULL, NULL, NULL, 8, '2025-11-07 11:38:14'),
(146, 12, 'resumo', 'Resumo do Módulo', 'Lugares essenciais têm sinais específicos em Libras. Direções usam o espaço tridimensional de forma linguística. Localização relativa é expressa através de posição das mãos. Instruções de direção combinam movimento e indicação espacial. Meios de transporte têm sinais icônicos. Prática de dar e receber direções desenvolve autonomia. Expressões interrogativas são essenciais para pedir informações. Uso consistente do espaço mantém clareza na comunicação.', NULL, NULL, NULL, 9, '2025-11-07 11:38:14'),
(147, 13, 'introducao', 'Organizando o Tempo em Libras', 'A expressão temporal é fundamental para organizar eventos, fazer planos e compartilhar experiências. Em Libras, o tempo é frequentemente marcado através do espaço (passado atrás, futuro à frente) e de marcadores lexicais específicos. Dominar este vocabulário permitirá que você se comunique com precisão sobre quando as coisas acontecem.', NULL, NULL, NULL, 1, '2025-11-07 11:38:14'),
(148, 13, 'video', 'Linha do Tempo em Libras', 'Como o espaço representa tempo em Libras: passado, presente e futuro', 'https://youtu.be/exemplo_linha_tempo', '16:40', 'Tempo em Libras', 2, '2025-11-07 11:38:14'),
(149, 13, 'texto', 'Expressões Temporais Básicas', 'HOJE: Mão descendo próximo ao corpo. ONTEM: Polegar para trás sobre ombro. AMANHÃ: Polegar para frente. AGORA: Mãos descendo juntas, momento presente. ANTES: Mão movendo para trás. DEPOIS: Mão movendo para frente. SEMPRE: Círculo contínuo. NUNCA: Dedo negando + expressão. ÀS VEZES: Movimento intermitente. JÁ: Movimento rápido de conclusão. AINDA: Continuidade no tempo.', NULL, NULL, NULL, 3, '2025-11-07 11:38:14'),
(150, 13, 'texto', 'Dias da Semana', 'SEGUNDA-FEIRA: Mão em 2 (ou S-E-G). TERÇA-FEIRA: Mão em 3 (ou T-E-R). QUARTA-FEIRA: Mão em 4 (ou Q-U-A). QUINTA-FEIRA: Mão em 5 (ou Q-U-I). SEXTA-FEIRA: Mão em 6 (ou S-E-X). SÁBADO: S + movimento específico. DOMINGO: D + movimento específico. SEMANA: Mão deslizando. FIM DE SEMANA: Sinal combinado. DIA DA SEMANA: Contexto + dia específico. DICA: Comunidade surda frequentemente usa números 2-6 para os dias úteis.', NULL, NULL, NULL, 4, '2025-11-07 11:38:14'),
(151, 13, 'texto', 'Meses e Estações', 'JANEIRO: J-A-N ou 1. FEVEREIRO: F-E-V ou 2. MARÇO: M-A-R ou 3. ABRIL: A-B-R ou 4. MAIO: M-A-I ou 5. JUNHO: J-U-N ou 6. JULHO: J-U-L ou 7. AGOSTO: A-G-O ou 8. SETEMBRO: S-E-T ou 9. OUTUBRO: O-U-T ou 10. NOVEMBRO: N-O-V ou 11. DEZEMBRO: D-E-Z ou 12. MÊS: M circular. ANO: A em círculo. VERÃO: Calor. OUTONO: Folhas caindo. INVERNO: Frio, tremendo. PRIMAVERA: Flores nascendo.', NULL, NULL, NULL, 5, '2025-11-07 11:38:14'),
(152, 13, 'texto', 'Horas e Períodos do Dia', 'HORA: H tocando pulso (relógio). MINUTO: M-I-N. SEGUNDO: S-E-G. QUE HORAS?: Expressão pergunta + pulso. MANHÃ: Sol nascendo. TARDE: Sol alto. NOITE: Escuro, lua. MADRUGADA: Noite profunda. MEIO-DIA: 12 horas. MEIA-NOITE: 24 horas/0 hora. CEDO: Início do dia. TARDE (atrasado): Depois do esperado. PONTUAL: Hora exata. ATRASADO: Depois da hora.', NULL, NULL, NULL, 6, '2025-11-07 11:38:14'),
(153, 13, 'texto', 'Datas e Eventos', 'DATA: D-A-T-A ou soletração. ANIVERSÁRIO: Bolo + velas. FERIADO: Calendário + descanso. NATAL: Árvore de natal. ANO NOVO: Fogos de artifício. PÁSCOA: Coelho ou contexto religioso. CARNAVAL: Máscara ou dança. CASAMENTO: Alianças. FORMATURA: Capelo. REUNIÃO: Pessoas juntas. FESTA: Comemoração. EVENTO: Acontecimento planejado. COMPROMISSO: Agenda + responsabilidade.', NULL, NULL, NULL, 7, '2025-11-07 11:38:14'),
(154, 13, 'exercicio', 'Prática com Calendário', 'Exercício 1: Conte eventos importantes que aconteceram esta semana (use dias da semana). Exercício 2: Fale sobre seus planos para o próximo mês (use datas específicas). Exercício 3: Descreva sua rotina semanal (segunda faço X, terça faço Y...). Exercício 4: Marque um encontro: negocie dia, hora e local. Exercício 5: Conte uma história usando marcadores temporais (ontem, depois, então, finalmente).', NULL, NULL, NULL, 8, '2025-11-07 11:38:14'),
(155, 13, 'texto', 'Expressões de Frequência', 'TODO DIA: Repetição diária. TODA SEMANA: Repetição semanal. TODO MÊS: Repetição mensal. TODO ANO: Anual. UMA VEZ: Número 1 + contexto. DUAS VEZES: Número 2 + repetição. MUITAS VEZES: Muito + vezes. RARAMENTE: Pouco frequente. FREQUENTEMENTE: Alto frequência. DE VEZ EM QUANDO: Irregularidade. MENSALMENTE: Todo mês. DIARIAMENTE: Todo dia. SEMANALMENTE: Toda semana.', NULL, NULL, NULL, 9, '2025-11-07 11:38:14'),
(156, 13, 'resumo', 'Resumo do Módulo', 'Linha do tempo usa espaço: passado atrás, futuro à frente. Expressões temporais básicas organizam narrativas. Dias da semana frequentemente usam números 2-6. Meses podem ser soletrados ou numerados. Horas são expressas referenciando relógio no pulso. Datas combinam dia + mês + ano. Eventos têm sinais específicos ou contextualizados. Frequência indica regularidade de ações. Marcadores temporais dão clareza a compromissos e planos. Domínio do tempo permite organização e planejamento efetivos.', NULL, NULL, NULL, 10, '2025-11-07 11:38:14');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('usuario','admin') NOT NULL DEFAULT 'usuario',
  `data_nascimento` date DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `ultimo_acesso` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `data_nascimento`, `telefone`, `foto_perfil`, `ativo`, `data_cadastro`, `ultimo_acesso`) VALUES
(1, 'Administrador', 'admin@librali.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, NULL, 1, '2025-10-23 12:33:27', NULL),
(2, 'JEFFERSON JOSE DA SILVA', 'jeffop801@gmail.com', '$2y$10$UFAvD.FmFDdpfHW.f2BDwec8l.sWkSbwddFDYL/.FsalValvgVJBG', 'usuario', '2000-03-31', '11966116163', NULL, 1, '2025-10-24 11:13:24', NULL),
(3, 'teste', 'teste@gmail.com', '$2y$10$7univUHOco8WRmDQfzFHiOphQQ/UWY.so9wDxfq1t4PXOoBQ9SjEW', 'usuario', '2000-03-03', '(11) 11111-1111', NULL, 1, '2025-11-06 16:28:47', NULL),
(4, 'teste', 'teste3@gmail.com', '$2y$10$xOQ/szecDFoE6du1DQ9TF.9oZ3aoErliVilb6CV4VbsORbGKQwciq', 'usuario', '1999-02-21', '(11) 11111-1111', NULL, 1, '2025-11-06 16:45:21', NULL),
(5, 'JEFFERSON JOSE DA SILVA', 'testando@gmail.com', '$2y$10$y6hidNJY9gRrdhMB6wk4cu93NnMzJxIghi.7mc5l9nw974C3l.vjK', 'usuario', '2000-03-31', '(11) 96611-6163', NULL, 1, '2025-11-07 17:24:22', NULL),
(6, 'JEFFERSON JOSE DA SILVA', 'tz@gmail.com', '$2y$10$Oj4pkgWFQ67w5J3HDmJBbexgm1rGY/ICHNIy.nQWSo5s9AiCWw0pm', 'usuario', '2000-12-21', '(11) 96611-6163', NULL, 1, '2025-11-27 19:05:42', NULL),
(7, 'Suellen Cristina da Silva Almeida', 'suellen.cristina92@yahoo.com.br', '$2y$10$tlPsl9Bk67H3.8z1.VhgUukcoOaDV23zqMN9amOWBtWYw9MUiWiK2', 'usuario', '1992-01-07', '(11) 91791-1306', NULL, 1, '2025-12-05 15:07:58', NULL),
(8, 'Marcos Januário Rodrigues junior', 'marcosjanuario0204@gmail.com', '$2y$10$jp3e.SdBN3dowd28Ie1lEehiwoq4EDKw79rWXz9LeBIxAaV4K8emy', 'usuario', '2010-05-04', '(11) 93453-2957', NULL, 1, '2025-12-05 17:44:09', NULL),
(9, 'Marcia Passos', 'marciapassos1302@gmail.com', '$2y$10$whQSXFpt3GodJpNFgjo3lebGsBgVaCgaxsMG7DaYaVH.nKf62DRbO', 'usuario', '2024-02-28', '(11) 97977-9329', NULL, 1, '2025-12-05 19:25:29', NULL),
(10, 'Millena', 'millena03@gmail.com', '$2y$10$dgTgeyYDaUSYJMK33xo11.LvrCO0iaZvVjaCgKE/JDsirjrAYGr9G', 'usuario', '2008-09-09', '(11) 94026-7076', NULL, 1, '2025-12-05 22:33:40', NULL),
(11, 'Marta Helena Krahembuhl Venâncio Estevam de Souza', 'helenamartavenancio@gmail.com', '$2y$10$MpYpAU.qroJsKTHLKw6ED..fCWaTDDE/zNRCHSc.gagoDod20L.z2', 'usuario', '2008-09-16', '(11) 97878-1232', NULL, 1, '2025-12-07 12:20:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vocabulario_modulo`
--

CREATE TABLE `vocabulario_modulo` (
  `id` int(11) NOT NULL,
  `modulo_id` int(11) NOT NULL,
  `palavra` varchar(100) NOT NULL,
  `descricao` text NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `imagem_url` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `ordem` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vocabulario_modulo`
--

INSERT INTO `vocabulario_modulo` (`id`, `modulo_id`, `palavra`, `descricao`, `categoria`, `imagem_url`, `video_url`, `ordem`) VALUES
(1, 6, 'OLÁ', 'Mão aberta, movimento de aceno', 'saudacao', NULL, NULL, 1),
(2, 6, 'BOM DIA', 'BOM + DIA (movimento circular próximo ao rosto)', 'cumprimento', NULL, NULL, 2),
(3, 6, 'NOME', 'Dedos indicador e médio tocam os lábios e depois a testa', 'apresentacao', NULL, NULL, 3),
(4, 6, 'PRAZER', 'Mão em P, movimento circular no peito', 'cortesia', NULL, NULL, 4),
(5, 9, 'SOLETRAR', 'Movimento de datilologia, letra por letra', 'acao', NULL, NULL, 1),
(6, 9, 'NOME', 'Dedos indicador e médio tocam os lábios e depois a testa', 'identificacao', NULL, NULL, 2),
(7, 9, 'REPETIR', 'Movimento circular indicando fazer novamente', 'comunicacao', NULL, NULL, 3),
(8, 9, 'DEVAGAR', 'Mãos indicando desaceleração', 'velocidade', NULL, NULL, 4),
(9, 10, 'TRABALHAR', 'Mãos em T, movimento alternado batendo', 'atividade', NULL, NULL, 1),
(10, 10, 'ESTUDAR', 'Mão em 5, movimento ondulatório na frente do rosto', 'atividade', NULL, NULL, 2),
(11, 10, 'DORMIR', 'Mãos juntas ao lado da cabeça inclinada', 'rotina', NULL, NULL, 3),
(12, 10, 'COMER', 'Mão simulando levar comida à boca', 'rotina', NULL, NULL, 4),
(13, 10, 'GOSTAR', 'Mão no peito, movimento circular positivo', 'preferencia', NULL, NULL, 5),
(14, 11, 'FELIZ', 'Sorriso + mãos abertas subindo', 'emocao', NULL, NULL, 1),
(15, 11, 'TRISTE', 'Expressão triste + mãos descendo no rosto', 'emocao', NULL, NULL, 2),
(16, 11, 'BRAVO', 'Sobrancelhas franzidas + mão em garra', 'emocao', NULL, NULL, 3),
(17, 11, 'MEDO', 'Expressão assustada + mãos se protegendo', 'emocao', NULL, NULL, 4),
(18, 11, 'AMOR', 'Mãos cruzadas no peito com expressão amorosa', 'sentimento', NULL, NULL, 5),
(19, 12, 'CASA', 'Mãos formando telhado', 'lugar', NULL, NULL, 1),
(20, 12, 'ESCOLA', 'Mãos batendo em contexto educacional', 'lugar', NULL, NULL, 2),
(21, 12, 'HOSPITAL', 'Cruz na manga ou movimento de cruz', 'lugar', NULL, NULL, 3),
(22, 12, 'DIREITA', 'Apontar ou mover para direita', 'direcao', NULL, NULL, 4),
(23, 12, 'ESQUERDA', 'Apontar ou mover para esquerda', 'direcao', NULL, NULL, 5),
(24, 13, 'HOJE', 'Mão descendo próximo ao corpo', 'tempo', NULL, NULL, 1),
(25, 13, 'ONTEM', 'Polegar para trás sobre ombro', 'tempo', NULL, NULL, 2),
(26, 13, 'AMANHÃ', 'Polegar para frente', 'tempo', NULL, NULL, 3),
(27, 13, 'HORA', 'H tocando pulso (relógio)', 'tempo', NULL, NULL, 4),
(28, 13, 'SEMANA', 'Mão deslizando', 'calendario', NULL, NULL, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `secoes_modulo`
--
ALTER TABLE `secoes_modulo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_modulo` (`modulo_id`),
  ADD KEY `idx_tipo` (`tipo`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_tipo` (`tipo`),
  ADD KEY `idx_ativo` (`ativo`);

--
-- Indexes for table `vocabulario_modulo`
--
ALTER TABLE `vocabulario_modulo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_modulo` (`modulo_id`),
  ADD KEY `idx_categoria` (`categoria`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `secoes_modulo`
--
ALTER TABLE `secoes_modulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=157;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vocabulario_modulo`
--
ALTER TABLE `vocabulario_modulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
