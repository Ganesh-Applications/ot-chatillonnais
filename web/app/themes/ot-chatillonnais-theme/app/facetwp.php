<?php

/**
 * Filtres à facettes des archives et de la recherche (plugin FacetWP)
 *
 * Les facettes sont déclarées ici plutôt que dans l'admin pour être versionnées.
 * URL d'une archive filtrée : /accommodation/?_equipment=wifi,parking
 */

namespace App;

if (! function_exists('FWP')) {
    return;
}

/**
 * Facette à cases à cocher. Logique OU entre les cases, ET entre facettes.
 */
function facetwpCheckboxes(string $name, string $label, string $source, array $args = []): array
{
    return array_merge([
        'name' => $name,
        'label' => $label,
        'type' => 'checkboxes',
        'source' => $source,
        'parent_term' => '',
        'modifier_type' => 'off',
        'modifier_values' => '',
        'hierarchical' => 'no',
        'show_expanded' => 'no',
        'ghosts' => 'no',
        'preserve_ghosts' => 'no',
        'operator' => 'or',
        'orderby' => 'display_value',
        'count' => '-1',
        // Options visibles avant le lien « Voir plus »
        'soft_limit' => '8',
    ], $args);
}

/**
 * Déclare les facettes. L'ordre est celui d'affichage dans la barre de filtres.
 * Une facette sans option pour la liste courante est masquée (voir partials/filters-dialog.blade.php).
 */
add_filter('facetwp_facets', function (array $facets)
{
    $pager = [
        'type' => 'pager',
        'inner_size' => '1',
        'dots_label' => '…',
        'prev_label' => '‹',
        'next_label' => '›',
        'count_text_plural' => '',
        'count_text_singular' => '',
        'count_text_none' => '',
        'load_more_text' => '',
        'loading_text' => '',
        'default_label' => '',
        'per_page_options' => '',
        'scroll_target' => '',
        'scroll_offset' => '',
    ];

    return array_merge($facets, [
        // Bandeau : recherche et lieu
        [
            'name' => 'search',
            'label' => 'Rechercher',
            'type' => 'search',
            // Relevanssi (app/relevanssi.php) : champs ACF, taxonomies, mots partiels. Recherche WordPress sinon
            'search_engine' => function_exists('relevanssi_search') ? 'relevanssi' : '',
            'placeholder' => 'Rechercher...',
            'auto_refresh' => 'yes',
            'enable_relevance' => 'yes',
        ],
        facetwpCheckboxes('city', 'Lieu', 'cf/address_city', ['soft_limit' => '0']),

        // Pop-up « Filtres »
        facetwpCheckboxes('accommodation_type', "Type d'hébergement", 'tax/accommodation_type'),
        facetwpCheckboxes('restaurant_type', 'Type de restauration', 'tax/restaurant_type'),
        facetwpCheckboxes('restaurant_category', 'Catégorie de restaurant', 'tax/restaurant_category'),
        facetwpCheckboxes('culinary_specialty', 'Spécialités culinaires', 'tax/culinary_specialty'),
        facetwpCheckboxes('accommodation_rating', 'Classement', 'tax/accommodation_rating'),
        facetwpCheckboxes('restaurant_rating', 'Classement', 'tax/restaurant_rating'),
        facetwpCheckboxes('guide_rating', 'Classement guides', 'tax/guide_rating'),
        facetwpCheckboxes('logis_rating', 'Classement Logis', 'tax/logis_rating'),
        facetwpCheckboxes('label', 'Labels', 'tax/label'),
        facetwpCheckboxes('equipment', 'Équipements', 'tax/equipment'),
        facetwpCheckboxes('service', 'Services', 'tax/service'),
        facetwpCheckboxes('language', 'Langues parlées', 'tax/language'),
        facetwpCheckboxes('payment_method', 'Modes de paiement', 'tax/payment_method'),

        // Bouton « Afficher plus » : ajoute la page suivante (12 résultats) sous la liste
        [
            'name' => 'load_more',
            'label' => 'Afficher plus',
            'pager_type' => 'load_more',
            'load_more_text' => 'Afficher plus',
            'loading_text' => 'Chargement…',
        ] + $pager,
        [
            'name' => 'result_count',
            'label' => 'Nombre de résultats',
            'pager_type' => 'counts',
            'count_text_plural' => '[upper] sur [total] résultats',
            'count_text_singular' => '1 résultat',
            'count_text_none' => 'Aucun résultat',
        ] + $pager,
    ]);
});

/**
 * Villes Tourinsoft en capitales (« LONS-LE-SAUNIER ») : affichées en casse titre
 */
add_filter('facetwp_index_row', function (array $row) {
    if ($row['facet_name'] === 'city') {
        $row['facet_display_value'] = mb_convert_case(mb_strtolower($row['facet_display_value']), MB_CASE_TITLE);
    }

    return $row;
});

/**
 * Compteur des options affiché en pastille : « 4 » au lieu de « (4) »
 */
add_filter('facetwp_facet_html', function (string $html) {
    return preg_replace('#<span class="facetwp-counter">\((\d+)\)</span>#', '<span class="facetwp-counter">$1</span>', $html);
});

/**
 * Textes du plugin en français
 */
add_filter('facetwp_i18n', fn (string $string) => match ($string) {
    'See {num} more' => 'Voir {num} de plus',
    'See less' => 'Voir moins',
    'No results found' => 'Aucun résultat',
    default => $string,
});

/**
 * Le CSS du plugin est remplacé par resources/css/facetwp.css
 */
add_filter('facetwp_load_css', '__return_false');

/**
 * FacetWP ne filtre que la requête principale des archives de post type, de catégorie et de recherche
 */
add_filter('facetwp_is_main_query', function (bool $isMainQuery, \WP_Query $query) {
    return $isMainQuery
        && $query->is_main_query()
        && ($query->is_post_type_archive() || $query->is_category() || $query->is_search());
}, 10, 2);

/**
 * 12 résultats par page : grille de 3 colonnes complète
 */
add_action('pre_get_posts', function (\WP_Query $query) {
    if (! is_admin() && $query->is_main_query() && ($query->is_post_type_archive() || $query->is_category() || $query->is_search())) {
        $query->set('posts_per_page', 12);
    }
});

/**
 * Pendant une synchronisation Tourinsoft, FacetWP n'indexe pas chaque post enregistré :
 * tout est réindexé en une fois à la fin de l'import (voir after_tourinsoft_sync)
 */
add_action('before_tourinsoft_sync', function () {
    add_filter('facetwp_indexer_is_enabled', '__return_false');
});

/**
 * Réindexe tout à la fin d'une synchronisation Tourinsoft : Relevanssi (recherche) puis FacetWP
 */
add_action('after_tourinsoft_sync', function () {
    remove_filter('facetwp_indexer_is_enabled', '__return_false');

    if (function_exists('App\relevanssiReindex')) {
        relevanssiReindex();
    }

    // FacetWP garde en mémoire, pour toute la requête, la liste des termes de chaque taxonomie.
    // Si elle a été remplie avant que l'import crée de nouveaux termes, elle est périmée :
    // on la vide pour que la réindexation voie les termes créés par l'import.
    FWP()->helper->term_cache = [];

    FWP()->indexer->index();
});
