<?php
$isEdit = $grafico !== null;
$action = $isEdit
    ? url('graficos/update/' . $grafico['id_grafico'])
    : url('graficos/store');
$semCategorias = count($categorias) < 4;

$invalid = static fn(string $field): string => isset($errors[$field]) ? 'is-invalid' : '';
?>
<h1 class="h3 mb-4"><?= e($title) ?></h1>

<?php if ($semCategorias): ?>
    <div class="alert alert-warning" style="max-width: 760px;">
        Uma ou mais das quatro categorias não foram encontradas na tabela <code>categoria</code>.
        Verifique se os nomes estão cadastrados exatamente como no arquivo <code>database/categorias.sql</code>.
    </div>
<?php endif; ?>

<?php if (isset($errors['geral'])): ?>
    <div class="alert alert-danger" style="max-width: 760px;"><?= e($errors['geral']) ?></div>
<?php endif; ?>

<form action="<?= e($action) ?>" method="POST"
      class="card shadow-sm p-4" style="max-width: 760px;" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <div class="mb-3">
        <label for="titulo" class="form-label">Título do gráfico</label>
        <input type="text" id="titulo" name="titulo" required maxlength="200"
               class="form-control <?= $invalid('titulo') ?>" value="<?= e($old['titulo']) ?>">
        <?php if (isset($errors['titulo'])): ?>
            <div class="invalid-feedback"><?= e($errors['titulo']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">
            Descrição <span class="text-muted small">(opcional)</span>
        </label>
        <textarea id="descricao" name="descricao" rows="4"
                  class="form-control <?= $invalid('descricao') ?>"><?= e($old['descricao']) ?></textarea>
    </div>

    <div class="mb-3">
        <label for="fonte_dados" class="form-label">
            Fonte dos dados <span class="text-muted small">(opcional)</span>
        </label>
        <input type="text" id="fonte_dados" name="fonte_dados" maxlength="300"
               placeholder="Ex.: IBGE, 2022"
               class="form-control <?= $invalid('fonte_dados') ?>" value="<?= e($old['fonte_dados']) ?>">
        <?php if (isset($errors['fonte_dados'])): ?>
            <div class="invalid-feedback"><?= e($errors['fonte_dados']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="id_categoria" class="form-label">Categoria</label>
        <select id="id_categoria" name="id_categoria" required
                class="form-select <?= $invalid('id_categoria') ?>">
            <option value="">Selecione uma categoria...</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id_categoria'] ?>"
                    <?= (int) $old['id_categoria'] === (int) $categoria['id_categoria'] ? 'selected' : '' ?>>
                    <?= e($categoria['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['id_categoria'])): ?>
            <div class="invalid-feedback"><?= e($errors['id_categoria']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-4">
        <label for="imagem" class="form-label">URL da imagem do gráfico</label>
        <input type="url" id="imagem" name="imagem" required maxlength="500"
               placeholder="https://exemplo.com/grafico.png"
               class="form-control <?= $invalid('imagem') ?>" value="<?= e($old['imagem']) ?>">
        <?php if (isset($errors['imagem'])): ?>
            <div class="invalid-feedback"><?= e($errors['imagem']) ?></div>
        <?php endif; ?>

        <?php if ($isEdit && !empty($grafico['imagem'])): ?>
            <img src="<?= e($grafico['imagem']) ?>" alt="Imagem atual do gráfico"
                 class="img-thumbnail mt-3" style="max-height: 200px;">
        <?php endif; ?>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" <?= $semCategorias ? 'disabled' : '' ?>>
            <?= $isEdit ? 'Salvar alterações' : 'Publicar gráfico' ?>
        </button>
        <a href="<?= e(url('graficos/index')) ?>" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
