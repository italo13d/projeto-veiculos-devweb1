-- Script de Criação e Inicialização do Banco de Dados - AutoPonto
-- Projeto Final de Desenvolvimento WEB I - UFU

CREATE DATABASE IF NOT EXISTS autoponto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autoponto;

-- Exclusão de tabelas caso já existam (ordem respeitando as foreign keys)
DROP TABLE IF EXISTS interesse;
DROP TABLE IF EXISTS foto;
DROP TABLE IF EXISTS anuncio;
DROP TABLE IF EXISTS anunciante;

-- 1. Tabela Anunciante
CREATE TABLE anunciante (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    CPF VARCHAR(20) NOT NULL UNIQUE,
    Email VARCHAR(100) NOT NULL UNIQUE,
    SenhaHash VARCHAR(255) NOT NULL,
    Telefone VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabela Anuncio
CREATE TABLE anuncio (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Marca VARCHAR(50) NOT NULL,
    Modelo VARCHAR(50) NOT NULL,
    Ano INT NOT NULL,
    Cor VARCHAR(30) NOT NULL,
    Quilometragem INT NOT NULL,
    Descricao TEXT NOT NULL,
    Valor DECIMAL(10, 2) NOT NULL,
    DataHora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Estado VARCHAR(2) NOT NULL,
    Cidade VARCHAR(50) NOT NULL,
    IdAnunciante INT NOT NULL,
    FOREIGN KEY (IdAnunciante) REFERENCES anunciante(Id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabela Foto
CREATE TABLE foto (
    IdAnuncio INT NOT NULL,
    NomeArqFoto VARCHAR(255) NOT NULL,
    PRIMARY KEY (IdAnuncio, NomeArqFoto),
    FOREIGN KEY (IdAnuncio) REFERENCES anuncio(Id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabela Interesse
CREATE TABLE interesse (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    Telefone VARCHAR(20) NOT NULL,
    Mensagem TEXT NOT NULL,
    DataHora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    IdAnuncio INT NOT NULL,
    FOREIGN KEY (IdAnuncio) REFERENCES anuncio(Id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- DADOS DE TESTE INICIAIS
-- =========================================================

-- Anunciante Padrão (Senha original: 123456)
INSERT INTO anunciante (Id, Nome, CPF, Email, SenhaHash, Telefone) VALUES
(1, 'João da Silva', '12345678900', 'joao@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1n6N1gK78T4dOaYqO794Hl5Jg.B0jK6', '(34) 99999-0000');

-- Anúncios Iniciais
INSERT INTO anuncio (Id, Marca, Modelo, Ano, Cor, Quilometragem, Descricao, Valor, DataHora, Estado, Cidade, IdAnunciante) VALUES
(1, 'Fiat', 'Uno', 2018, 'Branco', 45000, 'Único dono, revisado, pneus novos, ar-condicionado.', 38900.00, '2026-06-01 10:00:00', 'MG', 'Uberlândia', 1),
(2, 'Chevrolet', 'Onix', 2020, 'Prata', 30000, 'Completo, único dono, todas revisões em concessionária.', 62500.00, '2026-06-05 14:30:00', 'MG', 'Uberaba', 1),
(3, 'Volkswagen', 'Gol', 2019, 'Preto', 52000, 'Bem conservado, pneus seminovos.', 45000.00, '2026-06-10 09:15:00', 'MG', 'Uberlândia', 1),
(4, 'Fiat', 'Argo', 2021, 'Vermelho', 20000, 'Seminovo, garantia de fábrica restante.', 58000.00, '2026-06-15 11:00:00', 'SP', 'São Paulo', 1),
(5, 'Chevrolet', 'Onix', 2022, 'Branco', 15000, 'Praticamente novo, garantia de fábrica.', 75000.00, '2026-06-20 16:45:00', 'MG', 'Uberlândia', 1);

-- Fotos dos Anúncios
INSERT INTO foto (IdAnuncio, NomeArqFoto) VALUES
(1, 'fiat-uno.jpg'),
(1, 'fiatStrada1.jpeg'),
(1, 'fiatStrada2.jpeg'),
(2, 'chevrolet-onix.jpg'),
(2, 'fiatStrada2.jpeg'),
(2, 'fiatStrada3.jpeg'),
(3, 'vw-gol.jpg'),
(3, 'fiatStrada1.jpeg'),
(3, 'fiatStrada3.jpeg'),
(4, 'fiat-uno.jpg'),
(4, 'fiatStrada1.jpeg'),
(4, 'fiatStrada2.jpeg'),
(5, 'chevrolet-onix.jpg'),
(5, 'fiatStrada2.jpeg'),
(5, 'fiatStrada3.jpeg');

-- Interesses Iniciais
INSERT INTO interesse (Id, Nome, Telefone, Mensagem, DataHora, IdAnuncio) VALUES
(1, 'Maria Souza', '(34) 99999-1111', 'Olá, tenho interesse. O carro ainda está disponível?', '2026-06-02 09:00:00', 1);
