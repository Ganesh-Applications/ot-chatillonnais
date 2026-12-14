<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class CategoryField extends Field
{
    private const COLORS = [
        'red' => 'Rouge',
        'blue' => 'Bleu',
        'green' => 'Vert',
        'purple' => 'Violet'
    ];

    /**
     * Couleur utilisée quand ni la catégorie ni ses parents n'en ont.
     */
    public const DEFAULT_COLOR = 'blue';

    /**
     * Classes Tailwind « chip » par couleur (jetons chip/*) : étiquettes et pastilles de la carte illustrée.
     * Écrites en entier pour que Tailwind les détecte.
     */
    private const CHIP_CLASSES = [
        'red' => ['bg' => 'bg-chip-red-bg', 'border' => 'border-chip-red-border', 'text' => 'text-chip-red-text', 'dot' => 'bg-chip-red-border'],
        'blue' => ['bg' => 'bg-chip-blue-bg', 'border' => 'border-chip-blue-border', 'text' => 'text-chip-blue-text', 'dot' => 'bg-chip-blue-border'],
        'green' => ['bg' => 'bg-chip-green-bg', 'border' => 'border-chip-green-border', 'text' => 'text-chip-green-text', 'dot' => 'bg-chip-green-border'],
        'purple' => ['bg' => 'bg-chip-purple-bg', 'border' => 'border-chip-purple-border', 'text' => 'text-chip-purple-text', 'dot' => 'bg-chip-purple-border'],
    ];

    /**
     * Couleur d'une catégorie (clé de COLORS) : la sienne, sinon celle du parent le plus proche, sinon DEFAULT_COLOR.
     * Utilisée par les tags des cartes de fiches, les cartes de catégories et la carte illustrée.
     */
    public static function colorOf(int $termId): string
    {
        foreach ([$termId, ...get_ancestors($termId, 'category', 'taxonomy')] as $id) {
            $color = get_field('color', 'term_' . $id);

            if (is_string($color) && isset(self::COLORS[$color])) {
                return $color;
            }
        }

        return self::DEFAULT_COLOR;
    }

    /**
     * Données d'une carte de catégorie (composant x-category-card : bandeau « Accès rapides », sous-menus du header) :
     * name, url, image (bannière), icon (code SVG), color. Null si la catégorie n'existe pas.
     */
    public static function card(int $termId, ?string $name = null): ?array
    {
        $term = get_term($termId, 'category');

        if (! $term instanceof \WP_Term) {
            return null;
        }

        return [
            'name' => $name ?: $term->name,
            'url' => get_term_link($term),
            'image' => get_field('banner', $term) ?: null,
            'icon' => get_field('icon', $term) ?: null,
            'color' => self::colorOf($term->term_id),
        ];
    }

    /**
     * Classes « chip » d'une couleur (clés bg, border, text, dot), DEFAULT_COLOR si elle est inconnue.
     */
    public static function chipClasses(string $color): array
    {
        return self::CHIP_CLASSES[$color] ?? self::CHIP_CLASSES[self::DEFAULT_COLOR];
    }

    public function fields(): array
    {
        $fields = Builder::make('category_field');

        $fields
            ->setLocation('taxonomy', '==', 'category');

        $fields
            ->addSelect('color', [
                'label' => 'Couleur',
                'choices' => self::COLORS
            ])
            ->addTextarea('icon', [
                'label' => 'Icon',
                'instructions' => 'Code svg d\'une icône utilisant currentColor',
            ])
            ->addImage('banner', [
                'label' => 'Image de bandeau',
                'return_format' => 'integer',
            ])
        ;

        return $fields->build();
    }
}
