<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Racialize Direitos') ?> - Racialize Direitos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('public/css/style.css')) ?>">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .categoria-conteudo { padding-top: 100px !important; min-height: 65vh; }
        .categoria-conteudo .artigo-texto { line-height: 1.85; overflow-wrap: anywhere; white-space: normal; text-align: justify; }
        .categoria-conteudo .card { border: 0; border-radius: 14px; }
        .categoria-conteudo h1, .categoria-conteudo h2, .categoria-conteudo h3 { color: #3E2B20; }
        .categoria-conteudo .ratio { max-width: 900px; }
        .artigo-card-link { color: inherit; }
        .artigo-card { transition: transform .18s ease, box-shadow .18s ease; }
        .artigo-card-link:hover .artigo-card { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(62, 43, 32, .12) !important; }
        .artigo-card-link:focus-visible { outline: 3px solid #D9A83F; outline-offset: 4px; border-radius: 14px; }
        .artigo-card-resumo { line-height: 1.65; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }
        .artigo-card-acao { color: #65452F; }
        .artigo-detalhe .ratio { max-width: 900px; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>

    <?= $content ?>

    <?php require __DIR__ . '/../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
