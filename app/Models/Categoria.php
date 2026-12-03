<?php

declare(strict_types=1);

namespace App\Models;

class Categoria
{
    /**
     * Chave = slug da URL
     * A ordem aqui é a ordem em que aparecem no menu e nos formulários.
     */
    public const ROTAS = [
        'entenda'  => 'Entenda o racismo',
        'conheca'  => 'Conheça seus direitos',
        'denuncie' => 'Denuncie o racismo',
        'acoes'    => 'Ações afirmativas e cotas',
    ];
    
    /**
     * Somente as quatro categorias usadas para artigos.
     *
     * @return array
     */
    public static function contentCategories(): array
    {
        $nomes = array_values(self::ROTAS);
        $in = implode(',', array_fill(0, count($nomes), '?'));

        $stmt = Database::connect()->prepare(
            "SELECT id_categoria, nome, descricao
             FROM categoria
             WHERE nome IN ($in)
             ORDER BY FIELD(nome, $in)"
        );
        // Os "?" aparecem duas vezes (IN e FIELD), então os nomes são passados duas vezes.
        $stmt->execute(array_merge($nomes, $nomes));

        return $stmt->fetchAll();
    }

    /**
     * Procura uma categoria pelo nome exato.
     *
     * @param string $nome
     * @return array|null
     */
    public static function findByName(string $nome): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_categoria, nome, descricao FROM categoria WHERE nome = :nome LIMIT 1'
        );
        $stmt->execute(['nome' => $nome]);

        return $stmt->fetch() ?: null;
    }
    
    /**
     * IDs somente das quatro categorias de conteúdo.
     *
     * @return array
     */
    public static function contentCategoryIds(): array
    {
        return array_map(
            'intval',
            array_column(self::contentCategories(), 'id_categoria')
        );
    }

    /**
     * Devolve o slug ("entenda", "conheca"...) de um nome de categoria, ou null se não existir.
     *
     * @param string $nome
     * @return string|null
     */
    public static function slugPorNome(string $nome): ?string
    {
        $slug = array_search($nome, self::ROTAS, true);

        return $slug === false ? null : (string) $slug;
    }
}