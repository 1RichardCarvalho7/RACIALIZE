<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Artigo;
use App\Models\Auth;
use App\Models\Categoria;
use App\Models\Database;
use App\Models\Video;
use App\Validators\ArtigoValidator;
use DateTimeImmutable;
use DateTimeZone;
use PDOException;

/** Gerencia os artigos e o vídeo opcional de cada artigo. */
class ArtigosController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();

        $this->render('artigos/index', [
            'title' => 'Artigos',
            'artigos' => Artigo::all(),
        ]);
    }

    public function show(string $id = ''): void
    {
        $artigo = ctype_digit($id) ? Artigo::findPublic((int) $id) : null;

        if ($artigo === null) {
            $this->abort(404, 'Artigo não encontrado.');
        }

        $rotas = [
            'Entenda o racismo' => 'categoria/entenda',
            'Conheça seus direitos' => 'categoria/conheca',
            'Denuncie o racismo' => 'categoria/denuncie',
            'Ações afirmativas e cotas' => 'categoria/acoes',
        ];

        $this->render('artigos/show', [
            'title' => $artigo['titulo'],
            'artigo' => $artigo,
            'categoriaUrl' => url($rotas[$artigo['categoria']] ?? 'home/index'),
        ], 'site');
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->renderForm(null, null, $this->emptyInput(), []);
    }

    public function store(): void
    {
        $admin = $this->requireLogin();
        $this->requirePost();

        $input = $this->readInput();
        $errors = $this->validateInput($input);

        if ($errors) {
            $this->renderForm(null, null, $input, $errors);
            return;
        }

        $pdo = Database::connect();

        try {
            // O artigo e seu vídeo são salvos juntos.
            $pdo->beginTransaction();

            $idArtigo = Artigo::create(
                $input['titulo'],
                $input['conteudo'],
                $this->publicationDate($input['data_publicacao'], null),
                (int) $admin['id_administrador'],
                $input['id_categoria']
            );

            if ($input['video_url'] !== '') {
                Video::create(
                    $input['video_titulo'],
                    $input['video_descricao'],
                    $input['video_url'],
                    (int) $admin['id_administrador'],
                    $input['id_categoria'],
                    $idArtigo
                );
            }

            $pdo->commit();
        } catch (PDOException $erro) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($erro->getMessage());
            http_response_code(500);
            $this->renderForm(null, null, $input, [
                'geral' => 'Não foi possível salvar o artigo. Verifique se o MySQL está ativo.',
            ]);
            return;
        }

        Auth::flash('success', 'Artigo criado com sucesso.');
        $this->redirect('artigos/index');
    }

    public function edit(string $id = ''): void
    {
        $this->requireLogin();
        $artigo = $this->findArtigo($id);
        $video = Video::findByArtigo((int) $artigo['id_artigo']);

        $old = [
            'titulo' => $artigo['titulo'],
            'conteudo' => $artigo['conteudo'],
            'data_publicacao' => $artigo['data_publicacao'] ?? '',
            'id_categoria' => (int) $artigo['id_categoria'],
            'video_titulo' => $video['titulo'] ?? '',
            'video_descricao' => $video['descricao'] ?? '',
            'video_url' => $video['url_video'] ?? '',
            'remover_video' => false,
        ];

        $this->renderForm($artigo, $video, $old, []);
    }

    public function update(string $id = ''): void
    {
        $admin = $this->requireLogin();
        $this->requirePost();

        $artigo = $this->findArtigo($id);
        $idArtigo = (int) $artigo['id_artigo'];
        $video = Video::findByArtigo($idArtigo);
        $input = $this->readInput();
        $errors = $this->validateInput($input);

        if ($errors) {
            $this->renderForm($artigo, $video, $input, $errors);
            return;
        }

        $pdo = Database::connect();

        try {
            $pdo->beginTransaction();

            Artigo::update(
                $idArtigo,
                $input['titulo'],
                $input['conteudo'],
                $this->publicationDate($input['data_publicacao'], $artigo['data_publicacao'] ?? null),
                $input['id_categoria']
            );

            $temVideo = $input['video_url'] !== '' && !$input['remover_video'];

            if ($temVideo && $video !== null) {
                Video::update(
                    (int) $video['id_video'],
                    $input['video_titulo'],
                    $input['video_descricao'],
                    $input['video_url'],
                    $input['id_categoria']
                );
            } elseif ($temVideo) {
                Video::create(
                    $input['video_titulo'],
                    $input['video_descricao'],
                    $input['video_url'],
                    (int) $admin['id_administrador'],
                    $input['id_categoria'],
                    $idArtigo
                );
            } elseif ($video !== null) {
                Video::deleteByArtigo($idArtigo);
            }

            $pdo->commit();
        } catch (PDOException $erro) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($erro->getMessage());
            http_response_code(500);
            $this->renderForm($artigo, $video, $input, [
                'geral' => 'Não foi possível salvar as alterações. Verifique se o MySQL está ativo.',
            ]);
            return;
        }

        Auth::flash('success', 'Artigo atualizado com sucesso.');
        $this->redirect('artigos/index');
    }

    public function destroy(string $id = ''): void
    {
        $this->requireLogin();
        $this->requirePost();

        $artigo = $this->findArtigo($id);
        $idArtigo = (int) $artigo['id_artigo'];
        $pdo = Database::connect();

        try {
            $pdo->beginTransaction();
            Video::deleteByArtigo($idArtigo);
            Artigo::delete($idArtigo);
            $pdo->commit();
        } catch (PDOException $erro) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($erro->getMessage());
            Auth::flash('danger', 'Não foi possível excluir o artigo.');
            $this->redirect('artigos/index');
        }

        Auth::flash('success', 'Artigo excluído com sucesso.');
        $this->redirect('artigos/index');
    }

    private function emptyInput(): array
    {
        return [
            'titulo' => '',
            'conteudo' => '',
            'data_publicacao' => '',
            'id_categoria' => 0,
            'video_titulo' => '',
            'video_descricao' => '',
            'video_url' => '',
            'remover_video' => false,
        ];
    }

    private function findArtigo(string $id): array
    {
        $artigo = ctype_digit($id) ? Artigo::find((int) $id) : null;

        if ($artigo === null) {
            $this->abort(404, 'Artigo não encontrado.');
        }

        return $artigo;
    }

    private function readInput(): array
    {
        return [
            'titulo' => trim($_POST['titulo'] ?? ''),
            'conteudo' => trim($_POST['conteudo'] ?? ''),
            'data_publicacao' => trim($_POST['data_publicacao'] ?? ''),
            'id_categoria' => (int) ($_POST['id_categoria'] ?? 0),
            'video_titulo' => trim($_POST['video_titulo'] ?? ''),
            'video_descricao' => trim($_POST['video_descricao'] ?? ''),
            'video_url' => trim($_POST['video_url'] ?? ''),
            'remover_video' => !empty($_POST['remover_video']),
        ];
    }

    private function validateInput(array $input): array
    {
        return (new ArtigoValidator())->validate($input, Categoria::contentCategoryIds());
    }

    private function publicationDate(string $informada, ?string $anterior): string
    {
        if ($informada !== '') {
            return $informada;
        }

        if ($anterior !== null && $anterior !== '') {
            return $anterior;
        }

        return (new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d');
    }

    private function renderForm(?array $artigo, ?array $video, array $old, array $errors): void
    {
        $this->render('artigos/form', [
            'title' => $artigo ? 'Editar artigo' : 'Novo artigo',
            'artigo' => $artigo,
            'video' => $video,
            'old' => $old,
            'errors' => $errors,
            'categorias' => Categoria::contentCategories(),
        ]);
    }
}
