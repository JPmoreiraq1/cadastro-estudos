-- =====================================================
-- Script de criação do banco de dados
-- Projeto: Cadastro de Estudos
-- =====================================================

CREATE DATABASE IF NOT EXISTS cadastro_estudos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cadastro_estudos;

CREATE TABLE IF NOT EXISTS estudos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso VARCHAR(150) NOT NULL,
    materia VARCHAR(150) NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NULL,
    progresso INT NOT NULL DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Alguns registros de exemplo (opcional)
INSERT INTO estudos (curso, materia, data_inicio, data_fim, progresso) VALUES
('Análise e Desenvolvimento de Sistemas', 'Programação Orientada a Objetos', '2026-02-01', NULL, 60),
('Análise e Desenvolvimento de Sistemas', 'Banco de Dados', '2026-01-15', '2026-03-10', 100),
('Engenharia de Software', 'Engenharia de Requisitos', '2026-03-01', NULL, 25);
