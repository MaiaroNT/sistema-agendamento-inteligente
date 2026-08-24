USE fila_inteligente;

ALTER TABLE agendas
    ADD INDEX idx_agendas_status_data (status, data_consulta);

ALTER TABLE fila_espera
    ADD INDEX idx_fila_status (status);

ALTER TABLE ofertas_vaga
    ADD INDEX idx_ofertas_status (status);

ALTER TABLE logs_sistema
    ADD INDEX idx_logs_criado_em (criado_em);
