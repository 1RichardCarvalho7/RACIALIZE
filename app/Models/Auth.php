<?php

declare(strict_types=1);

namespace App\Models;


/** Sessão, login, CSRF e mensagens flash. */
class Auth
{
     // Cache do administrador logado (evita consultar o banco várias vezes na mesma requisição)
    private static ?array $user = null;

    // Indica se o usuário já foi buscado no banco nesta requisição
    private static bool $userLoaded = false;

    /** Inicia a sessão, se ainda não estiver ativa. */
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            // Configura o cookie da sessão com mais segurança
            session_set_cookie_params([
                'httponly' => true, // JavaScript não consegue ler o cookie (protege contra XSS)
                'samesite' => 'Lax',  // Limita o envio do cookie em requisições de outros sites (ajuda contra CSRF)
            ]);
            session_start();
        }
    }
    /** Registra o login: guarda o ID do admin na sessão. */
    public static function login(array $admin): void
    {
        self::start();

        // Gera um novo ID de sessão e descarta o antigo (evita session fixation)
        session_regenerate_id(true);

        // Guarda só o ID na sessão; os demais dados vêm do banco quando precisar
        $_SESSION['admin_id'] = (int) $admin['id_administrador'];

        // Força recarregar o usuário do banco na próxima chamada a user()
        self::$userLoaded = false;
    }

    /** Encerra o login: limpa a sessão e o cache do usuário. */
    public static function logout(): void
    {
        self::start();

        // Apaga todos os dados da sessão
        $_SESSION = [];

        // Troca o ID da sessão por um novo
        session_regenerate_id(true);

        // Limpa o cache em memória
        self::$user = null;
        self::$userLoaded = false;
    }

    /**
     * Administrador logado, lido do banco a cada requisição:
     * assim, mudanças de nível ou exclusão valem imediatamente.
     */
    public static function user(): ?array
    {
        // Se já buscou nesta requisição, devolve o que está em cache
        if (self::$userLoaded) {
            return self::$user;
        }

        self::start();

        // Marca como carregado e assume "ninguém logado" até provar o contrário
        self::$userLoaded = true;
        self::$user = null;

        // Pega o ID salvo na sessão (null se não estiver logado)
        $id = $_SESSION['admin_id'] ?? null;

        if (is_int($id)) {
            // Busca os dados atualizados do admin no banco
            self::$user = Admin::find($id);

        // Admin foi excluído: remove o ID da sessão para "deslogar" de fato
            if (self::$user === null) {
                unset($_SESSION['admin_id']);
            }
        }

        return self::$user;
    }

    // ----- CSRF -----

    /** Retorna o token CSRF da sessão (cria um se ainda não existir). */
    public static function csrfToken(): string
    {
        self::start();

        if (empty($_SESSION['csrf_token'])) {
            // Gera um token aleatório seguro (64 caracteres hexadecimais)
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /** Confere se o token enviado no formulário (POST) é igual ao da sessão. */
    public static function csrfValid(): bool
    {
        self::start();

        $session = $_SESSION['csrf_token'] ?? ''; // Token guardado na sessão
        $form = $_POST['csrf_token'] ?? '';  // Token enviado pelo formulário

        // Válido só se ambos forem texto não vazio e idênticos
        // hash_equals compara em tempo constante (evita ataques de timing)
        return is_string($session) && $session !== ''
            && is_string($form) && hash_equals($session, $form);
    }

    // ----- Flash -----

    /** Guarda uma mensagem temporária (ex.: "Salvo com sucesso") para a próxima página. */
    public static function flash(string $type, string $message): void
    {
        self::start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** Lê a mensagem flash e já a apaga, para aparecer só uma vez. */
    public static function pullFlash(): ?array
    {
        self::start();
        $flash = $_SESSION['flash'] ?? null;

        // Remove da sessão depois de ler
        unset($_SESSION['flash']);

        return $flash;
    }
}
