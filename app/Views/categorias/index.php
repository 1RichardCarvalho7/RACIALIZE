<main class="container categoria-conteudo py-5">
    <div class="mb-4">
        <a href="<?= e(url('home/index')) ?>" class="text-decoration-none">&larr; Página inicial</a>
        <h1 class="display-5 fw-bold mt-3"><?= e($categoria['nome']) ?></h1>
        <?php if (!empty($categoria['descricao'])): ?>
            <p class="lead text-muted"><?= e($categoria['descricao']) ?></p>
        <?php endif; ?>
    </div>

    <?php if (!$artigos): ?>
        <div class="alert alert-light border" role="status">
            Ainda não há artigos publicados nesta categoria.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($artigos as $artigo): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <a class="artigo-card-link text-decoration-none h-100 d-block"
                       href="<?= e(url('artigos/show/' . $artigo['id_artigo'])) ?>">
                        <article class="card artigo-card shadow-sm h-100">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                    <?php if (!empty($artigo['data_publicacao'])): ?>
                                        <span class="text-muted small">
                                            <?= e(date('d/m/Y', strtotime((string) $artigo['data_publicacao']))) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">Artigo</span>
                                    <?php endif; ?>

                                    <?php if (!empty($artigo['tem_video'])): ?>
                                        <span class="badge text-bg-success">Com vídeo</span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="h4 card-title mb-3"><?= e($artigo['titulo']) ?></h2>
                                <p class="artigo-card-resumo text-muted mb-4">
                                    <?= e($artigo['resumo']) ?>
                                </p>

                                <span class="artigo-card-acao mt-auto fw-semibold">
                                    Ler artigo <span aria-hidden="true">&rarr;</span>
                                </span>
                            </div>
                        </article>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($graficos)): ?>
        <section class="mt-5">
            <h2 class="h3 fw-bold mb-4">Gráficos</h2>
            <div class="row g-4">
                <?php foreach ($graficos as $grafico): ?>
                    <div class="col-12 col-lg-6">
                        <figure class="card shadow-sm h-100 mb-0">
                            <?php if (!empty($grafico['imagem'])): ?>
                                <img src="<?= e($grafico['imagem']) ?>"
                                     alt="<?= e($grafico['titulo']) ?>"
                                     class="card-img-top" loading="lazy">
                            <?php endif; ?>
                            <figcaption class="card-body p-4">
                                <h3 class="h5 mb-2"><?= e($grafico['titulo']) ?></h3>
                                <?php if (!empty($grafico['descricao'])): ?>
                                    <p class="text-muted mb-2"><?= nl2br(e($grafico['descricao'])) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($grafico['fonte_dados'])): ?>
                                    <p class="text-muted small mb-0">Fonte: <?= e($grafico['fonte_dados']) ?></p>
                                <?php endif; ?>
                            </figcaption>
                        </figure>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
