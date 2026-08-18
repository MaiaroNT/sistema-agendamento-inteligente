# Sistema Web de Fila Inteligente para Clinicas

MVP em PHP puro, MySQL, HTML5, CSS3, JavaScript e Bootstrap 5 para gerenciamento de agenda clinica, pacientes, medicos e fila de espera.

## Arquitetura

- `public/index.php`: front controller da aplicacao.
- `routes/web.php`: rotas HTTP do site publico e painel.
- `app/Core`: classes base de banco, roteador, controller e autenticacao.
- `app/Controllers`: regras de entrada das telas.
- `app/Models`: acesso ao banco via PDO.
- `app/Views`: telas PHP com layout base.
- `config/database.php`: configuracao do MySQL.
- `database/schema.sql`: criacao do banco e tabelas.
- `database/seed.sql`: dados iniciais para demonstracao.

## Modelo inicial do banco

O banco possui 11 tabelas:

- `usuarios`
- `pacientes`
- `medicos`
- `especialidades`
- `medico_especialidade`
- `unidades`
- `agendas`
- `agendamentos`
- `fila_espera`
- `ofertas_vaga`
- `logs_sistema`

Relacionamento muitos-para-muitos:

- `medicos` N:N `especialidades`, usando `medico_especialidade`.

## Perfis iniciais

- Administrador: gerencia todo o painel.
- Atendente: opera pacientes, agenda, cancelamentos e fila, sem gerenciar usuarios.
- Paciente/publico: consulta horários, solicita agendamento, busca suas consultas por CPF, cancela pelo site, entra na fila e responde ofertas.

## Como executar no XAMPP

1. Inicie Apache e MySQL no XAMPP.
2. Crie o banco executando `database/schema.sql` no phpMyAdmin ou cliente MySQL.
3. Insira os dados de demonstracao executando `database/seed.sql`.
4. Confira usuario e senha do MySQL em `config/database.php`.
5. Acesse `http://localhost/sistema-agendamento/public/`.

O arquivo `database/seed.sql` limpa as tabelas do projeto e cria um cenario pronto para apresentacao. Use apenas em ambiente de teste.

Se voce importou o banco antes dos modulos de reagendamento/cancelamento publico, execute tambem `database/update_reagendamento.sql`.

Login inicial:

- E-mail: `admin@filaclin.test`
- Senha: `123456`

Login de atendente:

- E-mail: `atendente@filaclin.test`
- Senha: `123456`

## Roteiro de demonstracao

Use este roteiro para apresentar o diferencial do sistema de forma objetiva.

1. Acesse o site publico em `/`.
2. Clique em `Ver horarios` e mostre a consulta publica de vagas disponiveis.
3. Solicite um agendamento e mostre a página `Minhas consultas`, com busca por CPF.
4. Cancele a consulta pelo site público e explique que a vaga volta para a agenda.
5. Abra `/login` e entre como administrador.
6. Acesse `Agenda` e mostre os cards de resumo e a tabela de horarios.
7. Clique em `Gerar horarios` e explique que o sistema cria a grade em lote por periodo, dias da semana e duracao.
8. Volte para `Agenda` e marque uma consulta em um horario disponivel.
9. Cancele uma consulta agendada para liberar uma vaga.
10. Acesse `Fila de espera`.
11. Selecione a vaga disponivel de Cardiologia do dia seguinte e clique em `Processar fila`.
12. Mostre que o sistema escolhe o paciente compativel considerando preferencial, ordem de entrada, medico, especialidade, data e horario.
13. Abra o link publico da oferta gerada.
14. Clique em `Aceitar vaga` para demonstrar o agendamento automatico pela fila.
15. Volte para `Agenda` e mostre a vaga agora como agendada.
16. Acesse `Relatorios > Consultas` e mostre os totais por status.
17. Acesse `Relatorios > Fila de espera` e mostre ofertas aceitas, recusadas e expiradas.
18. Clique em `Exportar CSV` em um dos relatorios.

## Cenario pronto no seed

O `seed.sql` cria:

- usuarios administrador e atendente;
- pacientes comuns e preferenciais;
- medicos com especialidades vinculadas;
- unidades de atendimento;
- horarios disponiveis, agendados, concluidos e cancelados;
- consultas de origem painel e fila;
- fila de espera com pacientes compativeis para demonstrar prioridade;
- historico de oferta aceita e recusada para os relatorios.

## Entrega atual

- Estrutura MVC simples criada.
- Conexao PDO configurada.
- Sistema de rotas simples criado.
- Layout base com Bootstrap 5.
- Site publico inicial.
- Login, logout, protecao de rotas e dashboard administrativo.
- Banco preparado para cadastros, agenda, fila inteligente, ofertas de vaga e relatorios.
- Cadastros administrativos de pacientes, medicos, especialidades, unidades e usuarios.
- Controle de permissao aplicado no cadastro de usuarios, exclusivo para administradores.
- Relacionamento M/N entre medicos e especialidades funcional no formulario de medicos.
- Modulo de agenda com criacao, edicao, listagem e exclusao de horarios.
- Marcacao de consultas em horarios disponiveis.
- Cancelamento de consultas liberando automaticamente a vaga na agenda.
- Fila inteligente com cadastro de entrada, processamento de vaga e geracao de oferta.
- Consulta publica de horarios disponiveis por data, medico e especialidade.
- Solicitacao publica de agendamento em vaga disponivel.
- Pagina publica para paciente entrar na fila de espera.
- Pagina publica para aceitar ou recusar uma oferta de vaga.
- Página pública `Minhas consultas` para paciente consultar e cancelar agendamento por CPF.
- Relatorio de consultas por periodo, medico, especialidade e status.
- Relatorio de fila de espera com aguardando, ofertas aceitas, recusadas e expiradas.
- Exportacao CSV dos relatorios filtrados.
- Finalizacao de consulta como concluida ou falta diretamente pela agenda.
- Agenda com criacao de horario unico e geracao em lote por periodo, dias da semana e duracao.
- Tela de agenda reorganizada com resumo por status e tabela mais compacta.
- Validacao de consistencia entre medico e especialidade em agenda e fila.
- Bloqueio de nova oferta enquanto ja houver oferta pendente para a mesma vaga.
- Reaproveitamento de paciente existente no fluxo publico quando CPF, e-mail ou telefone ja estiver cadastrado.
- Permissoes alinhadas aos perfis: atendente opera pacientes, agenda e fila; administrador gerencia cadastros estruturais, usuarios e relatorios.
- Cancelamento público de consulta por CPF, sem login de paciente.

## Proximas etapas recomendadas

- Adicionar logs de acoes importantes do sistema.
- Adicionar mascaras de CPF e telefone nos formularios.
- Simular envio de notificacao por e-mail exibindo historico de mensagens no painel.
