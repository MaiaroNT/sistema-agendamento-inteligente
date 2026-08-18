<main class="page-shell">
    <div class="container">
        <div class="row justify-content-center g-4">
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <strong>Horário escolhido</strong>
                    </div>
                    <div class="card-body">
                        <dl class="mb-0">
                            <dt>Data</dt>
                            <dd><?= e(date('d/m/Y', strtotime($schedule['data_consulta']))) ?></dd>
                            <dt>Horário</dt>
                            <dd><?= e(substr($schedule['hora_inicio'], 0, 5)) ?> - <?= e(substr($schedule['hora_fim'], 0, 5)) ?></dd>
                            <dt>Médico</dt>
                            <dd><?= e($schedule['medico']) ?></dd>
                            <dt>Especialidade</dt>
                            <dd><?= e($schedule['especialidade']) ?></dd>
                            <dt>Unidade</dt>
                            <dd>
                                <?= e($schedule['unidade']) ?>
                                <?php if (!empty($schedule['sala'])): ?>
                                    <span class="d-block text-muted"><?= e($schedule['sala']) ?></span>
                                <?php endif; ?>
                            </dd>
                            <dt>Endereço</dt>
                            <dd>
                                <?= e($schedule['endereco'] ?? '-') ?>
                                <?php if (!empty($schedule['bairro']) || !empty($schedule['cidade'])): ?>
                                    <span class="d-block text-muted"><?= e(trim(($schedule['bairro'] ?? '') . ((!empty($schedule['bairro']) && !empty($schedule['cidade'])) ? ' - ' : '') . ($schedule['cidade'] ?? ''))) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($schedule['unidade_telefone'])): ?>
                                    <span class="d-block text-muted">Telefone: <?= e($schedule['unidade_telefone']) ?></span>
                                <?php endif; ?>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="mb-4">
                    <h1 class="h3 mb-1">Solicitar Agendamento</h1>
                    <p class="text-muted mb-0">Preencha seus dados para confirmar a vaga selecionada.</p>
                </div>

                <form class="card" method="post" action="<?= e(url('agendar')) ?>">
                    <div class="card-body">
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label" for="nome">Nome</label>
                                <input class="form-control" id="nome" name="nome" value="<?= e(old('nome')) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="cpf">CPF</label>
                                <input class="form-control" id="cpf" name="cpf" value="<?= e(old('cpf')) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="telefone">Telefone</label>
                                <input class="form-control" id="telefone" name="telefone" value="<?= e(old('telefone')) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="email">E-mail</label>
                                <input class="form-control" id="email" type="email" name="email" value="<?= e(old('email')) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="data_nascimento">Data de nascimento</label>
                                <input class="form-control" id="data_nascimento" type="date" name="data_nascimento" value="<?= e(old('data_nascimento')) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="observacoes">Observações</label>
                                <textarea class="form-control" id="observacoes" name="observacoes" rows="3"><?= e(old('observacoes')) ?></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" id="preferencial" type="checkbox" name="preferencial" value="1" data-preferential-toggle <?= old('preferencial') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="preferencial">Sou paciente preferencial</label>
                                </div>
                            </div>
                            <div class="col-12 preferential-reason" data-preferential-reason>
                                <div class="alert alert-info py-2 mb-2">
                                    Informe nas observacoes o motivo do atendimento preferencial. Essa justificativa sera salva junto ao cadastro e ao agendamento.
                                </div>
                                <label class="form-label" for="motivo_preferencial">Motivo do atendimento preferencial</label>
                                <textarea class="form-control" id="motivo_preferencial" name="motivo_preferencial" rows="2"><?= e(old('motivo_preferencial')) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a class="btn btn-outline-secondary" href="<?= e(url('horarios')) ?>">Voltar</a>
                        <button class="btn btn-primary" type="submit">Confirmar agendamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
