<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Conteudo;
use App\Models\Auth;
use App\Models\Database;

class ConteudosController extends Controller
{
    public function index(): void
    {
        $u = $this->requireLogin();
        $this->render('conteudos/index', ['title' => 'Gerenciar conteúdos', 'articles' => Conteudo::all()]);
    }
    public function create(): void
    {
        $this->requireLogin();
        $this->form(null, ['titulo' => '', 'conteudo' => '', 'data_publicacao' => '', 'id_categoria' => '', 'video_titulo' => '', 'video_descricao' => ''], []);
    }

    public function store(): void
    {
        $u = $this->requireLogin();
        $this->requirePost();
        $d = $this->input();
        $errors = $this->validate($d);
        $upload = $this->upload();
        if (isset($upload['error'])) $errors['video'] = $upload['error'];
        if ($errors) {
            http_response_code(422);
            $this->form(null, $d, $errors);
            return;
        }
        Conteudo::save($d, (int)$u['id_administrador'], null, $upload['url'] ?? null);
        Auth::flash('success', 'Artigo criado.');
        $this->redirect('conteudos/index');
    }
    public function edit(string $id = ''): void
    {
        $this->requireLogin();
        $a = ctype_digit($id) ? Conteudo::find((int)$id) : null;
        if (!$a) $this->abort(404, 'Artigo não encontrado.');
        $d = ['titulo' => $a['titulo'], 'conteudo' => $a['conteudo'], 'data_publicacao' => $a['data_publicacao'] ?? '', 'id_categoria' => $a['id_categoria'], 'video_titulo' => $a['video']['titulo'] ?? '', 'video_descricao' => $a['video']['descricao'] ?? ''];
        $this->form($a, $d, []);
    }
    public function update(string $id = ''): void
    {
        $u = $this->requireLogin();
        $this->requirePost();
        $a = ctype_digit($id) ? Conteudo::find((int)$id) : null;
        if (!$a) $this->abort(404, 'Artigo não encontrado.');
        $d = $this->input();
        $errors = $this->validate($d);
        $upload = $this->upload();
        if (isset($upload['error'])) $errors['video'] = $upload['error'];
        $videoUrl = $upload['url'] ?? ($a['video']['url_video'] ?? null);
        if ($d['video_titulo'] && !$videoUrl) $errors['video'] = 'Anexe um vídeo para salvar os dados do vídeo.';
        if ($errors) {
            http_response_code(422);
            $this->form($a, $d, $errors);
            return;
        }
        Conteudo::save($d, (int)$u['id_administrador'], (int)$id, $videoUrl);
        Auth::flash('success', 'Artigo atualizado.');
        $this->redirect('conteudos/index');
    }
    public function destroy(string $id = ''): void
    {
        $this->requireLogin();
        $this->requirePost();
        if (!ctype_digit($id)) $this->abort(404, 'Artigo não encontrado.');
        Conteudo::delete((int)$id);
        Auth::flash('success', 'Artigo excluído.');
        $this->redirect('conteudos/index');
    }
    private function input(): array
    {
        return ['titulo' => trim((string)($_POST['titulo'] ?? '')), 'conteudo' => trim((string)($_POST['conteudo'] ?? '')), 'data_publicacao' => trim((string)($_POST['data_publicacao'] ?? '')), 'id_categoria' => (int)($_POST['id_categoria'] ?? 0), 'video_titulo' => trim((string)($_POST['video_titulo'] ?? '')), 'video_descricao' => trim((string)($_POST['video_descricao'] ?? ''))];
    }
    private function validate(array $d): array
    {
        $e = [];
        if ($d['titulo'] === '' || strlen($d['titulo']) > 100) $e['titulo'] = 'Informe um título (até 100 caracteres).';
        if ($d['conteudo'] === '') $e['conteudo'] = 'O conteúdo é obrigatório.';
        if ($d['id_categoria'] < 1) $e['id_categoria'] = 'Escolha uma categoria.';
        if ($d['data_publicacao'] && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $d['data_publicacao'])) $e['data_publicacao'] = 'Data inválida.';
        return $e;
    }
    private function upload(): array
    {
        if (empty($_FILES['video']['name'])) return [];
        if ($_FILES['video']['error'] !== UPLOAD_ERR_OK) return ['error' => 'Falha no envio do vídeo.'];
        if ($_FILES['video']['size'] > 100 * 1024 * 1024) return ['error' => 'O vídeo excede 100 MB.'];
        $ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true)) return ['error' => 'Formato permitido: MP4, WEBM, MOV ou M4V.'];
        $dir = __DIR__ . '/../../public/uploads/videos/';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) return ['error' => 'Não foi possível criar diretório de vídeos.'];
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['video']['tmp_name'], $dir . $name)) return ['error' => 'Não foi possível armazenar o vídeo.'];
        return ['url' => 'uploads/videos/' . $name];
    }
    private function form(?array $a, array $d, array $errors): void
    {
        $this->render('conteudos/form', ['title' => $a ? 'Editar artigo' : 'Novo artigo', 'article' => $a, 'old' => $d, 'errors' => $errors, 'categories' => Conteudo::categorias()]);
    }
}
