<?php

namespace App\Blocks;

use Illuminate\Support\Collection;
use Log1x\AcfComposer\Block;

/**
 * Base des bandeaux (abstraite : ignorée par ACF Composer lors de la découverte des blocs).
 *
 * Blocs ACF v3 : bouton « Open Expanded Editor » qui ouvre les champs dans une grande fenêtre.
 * Tous les blocs étant en apiVersion 3, l'éditeur affiche le contenu dans une iframe.
 * L'édition dans la preview reste désactivée ($autoInlineEditing non défini).
 */
abstract class SectionBlock extends Block
{
    /**
     * Catégorie « Bandeaux », déclarée dans app/setup.php.
     *
     * @var string
     */
    public $category = 'sections';

    /**
     * Mode par défaut : aperçu du bloc, champs dans le panneau latéral.
     *
     * @var string
     */
    public $mode = 'preview';

    /**
     * Fonctionnalités prises en charge.
     *
     * Pas de réglage d'alignement : un bandeau est toujours en pleine largeur.
     *
     * @var array
     */
    public $supports = [
        'align' => false,
        'mode' => true,
        'multiple' => true,
        'anchor' => true,
    ];

    /**
     * Version des blocs ACF.
     *
     * @var int
     */
    public $blockVersion = 3;

    /**
     * Version de l'API des blocs (ACF Composer force sinon apiVersion 2).
     *
     * @var int
     */
    public $apiVersion = 3;

    /**
     * ACF Composer enregistre le bloc sans passer par acf_register_block_type(),
     * qui active d'habitude le bouton « Open Expanded Editor » en v3 : on l'active ici.
     */
    public function settings(): Collection
    {
        return parent::settings()->put('expanded_editor_buttons', true);
    }
}
