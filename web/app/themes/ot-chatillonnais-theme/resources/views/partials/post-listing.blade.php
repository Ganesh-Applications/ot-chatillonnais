{{-- Liste de posts filtrable par FacetWP : archives et page de résultats de recherche.
     Deux vues (?view=map, voir app/listing-map.php) : grille de cartes, ou cartes en ligne à côté d'une carte des offres --}}
<div class="px-24 py-20 mx-auto max-w-[1600px] flex flex-col gap-8">
  @if ($facets)
    @include('partials.filters-bar')
    @include('partials.filters-dialog')

    <div class="flex flex-wrap items-center gap-3">
      {!! facetwp_display('selections') !!}
    </div>
  @endif

  @if ($view === 'map')
    <div class="grid items-start gap-x-6 gap-y-14 lg:grid-cols-[minmax(0,962fr)_minmax(0,742fr)]">
      <div class="flex min-w-0 flex-col gap-8">
  @endif

  {{-- Contenu rechargé par FacetWP à chaque filtrage. « Afficher plus » ajoute les cartes suivantes
       directement dans ce conteneur : c'est donc lui la grille (ou la colonne en vue carte) --}}
  <div @class([
    'facetwp-template',
    'grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4' => $view === 'grid',
    'flex flex-col gap-6' => $view === 'map',
  ])>
    @if (have_posts())
      @while(have_posts())
        @php(the_post())
        <x-post-card :post="get_post()" :layout="$view === 'map' ? 'line' : 'grid'" />
      @endwhile
    @else
      <x-alert type="warning" class="col-span-full">
        {!! __('Sorry, no results were found.', 'ot-chatillonnais') !!}
      </x-alert>
    @endif
  </div>

  @if ($facets)
    <div class="flex justify-between">
      <div class="font-semibold text-sm uppercase">{!! facetwp_display('facet', 'result_count') !!}</div>
      {!! facetwp_display('facet', 'load_more') !!}
    </div>
  @endif

  @if ($view === 'map')
      </div>

      @include('partials.listing-map')
    </div>
  @endif
</div>
