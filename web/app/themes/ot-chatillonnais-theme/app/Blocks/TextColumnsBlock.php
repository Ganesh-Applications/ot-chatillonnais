<?php

namespace App\Blocks;

use Log1x\AcfComposer\Builder;

class TextColumnsBlock extends TextSectionBlock
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Texte 2 colonnes';

    /**
     * The block slug (vue : resources/views/blocks/text-columns.blade.php).
     *
     * @var string
     */
    public $slug = 'text-columns';

    /**
     * Catégorie « Texte » de l'inserteur, déclarée dans app/setup.php.
     *
     * @var string
     */
    public $category = 'sections-text';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Deux colonnes de texte (titre, puis texte, boutons, encadré ou accordéon), sur le fond de la page ou sur fond papier';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     */
    public function example(): array
    {
        return ['columns' => [$this->exampleColumn, $this->exampleColumn], ...$this->exampleBackground];
    }

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Répéteur sans valeur (null, ou false dans l'éditeur) : colonnes d'exemple
        $rows = get_field('columns');
        $rows = is_array($rows) ? $rows : [$this->exampleColumn, $this->exampleColumn];

        return [
            'columns' => array_map(fn ($column) => $this->column($column), array_slice($rows, 0, 2)),
            ...$this->background(),
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('text_columns');

        // Deux colonnes, pré-remplies à l'insertion du bloc
        $columns = $fields->addRepeater('columns', [
            'label' => 'Colonnes',
            'min' => 2,
            'max' => 2,
            'layout' => 'block',
        ]);
        $this->addColumnFields($columns)->endRepeater();

        $this->addBackgroundFields($fields);

        return $fields->build();
    }
}
