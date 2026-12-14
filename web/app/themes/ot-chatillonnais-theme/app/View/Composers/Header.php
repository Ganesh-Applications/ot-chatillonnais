<?php

namespace App\View\Composers;

use App\Fields\CategoryField;
use Log1x\Navi\Navi;
use Roots\Acorn\View\Composer;

class Header extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'sections.header',
    ];

    /**
     * Data to be passed to view before rendering.
     */
    public function with(): array
    {
        $navigation = Navi::make()->build('primary_navigation');

        $items = $navigation->all();

        foreach ($items as $item) {
            $this->addSubmenu($item);
        }

        return [
            'primaryNavigation' => $items,
            'primaryNavigationName' => $navigation->get('name', __('Navigation principale', 'ot-chatillonnais')),
        ];
    }

    /**
     * Contenu du sous-menu d'un élément de 1er niveau, à partir de ses enfants et de leurs champs ACF
     * (App\Fields\HeaderMenuItemField) :
     * - columns : colonnes de liens [title (ou null), links] ; un groupe donne une colonne (titre si « Afficher le titre »),
     *   les liens simples de 2e niveau sont réunis dans une colonne sans titre ;
     * - cards : cartes de catégories (liens vers une catégorie « Afficher comme une carte »), où qu'ils soient.
     */
    private function addSubmenu(object $item): void
    {
        $columns = [];
        $cards = [];
        $looseLinks = [];

        foreach ($item->children ?: [] as $child) {
            if (get_field('is_group', $child->id)) {
                $links = [];

                foreach ($child->children ?: [] as $link) {
                    $card = $this->card($link);
                    $card ? $cards[] = $card : $links[] = $link;
                }

                if ($links) {
                    $columns[] = ['title' => get_field('has_label', $child->id) ? $child->label : null, 'links' => $links];
                }

                continue;
            }

            $card = $this->card($child);
            $card ? $cards[] = $card : $looseLinks[] = $child;
        }

        if ($looseLinks) {
            $columns[] = ['title' => null, 'links' => $looseLinks];
        }

        $item->columns = $columns;
        $item->cards = $cards;
        $item->hasSubmenu = $columns || $cards;
    }

    /**
     * Données de carte d'un lien vers une catégorie marqué « Afficher comme une carte », sinon null.
     */
    private function card(object $item): ?array
    {
        if ($item->object !== 'category' || ! get_field('is_sticker', $item->id)) {
            return null;
        }

        return CategoryField::card((int) $item->objectId, $item->label);
    }
}
