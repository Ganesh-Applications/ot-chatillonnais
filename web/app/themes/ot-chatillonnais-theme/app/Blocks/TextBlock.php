<?php

namespace App\Blocks;

use App\Fields\Partials\ContentPartial;
use Log1x\AcfComposer\Builder;

class TextBlock extends TextSectionBlock
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Texte';

    /**
     * The block slug (vue : resources/views/blocks/text-block.blade.php).
     *
     * @var string
     */
    public $slug = 'text-block';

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
    public $description = 'Une colonne de texte (titre, puis texte, boutons, encadré ou accordéon), sur le fond de la page ou sur fond papier';

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     */
    public function example(): array
    {
        return [...$this->exampleColumn, ...$this->exampleBackground];
    }

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        return [
            'column' => $this->column([
                'title' => get_field('title') ?? $this->exampleColumn['title'],
                ContentPartial::NAME => get_field(ContentPartial::NAME) ?? $this->exampleColumn[ContentPartial::NAME],
            ]),
            ...$this->background(),
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('text_block');

        $this->addColumnFields($fields);
        $this->addBackgroundFields($fields);

        return $fields->build();
    }
}
