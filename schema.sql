-- Loja de Games e Acessórios - schema + carga inicial de teste
-- Importe pelo phpMyAdmin (aba "Importar") ou: mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS loja_games
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja_games;

DROP TABLE IF EXISTS itens_pedido;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;

-- Clientes e administradores (e-mail único, senha guardada como hash)
CREATE TABLE usuarios (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  perfil     ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  criado_em  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB;

CREATE TABLE categorias (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(80) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_nome (nome)
) ENGINE=InnoDB;

CREATE TABLE produtos (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  categoria_id INT UNSIGNED NOT NULL,
  nome         VARCHAR(150) NOT NULL,
  descricao    TEXT,
  preco        DECIMAL(10,2) NOT NULL,
  estoque      INT UNSIGNED NOT NULL DEFAULT 0,
  imagem       VARCHAR(255) DEFAULT NULL,
  ativo        TINYINT(1) NOT NULL DEFAULT 1,
  criado_em    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_produtos_categoria (categoria_id),
  CONSTRAINT fk_produtos_categoria FOREIGN KEY (categoria_id)
    REFERENCES categorias (id)
) ENGINE=InnoDB;

CREATE TABLE pedidos (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id       INT UNSIGNED NOT NULL,
  data_pedido      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  forma_pagamento  ENUM('pix','boleto','cartao') NOT NULL,
  total            DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_pedidos_usuario (usuario_id),
  CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id)
) ENGINE=InnoDB;

-- Relação N:N entre pedidos e produtos; congela o preço pago na compra
CREATE TABLE itens_pedido (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pedido_id      INT UNSIGNED NOT NULL,
  produto_id     INT UNSIGNED NOT NULL,
  quantidade     INT UNSIGNED NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_itens_pedido (pedido_id),
  KEY idx_itens_produto (produto_id),
  CONSTRAINT fk_itens_pedido FOREIGN KEY (pedido_id)
    REFERENCES pedidos (id) ON DELETE CASCADE,
  CONSTRAINT fk_itens_produto FOREIGN KEY (produto_id)
    REFERENCES produtos (id)
) ENGINE=InnoDB;

-- ===== Carga inicial de teste =====

-- Admin de teste: admin@loja.com / senha: admin123 (troque depois!)
INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES
('Administrador', 'admin@loja.com', '$2y$12$vvs9/FWgZHAJKifnAWUnCemnRsI4Eft1twDDwAI3I7RZx1HaiIZYC', 'admin');

INSERT INTO categorias (nome) VALUES
('Jogos'), ('Acessórios'), ('Consoles'), ('Colecionáveis');

INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem) VALUES
(1, 'Hollow Knight', 'Aventura metroidvania em um reino subterrâneo de insetos.', 46.99, 25, 'img/hollow-knight.jpg'),
(1, 'Celeste', 'Plataforma desafiador sobre escalar uma montanha.', 36.99, 30, 'img/celeste.jpg'),
(1, 'Hades', 'Roguelike de ação ambientado no submundo grego.', 73.99, 20, 'img/hades.jpg'),
(2, 'Mouse Gamer RGB', 'Mouse com 7 botões e sensor de 12000 DPI.', 129.90, 15, 'img/mouse.jpg'),
(2, 'Teclado Mecânico', 'Teclado mecânico com switches blue e iluminação RGB.', 249.90, 10, 'img/teclado.jpg'),
(2, 'Headset Gamer', 'Headset com microfone e som surround virtual.', 189.90, 12, 'img/headset.jpg'),
(3, 'Controle Sem Fio', 'Controle compatível com PC e consoles.', 299.90, 8, 'img/controle.jpg'),
(4, 'Pelúcia Hornet', 'Pelúcia de 25 cm da personagem Hornet.', 89.90, 18, 'img/pelucia-hornet.jpg');

-- Produto adicional
INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem) VALUES
(1, 'GTA 6', 'Aventura de mundo aberto e ação.', 349.90, 10, 'img/gta6.jpg');
