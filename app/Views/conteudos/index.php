<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3">Gerenciamento de conteúdo</h1>
        <p class="text-muted mb-0">Artigos e vídeos relacionados.</p>
    </div><a class="btn btn-primary" href="<?= e(url('conteudos/create')) ?>">Novo artigo</a>
</div>
<?php if (!$articles): ?>
    <div class="alert alert-info">Ainda não há artigos cadastrados.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Artigo</th>
                        <th>Categoria</th>
                        <th>Publicação</th>
                        <th>Vídeo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($articles as $a): ?><tr>
                            <td><?= e($a['titulo']) ?></td>
                            <td><?= e($a['categoria']) ?></td>
                            <td><?= e($a['data_publicacao'] ?? '—') ?></td>
                            <td><?= e($a['video_titulo'] ?? '—') ?></td>
                            <td>
                                <div class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('conteudos/edit/' . $a['id_artigo'])) ?>">Editar</a>
                                    <form method="POST" action="<?= e(url('conteudos/destroy/' . $a['id_artigo'])) ?>" onsubmit="return confirm('Excluir este artigo e seu vídeo?')">
                                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                        <button class="btn btn-sm btn-outline-danger">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr><?php endforeach ?></tbody>
            </table>
        </div>
<?php endif ?>