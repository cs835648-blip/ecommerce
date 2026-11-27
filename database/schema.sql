-- =====================================================
-- Doce Aroma - Script de criação do banco (MySQL/MariaDB)
-- Importe no phpMyAdmin ou: mysql -u root < database/schema.sql
-- =====================================================
CREATE DATABASE IF NOT EXISTS `Doce.aroma_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `Doce.aroma_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS itens_pedido;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- Autenticação e perfis (e-mail único, senha em hash bcrypt)
CREATE TABLE usuarios (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome        VARCHAR(120) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  senha_hash  VARCHAR(255) NOT NULL,
  perfil      ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  criado_em   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB;

-- Catálogo
CREATE TABLE categorias (
  id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome  VARCHAR(80) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_nome (nome)
) ENGINE=InnoDB;

CREATE TABLE produtos (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  categoria_id  INT UNSIGNED NOT NULL,
  nome          VARCHAR(150) NOT NULL,
  descricao     TEXT NOT NULL,
  preco         DECIMAL(10,2) NOT NULL,
  estoque       INT UNSIGNED NOT NULL DEFAULT 0,
  imagem        VARCHAR(255) NULL,
  ativo         TINYINT(1) NOT NULL DEFAULT 1,
  criado_em     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_produtos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

-- Transações de venda
CREATE TABLE pedidos (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id       INT UNSIGNED NOT NULL,
  data_pedido      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  forma_pagamento  ENUM('PIX','Boleto','Cartao') NOT NULL,
  total            DECIMAL(10,2) NOT NULL,
  status           VARCHAR(30) NOT NULL DEFAULT 'Pago',
  PRIMARY KEY (id),
  CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- Itens do pedido (relação N:N produtos x pedidos, com preço congelado)
CREATE TABLE itens_pedido (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pedido_id       INT UNSIGNED NOT NULL,
  produto_id      INT UNSIGNED NOT NULL,
  quantidade      INT UNSIGNED NOT NULL,
  preco_unitario  DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_itens_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  CONSTRAINT fk_itens_produto FOREIGN KEY (produto_id) REFERENCES produtos(id)
) ENGINE=InnoDB;

-- ================= CARGA INICIAL =================
-- Admin:   admin@docearoma.com / admin123
-- Cliente: cliente@teste.com   / cliente123
INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES
('Administrador', 'admin@docearoma.com', '$2b$12$N3KU.CpcfTb.YJLmqnPQ0OMVxqCAFz7kT9T2b3El4yvnLu9M.koQW', 'admin'),
('Cliente Teste', 'cliente@teste.com', '$2b$12$lSWNg5E9io0O4XPj3mkni.VloQC/SIkAHiPoIQvZCNvfm5YIHo3MG', 'cliente');

INSERT INTO categorias (nome) VALUES ('Perfumes de Casa'), ('Velas Aromáticas'), ('Difusores de Ambiente');

INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem) VALUES
(1, 'Eucalipto & Hortelã', 'Perfume de casa em spray (250 ml) com notas frescas de eucalipto e hortelã. Deixa sala, quarto e banheiro com aroma de spa e de roupa recém-lavada.', 59.90, 25, 'perfume-eucalipto.svg'),
(1, 'Chá Verde & Gengibre', 'Perfume de casa (250 ml) leve e revigorante, com chá verde e um toque cítrico de gengibre. Ótimo para home office e áreas de estar.', 59.90, 20, 'perfume-cha-verde.svg'),
(1, 'Alecrim do Campo', 'Perfume de casa (250 ml) com alecrim e ervas frescas, lembrando o cheirinho de horta e de casa de campo.', 54.90, 18, 'perfume-alecrim.svg'),
(1, 'Lavanda Fresca', 'Perfume de casa (250 ml) de lavanda suave com fundo de ervas. Perfeito para borrifar na cama e nas cortinas.', 54.90, 30, 'perfume-lavanda.svg'),
(2, 'Vela Folhas de Figo', 'Vela aromática de cera vegetal (180 g) com aroma verde e adocicado de folhas de figo. Queima limpa por cerca de 40 horas.', 69.90, 15, 'vela-figo.svg'),
(2, 'Vela Bambu & Jasmim', 'Vela aromática (180 g) com bambu e jasmim, aroma delicado que transforma o ambiente em um jardim zen.', 64.90, 12, 'vela-bambu.svg'),
(2, 'Vela Capim-Limão', 'Vela aromática (180 g) de capim-limão, cítrica e leve, ideal para cozinha e varanda.', 59.90, 22, 'vela-capim-limao.svg'),
(2, 'Vela Musgo & Cedro', 'Vela aromática premium (220 g) com musgo, cedro e folhas de floresta. Aroma amadeirado e acolhedor.', 79.90, 10, 'vela-musgo.svg'),
(3, 'Difusor Verde Floresta', 'Difusor de varetas (250 ml) com fragrância de floresta úmida e folhas verdes. Perfuma o ambiente por até 60 dias.', 89.90, 14, 'difusor-floresta.svg'),
(3, 'Difusor Jardim de Ervas', 'Difusor de varetas (250 ml) com manjericão, alecrim e hortelã. Aroma de jardim aromático dentro de casa.', 84.90, 8, 'difusor-ervas.svg');
