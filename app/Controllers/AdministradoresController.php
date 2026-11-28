<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Admin;
use App\Models\Auth;
use App\Validators\AdminValidator;
use PDOException;

class AdministradoresController extends Controller
{

    /**
     * Lista todos os administradores cadastrados no banco de dados
     *
     * @return void
     */
    public function index(): void
    {
        $this->requireAdminManager();

        $this->render('administradores/index', [
            'title' => 'Administradores',
            'admins' => Admin::all(),
        ]);
    }

    /**
     * Abre o formulário para cadastrar um novo administrador
     *
     * @return void
     */
    public function create(): void
    {
        $this->requireAdminManager();

        $this->renderForm(null, ['nome' => '', 'nivel' => Admin::NIVEL_EDITOR], []);
    }

    /**
     * Recebe os dados do formulário, valida e cadastra um novo administrador no banco de dados.
     *
     * @return void
     */
    public function store(): void
    {
        $this->requireAdminManager();
        $this->requirePost();

        $input = $this->readInput();
        $errors = $this->validateInput($input, true, null);

        if ($errors) {
            http_response_code(422);
            $this->renderForm(null, $input, $errors);
            return;
        }

        try {
            Admin::create($input['nome'], $input['senha'], $input['nivel']);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                http_response_code(422);
                $this->renderForm(null, $input, ['nome' => 'Este nome de usuário já está em uso.']);
                return;
            }
            throw $e;
        }

        Auth::flash('success', 'Administrador "' . $input['nome'] . '" criado com sucesso.');
        $this->redirect('administradores/index');
    }

    /**
     * Busca um administrador pelo ID e abre o formulário preenchido para edição.
     *
     * @param string $id
     * @return void
     */
    public function edit(string $id = ''): void
    {
        $actor = $this->requireAdminManager();
        $target = $this->findManageable($actor, $id);

        $this->renderForm($target, [
            'nome' => $target['nome'],
            'nivel' => (int) $target['nivelAdministrador'],
        ], []);
    }

    /**
     * Recebe os dados editados, valida e atualiza o administrador no banco de dados.
     *
     * @param string $id
     * @return void
     */
    public function update(string $id = ''): void
    {
        $actor = $this->requireAdminManager();
        $this->requirePost();
        $target = $this->findManageable($actor, $id);
        $targetId = (int) $target['id_administrador'];

        $input = $this->readInput();
        $errors = $this->validateInput($input, false, $targetId);

        if ($errors) {
            http_response_code(422);
            $this->renderForm($target, $input, $errors);
            return;
        }

        try {
            Admin::update($targetId, $input['nome'], $input['nivel'], $input['senha']);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                http_response_code(422);
                $this->renderForm($target, $input, ['nome' => 'Este nome de usuário já está em uso.']);
                return;
            }
            throw $e;
        }

        Auth::flash('success', 'Administrador "' . $input['nome'] . '" atualizado.');
        $this->redirect('administradores/index');
    }

    /**
     * Exclui um administrador, desde que não existam restrições que impeçam a exclusão.
     *
     * @param string $id
     * @return void
     */
    public function destroy(string $id = ''): void
    {
        $actor = $this->requireAdminManager();
        $this->requirePost();
        $target = $this->findManageable($actor, $id);

        try {
            Admin::delete((int) $target['id_administrador']);
        } catch (PDOException $e) {
            // Chave estrangeira: artigos, vídeos ou gráficos ainda pertencem a este administrador.
            if ($e->getCode() === '23000') {
                Auth::flash(
                    'danger',
                    'Não foi possível excluir "' . $target['nome'] . '": ele possui conteúdos vinculados. '
                    . 'Transfira ou exclua esses conteúdos primeiro.'
                );
                $this->redirect('administradores/index');
            }
            throw $e;
        }

        Auth::flash('success', 'Administrador "' . $target['nome'] . '" excluído.');
        $this->redirect('administradores/index');
    }

    // Auxiliares

    /**
     * Busca o administrador pelo ID e verifica se o usuário logado tem permissão para gerenciá-lo.
     *
     * @param array $actor
     * @param string $id
     * @return array
     */
    private function findManageable(array $actor, string $id): array
    {
        $target = ctype_digit($id) ? Admin::find((int) $id) : null;

        if ($target === null) {
            $this->abort(404, 'Administrador não encontrado.');
        }

        if (!Admin::canManage($actor, $target)) {
            $this->abort(403, 'Você não pode alterar este administrador.');
        }

        return $target;
    }

    /**
     * 	Lê e organiza os dados enviados pelo formulário através do método POST.
     *
     * @return array
     */
    private function readInput(): array
    {
        return [
            'nome' => trim((string) ($_POST['nome'] ?? '')),
            'senha' => (string) ($_POST['senha'] ?? ''),
            'confirmar_senha' => (string) ($_POST['confirmar_senha'] ?? ''),
            'nivel' => (int) ($_POST['nivel'] ?? 0),
        ];
    }

    /**
     * Verifica se os dados recebidos são válidos, como nome, senha e nível de permissão.
     * Também verifica se o nome de usuário já está cadastrado.
     *
     * @param array $input
     * @param boolean $passwordRequired
     * @param integer|null $exceptId
     * @return array
     */
    private function validateInput(array $input, bool $passwordRequired, ?int $exceptId): array
    {
        $errors = (new AdminValidator())->validate($input, $passwordRequired);

        if (!isset($errors['nome']) && Admin::usernameExists($input['nome'], $exceptId)) {
            $errors['nome'] = 'Este nome de usuário já está em uso.';
        }

        // O nível 1 nunca pode ser atribuído a ninguém.
        if (!in_array($input['nivel'], Admin::ASSIGNABLE_LEVELS, true)) {
            $errors['nivel'] = 'Escolha um nível de permissão válido.';
        }

        return $errors;
    }

    /**
     * Exibe o formulário de cadastro ou edição, enviando os dados preenchidos e possíveis mensagens de erro.
     *
     * @param array|null $target
     * @param array $input
     * @param array $errors
     * @return void
     */
    private function renderForm(?array $target, array $input, array $errors): void
    {
        $this->render('administradores/form', [
            'title' => $target ? 'Editar administrador' : 'Novo administrador',
            'target' => $target,
            // Senhas nunca voltam para o formulário.
            'old' => ['nome' => $input['nome'], 'nivel' => (int) $input['nivel']],
            'errors' => $errors,
        ]);
    }
}
