<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

/**
 * Liste filtrable par FacetWP (archives et page de recherche) : facettes de la pop-up « Filtres »
 */
class PostListing extends Composer
{
    protected static $views = [
        'partials.post-listing',
    ];

    /**
     * Facettes affichées dans le bandeau (les autres vont dans la pop-up « Filtres »)
     */
    protected const FILTERS_BAR_FACETS = ['search', 'city'];

    public function with(): array
    {
        if (! function_exists('FWP')) {
            return ['facets' => null];
        }

        // Facettes de la pop-up : celles déclarées dans app/facetwp.php, pas celles créées dans l'admin
        $facets = array_filter(
            FWP()->helper->get_facets(),
            fn (array $facet) => ! empty($facet['_code'])
                && $facet['type'] === 'checkboxes'
                && ! in_array($facet['name'], self::FILTERS_BAR_FACETS, true)
        );

        return [
            'facets' => array_map(fn (array $facet) => [
                'name' => $facet['name'],
                'label' => $facet['label'],
            ], array_values($facets)),
        ];
    }
}
