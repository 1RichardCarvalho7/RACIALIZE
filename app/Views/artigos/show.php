<main class="container categoria-conteudo py-5">
    <div class="mb-4">
        <a href="<?= e($categoriaUrl) ?>" class="text-decoration-none">&larr; Voltar para <?= e($artigo['categoria']) ?></a>
    </div>

    <article class="card shadow-sm artigo-detalhe">
        <div class="card-body p-4 p-md-5">
            <span class="badge text-bg-light border mb-3"><?= e($artigo['categoria']) ?></span>
            <h1 class="display-6 fw-bold mb-3"><?= e($artigo['titulo']) ?></h1>

            <?php if (!empty($artigo['data_publicacao'])): ?>
                <p class="text-muted small mb-4">
                    Publicado em <?= e(date('d/m/Y', strtotime((string) $artigo['data_publicacao']))) ?>
                </p>
            <?php endif; ?>

            <hr class="my-4">

            <div class="artigo-texto">
                <?= nl2br(e($artigo['conteudo'])) ?>
            </div>

            <?php if (!empty($artigo['url_video'])): ?>
                <hr class="my-4">
                <?php $videoDisplay = videoDisplayInfo((string) $artigo['url_video']); ?>
                <h2 class="h5 mb-2"><?= e($artigo['video_titulo'] ?: 'Vídeo relacionado') ?></h2>

                <?php if (!empty($artigo['video_descricao'])): ?>
                    <p><?= nl2br(e($artigo['video_descricao'])) ?></p>
                <?php endif; ?>

                <?php if ($videoDisplay['type'] === 'embed'): ?>
                    <div class="ratio ratio-16x9">
                        <iframe src="<?= e($videoDisplay['url']) ?>"
                                title="<?= e($artigo['video_titulo'] ?: 'Vídeo relacionado ao artigo') ?>"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen loading="lazy"></iframe>
                    </div>
                <?php elseif ($videoDisplay['type'] === 'file'): ?>
                    <video class="w-100 rounded" controls preload="metadata">
                        <source src="<?= e($videoDisplay['url']) ?>">
                        Seu navegador não consegue reproduzir este vídeo.
                    </video>
                <?php else: ?>
                    <a href="<?= e($videoDisplay['url']) ?>" target="_blank" rel="noopener noreferrer">
                        Assistir ao vídeo <span aria-hidden="true">&rarr;</span>
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </article>
</main>
