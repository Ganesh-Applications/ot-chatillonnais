<?php

add_action('init', 'registerCustomPostTypes');

/**
 * Créé les posts types et les taxonomies
 */
function registerCustomPostTypes()
{
    $dir = __DIR__ . '/PostTypes';

    $postTypeDefaults = [
        'public' => true,
        'has_archive' => true,
        'supports' => ['title', 'thumbnail'], //-> Sans Gutenberg
        'show_in_rest' => true,
    ];

    $taxonomyDefaults = [
        'public' => true,
        'hierarchical' => false,
        'show_in_rest' => true,
        'meta_box_cb' => false, //-> pas de metabox native dans l'éditeur classique
        'show_in_menu' => false, // -> pas afficher dans le menu de chaque post type lié
    ];

    $postTypes = [
        'accommodation' => [
            'labels' => [
                'name' => 'Hébergements',
                'singular_name' => 'Hébergement',
            ],
            'menu_icon' => 'dashicons-building',
            'taxonomies' => ['category'],
            'tourinsoft_flux' => 'https://api-v3.tourinsoft.com/api/syndications/decibelles-data.tourinsoft.com/847a060a-c359-489a-ad89-921bd3ac1ec8?format=json',
        ],
        'restaurant' => [
            'labels' => [
                'name' => 'Restaurants',
                'singular_name' => 'Restaurant',
            ],
            'menu_icon' => 'dashicons-food',
            'taxonomies' => ['category'],
            'tourinsoft_flux' => 'https://api-v3.tourinsoft.com/api/syndications/decibelles-data.tourinsoft.com/65754bc1-d51d-4e0c-88c9-2169315797c1?format=json'
        ],
        'event' => [
            'labels' => [
                'name' => 'Événements',
                'singular_name' => 'Événement',
            ],
            'menu_icon' => 'dashicons-calendar-alt',
            'taxonomies' => ['category'],
            'tourinsoft_flux' => 'https://api-v3.tourinsoft.com/api/syndications/decibelles-data.tourinsoft.com/3a44bda9-346b-4f96-9cee-fd3515fbc876?format=json'
        ],
        'activity' => [
            'labels' => [
                'name' => 'Activités',
                'singular_name' => 'Activité',
            ],
            'menu_icon' => 'dashicons-buddicons-activity',
            'taxonomies' => ['category'],
            'tourinsoft_flux' => 'https://api-v3.tourinsoft.com/api/syndications/decibelles-data.tourinsoft.com/3bbd48c3-4c09-42f4-b8b3-516cac5801d1?format=json'
        ],
        'site' => [
            'labels' => [
                'name' => 'Sites à visiter',
                'singular_name' => 'Site à visiter',
            ],
            'menu_icon' => 'dashicons-visibility',
            'taxonomies' => ['category'],
            'tourinsoft_flux' => 'https://api-v3.tourinsoft.com/api/syndications/decibelles-data.tourinsoft.com/fd0f1209-e055-4a95-86a4-5b496388e2da?format=json'
        ],
    ];

    foreach ($postTypes as $name => $args)
    {
        register_post_type($name, array_merge($postTypeDefaults, $args));
    }

    $taxonomies = [
        'language' => [
            'args' => [
                'label' => 'Langues parlées',
            ],
            'post_types' => ['accommodation', 'event', 'activity', 'site'],
        ],
        'equipment' => [
            'args' => [
                'label' => 'Équipements',
            ],
            'post_types' => ['accommodation', 'restaurant', 'event', 'activity', 'site'],
        ],
        'label' => [
            'args' => [
                'label' => 'Labels',
            ],
            'post_types' => ['restaurant'],
        ],
        'service' => [
            'args' => [
                'label' => 'Services',
            ],
            'post_types' => ['accommodation'],
        ],
        'payment_method' => [
            'args' => [
                'label' => 'Modes de paiement',
            ],
            'post_types' => ['accommodation', 'restaurant', 'event', 'activity', 'site'],
        ],
        'accommodation_type' => [
            'args' => [
                'label' => "Types d'hébergement",
            ],
            'post_types' => ['accommodation'],
        ],
        'accommodation_rating' => [
            'args' => [
                'label' => 'Classements',
            ],
            'post_types' => ['accommodation'],
        ],
        'restaurant_type' => [
            'args' => [
                'label' => 'Types de restauration',
            ],
            'post_types' => ['restaurant'],
        ],
        'restaurant_category' => [
            'args' => [
                'label' => 'Catégories de restaurant',
            ],
            'post_types' => ['restaurant'],
        ],
        'culinary_specialty' => [
            'args' => [
                'label' => 'Spécialités culinaires',
            ],
            'post_types' => ['restaurant'],
        ],
        'restaurant_rating' => [
            'args' => [
                'label' => 'Classements',
            ],
            'post_types' => ['restaurant'],
        ],
        'guide_rating' => [
            'args' => [
                'label' => 'Classements guides',
            ],
            'post_types' => ['restaurant'],
        ],
        'child_age' => [
            'args' => [
                'label' => "Tranches d'âge des enfants",
            ],
            'post_types' => ['event'],
        ],
    ];

    foreach ($taxonomies as $name => $params)
    {
        register_taxonomy($name, $params['post_types'], array_merge($taxonomyDefaults, $params['args']));
    }
}

