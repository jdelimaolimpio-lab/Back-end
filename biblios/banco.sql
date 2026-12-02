CREATE DATABASE IF NOT EXISTS biblios_estoque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE biblios_estoque;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tb_livros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(180) NOT NULL,
    autor VARCHAR(180) NOT NULL,
    categoria VARCHAR(80) NOT NULL,
    ano SMALLINT UNSIGNED NOT NULL,
    quantidade INT UNSIGNED NOT NULL DEFAULT 0,
    imagem VARCHAR(100) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tb_leitores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    cpf CHAR(11) NULL UNIQUE,
    telefone VARCHAR(30) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tb_emprestimos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    leitor_id INT UNSIGNED NOT NULL,
    livro_id INT UNSIGNED NOT NULL,
    data_emprestimo DATE NOT NULL,
    data_prevista DATE NOT NULL,
    data_devolucao DATE NULL,
    status ENUM('emprestado', 'devolvido') NOT NULL DEFAULT 'emprestado',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_emprestimos_leitor
        FOREIGN KEY (leitor_id) REFERENCES tb_leitores(id) ON DELETE RESTRICT,
    CONSTRAINT fk_emprestimos_livro
        FOREIGN KEY (livro_id) REFERENCES tb_livros(id) ON DELETE RESTRICT,
    INDEX idx_emprestimos_status (status),
    INDEX idx_emprestimos_leitor (leitor_id),
    INDEX idx_emprestimos_livro (livro_id)
) ENGINE=InnoDB;
