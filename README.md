# Sistema Web de Fila Inteligente para Clínicas

MVP em PHP puro, MySQL, HTML5, CSS3, JavaScript e Bootstrap 5 para gerenciamento de agenda clínica, pacientes, médicos e fila de espera.

## Objetivo do projeto

O sistema resolve o problema de horários ociosos em clínicas e consultórios. Quando uma consulta é cancelada, a vaga volta para a agenda e o sistema busca um paciente compatível na fila de espera ou uma consulta futura que possa ser antecipada.

O diferencial do MVP é a fila inteligente com prioridade por paciente preferencial, ordem de entrada, especialidade, médico e janela de atendimento solicitada pelo paciente. A oferta gerada possui prazo de resposta e pode ser aceita ou recusada pelo paciente em uma página pública.

## Requisitos do TCC atendidos

- Mais de 6 tabelas no banco de dados.
- Mais de 6 cadastros funcionais.
- Relacionamento muitos-para-muitos entre médicos e especialidades.
- Controle de acesso com administrador e atendente.
- Site público para agendamento, consulta por CPF, cancelamento e entrada na fila.
- Relatórios de consultas, fila de espera/ofertas e logs do sistema.
- MVP simples, funcional e apresentável.

## Arquitetura

- `public/index.php`: front controller da aplicação.
- `routes/web.php`: rotas HTTP do site público e painel.
- `app/Core`: classes base de banco, roteador, controller e autenticação.
- `app/Controllers`: regras de entrada das telas.
- `app/Models`: acesso ao banco via PDO.
- `app/Views`: telas PHP com layout base.
- `config/database.php`: configuração do MySQL.
- `database/schema.sql`: criação do banco e tabelas.
- `database/seed.sql`: dados iniciais para demonstração.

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
- Atendente: opera pacientes, agenda, cancelamentos e fila, sem gerenciar usuários.
- Paciente/público: consulta horários, solicita agendamento, busca suas consultas e fila por CPF, cancela pelo site, entra na fila e responde ofertas.

## Como executar no XAMPP

1. Inicie Apache e MySQL no XAMPP.
2. Crie o banco executando `database/schema.sql` no phpMyAdmin ou cliente MySQL.
3. Insira os dados de demonstração executando `database/seed.sql`.
4. Confira usuário e senha do MySQL em `config/database.php`.
5. Acesse `http://localhost/sistema-agendamento/public/`.

O arquivo `database/seed.sql` limpa as tabelas do projeto e cria um cenário pronto para apresentação. Use apenas em ambiente de teste.

Se você importou o banco antes dos módulos de reagendamento/cancelamento público, execute também `database/update_reagendamento.sql`.

Se você já possui uma base criada antes da separação dos status da fila, execute `database/update_fila_espera_status.sql`.

Se você já possui uma base criada antes da proteção contra força bruta no login e na consulta pública por CPF, execute também `database/update_rate_limit.sql`.

Se você já possui uma base criada antes dos índices de performance em agenda, fila, ofertas e logs, execute também `database/update_indices_performance.sql`.

Login inicial:

- E-mail: `admin@filaclin.test`
- Senha: `123456`

Login de atendente:

- E-mail: `atendente@filaclin.test`
- Senha: `123456`

## Configurar envio de e-mail pelo Gmail

O sistema funciona sem SMTP usando notificação simulada no painel. Para enviar e-mail real nas ofertas da fila:

1. Ative a verificação em duas etapas na conta Google.
2. Gere uma senha de app no Google para uso com SMTP.
3. Copie `config/mail.local.example.php` para `config/mail.local.php`.
4. Preencha `username`, `password`, `from_email` e mantenha `enabled` como `true`.
5. Não versionar `config/mail.local.php`; ele já está no `.gitignore`.

Configuração padrão usada:

- Host: `smtp.gmail.com`
- Porta: `465`
- Criptografia: `ssl`

## Modo debug (exibir erros na tela)

Por padrão o sistema roda com `debug = false`: qualquer exceção não tratada ou erro fatal mostra uma página genérica para quem está navegando, e o detalhe técnico fica registrado em `Logs` (`/relatorios/logs`) e no log de erro do PHP/Apache. Esse é o modo recomendado, inclusive em ambiente de apresentação/produção.

Para ver o erro completo do PHP na tela durante o desenvolvimento local:

1. Copie `config/app.local.example.php` para `config/app.local.php`.
2. Mantenha `debug` como `true`.
3. Não versionar `config/app.local.php`; ele já está no `.gitignore`.

Quando uma oferta de vaga for criada, o sistema tenta enviar o e-mail para o paciente. Se o envio falhar, a oferta continua válida e a falha fica registrada em `Logs`.

## Roteiro de demonstração

Use este roteiro para apresentar o diferencial do sistema de forma objetiva.

