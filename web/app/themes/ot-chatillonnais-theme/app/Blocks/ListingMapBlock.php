<?php

namespace App\Blocks;

use Log1x\AcfComposer\Builder;

use function App\listingMapMarkers;

class ListingMapBlock extends SectionBlock
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Fiches et carte';

    /**
     * The block slug (vue : resources/views/blocks/listing-map.blade.php).
     *
     * @var string
     */
    public $slug = 'listing-map';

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
    public $description = 'Fiches choisies (hébergements, restaurants, événements…) en liste, à côté de leur carte';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'location-alt';

    /**
     * Types de contenus proposés (fiches avec adresse, voir app/post-types.php).
     *
     * @var array
     */
    protected $postTypes = ['accommodation', 'restaurant', 'event', 'activity', 'site'];

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'posts' => [],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Fiches dans l'ordre choisi, uniquement celles publiées
        $posts = array_values(array_filter(
            array_map('get_post', get_field('posts') ?: []),
            fn ($post) => $post && $post->post_status === 'publish'
        ));

        return [
            'posts' => $posts,
            // Points des fiches qui ont des coordonnées
            'markers' => listingMapMarkers(array_map(fn ($post) => $post->ID, $posts)),
            // Dans l'éditeur, sans fiche : invite à en choisir
            'preview' => (bool) $this->preview,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('listing_map');

        $fields
            ->addRelationship('posts', [
                'label' => 'Fiches',
                'instructions' => 'Affichées dans cet ordre (glisser pour réordonner). Seules les fiches avec une adresse géolocalisée apparaissent sur la carte.',
                'post_type' => $this->postTypes,
                'post_status' => ['publish'],
                'filters' => ['search', 'post_type'],
                'return_format' => 'id',
                'min' => 1,
            ]);

        return $fields->build();
    }
}
