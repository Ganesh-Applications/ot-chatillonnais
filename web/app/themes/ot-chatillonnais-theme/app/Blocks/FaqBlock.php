<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use Log1x\AcfComposer\Builder;

class FaqBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'FAQ';

    /**
     * The block slug (vue : resources/views/blocks/faq.blade.php).
     *
     * @var string
     */
    public $slug = 'faq';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Titre, texte et questions en accordéon, avec photo scotchée optionnelle';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'editor-help';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'title' => '[Titre] 2',
        'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>',
        'questions' => [
            ['question' => 'Question n°1', 'answer' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p>'],
            ['question' => 'Question n°2', 'answer' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p>'],
            ['question' => 'Question n°3', 'answer' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p>'],
            ['question' => 'Question n°4', 'answer' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p>'],
            ['question' => 'Question n°5', 'answer' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p>'],
        ],
        'show_image' => 1,
        'image' => null,
        'decor' => 'oak',
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        return [
            'title' => $this->splitTitle(trim((string) $value('title'))),
            'content' => $value('content'),
            // Uniquement les questions renseignées
            'questions' => array_values(array_filter(
                $value('questions') ?: [],
                fn ($item) => ! empty($item['question'])
            )),
            // Photo affichée si activée ; sans photo choisie, un emplacement vide la remplace
            'showImage' => (bool) $value('show_image'),
            'image' => $value('image'),
            'decor' => $value('decor') ?: 'none',
            // Nom commun des <details> : une seule question ouverte à la fois dans ce bloc
            'accordionName' => wp_unique_id('faq-'),
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('faq');

        $fields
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
            ->addRepeater('questions', [
                'label' => 'Questions',
                'button_label' => 'Ajouter une question',
                'layout' => 'block',
            ])
                ->addText('question', [
                    'label' => 'Question',
                    'required' => 1,
                ])
                ->addWysiwyg('answer', [
                    'label' => 'Réponse',
                    'tabs' => 'visual',
                    'toolbar' => 'basic',
                    'media_upload' => 0,
                ])
            ->endRepeater()
            ->addTrueFalse('show_image', [
                'label' => 'Afficher une photo',
                'ui' => 1,
                'default_value' => $this->example['show_image'],
            ])
            ->addImage('image', [
                'label' => 'Photo',
                'return_format' => 'id',
                'preview_size' => 'medium',
            ])
                ->conditional('show_image', '==', '1')
            ->addSelect('decor', [
                'label' => 'Décor',
                'choices' => [
                    'none' => 'Aucun',
                    'grapes' => 'Grappe',
                    'oak' => 'Feuille de chêne',
                ],
                'default_value' => $this->example['decor'],
            ]);

        return $fields->build();
    }
}
