<?php

declare(strict_types=1);

namespace App\Models;

class Artigo
{
    /** Lista para a tabela do painel (com categoria, autor e se há vídeo). */
    public static function all(): array
    {
        return Database::connect()->query(
            'SELECT a.id_artigo, a.titulo, a.data_publicacao,
                    c.nome AS categoria,
                    ad.nome AS autor,
                    (SELECT COUNT(*) FROM video v WHERE v.id_artigo = a.id_artigo) AS total_videos
             FROM artigo a
             INNER JOIN categoria c ON c.id_categoria = a.id_categoria
             INNER JOIN administrador ad ON ad.id_administrador = a.id_administrador
             ORDER BY a.data_publicacao DESC, a.id_artigo DESC'
        )->fetchAll();
    }

    /** Lista resumida dos artigos públicos de uma categoria para montar os cards. */
    public static function byCategory(int $idCategoria): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT a.id_artigo, a.titulo, a.data_publicacao,
                    LEFT(a.conteudo, 240) AS resumo,
                    (SELECT COUNT(*) FROM video v WHERE v.id_artigo = a.id_artigo) AS tem_video
             FROM artigo a
             WHERE a.id_categoria = :categoria
             ORDER BY a.data_publicacao DESC, a.id_artigo DESC'
        );
        $stmt->execute(['categoria' => $idCategoria]);

        return $stmt->fetchAll();
    }

    /** Busca o artigo e, se existir, o vídeo vinculado. */
    public static function findPublic(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT a.id_artigo, a.titulo, a.conteudo, a.data_publicacao,
                    c.id_categoria, c.nome AS categoria
             FROM artigo a
             INNER JOIN categoria c ON c.id_categoria = a.id_categoria
             WHERE a.id_artigo = :id'
        );
        $stmt->execute(['id' => $id]);
        $artigo = $stmt->fetch();

        if (!$artigo) {
            return null;
        }

        $video = Video::findByArtigo($id);
        $artigo['video_titulo'] = $video['titulo'] ?? null;
        $artigo['video_descricao'] = $video['descricao'] ?? null;
        $artigo['url_video'] = $video['url_video'] ?? null;

        return $artigo;
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_artigo, titulo, conteudo, data_publicacao, id_administrador, id_categoria
             FROM artigo WHERE id_artigo = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public static function create(
        string $titulo,
        string $conteudo,
        string $dataPublicacao,
        int $idAdministrador,
        int $idCategoria
    ): int {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO artigo (titulo, conteudo, data_publicacao, id_administrador, id_categoria)
             VALUES (:titulo, :conteudo, :data, :admin, :categoria)'
        );
        $stmt->execute([
            'titulo' => $titulo,
            'conteudo' => $conteudo,
            'data' => $dataPublicacao,
            'admin' => $idAdministrador,
            'categoria' => $idCategoria,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(
        int $id,
        string $titulo,
        string $conteudo,
        string $dataPublicacao,
        int $idCategoria
    ): void {
        Database::connect()->prepare(
            'UPDATE artigo
             SET titulo = :titulo, conteudo = :conteudo,
                 data_publicacao = :data, id_categoria = :categoria
             WHERE id_artigo = :id'
        )->execute([
            'titulo' => $titulo,
            'conteudo' => $conteudo,
            'data' => $dataPublicacao,
            'categoria' => $idCategoria,
            'id' => $id,
        ]);
    }

    /** Os vídeos vinculados devem ser removidos antes (chave estrangeira). */
    public static function delete(int $id): void
    {
        Database::connect()
            ->prepare('DELETE FROM artigo WHERE id_artigo = :id')
            ->execute(['id' => $id]);
    }
}
