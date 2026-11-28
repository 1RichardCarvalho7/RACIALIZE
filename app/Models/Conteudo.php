<?php

declare(strict_types=1);

namespace App\Models;

class Conteudo
{
    public static function categorias(): array
    {
        return Database::connect()->query('SELECT id_categoria,nome FROM categoria ORDER BY nome')->fetchAll();
    }
    
    public static function all(): array
    {
        return Database::connect()->query('SELECT a.*, c.nome categoria, (SELECT v.titulo FROM video v WHERE v.id_artigo=a.id_artigo LIMIT 1) video_titulo FROM artigo a JOIN categoria c ON c.id_categoria=a.id_categoria ORDER BY a.data_publicacao DESC,a.id_artigo DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connect();
        $s = $pdo->prepare('SELECT * FROM artigo WHERE id_artigo=?');
        $s->execute([$id]);
        $a = $s->fetch();
        if (!$a) return null;
        $s = $pdo->prepare('SELECT * FROM video WHERE id_artigo=? LIMIT 1');
        $s->execute([$id]);
        $a['video'] = $s->fetch() ?: null;
        return $a;
    }

    public static function save(array $d, int $admin, ?int $id = null, ?string $videoUrl = null): int
    {
        $pdo = Database::connect();
        if ($id) {
            $s = $pdo->prepare('UPDATE artigo SET titulo=?,conteudo=?,data_publicacao=?,id_categoria=? WHERE id_artigo=?');
            $s->execute([$d['titulo'], $d['conteudo'], $d['data_publicacao'] ?: null, $d['id_categoria'], $id]);
        } else {
            $s = $pdo->prepare('INSERT INTO artigo(titulo,conteudo,data_publicacao,id_administrador,id_categoria) VALUES(?,?,?,?,?)');
            $s->execute([$d['titulo'], $d['conteudo'], $d['data_publicacao'] ?: null, $admin, $d['id_categoria']]);
            $id = (int)$pdo->lastInsertId();
        }

        if ($d['video_titulo'] && $videoUrl) {
            $s = $pdo->prepare('SELECT id_video FROM video WHERE id_artigo=? LIMIT 1');
            $s->execute([$id]);
            $existing = $s->fetchColumn();
            if ($existing) {
                $s = $pdo->prepare('UPDATE video SET titulo=?,descricao=?,url_video=?,id_administrador=?,id_categoria=? WHERE id_video=?');
                $s->execute([$d['video_titulo'], $d['video_descricao'] ?: null, $videoUrl, $admin, $d['id_categoria'], $existing]);
            } else {
                $s = $pdo->prepare('INSERT INTO video(titulo,descricao,url_video,id_administrador,id_categoria,id_artigo) VALUES(?,?,?,?,?,?)');
                $s->execute([$d['video_titulo'], $d['video_descricao'] ?: null, $videoUrl, $admin, $d['id_categoria'], $id]);
            }
        } elseif ($id && !$d['video_titulo']) {
            $pdo->prepare('DELETE FROM video WHERE id_artigo=?')->execute([$id]);
        }
        return $id;
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connect();
        $pdo->prepare('DELETE FROM video WHERE id_artigo=?')->execute([$id]);
        $pdo->prepare('DELETE FROM artigo WHERE id_artigo=?')->execute([$id]);
    }
}
