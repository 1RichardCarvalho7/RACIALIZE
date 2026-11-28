<?php

declare(strict_types=1);

namespace App\Validators;

class ArtigoValidator
{
    /** Verifica apenas os campos necessários para salvar o artigo. */
    public function validate(array $input, array $categoriasValidas): array
    {
        $errors = [];

        if (trim($input['titulo'] ?? '') === '') {
            $errors['titulo'] = 'Informe o título do artigo.';
        }

        if (trim($input['conteudo'] ?? '') === '') {
            $errors['conteudo'] = 'Informe o conteúdo do artigo.';
        }

        if (!in_array((int) ($input['id_categoria'] ?? 0), $categoriasValidas, true)) {
            $errors['id_categoria'] = 'Selecione uma categoria.';
        }

        // A data é opcional. Quando preenchida, precisa existir no calendário.
        $data = $input['data_publicacao'] ?? '';
        if ($data !== '') {
            $partes = explode('-', $data);
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)
                || !checkdate((int) ($partes[1] ?? 0), (int) ($partes[2] ?? 0), (int) ($partes[0] ?? 0))) {
                $errors['data_publicacao'] = 'Informe uma data válida.';
            }
        }

        // O vídeo é opcional. Se houver URL, também é necessário informar um título.
        $url = trim($input['video_url'] ?? '');
        $protocolo = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if ($url !== '' && (!filter_var($url, FILTER_VALIDATE_URL)
            || !in_array($protocolo, ['http', 'https'], true))) {
            $errors['video_url'] = 'Informe uma URL válida (http:// ou https://).';
        }

        if ($url !== '' && trim($input['video_titulo'] ?? '') === '') {
            $errors['video_titulo'] = 'Informe o título do vídeo.';
        }

        return $errors;
    }
}
