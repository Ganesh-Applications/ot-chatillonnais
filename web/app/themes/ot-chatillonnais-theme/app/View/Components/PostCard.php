<?php

namespace App\View\Components;

use Illuminate\View\Component;
use WP_Post;

/**
 * Carte de contenu utilisée dans les listes.
 * Deux mises en page : grid (vignette, vue grille) et line (en ligne, vue carte)
 */
class PostCard extends Component
{
    public int $postId;
    public string $title;
    public string $url;
    public ?int $imageId;
    public string $type;
    public ?string $location;
    public string $excerpt;
    public bool $isFavorite;
    public string $tapeColor = 'white';

    public function __construct(WP_Post $post, public string $layout = 'grid')
    {
        $this->postId = $post->ID;
        $this->title = get_field('name', $post->ID) ?: '';
        $this->url = get_permalink($post);
        $this->type = get_post_type_object($post->post_type)->labels->singular_name;
        $this->location = get_field('address', $post->ID)['city'] ?? null;
        $this->excerpt = wp_trim_words(get_field('description', $post->ID) ?: '', 20, ' …');
        $this->isFavorite = get_field('isFavorite', $post->ID) ?: 0;

        if ($post->post_type == 'event')
            $this->tapeColor = 'black';

        $photos = get_post_meta($post->ID, 'photos', true);
        $this->imageId = ! empty($photos[0]) ? (int) $photos[0] : null;
    }

    public function render()
    {
        return view($this->layout === 'line' ? 'components.post-card-line' : 'components.post-card');
    }
}
