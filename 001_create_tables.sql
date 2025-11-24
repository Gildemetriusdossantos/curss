-- SQL de migração para criar tabelas básicas
CREATE TABLE IF NOT EXISTS alunos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cursos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(255) NOT NULL,
  descricao TEXT,
  nivel_escolar ENUM('infantil','fund_i','fund_ii','medio') NOT NULL,
  valor DECIMAL(10,2) DEFAULT 0.00,
  status ENUM('ativo','inativo') DEFAULT 'ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS modulos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_curso INT NOT NULL,
  titulo VARCHAR(255) NOT NULL,
  FOREIGN KEY (id_curso) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS aulas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_modulo INT NOT NULL,
  titulo VARCHAR(255) NOT NULL,
  descricao TEXT,
  link_video VARCHAR(500),
  link_material VARCHAR(500),
  ordem INT DEFAULT 0,
  FOREIGN KEY (id_modulo) REFERENCES modulos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS matriculas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_aluno INT NOT NULL,
  id_curso INT NOT NULL,
  data_compra DATETIME DEFAULT CURRENT_TIMESTAMP,
  forma_pagamento VARCHAR(50),
  status_pagamento ENUM('pendente','aprovado','cancelado') DEFAULT 'pendente',
  pagbank_order_id VARCHAR(100),
  FOREIGN KEY (id_aluno) REFERENCES alunos(id),
  FOREIGN KEY (id_curso) REFERENCES cursos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS progresso_aulas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_aluno INT NOT NULL,
  id_aula INT NOT NULL,
  concluido TINYINT(1) DEFAULT 0,
  data_conclusao DATETIME NULL,
  FOREIGN KEY (id_aluno) REFERENCES alunos(id),
  FOREIGN KEY (id_aula) REFERENCES aulas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
