{{-- Carte des offres, gérée par resources/js/listing-map.js. Points chargés par FacetWP (vue carte des listes),
     ou fixes avec $markers (bandeau « Fiches et carte », voir App\listingMapMarkers()) --}}
<div class="relative order-first lg:sticky lg:top-[calc(var(--spacing-header-scrolled)+3rem)] lg:order-none">
  <x-tape color="black" class="absolute -top-[34px] left-1/2 z-[1001] -translate-x-1/2 rotate-[-177.75deg]" />

  <div data-listing-map-frame class="relative h-[420px] overflow-hidden bg-bg-el-soft lg:h-[min(931px,calc(100dvh-var(--spacing-header-scrolled)-6rem))]">
    <div
      data-listing-map
      data-pin="{{ Vite::asset('resources/images/icons/map-pin.svg') }}"
      data-pin-dot="{{ Vite::asset('resources/images/icons/map-pin-dot.svg') }}"
      @isset($markers) data-markers="{{ json_encode($markers) }}" @endisset
      class="size-full"
    ></div>

    {{-- Zoom --}}
    <div class="absolute bottom-6 left-6 z-[1000] flex flex-col gap-2">
      <button type="button" data-map-zoom="in" class="flex size-10 cursor-pointer items-center justify-center rounded-full bg-(--primitives-color-common-white) p-2 backdrop-blur-[5px]">
        <img src="{{ Vite::asset('resources/images/icons/plus.svg') }}" width="24" height="24" alt="">
        <span class="sr-only">{{ __('Zoomer', 'ot-chatillonnais') }}</span>
      </button>

      <button type="button" data-map-zoom="out" class="flex size-10 cursor-pointer items-center justify-center rounded-full bg-(--primitives-color-common-white) p-2 backdrop-blur-[5px]">
        <span class="h-1 w-[18px] rounded-full bg-(--primitives-color-common-black-500)"></span>
        <span class="sr-only">{{ __('Dézoomer', 'ot-chatillonnais') }}</span>
      </button>
    </div>
  </div>

  <x-tape color="black" class="absolute -bottom-8 left-1/2 z-[1001] -translate-x-1/2 rotate-[2.25deg]" />
</div>
