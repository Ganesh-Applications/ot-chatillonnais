<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use Log1x\AcfComposer\Builder;

class TextBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Texte';

    /**
     * The block slug (vue : resources/views/blocks/text-block.blade.php).
     *
     * @var string
     */
    public $slug = 'text-block';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Une ou deux colonnes de texte (titre, texte riche, boutons), sur le fond de la page ou sur fond brun';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'text';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'columns' => [
            [
                'title' => 'Titre 2',
                'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere. <strong>Pellentesque habitant</strong> morbi tristique senectus et netus et <a href="#">malesuada fames</a> ac turpis egestas.</p>',
                'links' => [
                    ['link' => ['url' => '#', 'title' => 'En savoir plus', 'target' => '']],
                ],
            ],
        ],
        'dark' => 0,
        'decor' => 'grapes',
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Répéteur sans valeur (null, ou false dans l'éditeur) : colonne par défaut (« min 1 » empêche de le vider)
        $rows = get_field('columns');
        $rows = is_array($rows) ? $rows : $this->example['columns'];

        $columns = array_map(fn ($column) => [
            'title' => $this->splitTitle($column['title'] ?? ''),
            'content' => $column['content'] ?? '',
            // Uniquement les liens renseignés
            'links' => array_values(array_filter(
                array_column(is_array($column['links'] ?? null) ? $column['links'] : [], 'link'),
                fn ($link) => ! empty($link['url'])
            )),
        ], array_slice($rows, 0, 2));

        return [
            'columns' => $columns,
            'dark' => (bool) (get_field('dark') ?? $this->example['dark']),
            'decor' => get_field('decor') ?: $this->example['decor'],
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('text_block');
        $default = $this->example['columns'][0];

        // Valeurs par défaut : un bloc inséré dans l'éditeur arrive pré-rempli (la première colonne, créée par « min »)
        $fields
            ->addRepeater('columns', [
                'label' => 'Colonnes',
                'instructions' => 'Une ou deux colonnes.',
                'min' => 1,
                'max' => 2,
                'layout' => 'block',
                'button_label' => 'Ajouter une colonne',
            ])
                ->addText('title', [
                    'label' => 'Titre',
                    'instructions' => $this->highlightInstructions,
                    'default_value' => $default['title'],
                ])
                ->addWysiwyg('content', [
                    'label' => 'Texte',
                    'tabs' => 'visual',
                    'toolbar' => 'basic',
                    'media_upload' => 0,
                    'default_value' => $default['content'],
                ])
                ->addRepeater('links', [
                    'label' => 'Boutons',
                    'button_label' => 'Ajouter un bouton',
                    'layout' => 'table',
                ])
                    ->addLink('link', [
                        'label' => 'Lien',
                        'return_format' => 'array',
                    ])
                ->endRepeater()
            ->endRepeater()
            ->addTrueFalse('dark', [
                'label' => 'Fond foncé',
                'instructions' => 'Fond brun aux bords déchirés.',
                'ui' => 1,
                'default_value' => $this->example['dark'],
            ])
            ->addSelect('decor', [
                'label' => 'Décor',
                'instructions' => 'Affiché sur grand écran seulement.',
                'choices' => [
                    'none' => 'Aucun',
                    'grapes' => 'Grappe',
                    'oak' => 'Feuille de chêne',
                ],
                'default_value' => $this->example['decor'],
            ])
                ->conditional('dark', '==', '0')
        ;

        return $fields->build();
    }
}
