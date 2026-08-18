<section class="hero hero-product">
    <div class="container">
        <div class="hero-content">
            <span class="badge hero-badge mb-3">FilaClin para clinicas e consultorios</span>
            <h1 class="display-5 fw-bold mb-3">Transforme cancelamentos em novas consultas agendadas</h1>
            <p class="lead mb-4">
                Um sistema web simples para organizar agenda, pacientes, medicos e fila de espera,
                ajudando a clinica a reduzir horarios vazios e melhorar a experiencia de atendimento.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-light btn-lg" href="<?= e(url('horarios')) ?>">Ver horarios disponiveis</a>
                <a class="btn btn-outline-light btn-lg" href="<?= e(url('entrar-fila')) ?>">Entrar na fila</a>
                <a class="btn btn-hero-muted btn-lg" href="<?= e(url('login')) ?>">Acessar painel</a>
            </div>
        </div>
    </div>
</section>

<main>
    <section class="landing-strip">
        <div class="container">
            <div class="row g-3 text-center">
                <div class="col-md-4">
                    <div class="metric-box">
                        <strong>Agenda centralizada</strong>
                        <span>Horarios, unidades, medicos e consultas no mesmo painel.</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric-box">
                        <strong>Fila inteligente</strong>
                        <span>Prioriza pacientes compativeis quando uma vaga e cancelada.</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric-box">
                        <strong>Atendimento online</strong>
                        <span>O paciente consulta vagas e acompanha ofertas pelo site publico.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">O problema</span>
                <h2>Horarios cancelados nao precisam virar prejuizo operacional</h2>
                <p>
                    Em muitas clinicas, cancelamentos de ultima hora deixam a equipe procurando pacientes
                    manualmente. O FilaClin organiza esse processo com criterios claros, historico e controle
                    de confirmacao.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-blue">Agenda</span>
                        <h3 class="h5">Horarios por medico</h3>
                        <p>Cadastre horarios individuais ou gere agendas em lote por periodo, dia da semana e duracao.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-green">Fila</span>
                        <h3 class="h5">Chamadas com prioridade</h3>
                        <p>Considere paciente preferencial, ordem de entrada, especialidade, medico, data e faixa de horario.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-amber">Publico</span>
                        <h3 class="h5">Paciente participa</h3>
                        <p>O paciente pode solicitar agendamento, entrar na fila e aceitar ou recusar uma oferta de vaga.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-rose">Gestao</span>
                        <h3 class="h5">Relatorios para decisao</h3>
                        <p>Acompanhe consultas por periodo, medico, especialidade e desempenho da fila de espera.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-band">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="section-kicker">Como funciona</span>
                    <h2 class="h3 mb-3">Da vaga cancelada ate a nova consulta em poucos passos</h2>
                    <p class="text-muted mb-4">
                        A equipe controla a agenda pelo painel administrativo. Quando uma consulta e cancelada,
                        o sistema encontra o proximo paciente compativel na fila e gera uma oferta pendente.
                    </p>
                    <a class="btn btn-primary" href="<?= e(url('horarios')) ?>">Consultar agenda publica</a>
                </div>
                <div class="col-lg-6">
                    <div class="process-list">
                        <div class="process-step">
                            <span>1</span>
                            <div>
                                <h3 class="h6">Paciente busca horario</h3>
                                <p>Se houver vaga, solicita agendamento. Se nao houver, entra na fila de espera.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <span>2</span>
                            <div>
                                <h3 class="h6">Clinica cancela uma consulta</h3>
                                <p>A vaga fica livre e pode ser processada pela equipe administrativa.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <span>3</span>
                            <div>
                                <h3 class="h6">Sistema gera a oferta</h3>
                                <p>O proximo paciente compativel recebe uma oportunidade para aceitar ou recusar.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <span>4</span>
                            <div>
                                <h3 class="h6">Agenda e atualizada</h3>
                                <p>Ao aceitar, a consulta e marcada automaticamente no horario liberado.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Para cada perfil</span>
                <h2>Uma experiencia simples para paciente, atendente e administrador</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <article class="audience-card h-100">
                        <h3 class="h5">Paciente</h3>
                        <p>Consulta horarios disponiveis, solicita agendamento, entra na fila e responde ofertas de vaga.</p>
                        <a href="<?= e(url('entrar-fila')) ?>">Entrar na fila</a>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="audience-card h-100">
                        <h3 class="h5">Atendente</h3>
                        <p>Cadastra pacientes, agenda consultas, cancela horarios e acompanha a fila de espera.</p>
                        <a href="<?= e(url('login')) ?>">Acessar painel</a>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="audience-card h-100">
                        <h3 class="h5">Administrador</h3>
                        <p>Gerencia usuarios, medicos, especialidades, unidades, relatorios e regras operacionais.</p>
                        <a href="<?= e(url('painel')) ?>">Ver painel</a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-panel">
                <div>
                    <span class="section-kicker text-white-50">MVP funcional</span>
                    <h2 class="h3 mb-2">Pronto para demonstrar uma clinica mais organizada</h2>
                    <p class="mb-0">
                        O FilaClin une site publico, painel administrativo, agenda, fila inteligente e relatorios
                        em uma solucao objetiva para apresentacao academica e uso demonstrativo.
                    </p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-light" href="<?= e(url('horarios')) ?>">Comecar pelo site</a>
                    <a class="btn btn-outline-light" href="<?= e(url('login')) ?>">Entrar como equipe</a>
                </div>
            </div>
        </div>
    </section>
</main>
