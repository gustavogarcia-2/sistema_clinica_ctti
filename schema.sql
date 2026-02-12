CREATE DATABASE IF NOT EXISTS clinica;
USE clinica;

CREATE TABLE IF NOT EXISTS pacientes (
    paciente_id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    genero VARCHAR(10) NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    telefone VARCHAR(15) NOT NULL,
    numero_identificacao VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS medicos (
    medico_id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(50) NOT NULL,
    numero_registro_medico VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS consultas (
    consulta_id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    medico_id INT NOT NULL,
    data_consulta DATE NOT NULL,
    hora_consulta TIME NOT NULL,
    diagnostico TEXT,
    tratamento TEXT,
    prescricao_medica TEXT,
    UNIQUE KEY uniq_medico_horario (medico_id, data_consulta, hora_consulta),
    UNIQUE KEY uniq_paciente_horario (paciente_id, data_consulta, hora_consulta),
    FOREIGN KEY (paciente_id) REFERENCES pacientes(paciente_id) ON DELETE CASCADE,
    FOREIGN KEY (medico_id) REFERENCES medicos(medico_id) ON DELETE CASCADE
);
