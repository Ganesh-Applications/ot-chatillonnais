<?php

namespace App\Blocks;

use App\Blocks\Concerns\HighlightsTitle;
use Log1x\AcfComposer\Builder;

use function App\upcomingEventIds;

class PostCarouselBlock extends SectionBlock
{
    use HighlightsTitle;

    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Carrousel de fiches';

    /**
     * The block slug (vue : resources/views/blocks/post-carousel.blade.php).
     *
     * @var string
     */
    public $slug = 'post-carousel';

    /**
     * Catégorie « Liens » de l'inserteur, déclarée dans app/setup.php.
     *
     * @var string
     */
    public $category = 'sections-links';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Surtitre, titre et prochains événements ou fiches choisies, dans un carrousel à flèches';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'slides';

    /**
     * Types de contenus proposés (voir app/post-types.php).
     *
     * @var array
     */
    protected $postTypes = ['event', 'site', 'activity', 'accommodation', 'restaurant'];

    /**
     * The block preview example data (aperçu de l'inserteur et valeurs par défaut).
     *
     * @var array
     */
    public $example = [
        'surtitle' => 'Événements',
        'title' => 'Les [rendez-vous] du moment',
        'source' => 'events',
        'count' => 8,
        'posts' => [],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        // Champ jamais enregistré (null) : valeur par défaut ; champ vidé volontairement : reste vide
        $value = fn ($name) => get_field($name) ?? $this->example[$name];

        // Prochains événements (app/events.php), ou fiches dans l'ordre choisi ; uniquement celles publiées
        $events = $value('source') !== 'manual';
        $ids = $events
            ? upcomingEventIds(max(1, (int) $value('count')))
            : ($value('posts') ?: []);

        $posts = array_values(array_filter(
            array_map('get_post', $ids),
            fn ($post) => $post && $post->post_status === 'publish'
        ));

        $title = trim((string) $value('title'));

        return [
            'surtitle' => trim((string) $value('surtitle')),
            'title' => $this->splitTitle($title),
            // Nom accessible du carrousel : titre sans crochets
            'label' => implode('', $this->splitTitle($title)) ?: $this->name,
            'posts' => $posts,
            // Prochains événements : l'abeille dessinée accompagne le titre
            'showBee' => $events,
            // Dans l'éditeur, sans fiche : message selon la source
            'preview' => (bool) $this->preview,
            'emptyMessage' => $events
                ? 'Aucun événement à venir : le bandeau est masqué sur le site.'
                : 'Choisir les fiches à afficher dans le panneau du bloc.',
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('post_carousel');

        $fields
            ->addText('surtitle', [
                'label' => 'Surtitre',
                'default_value' => $this->example['surtitle'],
            ])
            ->addText('title', [
                'label' => 'Titre',
                'instructions' => $this->highlightInstructions,
                'default_value' => $this->example['title'],
            ])
            ->addButtonGroup('source', [
                'label' => 'Contenu',
                'choices' => [
                    'events' => 'Prochains événements',
                    'manual' => 'Fiches choisies',
                ],
                'default_value' => $this->example['source'],
            ])
            ->addNumber('count', [
                'label' => 'Nombre d’événements',
                'instructions' => 'Les événements en cours ou à venir, du plus proche au plus lointain.',
                'min' => 1,
                'max' => 20,
                'default_value' => $this->example['count'],
            ])
                ->conditional('source', '==', 'events')
            ->addRelationship('posts', [
                'label' => 'Fiches',
                'instructions' => 'Affichées dans cet ordre (glisser pour réordonner).',
                'post_type' => $this->postTypes,
                'post_status' => ['publish'],
                'filters' => ['search', 'post_type'],
                'return_format' => 'id',
                'min' => 1,
            ])
                ->conditional('source', '==', 'manual');

        return $fields->build();
    }
}
