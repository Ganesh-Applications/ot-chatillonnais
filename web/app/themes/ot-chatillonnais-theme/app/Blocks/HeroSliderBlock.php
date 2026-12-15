<?php

namespace App\Blocks;

use Log1x\AcfComposer\Builder;

class HeroSliderBlock extends SectionBlock
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Hero slider';

    /**
     * The block slug (vue : resources/views/blocks/hero-slider.blade.php).
     *
     * @var string
     */
    public $slug = 'hero-slider';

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
    public $description = 'Diapositives plein écran (photo, titre, texte, bouton) en haut de la page d’accueil';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'cover-image';

    /**
     * Un seul hero par page.
     *
     * @var array
     */
    public $supports = [
        'align' => false,
        'mode' => true,
        'multiple' => false,
        'anchor' => true,
    ];

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'slides' => [
            [
                'image' => null,
                'title' => '7 raisons de tomber amoureux du Châtillonnais',
                'text' => 'Sous-texte de trois lignes maximum : lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'link' => ['url' => '#', 'title' => 'En savoir plus', 'target' => ''],
            ],
        ],
        'autoplay' => 1,
        'autoplay_delay' => 6,
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Répéteur sans valeur (null, ou false dans l'éditeur) : diapositive par défaut (« min 1 » empêche de le vider)
        $rows = get_field('slides');
        $rows = is_array($rows) ? $rows : $this->example['slides'];

        // Uniquement les diapositives avec un titre ou une photo
        $slides = array_values(array_filter(array_map(fn ($slide) => [
            'image' => $slide['image'] ?? null,
            'title' => trim((string) ($slide['title'] ?? '')),
            'text' => trim((string) ($slide['text'] ?? '')),
            // Lien seulement s'il a une adresse
            'link' => ! empty($slide['link']['url']) ? $slide['link'] : null,
        ], $rows), fn ($slide) => $slide['title'] !== '' || $slide['image']));

        // Défilement automatique (en ms pour resources/js/carousel.js), seulement s'il y a plusieurs diapositives
        $autoplay = (bool) (get_field('autoplay') ?? $this->example['autoplay']);
        $delay = (int) (get_field('autoplay_delay') ?: $this->example['autoplay_delay']);

        return [
            'slides' => $slides,
            'autoplayDelay' => $autoplay && count($slides) > 1 ? max(3, $delay) * 1000 : null,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('hero_slider');
        $default = $this->example['slides'][0];

        $fields
            ->addRepeater('slides', [
                'label' => 'Diapositives',
                'instructions' => 'Avec plusieurs diapositives, des flèches permettent de passer de l’une à l’autre.',
                'min' => 1,
                'max' => 6,
                'layout' => 'block',
                'button_label' => 'Ajouter une diapositive',
            ])
                ->addImage('image', [
                    'label' => 'Photo',
                    'instructions' => 'Grand format paysage (1920 × 830 px minimum).',
                    'return_format' => 'id',
                    'preview_size' => 'medium',
                ])
                ->addText('title', [
                    'label' => 'Titre',
                    'default_value' => $default['title'],
                ])
                ->addTextarea('text', [
                    'label' => 'Texte',
                    'instructions' => 'Trois lignes maximum.',
                    'rows' => 3,
                    'new_lines' => '',
                    'default_value' => $default['text'],
                ])
                ->addLink('link', [
                    'label' => 'Bouton',
                    'return_format' => 'array',
                ])
            ->endRepeater()
            ->addTrueFalse('autoplay', [
                'label' => 'Défilement automatique',
                'instructions' => 'S’arrête dès que le visiteur utilise les flèches ou fait glisser les diapositives, et se met en pause au survol.',
                'ui' => 1,
                'default_value' => $this->example['autoplay'],
            ])
            ->addNumber('autoplay_delay', [
                'label' => 'Durée d’une diapositive',
                'append' => 'secondes',
                'min' => 3,
                'max' => 20,
                'default_value' => $this->example['autoplay_delay'],
            ])
                ->conditional('autoplay', '==', '1');

        return $fields->build();
    }
}
