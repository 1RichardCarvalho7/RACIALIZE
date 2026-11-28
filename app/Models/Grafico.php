<?php

declare(strict_types=1);

namespace App\Models;

class Grafico
{
    /** Lista para a tabela do painel (com categoria e autor). */
    public static function all(): array
    {
        return Database::connect()->query(
            'SELECT g.id_grafico, g.titulo, g.imagem,
                    c.nome AS categoria,
                    ad.nome AS autor
             FROM grafico g
             INNER JOIN categoria c ON c.id_categoria = g.id_categoria
             INNER JOIN administrador ad ON ad.id_administrador = g.id_administrador
             ORDER BY g.id_grafico DESC'
        )->fetchAll();
    }

    /** Gráficos de uma categoria, exibidos abaixo dos cards dos artigos. */
    public static function byCategory(int $idCategoria): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_grafico, titulo, descricao, fonte_dados, imagem
             FROM grafico
             WHERE id_categoria = :categoria
             ORDER BY id_grafico DESC'
        );
        $stmt->execute(['categoria' => $idCategoria]);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_grafico, titulo, descricao, fonte_dados, imagem, id_administrador, id_categoria
             FROM grafico WHERE id_grafico = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public static function create(
        string $titulo,
        ?string $descricao,
        ?string $fonteDados,
        ?string $imagem,
        int $idAdministrador,
        int $idCategoria
    ): int {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO grafico (titulo, descricao, fonte_dados, imagem, id_administrador, id_categoria)
             VALUES (:titulo, :descricao, :fonte, :imagem, :admin, :categoria)'
        );
        $stmt->execute([
            'titulo' => $titulo,
            'descricao' => ($descricao === '' ? null : $descricao),
            'fonte' => ($fonteDados === '' ? null : $fonteDados),
            'imagem' => $imagem,
            'admin' => $idAdministrador,
            'categoria' => $idCategoria,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(
        int $id,
        string $titulo,
        ?string $descricao,
        ?string $fonteDados,
        ?string $imagem,
        int $idCategoria
    ): void {
        Database::connect()->prepare(
            'UPDATE grafico
             SET titulo = :titulo, descricao = :descricao, fonte_dados = :fonte,
                 imagem = :imagem, id_categoria = :categoria
             WHERE id_grafico = :id'
        )->execute([
            'titulo' => $titulo,
            'descricao' => ($descricao === '' ? null : $descricao),
            'fonte' => ($fonteDados === '' ? null : $fonteDados),
            'imagem' => $imagem,
            'categoria' => $idCategoria,
            'id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        Database::connect()
            ->prepare('DELETE FROM grafico WHERE id_grafico = :id')
            ->execute(['id' => $id]);
    }
}
