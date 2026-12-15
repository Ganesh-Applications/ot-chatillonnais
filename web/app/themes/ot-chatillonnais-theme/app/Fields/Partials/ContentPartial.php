<?php

namespace App\Fields\Partials;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Partial;

/**
 * Contenu flexible des bandeaux : texte, boutons, encadré et accordéon, dans l'ordre choisi.
 * Champs : $fields->addPartial(ContentPartial::class, ['layouts' => [...]]) (toutes les dispositions par défaut).
 * Vue : <x-content :items="ContentPartial::format(get_field('body'))" />.
 */
class ContentPartial extends Partial
{
    /**
     * Nom du champ.
     */
    public const NAME = 'body';

    /**
     * Dispositions proposées (clé => libellé).
     */
    public const LAYOUTS = [
        'text' => 'Texte',
        'buttons' => 'Boutons',
        'box' => 'Encadré',
        'accordion' => 'Accordéon',
    ];

    /**
     * The partial field group.
     */
    public function fields(array $args = []): Builder
    {
        $layouts = $args['layouts'] ?? array_keys(self::LAYOUTS);
        $wysiwyg = ['tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0];

        $fields = Builder::make('content');

        $content = $fields->addFlexibleContent(self::NAME, [
            'label' => 'Contenu',
            'button_label' => 'Ajouter un contenu',
        ]);

        foreach ($layouts as $layout) {
            $layoutFields = $content->addLayout($layout, ['label' => self::LAYOUTS[$layout]]);

            match ($layout) {
                'text' => $layoutFields->addWysiwyg('text', ['label' => 'Texte', ...$wysiwyg]),
                'box' => $layoutFields->addWysiwyg('text', ['label' => 'Texte de l’encadré', ...$wysiwyg]),
                'buttons' => $layoutFields
                    ->addRepeater('links', [
                        'label' => 'Boutons',
                        'button_label' => 'Ajouter un bouton',
                        'layout' => 'table',
                    ])
                        ->addLink('link', ['label' => 'Lien', 'return_format' => 'array'])
                    ->endRepeater(),
                'accordion' => $layoutFields
                    ->addRepeater('items', [
                        'label' => 'Questions',
                        'button_label' => 'Ajouter une question',
                        'layout' => 'block',
                    ])
                        ->addText('question', ['label' => 'Question', 'required' => 1])
                        ->addWysiwyg('answer', ['label' => 'Réponse', ...$wysiwyg])
                    ->endRepeater(),
            };
        }

        return $fields;
    }

    /**
     * Éléments du contenu prêts pour <x-content> : éléments vides retirés,
     * liens et questions non renseignés ignorés.
     */
    public static function format(mixed $rows): array
    {
        $items = [];

        foreach (is_array($rows) ? $rows : [] as $row) {
            $item = match ($row['acf_fc_layout'] ?? null) {
                'text', 'box' => ['text' => $row['text'] ?? ''],
                'buttons' => ['links' => array_values(array_filter(
                    array_column(is_array($row['links'] ?? null) ? $row['links'] : [], 'link'),
                    fn ($link) => ! empty($link['url'])
                ))],
                'accordion' => [
                    'items' => array_values(array_filter(
                        is_array($row['items'] ?? null) ? $row['items'] : [],
                        fn ($item) => ! empty($item['question'])
                    )),
                    // Nom commun des <details> : une seule question ouverte à la fois
                    'name' => wp_unique_id('accordion-'),
                ],
                default => null,
            };

            if ($item && ($item['text'] ?? $item['links'] ?? $item['items'])) {
                $items[] = ['layout' => $row['acf_fc_layout'], ...$item];
            }
        }

        return $items;
    }
}
