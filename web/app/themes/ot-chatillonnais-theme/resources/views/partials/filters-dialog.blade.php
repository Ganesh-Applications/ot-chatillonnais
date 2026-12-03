{{-- Pop-up « Filtres » (Figma 821:12294). Ouverte par le bouton « Filtrer » du bandeau --}}
<dialog
  data-filters-dialog
  aria-labelledby="filters-dialog-title"
  class="m-0 ml-auto h-dvh max-h-dvh w-full max-w-[572px] flex-col bg-bg-pop-up p-0 text-text backdrop:bg-black/40 open:flex"
>
  <div class="px-8 py-6">
    <h2 id="filters-dialog-title" class="font-serif text-2xl/6 font-bold">
      {{ __('Filtres', 'ot-chatillonnais') }}
    </h2>
  </div>

  <div class="filters-dialog__body flex min-h-0 flex-1 scrollbar-none flex-col gap-6 overflow-y-auto px-8 pb-6">
    @foreach ($facets as $facet)
      {{-- Masquée quand la facette n'a aucune option pour cette liste --}}
      <section class="flex flex-col gap-4 has-[.facetwp-facet:empty]:hidden">
        <h3 class="font-serif text-base/6 font-bold">{{ $facet['label'] }}</h3>

        {!! facetwp_display('facet', $facet['name']) !!}
      </section>
    @endforeach
  </div>

  <div class="shrink-0">
    <img src="{{ Vite::asset('resources/images/graphics/bg-el-top.svg') }}" width="572" height="16" alt="" class="block h-4 w-full">

    <div class="flex flex-wrap items-center justify-between gap-4 bg-(--primitives-color-common-brown-200) px-6 pt-4 pb-6">
      <button
        type="button"
        data-filters-reset
        class="cursor-pointer rounded-3xl bg-button-subtle-text px-6 py-[11px] text-sm/[18px] font-bold text-button-subtle-bg uppercase"
      >
        {{ __('Effacer les filtres', 'ot-chatillonnais') }}
      </button>

      <x-button as="button" size="md" color="primary" data-filters-close>
        {{ __('Afficher les résultats', 'ot-chatillonnais') }}
      </x-button>
    </div>
  </div>
</dialog>
