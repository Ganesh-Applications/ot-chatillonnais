<?php

/**
 * Vue carte des listes (archives, recherche) : cartes en ligne + carte des offres (Leaflet, resources/js/listing-map.js)
 *
 * La vue est choisie par le paramètre d'URL ?view=map, conservé par FacetWP lors du filtrage.
 */

namespace App;

/**
 * Vue de la liste : grid (par défaut) ou map
 */
function listingView(): string
{
    $view = $_GET['view'] ?? null;

    // Requête AJAX de FacetWP : les paramètres de l'URL de la page sont transmis à part
    if (! $view && function_exists('FWP') && isset(FWP()->facet->http_params['get']['view'])) {
        $view = FWP()->facet->http_params['get']['view'];
    }

    return $view === 'map' ? 'map' : 'grid';
}

/**
 * Points de la carte pour des posts : uniquement ceux qui ont des coordonnées
 */
function listingMapMarkers(array $postIds): array
{
    if (! $postIds) {
        return [];
    }

    // Une seule requête pour les métas de tous les posts
    update_meta_cache('post', $postIds);

    $markers = [];

    foreach ($postIds as $postId) {
        $lat = (float) get_post_meta($postId, 'address_latitude', true);
        $lng = (float) get_post_meta($postId, 'address_longitude', true);

        if (! $lat || ! $lng) {
            continue;
        }

        $city = get_post_meta($postId, 'address_city', true);

        $markers[] = [
            'id' => (int) $postId,
            'lat' => $lat,
            'lng' => $lng,
            'title' => get_post_meta($postId, 'name', true) ?: get_the_title($postId),
            'city' => $city ? mb_convert_case(mb_strtolower($city), MB_CASE_TITLE) : '',
            'url' => get_permalink($postId),
        ];
    }

    return $markers;
}

/**
 * Vue carte : ajoute à chaque réponse FacetWP les points de tous les résultats filtrés
 * (pas seulement ceux de la page affichée). Lus en JS dans FWP.settings.map_markers
 */
add_filter('facetwp_render_output', function (array $output) {
    if (listingView() === 'map') {
        $output['settings']['map_markers'] = listingMapMarkers(FWP()->filtered_post_ids ?? []);
    }

    return $output;
});
