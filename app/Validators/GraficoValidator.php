<?php

declare(strict_types=1);

namespace App\Validators;

class GraficoValidator
{
    /** Verifica apenas os campos necessários para salvar o gráfico. */
    public function validate(array $input, array $categoriasValidas): array
    {
        $errors = [];

        $titulo = trim($input['titulo'] ?? '');
        if ($titulo === '') {
            $errors['titulo'] = 'Informe o título do gráfico.';
        } elseif (mb_strlen($titulo) > 200) {
            $errors['titulo'] = 'O título pode ter no máximo 200 caracteres.';
        }

        if (mb_strlen(trim($input['fonte_dados'] ?? '')) > 300) {
            $errors['fonte_dados'] = 'A fonte dos dados pode ter no máximo 300 caracteres.';
        }

        if (!in_array((int) ($input['id_categoria'] ?? 0), $categoriasValidas, true)) {
            $errors['id_categoria'] = 'Selecione uma categoria.';
        }

        // A imagem é uma URL (http ou https) e é obrigatória.
        $url = trim($input['imagem'] ?? '');
        $protocolo = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if ($url === '') {
            $errors['imagem'] = 'Informe a URL da imagem do gráfico.';
        } elseif (!filter_var($url, FILTER_VALIDATE_URL) || !in_array($protocolo, ['http', 'https'], true)) {
            $errors['imagem'] = 'Informe uma URL válida (http:// ou https://).';
        } elseif (mb_strlen($url) > 500) {
            $errors['imagem'] = 'A URL pode ter no máximo 500 caracteres.';
        }

        return $errors;
    }
}
