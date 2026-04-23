CREATE DATABASE academia;
USE academia;

CREATE TABLE alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR(20),
    data_nascimento DATE,
    telefone VARCHAR(20)
);