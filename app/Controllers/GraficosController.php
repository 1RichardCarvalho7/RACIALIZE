<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Auth;
use App\Models\Categoria;
use App\Models\Grafico;
use App\Validators\GraficoValidator;
use PDOException;

/** Gerencia os gráficos exibidos abaixo dos artigos de cada categoria. */
class GraficosController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();

        $this->render('graficos/index', [
            'title' => 'Gráficos',
            'graficos' => Grafico::all(),
        ]);
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->renderForm(null, $this->emptyInput(), []);
    }

    public function store(): void
    {
        $admin = $this->requireLogin();
        $this->requirePost();

        $input = $this->readInput();
        $errors = $this->validateInput($input);

        if ($errors) {
            $this->renderForm(null, $input, $errors);
            return;
        }

        try {
            Grafico::create(
                $input['titulo'],
                $input['descricao'],
                $input['fonte_dados'],
                $input['imagem'],
                (int) $admin['id_administrador'],
                $input['id_categoria']
            );
        } catch (PDOException $erro) {
            error_log($erro->getMessage());
            http_response_code(500);
            $this->renderForm(null, $input, [
                'geral' => 'Não foi possível salvar o gráfico. Verifique se o MySQL está ativo.',
            ]);
            return;
        }

        Auth::flash('success', 'Gráfico criado com sucesso.');
        $this->redirect('graficos/index');
    }

    public function edit(string $id = ''): void
    {
        $this->requireLogin();
        $grafico = $this->findGrafico($id);

        $old = [
            'titulo' => $grafico['titulo'],
            'descricao' => $grafico['descricao'] ?? '',
            'fonte_dados' => $grafico['fonte_dados'] ?? '',
            'imagem' => $grafico['imagem'] ?? '',
            'id_categoria' => (int) $grafico['id_categoria'],
        ];

        $this->renderForm($grafico, $old, []);
    }

    public function update(string $id = ''): void
    {
        $this->requireLogin();
        $this->requirePost();

        $grafico = $this->findGrafico($id);
        $input = $this->readInput();
        $errors = $this->validateInput($input);

        if ($errors) {
            $this->renderForm($grafico, $input, $errors);
            return;
        }

        try {
            Grafico::update(
                (int) $grafico['id_grafico'],
                $input['titulo'],
                $input['descricao'],
                $input['fonte_dados'],
                $input['imagem'],
                $input['id_categoria']
            );
        } catch (PDOException $erro) {
            error_log($erro->getMessage());
            http_response_code(500);
            $this->renderForm($grafico, $input, [
                'geral' => 'Não foi possível salvar as alterações. Verifique se o MySQL está ativo.',
            ]);
            return;
        }

        Auth::flash('success', 'Gráfico atualizado com sucesso.');
        $this->redirect('graficos/index');
    }

    public function destroy(string $id = ''): void
    {
        $this->requireLogin();
        $this->requirePost();

        $grafico = $this->findGrafico($id);

        try {
            Grafico::delete((int) $grafico['id_grafico']);
        } catch (PDOException $erro) {
            error_log($erro->getMessage());
            Auth::flash('danger', 'Não foi possível excluir o gráfico.');
            $this->redirect('graficos/index');
        }

        Auth::flash('success', 'Gráfico excluído com sucesso.');
        $this->redirect('graficos/index');
    }

    private function emptyInput(): array
    {
        return [
            'titulo' => '',
            'descricao' => '',
            'fonte_dados' => '',
            'imagem' => '',
            'id_categoria' => 0,
        ];
    }

    private function findGrafico(string $id): array
    {
        $grafico = ctype_digit($id) ? Grafico::find((int) $id) : null;

        if ($grafico === null) {
            $this->abort(404, 'Gráfico não encontrado.');
        }

        return $grafico;
    }

    private function readInput(): array
    {
        return [
            'titulo' => trim($_POST['titulo'] ?? ''),
            'descricao' => trim($_POST['descricao'] ?? ''),
            'fonte_dados' => trim($_POST['fonte_dados'] ?? ''),
            'imagem' => trim($_POST['imagem'] ?? ''),
            'id_categoria' => (int) ($_POST['id_categoria'] ?? 0),
        ];
    }

    private function validateInput(array $input): array
    {
        return (new GraficoValidator())->validate($input, Categoria::contentCategoryIds());
    }

    private function renderForm(?array $grafico, array $old, array $errors): void
    {
        $this->render('graficos/form', [
            'title' => $grafico ? 'Editar gráfico' : 'Novo gráfico',
            'grafico' => $grafico,
            'old' => $old,
            'errors' => $errors,
            'categorias' => Categoria::contentCategories(),
        ]);
    }
}
