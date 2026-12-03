{{-- Pop-up de recherche, présente sur toutes les pages. Ouverte par un élément [data-search-open] (ex. lien « #search » de la toolbar) --}}
<dialog
  data-search-dialog
  aria-labelledby="search-dialog-title"
  class="m-0 mx-auto mt-[15vh] w-[calc(100%-2rem)] max-w-2xl bg-bg-pop-up p-0 text-text backdrop:bg-overlay-image-strong"
>
  <div class="flex flex-col gap-6 p-8">
    <div class="flex items-center justify-between gap-4">
      <h2 id="search-dialog-title" class="font-serif text-2xl/6 font-bold">
        {{ __('Rechercher sur le site', 'ot-chatillonnais') }}
      </h2>

      <button
        type="button"
        data-search-close
        class="flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-button-subtle-icon-bg p-2"
      >
        <img src="{{ Vite::asset('resources/images/icons/close.svg') }}" width="24" height="24" alt="">
        <span class="sr-only">{{ __('Fermer', 'ot-chatillonnais') }}</span>
      </button>
    </div>

    {{-- Page de résultats = recherche WordPress vide (?s=, liste tout), filtrée par la facette FacetWP « search » (?_search=) --}}
    <form role="search" method="get" action="{{ home_url('/') }}">
      <input type="hidden" name="s" value="">

      <x-field
        type="search"
        name="_search"
        :label="__('Rechercher', 'ot-chatillonnais')"
        :button-label="__('Lancer la recherche', 'ot-chatillonnais')"
        :placeholder="__('Rechercher...', 'ot-chatillonnais')"
        required
        autofocus
      >
        <x-slot:icon>
          <img src="{{ Vite::asset('resources/images/icons/search.svg') }}" width="20" height="20" alt="">
        </x-slot:icon>
      </x-field>
    </form>
  </div>
</dialog>
