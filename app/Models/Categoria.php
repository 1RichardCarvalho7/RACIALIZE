<?php

declare(strict_types=1);

namespace App\Models;

class Categoria
{
    /** As quatro categorias de conteúdo do site, na ordem em que aparecem no menu. */
    private const NOMES_CONTEUDO = [
        'Entenda o racismo',
        'Conheça seus direitos',
        'Denuncie o racismo',
        'Ações afirmativas e cotas',
    ];

    /** @return array<int, array> */
    public static function all(): array
    {
        return Database::connect()->query(
            'SELECT id_categoria, nome, descricao
             FROM categoria
             ORDER BY nome ASC'
        )->fetchAll();
    }

    /** @return array<int, array> Somente as quatro categorias usadas para artigos. */
    public static function contentCategories(): array
    {
        return Database::connect()->query(
            "SELECT id_categoria, nome, descricao
             FROM categoria
             WHERE nome IN (
                'Entenda o racismo',
                'Conheça seus direitos',
                'Denuncie o racismo',
                'Ações afirmativas e cotas'
             )
             ORDER BY FIELD(nome,
                'Entenda o racismo',
                'Conheça seus direitos',
                'Denuncie o racismo',
                'Ações afirmativas e cotas'
             )"
        )->fetchAll();
    }

    /** Procura uma categoria pelo nome exato. */
    public static function findByName(string $nome): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_categoria, nome, descricao FROM categoria WHERE nome = :nome LIMIT 1'
        );
        $stmt->execute(['nome' => $nome]);

        return $stmt->fetch() ?: null;
    }

    /** @return array<int, int> IDs somente das quatro categorias de conteúdo. */
    public static function contentCategoryIds(): array
    {
        return array_map(
            'intval',
            array_column(self::contentCategories(), 'id_categoria')
        );
    }
}
