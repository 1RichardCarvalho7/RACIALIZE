<?php

declare(strict_types=1);

namespace App\Models;

class Video
{
    /** Vídeo do artigo (o formulário trabalha com um vídeo por artigo). */
    public static function findByArtigo(int $idArtigo): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_video, titulo, descricao, url_video, id_administrador, id_categoria, id_artigo
             FROM video WHERE id_artigo = :id ORDER BY id_video ASC LIMIT 1'
        );
        $stmt->execute(['id' => $idArtigo]);

        return $stmt->fetch() ?: null;
    }

    public static function create(
        string $titulo,
        ?string $descricao,
        string $urlVideo,
        int $idAdministrador,
        int $idCategoria,
        int $idArtigo
    ): int {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO video (titulo, descricao, url_video, id_administrador, id_categoria, id_artigo)
             VALUES (:titulo, :descricao, :url, :admin, :categoria, :artigo)'
        );
        $stmt->execute([
            'titulo' => $titulo,
            'descricao' => ($descricao === '' ? null : $descricao),
            'url' => $urlVideo,
            'admin' => $idAdministrador,
            'categoria' => $idCategoria,
            'artigo' => $idArtigo,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(
        int $id,
        string $titulo,
        ?string $descricao,
        string $urlVideo,
        int $idCategoria
    ): void {
        Database::connect()->prepare(
            'UPDATE video
             SET titulo = :titulo, descricao = :descricao, url_video = :url, id_categoria = :categoria
             WHERE id_video = :id'
        )->execute([
            'titulo' => $titulo,
            'descricao' => ($descricao === '' ? null : $descricao),
            'url' => $urlVideo,
            'categoria' => $idCategoria,
            'id' => $id,
        ]);
    }

    public static function deleteByArtigo(int $idArtigo): void
    {
        Database::connect()
            ->prepare('DELETE FROM video WHERE id_artigo = :id')
            ->execute(['id' => $idArtigo]);
    }
}
