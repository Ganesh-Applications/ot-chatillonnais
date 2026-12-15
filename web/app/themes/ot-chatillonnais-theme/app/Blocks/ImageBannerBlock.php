<?php

namespace App\Blocks;

use Log1x\AcfComposer\Builder;

class ImageBannerBlock extends SectionBlock
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Texte sur image';

    /**
     * The block slug (vue : resources/views/blocks/image-banner.blade.php).
     *
     * @var string
     */
    public $slug = 'image-banner';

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
    public $description = 'Titre et texte centrés sur une image de fond assombrie';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'cover-image';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'image' => null,
        'title' => 'Titre 2',
        'content' => '<p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p><p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>',
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        return [
            'image' => $value('image'),
            'title' => $value('title'),
            'content' => $value('content'),
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('image_banner');

        $fields
            ->addImage('image', [
                'label' => 'Image de fond',
                'return_format' => 'id',
                'preview_size' => 'medium',
            ])
            ->addText('title', [
                'label' => 'Titre',
                'default_value' => $this->example['title'],
            ])
            ->addWysiwyg('content', [
                'label' => 'Texte',
                'tabs' => 'visual',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'default_value' => $this->example['content'],
            ]);

        return $fields->build();
    }
}
