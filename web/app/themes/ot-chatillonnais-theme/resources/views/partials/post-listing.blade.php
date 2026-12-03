{{-- Liste de posts filtrable par FacetWP : archives et page de résultats de recherche --}}
<div class="px-24 py-20 mx-auto max-w-[1600px] flex flex-col gap-8">
  @if ($facets)
    @include('partials.filters-bar')
    @include('partials.filters-dialog')

    <div class="flex flex-wrap items-center gap-3">
      {!! facetwp_display('selections') !!}
    </div>
  @endif

  {{-- Contenu rechargé par FacetWP à chaque filtrage. « Afficher plus » ajoute les cartes suivantes
       directement dans ce conteneur : c'est donc lui la grille --}}
  <div class="facetwp-template grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @if (have_posts())
      @while(have_posts())
        @php(the_post())
        <x-post-card :post="get_post()" />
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
</div>
