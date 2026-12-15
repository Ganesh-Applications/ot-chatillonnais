<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use App\Fields\Partials\ContentPartial;
use Log1x\AcfComposer\Builder;

class LinksBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Titre et liens';

    /**
     * The block slug (vue : resources/views/blocks/links.blade.php).
     *
     * @var string
     */
    public $slug = 'links';

    /**
     * Catégorie « Liens » de l'inserteur, déclarée dans app/setup.php.
     *
     * @var string
     */
    public $category = 'sections-links';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Surtitre, titre et contenu (texte, encadré, accordéon) à gauche, liste de liens en boutons à droite';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'admin-links';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'surtitle' => 'Besoin d’aide ?',
        'title' => 'Infos [pratiques]',
        ContentPartial::NAME => [
            ['acf_fc_layout' => 'text', 'text' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec dictum justo eget commodo accumsan.</p>'],
        ],
        'links' => [
            ['link' => ['url' => '#', 'title' => 'Comment venir', 'target' => '']],
            ['link' => ['url' => '#', 'title' => 'Nous contacter', 'target' => '']],
        ],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        return [
            'surtitle' => trim((string) $value('surtitle')),
            'title' => $this->splitTitle(trim((string) $value('title'))),
            'body' => ContentPartial::format($value(ContentPartial::NAME)),
            // Uniquement les liens renseignés
            'links' => array_values(array_filter(
                array_column(is_array($value('links')) ? $value('links') : [], 'link'),
                fn ($link) => ! empty($link['url'])
            )),
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('links');

        $fields
            ->addText('surtitle', [
                'label' => 'Surtitre',
                'default_value' => $this->example['surtitle'],
            ])
            ->addText('title', [
                'label' => 'Titre',
                'instructions' => $this->highlightInstructions,
                'default_value' => $this->example['title'],
            ])
            // Pas de boutons : les liens du bloc en tiennent lieu
            ->addPartial(ContentPartial::class, ['layouts' => ['text', 'box', 'accordion']])
            ->addRepeater('links', [
                'label' => 'Liens',
                'instructions' => 'Affichés en boutons, sur deux colonnes sur grand écran.',
                'button_label' => 'Ajouter un lien',
                'layout' => 'table',
            ])
                ->addLink('link', [
                    'label' => 'Lien',
                    'return_format' => 'array',
                ])
            ->endRepeater();

        return $fields->build();
    }
}
