<?php use App\Models\Categoria; ?>
<footer class="rodape">
    <div class="container">
        <div class="row gy-4">

            <div class="col-md-5">
                <h3 class="rodape-logo">
                    Racialize<span>Direitos.</span>
                </h3>

                <p class="rodape-descricao">
                    Informação, conscientização e valorização
                    dos direitos da população negra.
                </p>
            </div>

            <div class="col-md-4">
                <h4>Navegação</h4>
                <a href="<?= e(url('/')) ?>">Inicial</a>
                <?php foreach (Categoria::ROTAS as $slug => $nome): ?>
                    <a href="<?= e(url('categoria/' . $slug)) ?>"><?= e($nome) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="col-md-3">
                <h4>Sobre</h4>
                <a href="<?= e(url('/pagina/sobre')) ?>">Sobre o projeto</a>
            </div>

        </div>

        <div class="rodape-final">
            <p>© 2026 Racialize Direitos. Todos os direitos reservados.</p>
            <p>Projeto informativo e educativo.</p>
        </div>
    </div>
</footer>