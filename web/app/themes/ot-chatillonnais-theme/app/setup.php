<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_action('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    if (! Vite::isRunningHot()) {
        $dependencies = json_decode(Vite::content('editor.deps.json'));

        foreach ($dependencies as $dependency) {
            if (! wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
            }
        }
    }
    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/**
 * Disable on-demand block asset loading.
 *
 * @link https://core.trac.wordpress.org/ticket/61965
 */
add_filter('should_load_separate_core_block_assets', '__return_false');

/**
 * Blocs disponibles dans l'éditeur : uniquement les bandeaux du thème (blocs ACF, app/Blocks).
 * Les blocs natifs (dont Groupe et Colonnes) sont exclus : aucun bandeau ne peut donc être imbriqué.
 *
 * @link https://developer.wordpress.org/reference/hooks/allowed_block_types_all/
 */
add_filter('allowed_block_types_all', function () {
    $blocks = array_keys(\WP_Block_Type_Registry::get_instance()->get_all_registered());

    return array_values(array_filter(
        $blocks,
        fn ($name) => str_starts_with($name, 'acf/')
    ));
});

/**
 * Catégories des bandeaux dans l'inserteur, placées en premier.
 *
 * @link https://developer.wordpress.org/reference/hooks/block_categories_all/
 */
add_filter('block_categories_all', function ($categories) {
    return [
        ['slug' => 'sections-text', 'title' => __('Texte', 'ot-chatillonnais'), 'icon' => null],
        ['slug' => 'sections-image', 'title' => __('Image', 'ot-chatillonnais'), 'icon' => null],
        ['slug' => 'sections-links', 'title' => __('Liens', 'ot-chatillonnais'), 'icon' => null],
        ['slug' => 'sections-special', 'title' => __('Spéciaux', 'ot-chatillonnais'), 'icon' => null],
        ...$categories,
    ];
});

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'primary_navigation' => __('Primary navigation', 'ot-chatillonnais'),
        'footer_left' => __('Footer left', 'ot-chatillonnais'),
        'footer_right' => __('Footer right', 'ot-chatillonnais'),
        'toolbar' => __('Toolbar', 'ot-chatillonnais'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable excerpts on pages: used as the description in the page header.
     *
     * @link https://developer.wordpress.org/reference/functions/add_post_type_support/
     */
    add_post_type_support('page', 'excerpt');

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Clé API Google Maps pour le champ ACF « Google Map » (définie dans .env).
 */
add_action('acf/init', function () {
    if (defined('GOOGLE_MAPS_API_KEY') && GOOGLE_MAPS_API_KEY) {
        acf_update_setting('google_api_key', GOOGLE_MAPS_API_KEY);
    }
});

/**
 * Charge le jQuery de WordPress sur le front.
 */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('jquery');
});
