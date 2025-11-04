-- =====================================================
-- Banco de dados para o Projeto CRUD PHP
-- Inclui tabelas: clientes e produtos
-- =====================================================

-- Criação do banco
CREATE DATABASE IF NOT EXISTS projeto1;
USE projeto1;

-- =======================
-- Tabela clientes
-- =======================
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(100) NOT NULL,
    cidade VARCHAR(50),
    estado VARCHAR(2)
);

-- Dados de exemplo para clientes
INSERT INTO clientes (cliente, cidade, estado) VALUES 
('João Silva','São Paulo','SP'),
('Maria Oliveira','Rio de Janeiro','RJ');

-- =======================
-- Tabela produtos
-- =======================
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL
);

-- Dados de exemplo para produtos
INSERT INTO produtos (nome, preco) VALUES
('Produto A', 100.50),
('Produto B', 200.00);
