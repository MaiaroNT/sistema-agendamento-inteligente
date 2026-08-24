CREATE DATABASE IF NOT EXISTS fila_inteligente
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE fila_inteligente;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('administrador', 'atendente') NOT NULL DEFAULT 'atendente',
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    cpf VARCHAR(14) NULL UNIQUE,
    email VARCHAR(160) NULL,
    telefone VARCHAR(20) NULL,
    data_nascimento DATE NULL,
    preferencial TINYINT(1) NOT NULL DEFAULT 0,
    observacoes TEXT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE especialidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL UNIQUE,
    descricao TEXT NULL,
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    crm VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(160) NULL,
    telefone VARCHAR(20) NULL,
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE medico_especialidade (
    medico_id INT NOT NULL,
    especialidade_id INT NOT NULL,
    PRIMARY KEY (medico_id, especialidade_id),
    CONSTRAINT fk_medico_especialidade_medico
        FOREIGN KEY (medico_id) REFERENCES medicos(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_medico_especialidade_especialidade
        FOREIGN KEY (especialidade_id) REFERENCES especialidades(id)
        ON DELETE CASCADE
);

CREATE TABLE unidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    sala VARCHAR(50) NULL,
    endereco VARCHAR(180) NULL,
    bairro VARCHAR(100) NULL,
    cidade VARCHAR(100) NULL,
    telefone VARCHAR(20) NULL,
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE agendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medico_id INT NOT NULL,
    especialidade_id INT NOT NULL,
    unidade_id INT NOT NULL,
    data_consulta DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NOT NULL,
    status ENUM('disponivel', 'agendado', 'cancelado', 'concluido') NOT NULL DEFAULT 'disponivel',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_agendas_medico FOREIGN KEY (medico_id) REFERENCES medicos(id),
    CONSTRAINT fk_agendas_especialidade FOREIGN KEY (especialidade_id) REFERENCES especialidades(id),
    CONSTRAINT fk_agendas_unidade FOREIGN KEY (unidade_id) REFERENCES unidades(id),
    UNIQUE KEY uq_agenda_medico_horario (medico_id, data_consulta, hora_inicio),
    INDEX idx_agendas_status_data (status, data_consulta)
);

CREATE TABLE agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agenda_id INT NOT NULL,
    paciente_id INT NOT NULL,
    usuario_id INT NULL,
    origem ENUM('painel', 'site', 'fila') NOT NULL DEFAULT 'painel',
    status ENUM('agendado', 'cancelado', 'concluido', 'faltou') NOT NULL DEFAULT 'agendado',
    observacoes TEXT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    cancelado_em DATETIME NULL,
    token_cancelamento VARCHAR(80) NULL UNIQUE,
    CONSTRAINT fk_agendamentos_agenda FOREIGN KEY (agenda_id) REFERENCES agendas(id),
    CONSTRAINT fk_agendamentos_paciente FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
    CONSTRAINT fk_agendamentos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_agendamentos_agenda (agenda_id)
);

CREATE TABLE fila_espera (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    especialidade_id INT NOT NULL,
    medico_id INT NULL,
    data_desejada DATE NOT NULL,
    data_limite DATE NULL,
    hora_inicio TIME NULL,
    hora_fim TIME NULL,
    aceita_outro_medico TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('aguardando', 'ofertado', 'agendado', 'cancelado', 'recusado', 'expirado', 'vencido') NOT NULL DEFAULT 'aguardando',
    prioridade_manual INT NOT NULL DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fila_paciente FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
    CONSTRAINT fk_fila_especialidade FOREIGN KEY (especialidade_id) REFERENCES especialidades(id),
    CONSTRAINT fk_fila_medico FOREIGN KEY (medico_id) REFERENCES medicos(id),
    INDEX idx_fila_status (status)
);

CREATE TABLE ofertas_vaga (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('fila_espera', 'antecipacao') NOT NULL DEFAULT 'fila_espera',
    fila_espera_id INT NULL,
    paciente_id INT NULL,
    agenda_id INT NOT NULL,
    agendamento_origem_id INT NULL,
    token VARCHAR(80) NOT NULL UNIQUE,
    status ENUM('pendente', 'aceita', 'recusada', 'expirada') NOT NULL DEFAULT 'pendente',
    expira_em DATETIME NOT NULL,
    respondida_em DATETIME NULL,
    mensagem_simulada TEXT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ofertas_fila FOREIGN KEY (fila_espera_id) REFERENCES fila_espera(id),
    CONSTRAINT fk_ofertas_paciente FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
    CONSTRAINT fk_ofertas_agendamento_origem FOREIGN KEY (agendamento_origem_id) REFERENCES agendamentos(id),
    CONSTRAINT fk_ofertas_agenda FOREIGN KEY (agenda_id) REFERENCES agendas(id),
    INDEX idx_ofertas_status (status)
);

CREATE TABLE logs_sistema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    acao VARCHAR(120) NOT NULL,
    descricao TEXT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_logs_criado_em (criado_em)
);

CREATE TABLE tentativas_acesso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(150) NOT NULL,
    tentativas INT NOT NULL DEFAULT 1,
    primeira_tentativa TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_tentativa TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    bloqueado_ate DATETIME NULL,
    UNIQUE KEY uq_tentativas_chave (chave)
);
