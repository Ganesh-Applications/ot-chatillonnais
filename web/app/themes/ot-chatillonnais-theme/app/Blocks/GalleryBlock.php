<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use Log1x\AcfComposer\Builder;

class GalleryBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Galerie';

    /**
     * The block slug (vue : resources/views/blocks/photo-gallery.blade.php ; pas « gallery » : la classe wp-block-gallery ajoutée au bandeau recevrait la CSS du bloc Galerie natif).
     *
     * @var string
     */
    public $slug = 'photo-gallery';

    /**
     * Catégorie « Image » de l'inserteur, déclarée dans app/setup.php.
     *
     * @var string
     */
    public $category = 'sections-image';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Titre centré et mosaïque de photos en pleine largeur';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'format-gallery';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'title' => 'Titre 2',
        'images' => [],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        // Ratio largeur / hauteur de chaque photo : sert à répartir la largeur des lignes
        $images = array_values(array_filter(array_map(function ($id) {
            $meta = wp_get_attachment_metadata($id);

            if (empty($meta['width']) || empty($meta['height'])) {
                return null;
            }

            return ['id' => $id, 'ratio' => round($meta['width'] / $meta['height'], 3)];
        }, $value('images') ?: [])));

        return [
            'title' => $this->splitTitle(trim((string) $value('title'))),
            'images' => $images,
            // Dans l'éditeur, sans photo : emplacements vides pour visualiser la mosaïque
            'placeholders' => $this->preview && ! $images ? [1.7, 1.7, 1.7, 1.7, 1, 1.9, 1.9, 1.9, 2.3, 2.3, 2.3] : [],
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('gallery');

        $fields
            ->addText('title', [
                'label' => 'Titre',
                'instructions' => $this->highlightInstructions,
                'default_value' => $this->example['title'],
            ])
            ->addGallery('images', [
                'label' => 'Photos',
                'instructions' => 'Les photos se répartissent en lignes de même hauteur, dans l\'ordre de la galerie, et sont recadrées pour remplir chaque ligne.',
                'return_format' => 'id',
                'preview_size' => 'medium',
                'insert' => 'append',
                'mime_types' => 'jpg, jpeg, png, webp',
            ]);

        return $fields->build();
    }
}
