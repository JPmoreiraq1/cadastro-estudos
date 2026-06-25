<?php require __DIR__ . '/../header.php'; ?>

<h2 class="mb-4"><i class="bi bi-plus-circle"></i> Novo Estudo</h2>

<?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="index.php?acao=salvar" method="POST">

            <div class="mb-3">
                <label for="curso" class="form-label">Curso</label>
                <input type="text" class="form-control" id="curso" name="curso"
                       value="<?= htmlspecialchars($dados['curso'] ?? '') ?>"
                       placeholder="Ex: Análise e Desenvolvimento de Sistemas" required>
            </div>

            <div class="mb-3">
                <label for="materia" class="form-label">Matéria</label>
                <input type="text" class="form-control" id="materia" name="materia"
                       value="<?= htmlspecialchars($dados['materia'] ?? '') ?>"
                       placeholder="Ex: Programação Orientada a Objetos" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="data_inicio" class="form-label">Data de Início</label>
                    <input type="date" class="form-control" id="data_inicio" name="data_inicio"
                           value="<?= htmlspecialchars($dados['data_inicio'] ?? '') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="data_fim" class="form-label">Data de Fim <small class="text-muted">(opcional)</small></label>
                    <input type="date" class="form-control" id="data_fim" name="data_fim"
                           value="<?= htmlspecialchars($dados['data_fim'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-4">
                <label for="progresso" class="form-label">Progresso (%)</label>
                <input type="number" class="form-control" id="progresso" name="progresso"
                       min="0" max="100" value="<?= htmlspecialchars($dados['progresso'] ?? '0') ?>" required>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../footer.php'; ?>
