USE fila_inteligente;

SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM logs_sistema;
DELETE FROM ofertas_vaga;
DELETE FROM fila_espera;
DELETE FROM agendamentos;
DELETE FROM agendas;
DELETE FROM medico_especialidade;
DELETE FROM medicos;
DELETE FROM especialidades;
DELETE FROM unidades;
DELETE FROM pacientes;
DELETE FROM usuarios;

ALTER TABLE logs_sistema AUTO_INCREMENT = 1;
ALTER TABLE ofertas_vaga AUTO_INCREMENT = 1;
ALTER TABLE fila_espera AUTO_INCREMENT = 1;
ALTER TABLE agendamentos AUTO_INCREMENT = 1;
ALTER TABLE agendas AUTO_INCREMENT = 1;
ALTER TABLE medicos AUTO_INCREMENT = 1;
ALTER TABLE especialidades AUTO_INCREMENT = 1;
ALTER TABLE unidades AUTO_INCREMENT = 1;
ALTER TABLE pacientes AUTO_INCREMENT = 1;
ALTER TABLE usuarios AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO usuarios (id, nome, email, senha, perfil, status) VALUES
(1, 'Administrador', 'admin@filaclin.test', '$2y$12$GGmXCbwmWafBl668t9g8YuPvh2aC5h8fcn3RaohN6/cfA/yezG0Eq', 'administrador', 'ativo'),
(2, 'Atendente', 'atendente@filaclin.test', '$2y$12$GGmXCbwmWafBl668t9g8YuPvh2aC5h8fcn3RaohN6/cfA/yezG0Eq', 'atendente', 'ativo'),
(3, 'Atendente Recepcao', 'recepcao@filaclin.test', '$2y$12$GGmXCbwmWafBl668t9g8YuPvh2aC5h8fcn3RaohN6/cfA/yezG0Eq', 'atendente', 'ativo');

