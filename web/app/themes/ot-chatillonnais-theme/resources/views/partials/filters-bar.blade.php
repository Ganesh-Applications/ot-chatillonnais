{{-- Bandeau au-dessus de la liste : recherche, lieu, bouton « Filtrer » ; à droite, passage vue grille / vue carte --}}
<div class="flex flex-wrap items-center justify-between gap-4">
  <div class="flex flex-wrap items-center gap-4">
    <div class="w-64 max-w-full">
      {!! facetwp_display('facet', 'search') !!}
    </div>

    {{-- Lieu : liste déroulante --}}
    <details class="relative" data-dropdown>
      <x-button as="summary" size="md" icon="chevron-down">
        {{ __('Lieu', 'ot-chatillonnais') }}
      </x-button>

      <div class="absolute top-full left-0 z-20 mt-2 max-h-80 w-72 overflow-y-auto rounded-3xl bg-bg-section p-6 shadow-lg scrollbar-none">
        {!! facetwp_display('facet', 'city') !!}
      </div>
    </details>

    <x-button as="button" size="md" icon="filter-vertical" data-filters-open aria-haspopup="dialog">
      {{ __('Filtrer', 'ot-chatillonnais') }}
    </x-button>
  </div>

  <div class="hidden md:block">
    @if ($view === 'map')
      <x-button :href="$viewToggleUrl" size="md" color="primary" icon="grid" data-view-toggle>
        {{ __('Vue grille', 'ot-chatillonnais') }}
      </x-button>
    @else
      <x-button :href="$viewToggleUrl" size="md" color="primary" icon="map" data-view-toggle>
        {{ __('Vue carte', 'ot-chatillonnais') }}
      </x-button>
    @endif
  </div>
</div>
