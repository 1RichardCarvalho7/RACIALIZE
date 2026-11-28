<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Artigos</h1>
    <a href="<?= e(url('artigos/create')) ?>" class="btn btn-primary">+ Novo artigo</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Título</th>
                    <th>Categoria</th>
                    <th>Publicação</th>
                    <th>Vídeo</th>
                    <th>Autor</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$artigos): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Nenhum artigo cadastrado ainda.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($artigos as $artigo): ?>
                <tr>
                    <td><?= e($artigo['titulo']) ?></td>
                    <td><?= e($artigo['categoria']) ?></td>
                    <td>
                        <?= $artigo['data_publicacao']
                            ? e(date('d/m/Y', strtotime((string) $artigo['data_publicacao'])))
                            : '—' ?>
                    </td>
                    <td>
                        <?php if ((int) $artigo['total_videos'] > 0): ?>
                            <span class="badge text-bg-success">Com vídeo</span>
                        <?php else: ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($artigo['autor']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('artigos/edit/' . $artigo['id_artigo'])) ?>"
                           class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="<?= e(url('artigos/destroy/' . $artigo['id_artigo'])) ?>"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Excluir o artigo &quot;<?= e($artigo['titulo']) ?>&quot; e o vídeo vinculado? Esta ação não pode ser desfeita.');">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
