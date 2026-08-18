<main class="page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="mb-4">
                    <h1 class="h3 mb-1">Entrar na Fila de Espera</h1>
                    <p class="text-muted mb-0">Informe seus dados, especialidade e a partir de qual data deseja atendimento. A clínica oferece a vaga conforme a agenda do médico.</p>
                </div>

                <form class="card" method="post" action="<?= e(url('entrar-fila')) ?>">
                    <div class="card-body">
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                        <div class="row g-3" data-linked-medico-especialidade>
                            <div class="col-md-8">
                                <label class="form-label" for="nome">Nome</label>
                                <input class="form-control" id="nome" name="nome" value="<?= e(old('nome')) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="data_nascimento">Data de nascimento</label>
                                <input class="form-control" id="data_nascimento" type="date" name="data_nascimento" value="<?= e(old('data_nascimento')) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="cpf">CPF</label>
                                <input class="form-control" id="cpf" name="cpf" value="<?= e(old('cpf')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="telefone">Telefone</label>
                                <input class="form-control" id="telefone" name="telefone" value="<?= e(old('telefone')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">E-mail</label>
                                <input class="form-control" id="email" type="email" name="email" value="<?= e(old('email')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="especialidade_id">Especialidade</label>
                                <select class="form-select" id="especialidade_id" name="especialidade_id" required data-specialty-select>
                                    <option value="">Selecione</option>
                                    <?php foreach ($specialties as $specialty): ?>
                                        <option value="<?= e($specialty['id']) ?>" <?= (string) old('especialidade_id') === (string) $specialty['id'] ? 'selected' : '' ?>>
                                            <?= e($specialty['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="medico_id">Médico desejado</label>
                                <select class="form-select" id="medico_id" name="medico_id" data-doctor-select>
                                    <option value="">Qualquer médico</option>
                                    <?php foreach ($doctors as $doctor): ?>
                                        <option value="<?= e($doctor['id']) ?>" data-specialties="<?= e($doctor['especialidade_ids'] ?? '') ?>" <?= (string) old('medico_id') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                            <?= e($doctor['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="data_desejada">Atendimento a partir de</label>
                                <input class="form-control" id="data_desejada" type="date" name="data_desejada" value="<?= e(old('data_desejada')) ?>" required>
                                <small class="text-muted">Você poderá receber ofertas para esta data ou para datas posteriores compatíveis.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="data_limite">Atendimento até</label>
                                <input class="form-control" id="data_limite" type="date" name="data_limite" value="<?= e(old('data_limite')) ?>">
                                <small class="text-muted">Opcional. Após essa data, sua solicitação sai automaticamente da fila.</small>
                            </div>
                            <div class="col-md-6" data-doctor-flexibility>
                                <div class="form-check">
                                    <input class="form-check-input" id="aceita_outro_medico" type="checkbox" name="aceita_outro_medico" value="1" <?= old('aceita_outro_medico') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="aceita_outro_medico">Se este médico não tiver vaga, aceito outro da mesma especialidade</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" id="preferencial" type="checkbox" name="preferencial" value="1" data-preferential-toggle <?= old('preferencial') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="preferencial">Sou paciente preferencial</label>
                                </div>
                            </div>
                            <div class="col-12 preferential-reason" data-preferential-reason>
                                <div class="alert alert-info py-2 mb-2">
                                    Informe nas observacoes o motivo do atendimento preferencial. Essa justificativa sera salva junto ao cadastro e usada pela fila inteligente.
                                </div>
                                <label class="form-label" for="motivo_preferencial">Motivo do atendimento preferencial</label>
                                <textarea class="form-control" id="motivo_preferencial" name="motivo_preferencial" rows="2"><?= e(old('motivo_preferencial')) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a class="btn btn-outline-secondary" href="<?= e(url('/')) ?>">Cancelar</a>
                        <button class="btn btn-primary" type="submit">Entrar na fila de espera</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
