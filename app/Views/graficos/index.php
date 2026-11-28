<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Gráficos</h1>
    <a href="<?= e(url('graficos/create')) ?>" class="btn btn-primary">+ Novo gráfico</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Imagem</th>
                    <th>Título</th>
                    <th>Categoria</th>
                    <th>Autor</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$graficos): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Nenhum gráfico cadastrado ainda.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($graficos as $grafico): ?>
                <tr>
                    <td>
                        <?php if (!empty($grafico['imagem'])): ?>
                            <img src="<?= e($grafico['imagem']) ?>" alt=""
                                 style="width: 80px; height: 50px; object-fit: cover;" class="rounded border">
                        <?php else: ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($grafico['titulo']) ?></td>
                    <td><?= e($grafico['categoria']) ?></td>
                    <td><?= e($grafico['autor']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('graficos/edit/' . $grafico['id_grafico'])) ?>"
                           class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="<?= e(url('graficos/destroy/' . $grafico['id_grafico'])) ?>"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Excluir o gráfico &quot;<?= e($grafico['titulo']) ?>&quot;? Esta ação não pode ser desfeita.');">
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
