<?php

namespace App\View\Components;

use Illuminate\View\Component;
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

        if ($object instanceof WP_Term) {
            $this->items = $this->termItems($object);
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
     * Hiérarchie d'un terme, de la racine jusqu'au terme courant (sans lien)
     */
    private function termItems(WP_Term $term): array
    {
        $items = [];

        // get_ancestors() renvoie les parents du plus proche au plus éloigné : on inverse
        $ancestorIds = array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy'));

        foreach ($ancestorIds as $ancestorId) {
            $ancestor = get_term($ancestorId, $term->taxonomy);

            if (! $ancestor instanceof WP_Term) {
                continue;
            }

            $url = get_term_link($ancestor);

            $items[] = [
                'title' => $ancestor->name,
                'url' => is_wp_error($url) ? null : $url,
                'current' => false,
            ];
        }

        $items[] = [
            'title' => $term->name,
            'url' => null,
            'current' => true,
        ];

        return $items;
    }

    public function render()
    {
        return view('components.breadcrumb');
    }
}
