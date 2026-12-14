<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use App\Fields\CategoryField;
use Log1x\AcfComposer\Builder;
use WP_Term;

class QuickAccessBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Accès rapides';

    /**
     * The block slug (vue : resources/views/blocks/quick-access.blade.php).
     *
     * @var string
     */
    public $slug = 'quick-access';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Cartes photo des catégories choisies, avec un encadré de liens personnalisable';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'screenoptions';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'surtitle' => 'Avant de partir',
        'title' => 'Préparer ma venue',
        'categories' => [],
        'show_box' => 1,
        'box_title' => 'S’inspirer',
        'box_text' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam porttitor arcu quis consectetur posuere.</p><p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>',
        'box_links' => [],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        // Cartes : catégories dans l'ordre choisi ; photo, icône et couleur viennent des champs de la catégorie
        $cards = [];

        foreach ($value('categories') ?: [] as $termId) {
            $term = get_term((int) $termId, 'category');

            if (! $term instanceof WP_Term) {
                continue;
            }

            $cards[] = [
                'name' => $term->name,
                'url' => get_term_link($term),
                'image' => get_field('banner', $term) ?: null,
                'icon' => get_field('icon', $term) ?: null,
                'color' => CategoryField::colorOf($term->term_id),
            ];
        }

        // Encadré : affiché s'il est activé et a un contenu ; uniquement les liens renseignés
        $box = null;

        if ($value('show_box')) {
            $box = [
                'title' => trim((string) $value('box_title')),
                'text' => $value('box_text'),
                'links' => array_values(array_filter(
                    array_column(is_array($value('box_links')) ? $value('box_links') : [], 'link'),
                    fn ($link) => ! empty($link['url'])
                )),
            ];

            if ($box['title'] === '' && ! $box['text'] && ! $box['links']) {
                $box = null;
            }
        }

        // Mise en page (grand écran) : rangées de 4 cartes ; avec l'encadré, les cartes qui dépassent un multiple de 4
        // partagent la dernière rangée avec lui (maquette : 4 cartes, puis 1 carte + l'encadré)
        $lastRowCount = $box ? count($cards) % 4 : 0;

        return [
            'surtitle' => trim((string) $value('surtitle')),
            'title' => $this->splitTitle(trim((string) $value('title'))),
            'gridCards' => array_slice($cards, 0, count($cards) - $lastRowCount),
            'lastRowCards' => array_slice($cards, count($cards) - $lastRowCount),
            'box' => $box,
            // Dans l'éditeur, sans catégorie : invite à en choisir
            'preview' => (bool) $this->preview,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('quick_access');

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
            ->addTaxonomy('categories', [
                'label' => 'Catégories',
                'instructions' => 'Affichées dans cet ordre. La photo (image de bandeau), l’icône et la couleur sont celles de la catégorie.',
                'taxonomy' => 'category',
                'field_type' => 'multi_select',
                'return_format' => 'id',
                'add_term' => 0,
                'save_terms' => 0,
                'load_terms' => 0,
            ])
            ->addTrueFalse('show_box', [
                'label' => 'Afficher l’encadré',
                'instructions' => 'Encadré papier avec un titre, un texte et des liens, à la suite des cartes.',
                'ui' => 1,
                'default_value' => $this->example['show_box'],
            ])
            ->addText('box_title', [
                'label' => 'Titre de l’encadré',
                'default_value' => $this->example['box_title'],
            ])
                ->conditional('show_box', '==', '1')
            ->addWysiwyg('box_text', [
                'label' => 'Texte de l’encadré',
                'tabs' => 'visual',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'default_value' => $this->example['box_text'],
            ])
                ->conditional('show_box', '==', '1')
            ->addRepeater('box_links', [
                'label' => 'Liens de l’encadré',
                'button_label' => 'Ajouter un lien',
                'layout' => 'table',
            ])
                ->conditional('show_box', '==', '1')

                ->addLink('link', [
                    'label' => 'Lien',
                    'return_format' => 'array',
                ])
            ->endRepeater();

        return $fields->build();
    }
}
