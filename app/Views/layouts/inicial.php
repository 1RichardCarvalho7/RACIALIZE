<?php
use App\Models\Categoria;

// texto de cada card da página inicial (a chave é o slug de Categoria::ROTAS)
$descricoes = [
    'entenda'  => 'Compreenda as diferentes formas de racismo, suas origens e como ele se manifesta na sociedade.',
    'conheca'  => 'Conheça as leis que protegem a população negra e saiba quais são seus direitos diante da discriminação racial.',
    'denuncie' => 'Saiba como identificar situações de racismo, quais canais procurar e como realizar uma denúncia.',
    'acoes'    => 'Entenda a importância das ações afirmativas, conheça as políticas de cotas e seu papel na promoção da igualdade.',
];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Racialize Direitos</title>

  <!-- Bootstrap 5 (CSS) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Fontes: Lilita One (títulos) e Outfit (menu) -->
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Outfit:wght@300;400&display=swap" rel="stylesheet">

  <!-- CSS próprio -->
  <link rel="stylesheet" href="<?= e(url('public/css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('public/css/inicial.css')) ?>">
</head>
<body>

  <?php require __DIR__ . '/../includes/header.php'; ?>

  <header class="hero">
    <div class="container-fluid hero-conteudo">
      <div class="row align-items-center h-100">

        <div class="col-12 col-md-8 texto-hero">
          <h1 class="titulo">Racialize Direitos</h1>
          <p class="subtitulo">
            Entenda seus direitos, conheça as cotas e<br>
            saiba como denunciar o racismo.
          </p>
        </div>

        <div class="col-md-4 d-none d-md-flex justify-content-end align-self-end">
          <img src="<?= e(url('public/img/mulhermodelositenegra.png')) ?>" alt="Mulher negra de cabelo curto" class="foto-hero">
        </div>

      </div>
    </div>
  </header>

  <main class="area-branca">
    <section class="link-secao container pt-5">
      <div class="row gy-4">
        <?php foreach (Categoria::ROTAS as $slug => $nome): ?>
          <div class="col-md-6">
            <article class="link-card">
              <h3><?= e($nome) ?></h3>
              <p><?= e($descricoes[$slug] ?? '') ?></p>
              <a href="<?= e(url('categoria/' . $slug)) ?>" class="btn btn-card">Ver mais</a>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
