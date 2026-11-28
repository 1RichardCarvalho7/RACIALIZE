<h1 class="h3 mb-3"><?= e($article ? 'Editar artigo' : 'Novo artigo') ?></h1>
<form method="POST" enctype="multipart/form-data" action="<?= e(url($article ? 'conteudos/update/' . $article['id_artigo'] : 'conteudos/store')) ?>" class="card card-body shadow-sm"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <div class="mb-3">
        <label class="form-label">Título do artigo *</label>
        <input maxlength="100" required name="titulo" class="form-control" value="<?= e($old['titulo']) ?>"><?php if (isset($errors['titulo'])): ?>
            <div class="text-danger">
                <?= e($errors['titulo']) ?>
            </div><?php endif ?>
            
    </div>
    <div class="mb-3">
        <label class="form-label">Conteúdo do artigo *</label>
        <textarea required rows="8" name="conteudo" class="form-control">
            <?= e($old['conteudo']) ?>
        </textarea><?php if (isset($errors['conteudo'])): ?>
            <div class="text-danger">
                <?= e($errors['conteudo']) ?>
            </div><?php endif ?>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Data de publicação (opcional)</label>
            <input type="date" name="data_publicacao" class="form-control" value="<?= e($old['data_publicacao']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Categoria *</label>
            <select required name="id_categoria" class="form-select">
                <option value="">Selecione...</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e((string)$c['id_categoria']) ?>"
                    <?= ((int)$old['id_categoria'] === (int)$c['id_categoria']) ? 'selected' : '' ?>><?= e($c['nome']) ?>
                </option>
                <?php endforeach ?>
            </select>
            <?php if (isset($errors['id_categoria'])): ?>
                <div class="text-danger"><?= e($errors['id_categoria']) ?>
            </div><?php endif ?>
        </div>
    </div>
    <hr>
    <h2 class="h5">Vídeo (opcional)</h2>
    <p class="text-muted">O artigo pode ser publicado sem vídeo. Se informar o título do vídeo, anexe um arquivo.</p>

    <div class="mb-3">
        <label class="form-label">Título do vídeo</label>
        <input maxlength="100" name="video_titulo" class="form-control" value="<?= e($old['video_titulo']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Descrição do vídeo</label>
        <textarea rows="3" name="video_descricao" class="form-control">
            <?= e($old['video_descricao']) ?>
        </textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Arquivo de vídeo (até 100 MB; MP4, WEBM, MOV, M4V)</label>
        <input type="file" accept="video/mp4,video/webm,video/quicktime" name="video" class="form-control">
        <?php if (!empty($article['video']['url_video'])): ?>
            <small class="text-muted">Vídeo atual: <?= e($article['video']['url_video']) ?>. Anexar outro substitui o atual.
        </small>
        <?php endif ?>
        <?php if (isset($errors['video'])): ?>
            <div class="text-danger"><?= e($errors['video']) ?>
        </div><?php endif ?>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">
            <?= e($article ? 'Salvar alterações' : 'Criar artigo') ?>
        </button>
        <a class="btn btn-secondary" href="<?= e(url('conteudos/index')) ?>">Cancelar</a>
    </div>
</form>