add_action('pre_get_posts', 'includeCustomPostTypesInCategoryArchives');

/**
 * Inclut tous les post types rattachés à la taxonomie "category"
 * (articles + CPT) dans les pages d'archive de catégorie
 */
function includeCustomPostTypesInCategoryArchives(WP_Query $query)
{
    if (is_admin() || ! $query->is_main_query() || ! $query->is_category()) {
        return;
    }

    $postTypes = array_values(array_filter(
        get_post_types(['public' => true]),
        fn ($postType) => is_object_in_taxonomy($postType, 'category')
    ));

    $query->set('post_type', $postTypes);
}

/*
|--------------------------------------------------------------------------
| Désactivation des articles et des commentaires natifs
|--------------------------------------------------------------------------
|
| Le post type « post » ne peut pas être désenregistré (type natif) : on le rend invisible et
| non interrogeable. La taxonomie « category » reste active pour les CPT ci-dessus : son écran
| d'admin, normalement rangé sous « Articles », est déplacé dans un menu « Catégories ».
|
*/

/*
|--------------------------------------------------------------------------
| Articles
|--------------------------------------------------------------------------
*/

add_filter('register_post_type_args', function (array $args, string $postType) {
    if ($postType !== 'post') {
        return $args;
    }

    return array_merge($args, [
        'public' => false,
        'publicly_queryable' => false,
        'exclude_from_search' => true,
        'show_ui' => false,
        'show_in_menu' => false,
        'show_in_nav_menus' => false,
        'show_in_admin_bar' => false,
        'show_in_rest' => false,
        'has_archive' => false,
        'query_var' => false,
        'rewrite' => false,
    ]);
}, 10, 2);

// Menu « Catégories » de premier niveau, à la place du sous-menu « Articles > Catégories »
add_action('admin_menu', function () {
    remove_menu_page('edit.php');

    add_menu_page(
        __('Catégories', 'ot-chatillonnais'),
        __('Catégories', 'ot-chatillonnais'),
        'manage_categories',
        'edit-tags.php?taxonomy=category',
        '',
        'dashicons-category',
        25
    );
});

// Garde le menu « Catégories » actif sur l'écran des catégories
add_filter('parent_file', function (string $parentFile) {
    global $current_screen;

    if ($current_screen && $current_screen->taxonomy === 'category') {
        return 'edit-tags.php?taxonomy=category';
    }

    return $parentFile;
});

// Bloque l'accès direct aux écrans d'articles
add_action('load-edit.php', 'redirectFromPostScreens');
add_action('load-post-new.php', 'redirectFromPostScreens');

function redirectFromPostScreens(): void
{
    global $typenow;

    if ($typenow === 'post' || $typenow === '') {
        wp_safe_redirect(admin_url());
        exit;
    }
}

// « + Créer > Article » dans la barre d'admin
add_action('admin_bar_menu', function (WP_Admin_Bar $adminBar) {
    $adminBar->remove_node('new-post');
}, 999);

// Widget « Brouillon rapide » du tableau de bord
add_action('wp_dashboard_setup', function () {
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
});

/*
|--------------------------------------------------------------------------
| Commentaires
|--------------------------------------------------------------------------
*/

// Retire le support des commentaires et rétroliens de tous les post types (CPT compris)
add_action('init', function () {
    foreach (get_post_types() as $postType) {
        remove_post_type_support($postType, 'comments');
        remove_post_type_support($postType, 'trackbacks');
    }
}, 100);

add_filter('comments_open', '__return_false', 20);
add_filter('pings_open', '__return_false', 20);
add_filter('comments_array', '__return_empty_array', 10);
add_filter('feed_links_show_comments_feed', '__return_false');

// Pas d'en-tête X-Pingback ni de méthodes XML-RPC de pingback
add_filter('wp_headers', function (array $headers) {
    unset($headers['X-Pingback']);

    return $headers;
});

add_filter('xmlrpc_methods', function (array $methods) {
    unset($methods['pingback.ping'], $methods['pingback.extensions.getPingbacks']);

    return $methods;
});

// Endpoints REST des commentaires
add_filter('rest_endpoints', function (array $endpoints) {
    unset($endpoints['/wp/v2/comments'], $endpoints['/wp/v2/comments/(?P<id>[\d]+)']);

    return $endpoints;
});

// Menus « Commentaires » et « Réglages > Discussion »
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
    remove_submenu_page('options-general.php', 'options-discussion.php');
});

add_action('admin_init', function () {
    global $pagenow;

    if (in_array($pagenow, ['edit-comments.php', 'comment.php', 'options-discussion.php'], true)) {
        wp_safe_redirect(admin_url());
        exit;
    }

    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
});

// Bulle « Commentaires » de la barre d'admin
add_action('admin_bar_menu', function (WP_Admin_Bar $adminBar) {
    $adminBar->remove_node('comments');
}, 999);
