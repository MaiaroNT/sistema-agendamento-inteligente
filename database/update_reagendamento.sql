USE fila_inteligente;

SET @idx_comum_existe := (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'agendamentos'
      AND index_name = 'idx_agendamentos_agenda'
);

SET @sql := IF(
    @idx_comum_existe = 0,
    'CREATE INDEX idx_agendamentos_agenda ON agendamentos (agenda_id)',
    'SELECT "Indice idx_agendamentos_agenda ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_token_cancelamento_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'agendamentos'
      AND column_name = 'token_cancelamento'
);

SET @sql := IF(
    @col_token_cancelamento_existe = 0,
    'ALTER TABLE agendamentos ADD COLUMN token_cancelamento VARCHAR(80) NULL UNIQUE AFTER cancelado_em',
    'SELECT "Coluna token_cancelamento ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

UPDATE agendamentos
SET token_cancelamento = CONCAT('cancelamento-', id, '-', LOWER(REPLACE(UUID(), '-', '')))
WHERE token_cancelamento IS NULL
  AND status = 'agendado';

SET @col_unidade_bairro_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'unidades'
      AND column_name = 'bairro'
);

SET @sql := IF(
    @col_unidade_bairro_existe = 0,
    'ALTER TABLE unidades ADD COLUMN bairro VARCHAR(100) NULL AFTER endereco',
    'SELECT "Coluna bairro ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_unidade_cidade_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'unidades'
      AND column_name = 'cidade'
);

SET @sql := IF(
    @col_unidade_cidade_existe = 0,
    'ALTER TABLE unidades ADD COLUMN cidade VARCHAR(100) NULL AFTER bairro',
    'SELECT "Coluna cidade ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_unidade_telefone_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'unidades'
      AND column_name = 'telefone'
);

SET @sql := IF(
    @col_unidade_telefone_existe = 0,
    'ALTER TABLE unidades ADD COLUMN telefone VARCHAR(20) NULL AFTER cidade',
    'SELECT "Coluna telefone ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

UPDATE unidades
SET
    bairro = CASE
        WHEN bairro IS NOT NULL THEN bairro
        WHEN id = 1 THEN 'Centro'
        WHEN id = 2 THEN 'Zona Norte'
        WHEN id = 3 THEN 'Zona Sul'
        ELSE bairro
    END,
    cidade = CASE
        WHEN cidade IS NOT NULL THEN cidade
        ELSE 'Maringá'
    END,
    telefone = CASE
        WHEN telefone IS NOT NULL THEN telefone
        WHEN id = 1 THEN '(44) 3000-1000'
        WHEN id = 2 THEN '(44) 3000-2000'
        WHEN id = 3 THEN '(44) 3000-3000'
        ELSE telefone
    END;

SET @col_oferta_tipo_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'ofertas_vaga'
      AND column_name = 'tipo'
);

SET @sql := IF(
    @col_oferta_tipo_existe = 0,
    'ALTER TABLE ofertas_vaga ADD COLUMN tipo ENUM(''fila_espera'', ''antecipacao'') NOT NULL DEFAULT ''fila_espera'' AFTER id',
    'SELECT "Coluna tipo ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_oferta_paciente_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'ofertas_vaga'
      AND column_name = 'paciente_id'
);

SET @sql := IF(
    @col_oferta_paciente_existe = 0,
    'ALTER TABLE ofertas_vaga ADD COLUMN paciente_id INT NULL AFTER fila_espera_id',
    'SELECT "Coluna paciente_id ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_oferta_origem_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'ofertas_vaga'
      AND column_name = 'agendamento_origem_id'
);

SET @sql := IF(
    @col_oferta_origem_existe = 0,
    'ALTER TABLE ofertas_vaga ADD COLUMN agendamento_origem_id INT NULL AFTER agenda_id',
    'SELECT "Coluna agendamento_origem_id ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_oferta_mensagem_existe := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'ofertas_vaga'
      AND column_name = 'mensagem_simulada'
);

SET @sql := IF(
    @col_oferta_mensagem_existe = 0,
    'ALTER TABLE ofertas_vaga ADD COLUMN mensagem_simulada TEXT NULL AFTER respondida_em',
    'SELECT "Coluna mensagem_simulada ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

UPDATE ofertas_vaga o
INNER JOIN fila_espera f ON f.id = o.fila_espera_id
SET o.paciente_id = f.paciente_id
WHERE o.paciente_id IS NULL;

ALTER TABLE ofertas_vaga MODIFY fila_espera_id INT NULL;

SET @fk_ofertas_paciente_existe := (
    SELECT COUNT(*)
    FROM information_schema.table_constraints
    WHERE table_schema = DATABASE()
      AND table_name = 'ofertas_vaga'
      AND constraint_name = 'fk_ofertas_paciente'
);

SET @sql := IF(
    @fk_ofertas_paciente_existe = 0,
    'ALTER TABLE ofertas_vaga ADD CONSTRAINT fk_ofertas_paciente FOREIGN KEY (paciente_id) REFERENCES pacientes(id)',
    'SELECT "FK fk_ofertas_paciente ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @fk_ofertas_origem_existe := (
    SELECT COUNT(*)
    FROM information_schema.table_constraints
    WHERE table_schema = DATABASE()
      AND table_name = 'ofertas_vaga'
      AND constraint_name = 'fk_ofertas_agendamento_origem'
);

SET @sql := IF(
    @fk_ofertas_origem_existe = 0,
    'ALTER TABLE ofertas_vaga ADD CONSTRAINT fk_ofertas_agendamento_origem FOREIGN KEY (agendamento_origem_id) REFERENCES agendamentos(id)',
    'SELECT "FK fk_ofertas_agendamento_origem ja existe"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @idx_unico_existe := (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'agendamentos'
      AND index_name = 'agenda_id'
      AND non_unique = 0
);

SET @sql := IF(
    @idx_unico_existe > 0,
    'ALTER TABLE agendamentos DROP INDEX agenda_id',
    'SELECT "Indice UNIQUE agenda_id ja foi removido"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