INSERT INTO pacientes (id, nome, cpf, email, telefone, data_nascimento, preferencial, observacoes) VALUES
(1, 'Maria Silva', '111.111.111-11', 'maria.silva@email.test', '(42) 99901-1001', '1958-03-14', 1, 'Sou paciente preferencial: idade acima de 60 anos.'),
(2, 'Joao Pereira', '222.222.222-22', 'joao.pereira@email.test', '(42) 99901-1002', '1992-09-21', 0, NULL),
(3, 'Ana Souza', '333.333.333-33', 'ana.souza@email.test', '(42) 99901-1003', '1984-01-10', 0, NULL),
(4, 'Fernanda Rocha', '444.444.444-44', 'fernanda.rocha@email.test', '(42) 99901-1004', '1978-07-02', 0, NULL),
(5, 'Roberto Alves', '555.555.555-55', 'roberto.alves@email.test', '(42) 99901-1005', '1964-11-30', 1, 'Sou paciente preferencial: mobilidade reduzida.'),
(6, 'Carla Nunes', '666.666.666-66', 'carla.nunes@email.test', '(42) 99901-1006', '1996-04-18', 0, NULL),
(7, 'Lucia Martins', '777.777.777-77', 'lucia.martins@email.test', '(42) 99901-1007', '1955-12-08', 1, 'Sou paciente preferencial: idade acima de 60 anos.'),
(8, 'Paulo Henrique', '888.888.888-88', 'paulo.henrique@email.test', '(42) 99901-1008', '1989-06-25', 0, NULL),
(9, 'Mariana Lopes', '999.999.999-99', 'mariana.lopes@email.test', '(42) 99901-1009', '1991-02-16', 0, NULL),
(10, 'Eduardo Campos', '101.101.101-10', 'eduardo.campos@email.test', '(42) 99901-1010', '1975-10-03', 0, NULL),
(11, 'Patricia Gomes', '102.102.102-11', 'patricia.gomes@email.test', '(42) 99901-1011', '1981-05-19', 0, NULL),
(12, 'Gustavo Ribeiro', '103.103.103-12', 'gustavo.ribeiro@email.test', '(42) 99901-1012', '2001-01-28', 0, NULL),
(13, 'Sonia Almeida', '104.104.104-13', 'sonia.almeida@email.test', '(42) 99901-1013', '1960-08-09', 1, 'Sou paciente preferencial: idade acima de 60 anos.'),
(14, 'Ricardo Teixeira', '105.105.105-14', 'ricardo.teixeira@email.test', '(42) 99901-1014', '1987-11-11', 0, NULL),
(15, 'Juliana Moraes', '106.106.106-15', 'juliana.moraes@email.test', '(42) 99901-1015', '1994-04-04', 0, NULL),
(16, 'Bruno Carvalho', '107.107.107-16', 'bruno.carvalho@email.test', '(42) 99901-1016', '1980-09-30', 0, NULL),
(17, 'Camila Ferreira', '108.108.108-17', 'camila.ferreira@email.test', '(42) 99901-1017', '1998-03-23', 0, NULL),
(18, 'Nelson Araujo', '109.109.109-18', 'nelson.araujo@email.test', '(42) 99901-1018', '1952-06-02', 1, 'Sou paciente preferencial: idade acima de 60 anos.'),
(19, 'Aline Barbosa', '110.110.110-19', 'aline.barbosa@email.test', '(42) 99901-1019', '1990-12-12', 0, NULL),
(20, 'Marcelo Dias', '112.112.112-20', 'marcelo.dias@email.test', '(42) 99901-1020', '1972-07-17', 0, NULL),
(21, 'Renata Castro', '113.113.113-21', 'renata.castro@email.test', '(42) 99901-1021', '1986-05-06', 0, NULL),
(22, 'Felipe Andrade', '114.114.114-22', 'felipe.andrade@email.test', '(42) 99901-1022', '1999-10-27', 0, NULL),
(23, 'Teresa Batista', '115.115.115-23', 'teresa.batista@email.test', '(42) 99901-1023', '1959-09-01', 1, 'Sou paciente preferencial: idade acima de 60 anos.'),
(24, 'Andreia Correia', '116.116.116-24', 'andreia.correia@email.test', '(42) 99901-1024', '1983-02-22', 0, NULL),
(25, 'Vitor Martins', '117.117.117-25', 'vitor.martins@email.test', '(42) 99901-1025', '1995-08-14', 0, NULL),
(26, 'Elaine Costa', '118.118.118-26', 'elaine.costa@email.test', '(42) 99901-1026', '1979-01-05', 0, NULL),
(27, 'Samuel Rocha', '119.119.119-27', 'samuel.rocha@email.test', '(42) 99901-1027', '1988-06-06', 0, NULL),
(28, 'Cristina Lima', '120.120.120-28', 'cristina.lima@email.test', '(42) 99901-1028', '1962-03-12', 1, 'Sou paciente preferencial: idade acima de 60 anos.'),
(29, 'Diego Nascimento', '121.121.121-29', 'diego.nascimento@email.test', '(42) 99901-1029', '1993-11-07', 0, NULL),
(30, 'Monica Vieira', '122.122.122-30', 'monica.vieira@email.test', '(42) 99901-1030', '1976-04-29', 0, NULL),
(31, 'Leandro Ramos', '123.123.123-31', 'leandro.ramos@email.test', '(42) 99901-1031', '1982-07-24', 0, NULL),
(32, 'Bianca Moreira', '124.124.124-32', 'bianca.moreira@email.test', '(42) 99901-1032', '1997-12-03', 0, NULL),
(33, 'Otavio Neves', '125.125.125-33', 'otavio.neves@email.test', '(42) 99901-1033', '1961-02-18', 1, 'Sou paciente preferencial: idade acima de 60 anos.'),
(34, 'Laura Cunha', '126.126.126-34', 'laura.cunha@email.test', '(42) 99901-1034', '1991-09-13', 0, NULL),
(35, 'Henrique Melo', '127.127.127-35', 'henrique.melo@email.test', '(42) 99901-1035', '1985-05-26', 0, NULL),
(36, 'Isabela Freitas', '128.128.128-36', 'isabela.freitas@email.test', '(42) 99901-1036', '2000-10-15', 0, NULL);

INSERT INTO especialidades (id, nome, descricao, status) VALUES
(1, 'Cardiologia', 'Atendimento clinico cardiologico.', 'ativo'),
(2, 'Dermatologia', 'Consultas dermatologicas e avaliacao de pele.', 'ativo'),
(3, 'Ortopedia', 'Atendimento ortopedico geral.', 'ativo'),
(4, 'Clinica Geral', 'Atendimento clinico de baixa complexidade.', 'ativo'),
(5, 'Pediatria', 'Atendimento infantil e acompanhamento preventivo.', 'ativo'),
(6, 'Ginecologia', 'Consultas ginecologicas de rotina.', 'ativo'),
(7, 'Neurologia', 'Avaliacao neurologica ambulatorial.', 'ativo'),
(8, 'Oftalmologia', 'Consultas oftalmologicas e exames basicos.', 'ativo');

