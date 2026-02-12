-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 10-Fev-2026 às 01:40
-- Versão do servidor: 10.4.24-MariaDB
-- versão do PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `clinica`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `consultas`
--

CREATE TABLE `consultas` (
  `consulta_id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `data_consulta` date NOT NULL,
  `diagnostico` text DEFAULT NULL,
  `tratamento` text DEFAULT NULL,
  `prescricao_medica` text DEFAULT NULL,
  `hora_consulta` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `consultas`
--

INSERT INTO `consultas` (`consulta_id`, `paciente_id`, `medico_id`, `data_consulta`, `diagnostico`, `tratamento`, `prescricao_medica`, `hora_consulta`) VALUES
(2, 449, 112, '2026-02-10', 'Diagnostico', 'Tratamento', 'Prescrição médica', '08:30:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `medicos`
--

CREATE TABLE `medicos` (
  `medico_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `especialidade` varchar(50) NOT NULL,
  `numero_registro_medico` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `medicos`
--

INSERT INTO `medicos` (`medico_id`, `nome`, `especialidade`, `numero_registro_medico`) VALUES
(91, 'Dr Ana Paula Souza', 'Clinica Geral', 'CRM23001'),
(92, 'Dr Bruno Henrique Lima', 'Cardiologia', 'CRM23002'),
(93, 'Dra Carla Mendes', 'Pediatria', 'CRM23003'),
(94, 'Dr Diego Alves', 'Ortopedia', 'CRM23004'),
(95, 'Dra Erika Ramos', 'Dermatologia', 'CRM23005'),
(96, 'Dr Fabio Costa', 'Endocrinologia', 'CRM23006'),
(97, 'Dra Giovana Rocha', 'Gastroenterologia', 'CRM23007'),
(98, 'Dr Henrique Barros', 'Neurologia', 'CRM23008'),
(99, 'Dra Isabel Nunes', 'Ginecologia', 'CRM23009'),
(100, 'Dr Joao Pedro Pereira', 'Urologia', 'CRM23010'),
(101, 'Dra Kamila Freitas', 'Psiquiatria', 'CRM23011'),
(102, 'Dr Lucas Batista', 'Oftalmologia', 'CRM23012'),
(103, 'Dra Mariana Araujo', 'Reumatologia', 'CRM23013'),
(104, 'Dr Nicolas Teixeira', 'Otorrinolaringologia', 'CRM23014'),
(105, 'Dra Olivia Martins', 'Pneumologia', 'CRM23015'),
(106, 'Dr Paulo Cesar Dias', 'Nefrologia', 'CRM23016'),
(107, 'Dra Rafaela Pinto', 'Hematologia', 'CRM23017'),
(108, 'Dr Sergio Moraes', 'Infectologia', 'CRM23018'),
(109, 'Dra Tatiana Carvalho', 'Oncologia', 'CRM23019'),
(110, 'Dr Ulysses Farias', 'Cirurgia Geral', 'CRM23020'),
(111, 'Dra Valeria Gomes', 'Alergologia', 'CRM23021'),
(112, 'Dr Wagner Lopes', 'Angiologia', 'CRM23022'),
(113, 'Dra Ximena Oliveira', 'Geriatria', 'CRM23023'),
(114, 'Dr Yuri Fernandes', 'Imunologia', 'CRM23024'),
(115, 'Dra Zoe Santos', 'Patologia', 'CRM23025'),
(116, 'Dr Andre Ribeiro', 'Radiologia', 'CRM23026'),
(117, 'Dra Beatriz Campos', 'Anestesiologia', 'CRM23027'),
(118, 'Dr Claudio Silva', 'Cirurgia Plastica', 'CRM23028'),
(119, 'Dra Daniela Reis', 'Medicina do Trabalho', 'CRM23029'),
(120, 'Dr Eduardo Vieira', 'Proctologia', 'CRM23030');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pacientes`
--

CREATE TABLE `pacientes` (
  `paciente_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `data_nascimento` date NOT NULL,
  `genero` varchar(10) NOT NULL,
  `endereco` varchar(255) NOT NULL,
  `telefone` varchar(15) NOT NULL,
  `numero_identificacao` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `pacientes`
--

INSERT INTO `pacientes` (`paciente_id`, `nome`, `data_nascimento`, `genero`, `endereco`, `telefone`, `numero_identificacao`) VALUES
(359, 'Aline Fernandes', '1986-04-12', 'Feminino', 'Rua das Flores, 120', '11987654321', 'RG341221'),
(360, 'Carlos Eduardo Gomes', '1978-09-03', 'Masculino', 'Av Brasil, 455', '11986543210', 'RG552019'),
(361, 'Mariana Silva', '1992-01-18', 'Feminino', 'Rua Central, 89', '11991234567', 'RG332210'),
(362, 'Ricardo Alves', '1984-07-25', 'Masculino', 'Rua das Acacias, 51', '11992345678', 'RG110245'),
(363, 'Juliana Martins', '1990-03-10', 'Feminino', 'Av Paulista, 1001', '11993456789', 'RG201901'),
(364, 'Fernando Rocha', '1975-11-29', 'Masculino', 'Rua do Sol, 77', '11994567890', 'RG203311'),
(365, 'Patricia Carvalho', '1988-05-14', 'Feminino', 'Rua da Paz, 212', '11995678901', 'RG902312'),
(366, 'Thiago Lima', '1982-12-07', 'Masculino', 'Av Verde, 305', '11996789012', 'RG120099'),
(367, 'Camila Santos', '1995-08-21', 'Feminino', 'Rua Horizonte, 68', '11997890123', 'RG450012'),
(368, 'Gustavo Oliveira', '1979-02-15', 'Masculino', 'Rua Primavera, 41', '11998901234', 'RG780311'),
(369, 'Larissa Nunes', '1993-06-02', 'Feminino', 'Av do Comercio, 520', '11990011223', 'RG331177'),
(370, 'Daniel Pereira', '1981-10-20', 'Masculino', 'Rua das Pedras, 14', '11990022334', 'RG445900'),
(371, 'Renata Araujo', '1991-09-12', 'Feminino', 'Rua do Lago, 260', '11990033445', 'RG220478'),
(372, 'Marcos Vinicius', '1987-03-01', 'Masculino', 'Av Norte, 780', '11990044556', 'RG330877'),
(373, 'Bianca Almeida', '1996-12-30', 'Feminino', 'Rua dos Girassois, 92', '11990055667', 'RG778811'),
(374, 'Paulo Henrique', '1974-01-05', 'Masculino', 'Rua Sao Joao, 230', '11990066778', 'RG991121'),
(375, 'Natalia Ribeiro', '1989-04-23', 'Feminino', 'Av Liberdade, 340', '11990077889', 'RG221901'),
(376, 'Diego Santos', '1990-07-09', 'Masculino', 'Rua Aurora, 56', '11990088990', 'RG530112'),
(377, 'Carolina Mendes', '1983-02-28', 'Feminino', 'Rua dos Bandeirantes, 19', '11990100101', 'RG118877'),
(378, 'Rafael Costa', '1977-06-17', 'Masculino', 'Av Atlantica, 900', '11990111212', 'RG907711'),
(379, 'Priscila Batista', '1994-11-02', 'Feminino', 'Rua das Oliveiras, 73', '11990122323', 'RG455220'),
(380, 'Alexandre Teixeira', '1985-05-19', 'Masculino', 'Rua do Mercado, 152', '11990133434', 'RG339011'),
(381, 'Isabela Freitas', '1998-03-27', 'Feminino', 'Rua do Cruzeiro, 408', '11990144545', 'RG991203'),
(382, 'Vinicius Lopes', '1980-08-08', 'Masculino', 'Av do Estado, 1200', '11990155656', 'RG120034'),
(383, 'Sabrina Campos', '1992-12-15', 'Feminino', 'Rua do Porto, 67', '11990166767', 'RG445611'),
(384, 'Leandro Dias', '1976-09-26', 'Masculino', 'Rua Nova, 310', '11990177878', 'RG332900'),
(385, 'Tais Farias', '1991-01-23', 'Feminino', 'Rua do Moinho, 16', '11990188989', 'RG772201'),
(386, 'Andre Luiz', '1983-04-04', 'Masculino', 'Av das Nacoes, 800', '11990199090', 'RG990231'),
(387, 'Amanda Moraes', '1997-06-11', 'Feminino', 'Rua do Bosque, 35', '11990210101', 'RG221199'),
(388, 'Felipe Barros', '1986-10-01', 'Masculino', 'Rua das Palmeiras, 410', '11990221212', 'RG558811'),
(389, 'Luana Ramos', '1993-08-05', 'Feminino', 'Av do Parque, 220', '11990232323', 'RG772112'),
(390, 'Rodrigo Nunes', '1979-03-14', 'Masculino', 'Rua do Trilho, 61', '11990243434', 'RG300114'),
(391, 'Evelyn Gomes', '1995-05-25', 'Feminino', 'Rua do Pinheiro, 87', '11990254545', 'RG228877'),
(392, 'Bruno Cesar', '1988-07-30', 'Masculino', 'Av das Flores, 980', '11990265656', 'RG411203'),
(393, 'Jessica Oliveira', '1990-02-18', 'Feminino', 'Rua do Vale, 50', '11990276767', 'RG200112'),
(394, 'Leonardo Pereira', '1982-11-12', 'Masculino', 'Rua do Campo, 27', '11990287878', 'RG772231'),
(395, 'Michele Souza', '1996-09-07', 'Feminino', 'Av dos Estados, 420', '11990298989', 'RG330455'),
(396, 'Henrique Silva', '1978-01-29', 'Masculino', 'Rua do Frade, 11', '11990310101', 'RG110909'),
(397, 'Ariane Lopes', '1994-03-22', 'Feminino', 'Rua da Serra, 190', '11990321212', 'RG331122'),
(398, 'Caio Martins', '1987-06-06', 'Masculino', 'Av do Rio, 720', '11990332323', 'RG776611'),
(399, 'Gabriela Santos', '1991-10-16', 'Feminino', 'Rua da Praia, 64', '11990343434', 'RG450099'),
(400, 'Bruno Araujo', '1980-12-02', 'Masculino', 'Rua do Mar, 305', '11990354545', 'RG991110'),
(401, 'Leticia Mendes', '1992-07-19', 'Feminino', 'Av dos Imigrantes, 515', '11990365656', 'RG221345'),
(402, 'Diego Costa', '1985-05-08', 'Masculino', 'Rua do Porto, 29', '11990376767', 'RG440011'),
(403, 'Raquel Rocha', '1993-02-11', 'Feminino', 'Rua das Laranjeiras, 78', '11990387878', 'RG777222'),
(404, 'Joao Victor', '1981-04-27', 'Masculino', 'Av Central, 140', '11990398989', 'RG330678'),
(405, 'Carla Nogueira', '1996-01-15', 'Feminino', 'Rua das Nuvens, 22', '11990410101', 'RG889012'),
(406, 'Marcio Almeida', '1977-08-24', 'Masculino', 'Rua do Arco, 66', '11990421212', 'RG221001'),
(407, 'Paula Ribeiro', '1989-06-13', 'Feminino', 'Av do Sol, 835', '11990432323', 'RG334455'),
(408, 'Sergio Fernandes', '1984-02-02', 'Masculino', 'Rua da Feira, 12', '11990443434', 'RG900123'),
(409, 'Bruna Lima', '1995-09-09', 'Feminino', 'Rua dos Jasmins, 90', '11990454545', 'RG771100'),
(410, 'Vitor Hugo', '1986-11-21', 'Masculino', 'Av das Americas, 210', '11990465656', 'RG500321'),
(411, 'Simone Cardoso', '1991-03-18', 'Feminino', 'Rua da Fonte, 58', '11990476767', 'RG223344'),
(412, 'Pedro Henrique', '1983-07-27', 'Masculino', 'Rua do Povo, 75', '11990487878', 'RG109011'),
(413, 'Marina Figueiredo', '1994-12-04', 'Feminino', 'Av das Dunas, 500', '11990498989', 'RG998877'),
(414, 'Arthur Silva', '1980-05-30', 'Masculino', 'Rua Nova Esperanca, 102', '11990510101', 'RG440120'),
(415, 'Fernanda Reis', '1992-02-25', 'Feminino', 'Rua das Orquideas, 41', '11990521212', 'RG335577'),
(416, 'Ronaldo Gomes', '1976-10-14', 'Masculino', 'Av do Contorno, 360', '11990532323', 'RG210019'),
(417, 'Daniela Pinto', '1990-08-01', 'Feminino', 'Rua Sao Bento, 29', '11990543434', 'RG778800'),
(418, 'Igor Azevedo', '1985-01-19', 'Masculino', 'Rua do Porto, 300', '11990554545', 'RG551210'),
(419, 'Luciana Dias', '1993-11-08', 'Feminino', 'Av da Esperanca, 660', '11990565656', 'RG333221'),
(420, 'Renan Oliveira', '1981-09-05', 'Masculino', 'Rua do Mercado, 77', '11990576767', 'RG230011'),
(421, 'Vanessa Prado', '1994-04-12', 'Feminino', 'Rua das Pedras, 15', '11990587878', 'RG665544'),
(422, 'Marcelo Barros', '1979-12-20', 'Masculino', 'Av do Lago, 820', '11990598989', 'RG110033'),
(423, 'Taina Costa', '1996-07-23', 'Feminino', 'Rua do Mirante, 49', '11990610101', 'RG220900'),
(424, 'Julio Cesar', '1984-06-17', 'Masculino', 'Rua das Andorinhas, 88', '11990621212', 'RG330244'),
(425, 'Renata Lopes', '1991-05-02', 'Feminino', 'Av do Engenho, 150', '11990632323', 'RG441100'),
(426, 'Guilherme Santos', '1982-03-28', 'Masculino', 'Rua da Vila, 12', '11990643434', 'RG889900'),
(427, 'Milena Alves', '1995-02-06', 'Feminino', 'Rua do Cedro, 36', '11990654545', 'RG556677'),
(428, 'Jose Roberto', '1977-01-11', 'Masculino', 'Av das Acacias, 980', '11990665656', 'RG400011'),
(429, 'Elisa Ferreira', '1990-09-14', 'Feminino', 'Rua do Mirante, 58', '11990676767', 'RG231100'),
(430, 'Felipe Nogueira', '1986-04-03', 'Masculino', 'Rua Horizonte, 190', '11990687878', 'RG672210'),
(431, 'Raissa Moura', '1992-12-19', 'Feminino', 'Av do Parque, 420', '11990698989', 'RG331223'),
(432, 'Tiago Braga', '1981-07-07', 'Masculino', 'Rua da Harmonia, 62', '11990710101', 'RG902233'),
(433, 'Helena Duarte', '1997-06-15', 'Feminino', 'Rua da Alegria, 55', '11990721212', 'RG122223'),
(434, 'Matheus Cardoso', '1988-10-10', 'Masculino', 'Av do Comercio, 210', '11990732323', 'RG331144'),
(435, 'Isabel Costa', '1994-02-27', 'Feminino', 'Rua do Alto, 10', '11990743434', 'RG550098'),
(436, 'Rafael Martins', '1983-12-31', 'Masculino', 'Rua do Ouro, 18', '11990754545', 'RG667788'),
(437, 'Viviane Rodrigues', '1991-03-26', 'Feminino', 'Av das Nacoes, 300', '11990765656', 'RG110788'),
(438, 'Caio Nunes', '1980-08-19', 'Masculino', 'Rua dos Pinheiros, 91', '11990776767', 'RG220144'),
(439, 'Barbara Sousa', '1996-05-05', 'Feminino', 'Rua dos Ipês, 25', '11990787878', 'RG889001'),
(440, 'Eduardo Ribeiro', '1979-11-23', 'Masculino', 'Av do Contorno, 404', '11990798989', 'RG330155'),
(441, 'Claudia Monteiro', '1987-09-01', 'Feminino', 'Rua da Vila, 88', '11990810101', 'RG111222'),
(442, 'Samuel Alves', '1982-01-13', 'Masculino', 'Rua do Bosque, 63', '11990821212', 'RG345677'),
(443, 'Livia Campos', '1993-06-24', 'Feminino', 'Av das Rosas, 280', '11990832323', 'RG887766'),
(444, 'Marcelo Farias', '1978-05-17', 'Masculino', 'Rua da Estacao, 19', '11990843434', 'RG230022'),
(445, 'Tatiane Barros', '1990-10-09', 'Feminino', 'Rua da Ponte, 70', '11990854545', 'RG990012'),
(446, 'Henrique Nascimento', '1986-03-15', 'Masculino', 'Av do Parque, 510', '11990865656', 'RG220033'),
(447, 'Marta Pereira', '1992-11-28', 'Feminino', 'Rua da Colina, 48', '11990876767', 'RG777889'),
(448, 'Leonardo Castro', '1983-07-02', 'Masculino', 'Rua do Sol, 125', '11990887878', 'RG556600'),
(449, 'Adriana Lopes', '1989-02-07', 'Feminino', 'Av dos Ipês, 340', '11990898989', 'RG440211'),
(450, 'Paulo Augusto', '1976-12-12', 'Masculino', 'Rua das Oliveiras, 57', '11990910101', 'RG118800'),
(451, 'Fabiana Reis', '1995-04-21', 'Feminino', 'Rua do Vale, 33', '11990921212', 'RG220009'),
(452, 'Rogerio Souza', '1981-06-18', 'Masculino', 'Av Central, 150', '11990932323', 'RG443322'),
(453, 'Cintia Andrade', '1993-08-29', 'Feminino', 'Rua do Lago, 210', '11990943434', 'RG221100'),
(454, 'Eduardo Lima', '1979-10-06', 'Masculino', 'Rua do Moinho, 18', '11990954545', 'RG554499'),
(455, 'Patricia Moraes', '1991-01-16', 'Feminino', 'Av das Camelias, 90', '11990965656', 'RG998800'),
(456, 'Giovane Alves', '1984-05-27', 'Masculino', 'Rua das Rosas, 75', '11990976767', 'RG112211'),
(457, 'Renata Silva', '1994-07-04', 'Feminino', 'Rua do Cruzeiro, 44', '11990987878', 'RG223355'),
(458, 'Tiago Costa', '1980-09-30', 'Masculino', 'Av do Estado, 900', '11990998989', 'RG440099'),
(459, 'Ariana Ferreira', '1996-02-14', 'Feminino', 'Rua do Carmo, 36', '11991010101', 'RG550022'),
(460, 'Lucio Ribeiro', '1987-11-11', 'Masculino', 'Rua dos Girassois, 50', '11991021212', 'RG331100'),
(461, 'Carla Prado', '1990-06-08', 'Feminino', 'Av das Palmeiras, 240', '11991032323', 'RG221310'),
(462, 'Ramon Teixeira', '1982-04-19', 'Masculino', 'Rua do Norte, 12', '11991043434', 'RG900011');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`consulta_id`),
  ADD UNIQUE KEY `uniq_medico_horario` (`medico_id`,`data_consulta`,`hora_consulta`),
  ADD UNIQUE KEY `uniq_paciente_horario` (`paciente_id`,`data_consulta`,`hora_consulta`);

--
-- Índices para tabela `medicos`
--
ALTER TABLE `medicos`
  ADD PRIMARY KEY (`medico_id`);

--
-- Índices para tabela `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`paciente_id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `consultas`
--
ALTER TABLE `consultas`
  MODIFY `consulta_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `medicos`
--
ALTER TABLE `medicos`
  MODIFY `medico_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT de tabela `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `paciente_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=463;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `consultas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`paciente_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultas_ibfk_2` FOREIGN KEY (`medico_id`) REFERENCES `medicos` (`medico_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
