<?php require __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0"><i class="bi bi-journal-bookmark"></i> Meus Estudos</h2>
    <a href="index.php?acao=criar" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Novo Estudo
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <?php
        $mensagens = [
            'criado'     => ['tipo' => 'success', 'texto' => 'Estudo cadastrado com sucesso!'],
            'atualizado' => ['tipo' => 'success', 'texto' => 'Estudo atualizado com sucesso!'],
            'excluido'   => ['tipo' => 'success', 'texto' => 'Estudo excluído com sucesso!'],
            'nao_encontrado' => ['tipo' => 'danger', 'texto' => 'Estudo não encontrado.'],
        ];
        $msgAtual = $mensagens[$_GET['msg']] ?? null;
    ?>
    <?php if ($msgAtual): ?>
        <div class="alert alert-<?= $msgAtual['tipo'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($msgAtual['texto']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if (empty($estudos)): ?>
            <p class="text-muted text-center my-4">Nenhum estudo cadastrado ainda. Clique em "Novo Estudo" para começar.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Curso</th>
                            <th>Matéria</th>
                            <th>Início</th>
                            <th>Fim</th>
                            <th style="width: 180px;">Progresso</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($estudos as $estudo): ?>
                            <tr>
                                <td><?= htmlspecialchars($estudo['curso']) ?></td>
                                <td><?= htmlspecialchars($estudo['materia']) ?></td>
                                <td><?= date('d/m/Y', strtotime($estudo['data_inicio'])) ?></td>
                                <td>
                                    <?= $estudo['data_fim']
                                        ? date('d/m/Y', strtotime($estudo['data_fim']))
                                        : '<span class="text-muted">Em andamento</span>' ?>
                                </td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar <?= $estudo['progresso'] == 100 ? 'bg-success' : '' ?>"
                                             role="progressbar"
                                             style="width: <?= (int) $estudo['progresso'] ?>%;">
                                            <?= (int) $estudo['progresso'] ?>%
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <a href="index.php?acao=editar&id=<?= $estudo['id'] ?>"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>
                                    <a href="index.php?acao=excluir&id=<?= $estudo['id'] ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Tem certeza que deseja excluir este estudo?');">
                                        <i class="bi bi-trash"></i> Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../footer.php'; ?>
