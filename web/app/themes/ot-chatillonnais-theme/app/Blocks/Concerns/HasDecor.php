<?php

namespace App\Blocks\Concerns;

use Log1x\AcfComposer\Builder;

/**
 * Décor de bandeau : grande illustration (grappe, feuille de chêne…) en fond, à gauche de la section.
 * Le champ est ajouté avec addDecorField(), la vue l'affiche avec <x-decor :name="$decor" />
 * dans le slot « background » de <x-section>. Pour un nouveau décor : l'ajouter ici et dans components/decor.blade.php.
 */
trait HasDecor
{
    /**
     * Décors proposés (clé => libellé).
     */
    protected array $decorChoices = [
        'none' => 'Aucun',
        'grapes' => 'Grappe',
        'oak' => 'Feuille de chêne',
    ];

    /**
     * Ajoute le champ « Décor » ; renvoie le champ pour pouvoir y chaîner ->conditional().
     */
    protected function addDecorField(Builder $fields, string $default, ?string $instructions = null)
    {
        return $fields->addSelect('decor', [
            'label' => 'Décor',
            'instructions' => $instructions ?? '',
            'choices' => $this->decorChoices,
            'default_value' => $default,
        ]);
    }

    /**
     * Décor choisi, ou « none » si la valeur est vide ou n'existe plus.
     */
    protected function decor(mixed $value): string
    {
        return is_string($value) && array_key_exists($value, $this->decorChoices) ? $value : 'none';
    }
}
