<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use App\Fields\CategoryField;
use App\Fields\Partials\ContentPartial;
use Log1x\AcfComposer\Builder;

class IllustratedMapBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Carte illustrée';

    /**
     * The block slug (vue : resources/views/blocks/illustrated-map.blade.php).
     *
     * @var string
     */
    public $slug = 'illustrated-map';

    /**
     * Catégorie « Spéciaux » de l'inserteur, déclarée dans app/setup.php.
     *
     * @var string
     */
    public $category = 'sections-special';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Texte et bouton à côté de la carte du Châtillonnais, avec des lieux (fiches) placés dessus';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'location';

    /**
     * Types de contenus proposés pour les lieux (voir app/post-types.php).
     *
     * @var array
     */
    protected $postTypes = ['site', 'activity', 'accommodation', 'restaurant', 'event'];

    /**
     * Position du dessin par rapport à l'étiquette du lieu.
     *
     * @var array
     */
    protected $imagePositions = [
        'top' => 'Au-dessus',
        'bottom' => 'En dessous',
        'left' => 'À gauche',
        'right' => 'À droite',
    ];

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'surtitle' => 'À découvrir',
        'title' => 'Les [incontournables] du Châtillonnais',
        ContentPartial::NAME => [
            ['acf_fc_layout' => 'text', 'text' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec dictum justo eget commodo accumsan.</p>'],
        ],
        'link' => null,
        'places' => [],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        // Lieux : uniquement ceux dont la fiche est publiée ; nom, commune, lien et couleur viennent de la fiche
        $places = [];

        foreach (is_array($value('places')) ? $value('places') : [] as $place) {
            $post = get_post((int) ($place['post'] ?? 0));

            if (! $post || $post->post_status !== 'publish') {
                continue;
            }

            $categories = get_the_terms($post, 'category');

            $places[] = [
                'name' => get_field('name', $post->ID) ?: get_the_title($post),
                'city' => get_field('address', $post->ID)['city'] ?? null,
                'url' => get_permalink($post),
                'color' => is_array($categories) ? CategoryField::colorOf($categories[0]->term_id) : CategoryField::DEFAULT_COLOR,
                // Position de l'étiquette en % de la carte, limitée à la carte
                'x' => min(100, max(0, (float) ($place['x'] ?? 50))),
                'y' => min(100, max(0, (float) ($place['y'] ?? 50))),
                'image' => $place['image'] ?? null,
                'imagePosition' => array_key_exists($place['image_position'] ?? '', $this->imagePositions) ? $place['image_position'] : 'top',
            ];
        }

        $link = $value('link');

        return [
            'surtitle' => trim((string) $value('surtitle')),
            'title' => $this->splitTitle(trim((string) $value('title'))),
            'body' => ContentPartial::format($value(ContentPartial::NAME)),
            'link' => ! empty($link['url']) ? $link : null,
            'places' => $places,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('illustrated_map');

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
            // Pas de boutons : le bouton principal du bloc a son propre champ
            ->addPartial(ContentPartial::class, ['layouts' => ['text', 'box', 'accordion']])
            ->addLink('link', [
                'label' => 'Bouton',
                'return_format' => 'array',
            ])
            ->addRepeater('places', [
                'label' => 'Lieux',
                'instructions' => 'Le nom, la commune, le lien et la couleur de l’étiquette viennent de la fiche (couleur de sa catégorie).',
                'button_label' => 'Ajouter un lieu',
                'layout' => 'block',
            ])
                ->addPostObject('post', [
                    'label' => 'Fiche',
                    'post_type' => $this->postTypes,
                    'post_status' => ['publish'],
                    'return_format' => 'id',
                    'required' => 1,
                ])
                ->addNumber('x', [
                    'label' => 'Position horizontale',
                    'instructions' => 'Milieu de l’étiquette, en % de la largeur de la carte (0 : bord gauche).',
                    'append' => '%',
                    'min' => 0,
                    'max' => 100,
                    'step' => 0.1,
                    'default_value' => 50,
                    'wrapper' => ['width' => 50],
                ])
                ->addNumber('y', [
                    'label' => 'Position verticale',
                    'instructions' => 'Haut de l’étiquette, en % de la hauteur de la carte (0 : bord haut).',
                    'append' => '%',
                    'min' => 0,
                    'max' => 100,
                    'step' => 0.1,
                    'default_value' => 50,
                    'wrapper' => ['width' => 50],
                ])
                ->addImage('image', [
                    'label' => 'Dessin',
                    'instructions' => 'PNG à fond transparent ; un contour blanc est ajouté automatiquement.',
                    'return_format' => 'id',
                    'preview_size' => 'thumbnail',
                    'wrapper' => ['width' => 50],
                ])
                ->addSelect('image_position', [
                    'label' => 'Position du dessin',
                    'choices' => $this->imagePositions,
                    'default_value' => 'top',
                    'wrapper' => ['width' => 50],
                ])
            ->endRepeater();

        return $fields->build();
    }
}
