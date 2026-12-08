<?php

/**
 * Moteur de recherche Relevanssi, utilisé par la facette FacetWP « search » (add-on facetwp-relevanssi)
 *
 * Les réglages d'indexation sont forcés ici plutôt que dans l'admin pour être versionnés :
 * les modifier dans Réglages > Relevanssi n'a aucun effet.
 * Après un changement, reconstruire l'index : ddev wp eval 'relevanssi_build_index();'
 */

namespace App;

if (! function_exists('relevanssi_search')) {
    return;
}

/**
 * Réglages forcés. Clé = option Relevanssi sans le préfixe « relevanssi_ »
 */
const RELEVANSSI_OPTIONS = [
    // Contenus indexés
    'index_post_types' => ['accommodation', 'restaurant', 'event', 'activity', 'site', 'post', 'page'],

    // Champs ACF indexés (noms de meta). Le groupe « address » est stocké en address_street, address_city…
    'index_fields' => 'name,description,events_description,address_street,address_postal_code,address_city',

    // Taxonomies indexées : un terme cherché (« piscine », « gîte », « bio »…) trouve les fiches qui le portent
    'index_taxonomies_list' => [
        'category',
        'accommodation_type',
        'accommodation_rating',
        'restaurant_type',
        'restaurant_category',
        'culinary_specialty',
        'restaurant_rating',
        'equipment',
        'service',
        'label',
        'language',
        'payment_method',
        'child_age',
    ],

    // Mots partiels : « camp » trouve « camping »
    'fuzzy' => 'always',

    // Plusieurs mots : les résultats doivent les contenir tous, avec repli sur OU si aucun résultat
    'implicit_operator' => 'AND',
    'disable_or_fallback' => 'off',

    // Poids : le titre compte plus que le contenu
    'title_boost' => '5',
    'content_boost' => '1',
    'exact_match_bonus' => 'on',

    'min_word_length' => '2',

    // Pas de limite de résultats : FacetWP a besoin de tous les identifiants pour compter les facettes
    'throttle' => 'off',

    'index_image_files' => 'off',
    'index_comments' => 'none',
];

foreach (RELEVANSSI_OPTIONS as $option => $value) {
    add_filter("pre_option_relevanssi_{$option}", fn () => $value);
}

/**
 * Reconstruit l'index Relevanssi. Les fiches enregistrées une à une sont indexées automatiquement
 */
function relevanssiReindex(): void
{
    relevanssi_build_index(false, false);
}

/**
 * Facette « search » : l'add-on facetwp-relevanssi reprend l'ordre de la page (date…) pour sa requête.
 * On force le tri par pertinence, que FacetWP conserve ensuite pour afficher les résultats
 */
add_action('facetwp_relevanssi_do_query', function (\WP_Query $search) {
    $search->set('orderby', 'relevance');
    $search->set('order', 'DESC');
});

/**
 * Page de résultats (/?s=&_search=…) : « s » est vide, c'est la facette FacetWP qui cherche.
 * Relevanssi ne doit pas prendre la main sur cette requête, sinon il impose son propre ordre
 */
add_filter('relevanssi_search_ok', function (bool $searchOk, \WP_Query $query) {
    return $searchOk && trim((string) $query->get('s')) !== '';
}, 10, 2);
