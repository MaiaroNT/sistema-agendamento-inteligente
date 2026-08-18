<?php
$whatsappUrl = 'https://wa.me/554299147057?text=' . rawurlencode('Olá! Tenho interesse em aderir ao FilaClin para organizar a agenda da minha clínica.');
?>

<section class="hero hero-product">
    <div class="container">
        <div class="hero-content">
            <span class="badge hero-badge mb-3">FilaClin para clínicas e consultórios</span>
            <h1 class="display-5 fw-bold mb-3">Agenda médica organizada, automatizada e com menos horários perdidos</h1>
            <p class="lead mb-4">
                O FilaClin ajuda clínicas e consultórios a gerenciar consultas, pacientes, médicos e fila de espera
                em uma plataforma simples, moderna e pronta para a rotina do atendimento.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-light btn-lg" href="<?= e(url('horarios')) ?>">Marcar horário</a>
                <a class="btn btn-outline-light btn-lg" href="<?= e(url('minhas-consultas')) ?>">Minhas consultas</a>
                <a class="btn btn-hero-muted btn-lg" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">Falar no WhatsApp</a>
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
                        <span>Horários, unidades, médicos e consultas no mesmo painel.</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric-box">
                        <strong>Menos vagas ociosas</strong>
                        <span>Cancelamentos podem acionar pacientes compatíveis na fila.</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric-box">
                        <strong>Paciente com autonomia</strong>
                        <span>Agendamento, consulta por CPF e cancelamento pelo site.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Organização para sua clínica</span>
                <h2>Controle a agenda sem depender de planilhas e confirmações manuais</h2>
                <p>
                    O FilaClin foi pensado para tornar a rotina mais clara: a equipe acompanha a agenda,
                    o paciente encontra horários pelo site e a fila inteligente ajuda a preencher vagas liberadas.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-blue">Agenda</span>
                        <h3 class="h5">Horários por médico</h3>
                        <p>Cadastre horários individuais ou gere agendas em lote por período, dia da semana e duração.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-green">Fila</span>
                        <h3 class="h5">Fila de espera inteligente</h3>
                        <p>Priorize pacientes compatíveis considerando especialidade, médico, data, horário e preferência.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-amber">Paciente</span>
                        <h3 class="h5">Autoatendimento</h3>
                        <p>O paciente consulta horários, acompanha agendamentos por CPF e cancela sem acessar o painel.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6">
                    <article class="feature-card h-100">
                        <span class="feature-tag bg-soft-rose">Gestão</span>
                        <h3 class="h5">Relatórios úteis</h3>
                        <p>Acompanhe consultas por período, médico, especialidade e desempenho da fila de espera.</p>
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
                    <h2 class="h3 mb-3">Da vaga cancelada até a nova consulta em poucos passos</h2>
                    <p class="text-muted mb-4">
                        Quando uma consulta é cancelada, a vaga volta para a agenda. A equipe pode processar a fila
                        e o sistema identifica o próximo paciente compatível para receber a oferta.
                    </p>
                    <a class="btn btn-primary" href="<?= e(url('horarios')) ?>">Consultar agenda</a>
                </div>
                <div class="col-lg-6">
                    <div class="process-list">
                        <div class="process-step">
                            <span>1</span>
                            <div>
                                <h3 class="h6">Paciente busca horário</h3>
                                <p>Se houver vaga, solicita agendamento pelo site. Se não houver, entra na fila de espera.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <span>2</span>
                            <div>
                                <h3 class="h6">Consulta é cancelada</h3>
                                <p>A vaga volta para a agenda e pode ser reaproveitada pela equipe.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <span>3</span>
                            <div>
                                <h3 class="h6">Sistema gera a oferta</h3>
                                <p>O próximo paciente compatível recebe a oportunidade de aceitar ou recusar.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <span>4</span>
                            <div>
                                <h3 class="h6">Agenda é atualizada</h3>
                                <p>Ao aceitar, a consulta é marcada automaticamente no horário liberado.</p>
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
                <span class="section-kicker">Por que aderir</span>
                <h2>Mais previsibilidade para a equipe e mais praticidade para o paciente</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <article class="audience-card h-100">
                        <h3 class="h5">Para pacientes</h3>
                        <p>Marcação de consulta pelo site, consulta por CPF e cancelamento sem precisar ligar para a clínica.</p>
                        <a href="<?= e(url('horarios')) ?>">Marcar horário</a>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="audience-card h-100">
                        <h3 class="h5">Para atendentes</h3>
                        <p>Rotina mais simples para cadastrar pacientes, criar agendas, cancelar consultas e processar a fila.</p>
                        <a href="<?= e(url('login')) ?>">Acessar painel</a>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="audience-card h-100">
                        <h3 class="h5">Para gestores</h3>
                        <p>Relatórios para acompanhar consultas, cancelamentos, ocupação da agenda e desempenho da fila.</p>
                        <a href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">Solicitar contato</a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-panel">
                <div>
                    <h2 class="h3 mb-2">Pronto para ter sua agenda melhor organizada e automatizada</h2>
                    <p class="mb-0">
                        O FilaClin une site, painel administrativo, agenda, fila inteligente e relatórios
                        em uma solução objetiva para sua clínica e consultório.
                    </p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-light" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">Falar no WhatsApp</a>
                    <a class="btn btn-outline-light" href="<?= e(url('horarios')) ?>">Conhecer agenda</a>
                </div>
            </div>
        </div>
    </section>
</main>

<a class="whatsapp-floating" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">
    <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
        <path d="M12 2.5A9.4 9.4 0 0 0 4 16.8L3 21l4.3-1a9.5 9.5 0 1 0 4.7-17.5Zm0 1.8a7.7 7.7 0 0 1 6.5 11.8 7.6 7.6 0 0 1-9.7 2.2l-.3-.2-2.8.7.7-2.7-.2-.3A7.7 7.7 0 0 1 12 4.3Zm-3.2 3.8c-.2 0-.5.1-.7.4-.2.3-.9.9-.9 2.2 0 1.3.9 2.5 1.1 2.7.1.2 1.8 2.9 4.5 3.9 2.2.9 2.7.7 3.2.6.5-.1 1.6-.7 1.8-1.3.2-.6.2-1.2.2-1.3-.1-.1-.2-.2-.5-.4l-1.7-.8c-.3-.1-.5-.1-.7.2-.2.3-.7.8-.9 1-.2.2-.3.2-.6.1-.3-.1-1.1-.4-2.1-1.3-.8-.7-1.3-1.5-1.5-1.8-.2-.3 0-.4.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2.1-.3 0-.5L10 8.7c-.2-.5-.4-.6-.6-.6h-.6Z"/>
    </svg>
</a>
