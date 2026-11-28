<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Artigo;
use App\Models\Categoria;
use App\Models\Grafico;

class CategoriaController extends Controller
{
    /** Exibe os artigos de "Entenda o racismo". */
    public function entenda(): void
    {
        $this->exibirCategoria('Entenda o racismo');
    }

    /** Exibe os artigos de "Conheça seus direitos". */
    public function conheca(): void
    {
        $this->exibirCategoria('Conheça seus direitos');
    }

    /** Exibe os artigos de "Denuncie o racismo". */
    public function denuncie(): void
    {
        $this->exibirCategoria('Denuncie o racismo');
    }

    /** Exibe os artigos de "Ações afirmativas e cotas". */
    public function acoes(): void
    {
        $this->exibirCategoria('Ações afirmativas e cotas');
    }

    private function exibirCategoria(string $nome): void
    {
        $categoria = Categoria::findByName($nome);

        if ($categoria === null) {
            $this->abort(404, 'Categoria não encontrada. Verifique se as quatro categorias estão cadastradas no banco de dados.');
        }

        $this->render('categorias/index', [
            'title' => $categoria['nome'],
            'categoria' => $categoria,
            'artigos' => Artigo::byCategory((int) $categoria['id_categoria']),
            'graficos' => Grafico::byCategory((int) $categoria['id_categoria']),
        ], 'site');
    }
}
