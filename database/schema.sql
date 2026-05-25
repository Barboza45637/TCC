-- Rateia+ / CondoGest - Schema conforme SPEC-001
-- MySQL 5.7+ / 8.0 | utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS sistema_relogios
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE sistema_relogios;

-- Administradores (login)
CREATE TABLE administradores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Condominios (F01)
CREATE TABLE condominios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NOT NULL,
  nome VARCHAR(255) NOT NULL,
  endereco VARCHAR(500) NULL,
  cidade VARCHAR(255) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_condominios_nome (nome),
  CONSTRAINT fk_condominios_admin FOREIGN KEY (admin_id) REFERENCES administradores (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Apartamentos (F02)
CREATE TABLE apartamentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  condominio_id INT UNSIGNED NOT NULL,
  identificacao VARCHAR(100) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_apartamentos_condominio_ident (condominio_id, identificacao),
  CONSTRAINT fk_apartamentos_condominio FOREIGN KEY (condominio_id) REFERENCES condominios (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Inquilinos (F03)
CREATE TABLE inquilinos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  apartamento_id INT UNSIGNED NOT NULL,
  nome VARCHAR(255) NOT NULL,
  email VARCHAR(255) NULL,
  telefone VARCHAR(50) NULL,
  data_entrada DATE NOT NULL,
  data_saida DATE NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_inquilinos_apartamento FOREIGN KEY (apartamento_id) REFERENCES apartamentos (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Fornecimentos de agua (F04) - max 2 por condominio
CREATE TABLE fornecimentos_agua (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  condominio_id INT UNSIGNED NOT NULL,
  identificacao VARCHAR(100) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fornecimentos_agua_condominio FOREIGN KEY (condominio_id) REFERENCES condominios (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Medidores de agua por apartamento (F04)
CREATE TABLE medidores_agua (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  apartamento_id INT UNSIGNED NOT NULL,
  identificacao VARCHAR(100) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_medidores_agua_apartamento FOREIGN KEY (apartamento_id) REFERENCES apartamentos (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Relogios externos de energia (F05)
CREATE TABLE relogios_externos_energia (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  condominio_id INT UNSIGNED NOT NULL,
  identificacao VARCHAR(100) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_relogios_externos_condominio FOREIGN KEY (condominio_id) REFERENCES condominios (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Vinculo relogio externo <-> apartamento (F05) - 1 apto = 1 relogio
CREATE TABLE relogios_apartamentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  relogio_externo_id INT UNSIGNED NOT NULL,
  apartamento_id INT UNSIGNED NOT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_relogios_apartamentos_apto (apartamento_id),
  CONSTRAINT fk_ra_relogio FOREIGN KEY (relogio_externo_id) REFERENCES relogios_externos_energia (id) ON DELETE RESTRICT,
  CONSTRAINT fk_ra_apartamento FOREIGN KEY (apartamento_id) REFERENCES apartamentos (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Medidores de energia por apartamento (F05)
CREATE TABLE medidores_energia (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  apartamento_id INT UNSIGNED NOT NULL,
  relogio_externo_id INT UNSIGNED NOT NULL,
  identificacao VARCHAR(100) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_medidores_energia_apartamento FOREIGN KEY (apartamento_id) REFERENCES apartamentos (id) ON DELETE RESTRICT,
  CONSTRAINT fk_medidores_energia_relogio FOREIGN KEY (relogio_externo_id) REFERENCES relogios_externos_energia (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Periodos (F06) - 1 aberto por condominio
CREATE TABLE periodos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  condominio_id INT UNSIGNED NOT NULL,
  mes TINYINT UNSIGNED NOT NULL,
  ano SMALLINT UNSIGNED NOT NULL,
  status ENUM('aberto','fechado') NOT NULL DEFAULT 'aberto',
  fechado_em DATETIME NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_periodos_condominio_mes_ano (condominio_id, mes, ano),
  CONSTRAINT fk_periodos_condominio FOREIGN KEY (condominio_id) REFERENCES condominios (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Leituras fornecimento agua (F07)
CREATE TABLE leituras_fornecimento_agua (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  periodo_id INT UNSIGNED NOT NULL,
  fornecimento_id INT UNSIGNED NOT NULL,
  leitura_anterior DECIMAL(10,3) NULL,
  leitura_atual DECIMAL(10,3) NULL,
  consumo_calculado DECIMAL(10,3) NULL,
  valor_fatura DECIMAL(10,2) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_leituras_fa_periodo_fornecimento (periodo_id, fornecimento_id),
  CONSTRAINT fk_leituras_fa_periodo FOREIGN KEY (periodo_id) REFERENCES periodos (id) ON DELETE RESTRICT,
  CONSTRAINT fk_leituras_fa_fornecimento FOREIGN KEY (fornecimento_id) REFERENCES fornecimentos_agua (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Leituras agua por apartamento (F07)
CREATE TABLE leituras_agua_apto (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  periodo_id INT UNSIGNED NOT NULL,
  medidor_id INT UNSIGNED NOT NULL,
  leitura_anterior DECIMAL(10,3) NULL,
  leitura_atual DECIMAL(10,3) NULL,
  consumo_calculado DECIMAL(10,3) NULL,
  custo_rateado DECIMAL(10,2) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_leituras_agua_apto_periodo_medidor (periodo_id, medidor_id),
  CONSTRAINT fk_leituras_agua_periodo FOREIGN KEY (periodo_id) REFERENCES periodos (id) ON DELETE RESTRICT,
  CONSTRAINT fk_leituras_agua_medidor FOREIGN KEY (medidor_id) REFERENCES medidores_agua (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Leituras relogio externo energia (F08)
CREATE TABLE leituras_relogio_externo (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  periodo_id INT UNSIGNED NOT NULL,
  relogio_externo_id INT UNSIGNED NOT NULL,
  leitura_anterior DECIMAL(10,3) NULL,
  leitura_atual DECIMAL(10,3) NULL,
  consumo_calculado DECIMAL(10,3) NULL,
  valor_fatura DECIMAL(10,2) NULL,
  consumo_soma_internos DECIMAL(10,3) NULL,
  perda_tecnica_kwh DECIMAL(10,3) NULL,
  perda_tecnica_pct DECIMAL(5,2) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_leituras_re_periodo_relogio (periodo_id, relogio_externo_id),
  CONSTRAINT fk_leituras_re_periodo FOREIGN KEY (periodo_id) REFERENCES periodos (id) ON DELETE RESTRICT,
  CONSTRAINT fk_leituras_re_relogio FOREIGN KEY (relogio_externo_id) REFERENCES relogios_externos_energia (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Leituras energia por apartamento (F08)
CREATE TABLE leituras_energia_apto (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  periodo_id INT UNSIGNED NOT NULL,
  medidor_id INT UNSIGNED NOT NULL,
  leitura_anterior DECIMAL(10,3) NULL,
  leitura_atual DECIMAL(10,3) NULL,
  consumo_calculado DECIMAL(10,3) NULL,
  custo_rateado DECIMAL(10,2) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_leituras_energia_apto_periodo_medidor (periodo_id, medidor_id),
  CONSTRAINT fk_leituras_energia_periodo FOREIGN KEY (periodo_id) REFERENCES periodos (id) ON DELETE RESTRICT,
  CONSTRAINT fk_leituras_energia_medidor FOREIGN KEY (medidor_id) REFERENCES medidores_energia (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Relatorios por apartamento/periodo (F11)
CREATE TABLE relatorios_apto (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  periodo_id INT UNSIGNED NOT NULL,
  apartamento_id INT UNSIGNED NOT NULL,
  consumo_agua_m3 DECIMAL(10,3) NULL,
  custo_agua DECIMAL(10,2) NULL,
  consumo_energia_kwh DECIMAL(10,3) NULL,
  custo_energia DECIMAL(10,2) NULL,
  custo_total DECIMAL(10,2) NULL,
  gerado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_relatorios_apto_periodo_apartamento (periodo_id, apartamento_id),
  CONSTRAINT fk_relatorios_periodo FOREIGN KEY (periodo_id) REFERENCES periodos (id) ON DELETE RESTRICT,
  CONSTRAINT fk_relatorios_apartamento FOREIGN KEY (apartamento_id) REFERENCES apartamentos (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- Admin padrao (email: admin@rateia.com, senha: password) - trocar em producao
INSERT INTO administradores (nome, email, senha, ativo) VALUES
('Administrador', 'admin@rateia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);
