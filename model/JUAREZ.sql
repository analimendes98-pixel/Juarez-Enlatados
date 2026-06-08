CREATE DATABASE juarez_enlatados;
USE juarez_enlatados;

CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cep VARCHAR(8) NOT NULL,
    logradouro VARCHAR(150),
    numero VARCHAR(20) NOT NULL,
    bairro VARCHAR(80),
    cidade VARCHAR(80),
    estado CHAR(2),
    mensagem TEXT NOT NULL,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE candidaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cep VARCHAR(8) NOT NULL,
    logradouro VARCHAR(150),
    numero VARCHAR(20) NOT NULL,
    bairro VARCHAR(80),
    cidade VARCHAR(80),
    estado CHAR(2),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);