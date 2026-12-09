<?php

namespace App\View\Components;

use Illuminate\View\Component;
use WP_Post;
use WP_Term;

/**
 * Fil d'Ariane : accueil > parents > élément courant
 */
class Breadcrumb extends Component
{
    /**
     * @var array<int, array{title: string, url: string|null, current: bool}>
     */
    public array $items = [];

    /**
     * @param mixed $object Objet dont on affiche la hiérarchie (par défaut : l'objet de la page courante)
     */
    public function __construct(mixed $object = null)
    {
        $object ??= get_queried_object();

        if ($object instanceof WP_Term)
        {
            $this->items = $this->termItems($object);
        }
        elseif ($object instanceof WP_Post)
        {
            $this->items = $this->postItems($object);
        }
    }

    /**
     * N'affiche rien s'il n'y a aucun élément
     */
    public function shouldRender(): bool
    {
        return ! empty($this->items);
    }

    /**
     * Hiérarchie d'un terme, de la racine jusqu'au terme
     *
     * @param bool $isCurrent Le terme est-il l'élément courant (sans lien) ou un parent (avec lien)
     */
    private function termItems(WP_Term $term, bool $isCurrent = true): array
    {
        $items = [];

        // get_ancestors() renvoie les parents du plus proche au plus éloigné : on inverse
        $ancestorIds = array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy'));

        foreach ($ancestorIds as $ancestorId) {
            $ancestor = get_term($ancestorId, $term->taxonomy);

            if ($ancestor instanceof WP_Term) {
                $items[] = $this->termItem($ancestor);
            }
        }

        $items[] = $isCurrent
            ? ['title' => $term->name, 'url' => null, 'current' => true]
            : $this->termItem($term);

        return $items;
    }

    /**
     * Élément de fil d'Ariane avec lien vers le terme
     */
    private function termItem(WP_Term $term): array
    {
        $url = get_term_link($term);

        return [
            'title' => $term->name,
            'url' => is_wp_error($url) ? null : $url,
            'current' => false,
        ];
    }

    /**
     * Hiérarchie d'un post :
     * - post type hiérarchique (pages) : pages parentes
     * - sinon : catégorie principale et ses parents
     * puis le post courant (sans lien)
     */
    private function postItems(WP_Post $post): array
    {
        $items = [];

        if (is_post_type_hierarchical($post->post_type)) {
            // get_post_ancestors() renvoie les parents du plus proche au plus éloigné : on inverse
            foreach (array_reverse(get_post_ancestors($post)) as $ancestorId) {
                $items[] = [
                    'title' => get_the_title($ancestorId),
                    'url' => get_permalink($ancestorId) ?: null,
                    'current' => false,
                ];
            }
        } elseif ($category = $this->primaryCategory($post)) {
            $items = $this->termItems($category, false);
        }

        $items[] = [
            'title' => get_the_title($post),
            'url' => null,
            'current' => true,
        ];

        return $items;
    }

    /**
     * Catégorie principale d'un post : la plus profonde dans la hiérarchie
     * (hors catégorie par défaut, qui n'est jamais affichée)
     */
    private function primaryCategory(WP_Post $post): ?WP_Term
    {
        if (! is_object_in_taxonomy($post->post_type, 'category')) {
            return null;
        }

        $categories = get_the_terms($post, 'category');

        if (empty($categories) || is_wp_error($categories)) {
            return null;
        }

        // On ignore la catégorie par défaut (« Non classé »)
        $defaultId = (int) get_option('default_category');
        $categories = array_values(array_filter($categories, fn (WP_Term $category) => $category->term_id !== $defaultId));

        if (empty($categories)) {
            return null;
        }

        usort($categories, fn (WP_Term $a, WP_Term $b) => count(get_ancestors($b->term_id, 'category', 'taxonomy'))
            <=> count(get_ancestors($a->term_id, 'category', 'taxonomy')));

        return $categories[0];
    }

    public function render()
    {
        return view('components.breadcrumb');
    }
}
