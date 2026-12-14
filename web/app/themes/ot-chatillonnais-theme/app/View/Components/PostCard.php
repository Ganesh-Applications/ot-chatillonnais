<?php

namespace App\View\Components;

use App\Fields\CategoryField;
use Illuminate\View\Component;
use WP_Post;

use function App\eventDateLabel;

/**
 * Carte de contenu utilisée dans les listes.
 * Deux mises en page : grid (vignette, vue grille) et line (en ligne, vue carte)
 *
 * Tag : couleur de la catégorie de la fiche (App\Fields\CategoryField::colorOf, bleu sans catégorie),
 * type de contenu et commune ; pour un événement, sa catégorie (ou « Événement ») et sa prochaine date
 * (App\eventDateLabel), et scotch noir.
 */
class PostCard extends Component
{
    public int $postId;
    public string $title;
    public string $url;
    public ?int $imageId;
    public string $tagLabel;
    public ?string $tagSublabel;
    public string $tagColor;
    public string $excerpt;
    public bool $isFavorite;
    public string $tapeColor = 'white';

    public function __construct(WP_Post $post, public string $layout = 'grid')
    {
        $this->postId = $post->ID;
        $this->title = get_field('name', $post->ID) ?: '';
        $this->url = get_permalink($post);
        $this->tagLabel = get_post_type_object($post->post_type)->labels->singular_name;
        $this->tagSublabel = get_field('address', $post->ID)['city'] ?? null;
        $this->excerpt = wp_trim_words(get_field('description', $post->ID) ?: '', 20, ' …');
        $this->isFavorite = get_field('isFavorite', $post->ID) ?: 0;

        $categories = get_the_terms($post, 'category');
        $category = is_array($categories) ? $categories[0] : null;

        $this->tagColor = $category ? CategoryField::colorOf($category->term_id) : CategoryField::DEFAULT_COLOR;

        if ($post->post_type === 'event') {
            $this->tagLabel = $category?->name ?? $this->tagLabel;
            $this->tagSublabel = eventDateLabel($post->ID);
            $this->tapeColor = 'black';
        }

        $photos = get_post_meta($post->ID, 'photos', true);
        $this->imageId = ! empty($photos[0]) ? (int) $photos[0] : null;
    }

    public function render()
    {
        return view($this->layout === 'line' ? 'components.post-card-line' : 'components.post-card');
    }
}
