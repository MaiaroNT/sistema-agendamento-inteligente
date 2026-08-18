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
(2, 'Atendente', 'atendente@filaclin.test', '$2y$12$GGmXCbwmWafBl668t9g8YuPvh2aC5h8fcn3RaohN6/cfA/yezG0Eq', 'atendente', 'ativo');

INSERT INTO pacientes (id, nome, cpf, email, telefone, data_nascimento, preferencial, observacoes) VALUES
(1, 'Maria Silva', '111.111.111-11', 'maria@email.test', '(11) 90000-0001', '1958-03-14', 1, 'Paciente preferencial.'),
(2, 'Joao Pereira', '222.222.222-22', 'joao@email.test', '(11) 90000-0002', '1992-09-21', 0, NULL),
(3, 'Ana Souza', '333.333.333-33', 'ana@email.test', '(11) 90000-0003', '1984-01-10', 0, NULL),
(4, 'Fernanda Rocha', '444.444.444-44', 'fernanda@email.test', '(11) 90000-0004', '1978-07-02', 0, NULL),
(5, 'Roberto Alves', '555.555.555-55', 'roberto@email.test', '(11) 90000-0005', '1964-11-30', 1, 'Paciente preferencial.'),
(6, 'Carla Nunes', '666.666.666-66', 'carla@email.test', '(11) 90000-0006', '1996-04-18', 0, NULL);

INSERT INTO especialidades (id, nome, descricao) VALUES
(1, 'Cardiologia', 'Atendimento clinico cardiologico.'),
(2, 'Dermatologia', 'Consultas dermatologicas.'),
(3, 'Ortopedia', 'Atendimento ortopedico geral.'),
(4, 'Clinica Geral', 'Atendimento clinico de baixa complexidade.');

INSERT INTO medicos (id, nome, crm, email, telefone) VALUES
(1, 'Dra. Beatriz Lima', 'CRM-SP 123456', 'beatriz@clinica.test', '(11) 3000-1001'),
(2, 'Dr. Carlos Mendes', 'CRM-SP 654321', 'carlos@clinica.test', '(11) 3000-1002'),
(3, 'Dra. Helena Costa', 'CRM-SP 111222', 'helena@clinica.test', '(11) 3000-1003');

INSERT INTO medico_especialidade (medico_id, especialidade_id) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 3),
(3, 2),
(3, 4);

INSERT INTO unidades (id, nome, sala, endereco, bairro, cidade, telefone) VALUES
(1, 'Clínica FilaClin Centro', 'Sala 101', 'Rua Principal, 100', 'Centro', 'Maringá', '(44) 3000-1000'),
(2, 'Clínica FilaClin Norte', 'Sala 12', 'Avenida Norte, 500', 'Zona Norte', 'Maringá', '(44) 3000-2000'),
(3, 'Clínica FilaClin Sul', 'Sala 7', 'Rua das Flores, 250', 'Zona Sul', 'Maringá', '(44) 3000-3000');

INSERT INTO agendas (id, medico_id, especialidade_id, unidade_id, data_consulta, hora_inicio, hora_fim, status) VALUES
(1, 1, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', '09:30:00', 'agendado'),
(2, 1, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:30:00', '10:00:00', 'disponivel'),
(3, 1, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', '10:30:00', 'disponivel'),
(4, 1, 2, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', '11:30:00', 'agendado'),
(5, 2, 3, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', '14:30:00', 'disponivel'),
(6, 2, 1, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '15:00:00', '15:30:00', 'agendado'),
(7, 3, 4, 3, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '08:00:00', '08:30:00', 'disponivel'),
(8, 3, 2, 3, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00:00', '09:30:00', 'disponivel'),
(9, 1, 1, 1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '10:00:00', '10:30:00', 'concluido'),
(10, 2, 3, 2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '16:00:00', '16:30:00', 'concluido'),
(11, 3, 4, 3, DATE_SUB(CURDATE(), INTERVAL 2 DAY), '08:30:00', '09:00:00', 'cancelado');

INSERT INTO agendamentos (agenda_id, paciente_id, usuario_id, origem, status, observacoes, cancelado_em, token_cancelamento) VALUES
(1, 1, 1, 'painel', 'agendado', 'Consulta inicial para demonstracao.', NULL, 'cancelamento-demo-maria'),
(4, 4, 2, 'painel', 'agendado', 'Consulta dermatologica agendada pela atendente.', NULL, 'cancelamento-demo-fernanda'),
(6, 4, NULL, 'fila', 'agendado', 'Agendamento confirmado por oferta da fila de espera.', NULL, 'cancelamento-demo-carla-fila'),
(9, 2, 1, 'painel', 'concluido', 'Consulta concluida para demonstracao de relatorio.', NULL, NULL),
(10, 3, 2, 'painel', 'faltou', 'Paciente nao compareceu.', NULL, NULL),
(11, 6, 2, 'painel', 'cancelado', 'Cancelamento usado para demonstracao de historico.', NOW(), NULL);

INSERT INTO fila_espera (id, paciente_id, especialidade_id, medico_id, data_desejada, hora_inicio, hora_fim, aceita_outro_medico, status, prioridade_manual) VALUES
(1, 5, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), NULL, NULL, 1, 'aguardando', 0),
(2, 2, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), NULL, NULL, 1, 'aguardando', 0),
(3, 3, 1, NULL, DATE_ADD(CURDATE(), INTERVAL 1 DAY), NULL, NULL, 1, 'aguardando', 0),
(4, 6, 3, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), NULL, NULL, 0, 'cancelado', 0),
(5, 4, 1, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), NULL, NULL, 1, 'agendado', 0);

INSERT INTO ofertas_vaga (tipo, fila_espera_id, paciente_id, agenda_id, agendamento_origem_id, token, status, expira_em, respondida_em, mensagem_simulada) VALUES
('fila_espera', 5, 4, 6, NULL, 'oferta-demo-aceita', 'aceita', DATE_ADD(NOW(), INTERVAL 15 MINUTE), NOW(), 'Oferta de demonstracao aceita pela fila de espera.'),
('fila_espera', 4, 6, 5, NULL, 'oferta-demo-recusada', 'recusada', DATE_ADD(NOW(), INTERVAL 15 MINUTE), NOW(), 'Oferta de demonstracao recusada pela fila de espera.');