INSERT INTO medicos (id, nome, crm, email, telefone, status) VALUES
(1, 'Dra. Beatriz Lima', 'CRM-PR 123456', 'beatriz.lima@filaclin.test', '(42) 3300-1001', 'ativo'),
(2, 'Dr. Carlos Mendes', 'CRM-PR 654321', 'carlos.mendes@filaclin.test', '(42) 3300-1002', 'ativo'),
(3, 'Dra. Helena Costa', 'CRM-PR 111222', 'helena.costa@filaclin.test', '(42) 3300-1003', 'ativo'),
(4, 'Dr. Rafael Moreira', 'CRM-PR 333444', 'rafael.moreira@filaclin.test', '(42) 3300-1004', 'ativo'),
(5, 'Dra. Marina Torres', 'CRM-PR 555666', 'marina.torres@filaclin.test', '(42) 3300-1005', 'ativo'),
(6, 'Dr. Luis Henrique', 'CRM-PR 777888', 'luis.henrique@filaclin.test', '(42) 3300-1006', 'ativo'),
(7, 'Dra. Camila Azevedo', 'CRM-PR 999000', 'camila.azevedo@filaclin.test', '(42) 3300-1007', 'ativo'),
(8, 'Dr. Felipe Santos', 'CRM-PR 246810', 'felipe.santos@filaclin.test', '(42) 3300-1008', 'ativo');

INSERT INTO medico_especialidade (medico_id, especialidade_id) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 3),
(3, 2),
(3, 4),
(4, 4),
(4, 5),
(5, 6),
(6, 7),
(7, 8),
(8, 3);

INSERT INTO unidades (id, nome, sala, endereco, bairro, cidade, telefone, status) VALUES
(1, 'FilaClin Centro', 'Salas 101 a 104', 'Rua XV de Novembro, 120', 'Centro', 'Ponta Grossa', '(42) 3220-1000', 'ativo'),
(2, 'FilaClin Nova Russia', 'Salas 12 e 13', 'Avenida Ernesto Vilela, 850', 'Nova Russia', 'Ponta Grossa', '(42) 3220-2000', 'ativo'),
(3, 'FilaClin Oficinas', 'Sala 7', 'Rua Visconde de Maua, 410', 'Oficinas', 'Ponta Grossa', '(42) 3220-3000', 'ativo'),
(4, 'FilaClin Uvaranas', 'Bloco B', 'Avenida General Carlos Cavalcanti, 1850', 'Uvaranas', 'Ponta Grossa', '(42) 3220-4000', 'ativo');

DELIMITER $$

DROP PROCEDURE IF EXISTS gerar_horarios_demo $$
CREATE PROCEDURE gerar_horarios_demo(
    IN p_medico_id INT,
    IN p_especialidade_id INT,
    IN p_unidade_id INT,
    IN p_data DATE,
    IN p_inicio TIME,
    IN p_fim TIME,
    IN p_intervalo_minutos INT
)
BEGIN
    DECLARE v_inicio TIME;
    DECLARE v_fim TIME;

    SET v_inicio = p_inicio;

    WHILE v_inicio < p_fim DO
        SET v_fim = ADDTIME(v_inicio, SEC_TO_TIME(p_intervalo_minutos * 60));

        INSERT IGNORE INTO agendas
            (medico_id, especialidade_id, unidade_id, data_consulta, hora_inicio, hora_fim, status)
        VALUES
            (p_medico_id, p_especialidade_id, p_unidade_id, p_data, v_inicio, v_fim, 'disponivel');

        SET v_inicio = v_fim;
    END WHILE;
END $$

