<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use Log1x\AcfComposer\Builder;
use phpDocumentor\Reflection\PseudoTypes\Conditional;

class ImageTextBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Image et texte';

    /**
     * The block slug (vue : resources/views/blocks/image-text.blade.php).
     *
     * @var string
     */
    public $slug = 'image-text';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Photo scotchée entourée d’un cercle dessiné, à côté d’un titre, d’un texte et d’un encadré optionnel';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'align-pull-left';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'image' => null,
        'image_position' => 'left',
        'show_circle' => 1,
        'title' => '[Titre] 2',
        'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p><p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>',
        'show_box' => 1,
        'box' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p><p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>',
        'content_after' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>',
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        // Encadré et texte de suite : seulement si l'encadré est activé (« 0 » brut ou false le désactivent)
        $showBox = (bool) $value('show_box');

        return [
            'image' => $value('image'),
            'imageRight' => $value('image_position') === 'right',
            // « 0 » brut ou false masquent le cercle
            'showCircle' => (bool) $value('show_circle'),
            'title' => $this->splitTitle(trim((string) $value('title'))),
            'content' => $value('content'),
            'box' => $showBox ? $value('box') : null,
            'contentAfter' => $showBox ? $value('content_after') : null,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('image_text');

        $fields
            ->addImage('image', [
                'label' => 'Photo',
                'return_format' => 'id',
                'preview_size' => 'medium',
            ])
            ->addButtonGroup('image_position', [
                'label' => 'Position de la photo',
                'choices' => [
                    'left' => 'À gauche',
                    'right' => 'À droite',
                ],
                'default_value' => $this->example['image_position'],
            ])
            ->addTrueFalse('show_circle', [
                'label' => 'Cercle dessiné autour de la photo',
                'ui' => 1,
                'default_value' => $this->example['show_circle'],
            ])
            ->addText('title', [
                'label' => 'Titre',
                'instructions' => $this->highlightInstructions,
                'default_value' => $this->example['title'],
            ])
            ->addWysiwyg('content', [
                'label' => 'Texte',
                'tabs' => 'visual',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'default_value' => $this->example['content'],
            ])
            ->addTrueFalse('show_box', [
                'label' => 'Afficher un encadré',
                'ui' => 1,
                'default_value' => $this->example['show_box'],
            ])
            ->addWysiwyg('box', [
                'label' => 'Encadré',
                'tabs' => 'visual',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'default_value' => $this->example['box'],
            ])
                ->conditional('show_box', '==', '1')
            ->addWysiwyg('content_after', [
                'label' => 'Texte après l’encadré',
                'tabs' => 'visual',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'default_value' => $this->example['content_after'],
            ])
                ->conditional('show_box', '==', '1');

        return $fields->build();
    }
}
