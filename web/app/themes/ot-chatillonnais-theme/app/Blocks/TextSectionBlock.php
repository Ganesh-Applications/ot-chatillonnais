<?php

namespace App\Blocks;

use App\Blocks\Concerns\HasDecor;
use App\Blocks\Concerns\HighlightsTitle;
use App\Fields\Partials\ContentPartial;
use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * Base des bandeaux de texte (TextBlock, TextColumnsBlock) : colonnes de texte (titre, contenu flexible),
 * fond papier et décor (abstraite : ignorée par ACF Composer lors de la découverte des blocs).
 */
abstract class TextSectionBlock extends SectionBlock
{
    use HasDecor;
    use HighlightsTitle;

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'text';

    /**
     * Colonne d'exemple (aperçu de l'inserteur et valeurs par défaut).
     */
    protected array $exampleColumn = [
        'title' => 'Titre 2',
        ContentPartial::NAME => [
            ['acf_fc_layout' => 'text', 'text' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere. <strong>Pellentesque habitant</strong> morbi tristique senectus et netus et <a href="#">malesuada fames</a> ac turpis egestas.</p>'],
            ['acf_fc_layout' => 'buttons', 'links' => [['link' => ['url' => '#', 'title' => 'En savoir plus', 'target' => '']]]],
        ],
    ];

    /**
     * Fond et décor par défaut.
     */
    protected array $exampleBackground = [
        'paper' => 0,
        'decor' => 'grapes',
    ];

    /**
     * Ajoute les champs d'une colonne (titre, contenu flexible) au bloc ou à un répéteur ; renvoie celui-ci.
     */
    protected function addColumnFields(object $fields): object
    {
        return $fields
            ->addText('title', [
                'label' => 'Titre',
                'instructions' => $this->highlightInstructions,
                'default_value' => $this->exampleColumn['title'],
            ])
            ->addPartial(ContentPartial::class);
    }

    /**
     * Ajoute les champs « Fond papier » et « Décor » (pas de décor sur fond papier).
     */
    protected function addBackgroundFields(FieldsBuilder $fields): FieldsBuilder
    {
        $fields->addTrueFalse('paper', [
            'label' => 'Fond papier',
            'instructions' => 'Fond brun aux bords déchirés.',
            'ui' => 1,
            'default_value' => $this->exampleBackground['paper'],
        ]);

        $this->addDecorField($fields, $this->exampleBackground['decor'], 'Affiché sur grand écran seulement.')
            ->conditional('paper', '==', '0');

        return $fields;
    }

    /**
     * Colonne prête pour la vue : titre découpé, contenu flexible formaté.
     */
    protected function column(array $column): array
    {
        return [
            'title' => $this->splitTitle($column['title'] ?? ''),
            'body' => ContentPartial::format($column[ContentPartial::NAME] ?? []),
        ];
    }

    /**
     * Fond papier et décor choisis ; le décor est ignoré sur fond papier.
     */
    protected function background(): array
    {
        $paper = (bool) (get_field('paper') ?? $this->exampleBackground['paper']);

        return [
            'paper' => $paper,
            'decor' => $paper ? 'none' : $this->decor(get_field('decor') ?: $this->exampleBackground['decor']),
        ];
    }
}
