<?php
$isEdit = $artigo !== null;
$action = $isEdit
    ? url('artigos/update/' . $artigo['id_artigo'])
    : url('artigos/store');
$temVideo = $video !== null;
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

    <h2 class="h5 mb-3">Artigo</h2>

    <div class="mb-3">
        <label for="titulo" class="form-label">Título do artigo</label>
        <input type="text" id="titulo" name="titulo" required maxlength="100"
               class="form-control <?= $invalid('titulo') ?>" value="<?= e($old['titulo']) ?>">
        <?php if (isset($errors['titulo'])): ?>
            <div class="invalid-feedback"><?= e($errors['titulo']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="conteudo" class="form-label">Conteúdo do artigo</label>
        <textarea id="conteudo" name="conteudo" rows="12" required
                  class="form-control <?= $invalid('conteudo') ?>"><?= e($old['conteudo']) ?></textarea>
        <?php if (isset($errors['conteudo'])): ?>
            <div class="invalid-feedback"><?= e($errors['conteudo']) ?></div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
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

        <div class="col-md-6 mb-3">
            <label for="data_publicacao" class="form-label">
                Data de publicação <span class="text-muted small">(opcional)</span>
            </label>
            <input type="date" id="data_publicacao" name="data_publicacao"
                   class="form-control <?= $invalid('data_publicacao') ?>"
                   value="<?= e($old['data_publicacao']) ?>">
            <div class="form-text">
                Em branco, usa <?= $isEdit ? 'a data já salva (ou a de hoje, se não houver)' : 'a data de hoje' ?>.
            </div>
            <?php if (isset($errors['data_publicacao'])): ?>
                <div class="invalid-feedback"><?= e($errors['data_publicacao']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <hr class="my-4">

    <h2 class="h5 mb-1">Vídeo <span class="text-muted small fw-normal">(opcional)</span></h2>
    <p class="text-muted small mb-3">
        Cole o link do vídeo (por exemplo, do YouTube ou Vimeo). O sistema salva somente a URL;
        o arquivo permanece hospedado no serviço de origem.
    </p>

    <div class="mb-3">
        <label for="video_titulo" class="form-label">Título do vídeo</label>
        <input type="text" id="video_titulo" name="video_titulo" maxlength="100"
               class="form-control <?= $invalid('video_titulo') ?>" value="<?= e($old['video_titulo']) ?>">
        <?php if (isset($errors['video_titulo'])): ?>
            <div class="invalid-feedback"><?= e($errors['video_titulo']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="video_descricao" class="form-label">
            Descrição do vídeo <span class="text-muted small">(opcional)</span>
        </label>
        <textarea id="video_descricao" name="video_descricao" rows="3"
                  class="form-control <?= $invalid('video_descricao') ?>"><?= e($old['video_descricao']) ?></textarea>
        <?php if (isset($errors['video_descricao'])): ?>
            <div class="invalid-feedback"><?= e($errors['video_descricao']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="video_url" class="form-label">URL do vídeo</label>
        <input type="url" id="video_url" name="video_url" maxlength="500"
               placeholder="https://www.youtube.com/watch?v=..."
               class="form-control <?= $invalid('video_url') ?>" value="<?= e($old['video_url']) ?>">
        <?php if (isset($errors['video_url'])): ?>
            <div class="invalid-feedback"><?= e($errors['video_url']) ?></div>
        <?php endif; ?>
    </div>

    <?php if ($temVideo): ?>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remover_video" name="remover_video" value="1"
                   <?= !empty($old['remover_video']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="remover_video">Remover o vídeo deste artigo</label>
        </div>
    <?php endif; ?>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" <?= $semCategorias ? 'disabled' : '' ?>>
            <?= $isEdit ? 'Salvar alterações' : 'Publicar artigo' ?>
        </button>
        <a href="<?= e(url('artigos/index')) ?>" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>

<script>
(function () {
    var remove = document.getElementById('remover_video');
    if (!remove) return;

    var fields = ['video_titulo', 'video_descricao', 'video_url'].map(function (id) {
        return document.getElementById(id);
    });

    var sync = function () {
        fields.forEach(function (field) {
            if (field) field.disabled = remove.checked;
        });
    };

    remove.addEventListener('change', sync);
    sync();
})();
</script>
