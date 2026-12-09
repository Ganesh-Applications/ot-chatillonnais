<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use WP_Post;
use WP_Post_Type;
use WP_Term;

class PageHeader extends Composer
{
    protected static $views = [
        'partials.page-header',
    ];

    public function with(): array
    {
        $object = get_queried_object();

        $data = [
            'title' => null,
            'description' => null,
            'image' => null,
        ];

        if ($object instanceof WP_Term && $object->taxonomy === 'category')
        {
            $data['title'] = $object->name;
            $data['description'] = term_description($object);
            $data['image'] = get_field('banner', $object) ?? null;
        }
        else if ($object instanceof WP_Post)
        {
            $data['title'] = $object->post_title;
            $data['description'] = $object->post_excerpt;
            $data['image'] = get_post_thumbnail_id($object->ID) ?? null;
        }

        return $data;
    }
}
