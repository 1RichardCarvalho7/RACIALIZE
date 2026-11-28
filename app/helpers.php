<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Prepara o endereço do vídeo para exibição na página do artigo. */
function videoDisplayInfo(string $videoUrl): array
{
    $host = strtolower((string) parse_url($videoUrl, PHP_URL_HOST));
    $path = (string) parse_url($videoUrl, PHP_URL_PATH);

    // YouTube: links completos, curtos, Shorts e links de incorporação.
    if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true)) {
        parse_str((string) parse_url($videoUrl, PHP_URL_QUERY), $query);
        $id = $query['v'] ?? '';

        if ($host === 'youtu.be') {
            $id = trim($path, '/');
        } elseif ($id === '' && preg_match('~^/(?:embed|shorts)/([^/]+)~', $path, $match)) {
            $id = $match[1];
        }

        if ($id !== '') {
            return ['type' => 'embed', 'url' => 'https://www.youtube-nocookie.com/embed/' . rawurlencode($id)];
        }
    }

    // Vimeo.
    if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)
        && preg_match('~/(?:video/)?([0-9]+)~', $path, $match)) {
        return ['type' => 'embed', 'url' => 'https://player.vimeo.com/video/' . $match[1]];
    }

    // Arquivos MP4, WebM ou OGV são reproduzidos pelo navegador.
    if (preg_match('~\.(mp4|webm|ogv)$~i', $path)) {
        return ['type' => 'file', 'url' => $videoUrl];
    }

    return ['type' => 'link', 'url' => $videoUrl];
}
