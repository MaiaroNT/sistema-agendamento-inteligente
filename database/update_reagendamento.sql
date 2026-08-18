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