DROP PROCEDURE IF EXISTS gerar_agendas_demo $$
CREATE PROCEDURE gerar_agendas_demo()
BEGIN
    DECLARE v_data DATE;
    DECLARE v_dia_semana INT;

    SET v_data = '2026-06-14';

    WHILE v_data <= '2026-12-25' DO
        SET v_dia_semana = WEEKDAY(v_data);

        IF v_data = '2026-06-14' THEN
            CALL gerar_horarios_demo(3, 4, 1, v_data, '08:00:00', '12:00:00', 30);
            CALL gerar_horarios_demo(1, 1, 1, v_data, '09:00:00', '11:00:00', 30);
        END IF;

        IF v_dia_semana BETWEEN 0 AND 4 THEN
            CALL gerar_horarios_demo(3, 4, 1, v_data, '08:00:00', '12:00:00', 30);

            IF v_dia_semana IN (0, 2, 4) THEN
                CALL gerar_horarios_demo(1, 1, 1, v_data, '08:00:00', '12:00:00', 30);
                CALL gerar_horarios_demo(2, 1, 2, v_data, '14:00:00', '18:00:00', 60);
                CALL gerar_horarios_demo(3, 2, 1, v_data, '13:00:00', '17:00:00', 30);
                CALL gerar_horarios_demo(7, 8, 4, v_data, '08:00:00', '12:00:00', 30);
                CALL gerar_horarios_demo(8, 3, 3, v_data, '08:00:00', '12:00:00', 60);
            END IF;

            IF v_dia_semana IN (1, 3) THEN
                CALL gerar_horarios_demo(1, 2, 1, v_data, '14:00:00', '17:00:00', 30);
                CALL gerar_horarios_demo(2, 3, 2, v_data, '08:00:00', '12:00:00', 60);
                CALL gerar_horarios_demo(4, 4, 3, v_data, '14:00:00', '17:00:00', 30);
                CALL gerar_horarios_demo(7, 8, 4, v_data, '13:00:00', '16:00:00', 30);
                CALL gerar_horarios_demo(8, 3, 3, v_data, '14:00:00', '18:00:00', 60);
            END IF;

            CALL gerar_horarios_demo(4, 5, 3, v_data, '09:00:00', '12:00:00', 30);

            IF v_dia_semana IN (0, 2) THEN
                CALL gerar_horarios_demo(5, 6, 2, v_data, '08:00:00', '12:00:00', 30);
            END IF;

            IF v_dia_semana IN (1, 3) THEN
                CALL gerar_horarios_demo(5, 6, 2, v_data, '13:00:00', '17:00:00', 30);
                CALL gerar_horarios_demo(6, 7, 4, v_data, '09:00:00', '12:00:00', 60);
            END IF;

            IF v_dia_semana IN (2, 4) THEN
                CALL gerar_horarios_demo(6, 7, 4, v_data, '14:00:00', '17:00:00', 60);
            END IF;
        END IF;

        IF v_dia_semana = 5 THEN
            CALL gerar_horarios_demo(3, 4, 1, v_data, '08:00:00', '12:00:00', 30);
            CALL gerar_horarios_demo(7, 8, 4, v_data, '08:00:00', '12:00:00', 30);
        END IF;

        SET v_data = DATE_ADD(v_data, INTERVAL 1 DAY);
    END WHILE;
END $$

DELIMITER ;

CALL gerar_agendas_demo();

DROP PROCEDURE IF EXISTS gerar_agendas_demo;
DROP PROCEDURE IF EXISTS gerar_horarios_demo;

UPDATE agendas
SET status = 'cancelado'
WHERE MOD(id, 43) = 0;

UPDATE agendas
SET status = 'agendado'
WHERE status = 'disponivel'
  AND (MOD(id, 4) = 0 OR MOD(id, 7) = 0 OR MOD(id, 13) = 0);

INSERT INTO agendamentos
    (agenda_id, paciente_id, usuario_id, origem, status, observacoes, cancelado_em, token_cancelamento)
SELECT
    ag.id,
    ((ag.id - 1) MOD 36) + 1,
    CASE WHEN MOD(ag.id, 3) = 0 THEN 2 ELSE 1 END,
    CASE WHEN MOD(ag.id, 5) = 0 THEN 'site' ELSE 'painel' END,
    'agendado',
    'Consulta de demonstracao criada pelo seed.',
    NULL,
    CONCAT('cancelamento-demo-', ag.id)
FROM agendas ag
WHERE ag.status = 'agendado';

INSERT INTO fila_espera
    (id, paciente_id, especialidade_id, medico_id, data_desejada, data_limite, hora_inicio, hora_fim, aceita_outro_medico, status, prioridade_manual)