1. Acesse o site público em `/`.
2. Clique em `Marcar horário` e mostre a consulta pública de vagas disponíveis.
3. Solicite um agendamento e mostre a página `Minhas consultas`, com busca por CPF.
4. Cancele a consulta pelo site público e explique que a vaga volta para a agenda.
5. Abra `/login` e entre como administrador.
6. Acesse `Agenda` e mostre os cards de resumo e a tabela de horários.
7. Clique em `Gerar horários` e explique que o sistema cria a grade em lote por período, dias da semana e duração.
8. Volte para `Agenda` e marque uma consulta em um horário disponível.
9. Cancele uma consulta agendada para liberar uma vaga.
10. Explique que o sistema tenta chamar automaticamente um paciente da fila ou antecipar uma consulta futura compatível.
11. Acesse `Fila de espera` e mostre a chamada em andamento, o prazo de resposta e o link público da oferta.
12. Mostre que o sistema escolhe o paciente compatível considerando preferencial, ordem de entrada, médico, especialidade e janela de atendimento solicitada.
13. Abra o link público da oferta gerada.
14. Clique em `Aceitar vaga` para demonstrar o agendamento automático pela fila.
15. Volte para `Agenda` e mostre a vaga agora como agendada.
16. Demonstre também o botão `Chamar próximo` para processar manualmente uma vaga disponível, quando necessário.
17. Acesse `Relatórios > Consultas` e mostre os totais por status.
18. Acesse `Relatórios > Fila de espera` e mostre ofertas aceitas, recusadas e expiradas.
19. Acesse `Logs` e mostre o registro das ações executadas.
20. Clique em `Exportar CSV` em um dos relatórios.

## Checklist de testes

- Login como administrador.
- Login como atendente e validação das permissões reduzidas.
- Cadastro de paciente pelo painel.
- Geração de horários em lote.
- Agendamento pelo painel.
- Agendamento pelo site público.
- Consulta de agendamentos por CPF.
- Consulta pública por CPF exibindo agendamentos e solicitações na fila de espera.
- Cancelamento público de consulta e de entrada ativa na fila por CPF.
- Chamada automática da fila após cancelamento.
- Aceite de oferta pelo link público.
- Recusa de oferta pelo link público.
- Histórico de chamadas na fila.
- Relatórios de consultas, fila e logs.
- Exportação CSV.

## Cenário pronto no seed

O `seed.sql` cria:

- usuários administrador e atendente;
- pacientes comuns e preferenciais;
- médicos com especialidades vinculadas;
- unidades de atendimento;
- horários disponíveis, agendados, concluídos e cancelados;
- consultas de origem painel e fila;
- fila de espera com pacientes compatíveis para demonstrar prioridade;
- histórico de ofertas aceitas, recusadas e expiradas para os relatórios.

## Entrega atual

- Estrutura MVC simples criada.
- Conexão PDO configurada.
- Sistema de rotas simples criado.
- Layout base com Bootstrap 5.
- Site público inicial.
- Login, logout, proteção de rotas e dashboard administrativo.
- Banco preparado para cadastros, agenda, fila inteligente, ofertas de vaga e relatórios.
- Cadastros administrativos de pacientes, médicos, especialidades, unidades e usuários.
- Filtros de busca nos cadastros principais para localizar registros com mais agilidade.
- Controle de permissão aplicado no cadastro de usuários, exclusivo para administradores.
- Relacionamento M/N entre médicos e especialidades funcional no formulário de médicos.
- Módulo de agenda com criação, edição, listagem e exclusão de horários.
- Marcação de consultas em horários disponíveis.
- Cancelamento de consultas liberando automaticamente a vaga na agenda.
- Fila inteligente com cadastro de entrada, data inicial, data limite opcional, chamada automática após cancelamento, processamento manual opcional e geração de oferta dentro da janela desejada pelo paciente.
- Consulta pública de horários disponíveis por data, médico e especialidade.
- Solicitação pública de agendamento em vaga disponível.
- Página pública para paciente entrar na fila de espera.
- Página pública para aceitar ou recusar uma oferta de vaga.
- Página pública `Minhas consultas` para paciente consultar agendamentos, acompanhar fila de espera e cancelar consulta ou solicitação ativa por CPF.
- Relatório de consultas por período, médico, especialidade e status.
- Relatório de fila de espera com pacientes aguardando, ofertados, agendados, vencidos e ofertas aceitas, recusadas e expiradas. Recusas e expirações de oferta mantêm o paciente aguardando novas vagas compatíveis.
- Relatório de logs do sistema com ações administrativas e públicas relevantes.
- Exportação CSV dos relatórios filtrados.
- Finalização de consulta como concluída ou falta diretamente pela agenda.
- Agenda com criação de horário único e geração em lote por período, dias da semana e duração.
- Tela de agenda reorganizada com resumo por status e tabela mais compacta.
- Validação de consistência entre médico e especialidade em agenda e fila.
- Bloqueio de nova oferta enquanto já houver oferta pendente para a mesma vaga.
- Reaproveitamento de paciente existente no fluxo público quando CPF, e-mail ou telefone já estiver cadastrado.
- Permissões alinhadas aos perfis: atendente opera pacientes, agenda e fila; administrador gerencia cadastros estruturais, usuários e relatórios.
- Cancelamento público de consulta por CPF, sem login de paciente.

## Próximas etapas recomendadas

- Adicionar envio real de notificação por e-mail usando SMTP.
- Melhorar histórico de mensagens no painel para apoio à demonstração.
