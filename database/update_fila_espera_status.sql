USE fila_inteligente;

ALTER TABLE fila_espera
    ADD COLUMN IF NOT EXISTS data_limite DATE NULL AFTER data_desejada;

ALTER TABLE fila_espera
    MODIFY status ENUM('aguardando', 'ofertado', 'agendado', 'cancelado', 'recusado', 'expirado', 'vencido')
    NOT NULL DEFAULT 'aguardando';

UPDATE fila_espera f
INNER JOIN ofertas_vaga o ON o.fila_espera_id = f.id
SET f.status = 'aguardando'
WHERE o.status = 'recusada';

UPDATE fila_espera f
INNER JOIN ofertas_vaga o ON o.fila_espera_id = f.id
SET f.status = 'aguardando'
WHERE o.status = 'expirada';

UPDATE fila_espera
SET status = 'vencido'
WHERE status = 'aguardando'
  AND data_limite IS NOT NULL
  AND data_limite < CURDATE();