VALUES
(1, 1, 1, 1, '2026-06-15', '2026-06-30', NULL, NULL, 1, 'aguardando', 0),
(2, 5, 1, 1, '2026-06-15', '2026-07-10', NULL, NULL, 1, 'aguardando', 0),
(3, 7, 4, NULL, '2026-06-16', NULL, NULL, NULL, 1, 'aguardando', 0),
(4, 13, 3, 2, '2026-06-17', '2026-07-05', NULL, NULL, 1, 'aguardando', 0),
(5, 18, 8, 7, '2026-06-18', '2026-07-18', NULL, NULL, 0, 'aguardando', 0),
(6, 23, 6, 5, '2026-06-19', NULL, NULL, NULL, 1, 'aguardando', 0),
(7, 28, 7, 6, '2026-06-22', '2026-07-22', NULL, NULL, 1, 'aguardando', 0),
(8, 33, 2, 1, '2026-06-23', '2026-07-15', NULL, NULL, 1, 'aguardando', 0),
(9, 2, 5, 4, '2026-06-24', NULL, NULL, NULL, 1, 'aguardando', 0),
(10, 3, 1, NULL, '2026-06-25', '2026-07-25', NULL, NULL, 1, 'aguardando', 0),
(11, 4, 2, NULL, '2026-06-26', '2026-07-26', NULL, NULL, 1, 'aguardando', 0),
(12, 6, 3, 8, '2026-06-29', NULL, NULL, NULL, 1, 'aguardando', 0),
(13, 8, 4, 3, '2026-06-30', '2026-07-30', NULL, NULL, 1, 'aguardando', 0),
(14, 9, 8, NULL, '2026-07-01', '2026-07-01', NULL, NULL, 1, 'aguardando', 0),
(15, 10, 1, 2, '2026-07-02', '2026-07-20', NULL, NULL, 1, 'ofertado', 0),
(16, 11, 4, 3, '2026-07-03', '2026-07-31', NULL, NULL, 1, 'agendado', 0),
(17, 12, 6, 5, '2026-07-06', '2026-08-06', NULL, NULL, 1, 'aguardando', 0),
(18, 14, 7, NULL, '2026-07-07', NULL, NULL, NULL, 1, 'aguardando', 0);

SELECT id INTO @agenda_oferta_pendente
FROM agendas
WHERE status = 'disponivel'
  AND especialidade_id = 1
  AND data_consulta >= '2026-07-02'
ORDER BY data_consulta, hora_inicio
LIMIT 1;

SELECT id INTO @agenda_oferta_aceita
FROM agendas
WHERE status = 'agendado'
  AND especialidade_id = 4
  AND data_consulta >= '2026-07-03'
ORDER BY data_consulta, hora_inicio
LIMIT 1;

SELECT id INTO @agenda_oferta_recusada
FROM agendas
WHERE status = 'disponivel'
  AND especialidade_id = 6
  AND data_consulta >= '2026-07-06'
ORDER BY data_consulta, hora_inicio
LIMIT 1;

SELECT id INTO @agenda_oferta_expirada
FROM agendas
WHERE status = 'disponivel'
  AND especialidade_id = 8
  AND data_consulta >= '2026-07-01'
ORDER BY data_consulta, hora_inicio
LIMIT 1;

INSERT INTO ofertas_vaga
    (tipo, fila_espera_id, paciente_id, agenda_id, agendamento_origem_id, token, status, expira_em, respondida_em, mensagem_simulada)
VALUES
('fila_espera', 15, 10, @agenda_oferta_pendente, NULL, 'oferta-demo-pendente', 'pendente', DATE_ADD(NOW(), INTERVAL 15 MINUTE), NULL, 'Oferta pendente para demonstracao do prazo de resposta.'),
('fila_espera', 16, 11, @agenda_oferta_aceita, NULL, 'oferta-demo-aceita', 'aceita', DATE_ADD(NOW(), INTERVAL 15 MINUTE), NOW(), 'Oferta aceita pela fila de espera.'),
('fila_espera', 17, 12, @agenda_oferta_recusada, NULL, 'oferta-demo-recusada', 'recusada', DATE_ADD(NOW(), INTERVAL 15 MINUTE), NOW(), 'Oferta recusada pela fila de espera.'),
('fila_espera', 14, 9, @agenda_oferta_expirada, NULL, 'oferta-demo-expirada', 'expirada', DATE_SUB(NOW(), INTERVAL 5 MINUTE), NULL, 'Oferta expirada por falta de resposta.');

UPDATE fila_espera SET status = 'aguardando' WHERE id IN (14, 17);

INSERT INTO logs_sistema (usuario_id, acao, descricao, criado_em) VALUES
(1, 'login', 'Administrador acessou o painel administrativo.', NOW()),
(2, 'agenda_gerada', 'Agenda demonstrativa gerada de 14/06/2026 ate 25/12/2026.', NOW()),
(2, 'fila_processada', 'Sistema criou ofertas ficticias para demonstracao da fila inteligente.', NOW()),
(NULL, 'email_oferta_enviado', 'E-mail de oferta demonstrativo registrado para teste de fluxo.', NOW());
