{{-- Bandeau « Accès rapides » --}}
<x-section :attributes="$attributes" tone="brown" width="large">
  @if ($gridCards || $lastRowCards || $box)
    <div class="relative flex flex-col gap-10 text-text">
      <img src="{{ Vite::asset('resources/images/graphics/handdrawn-arrow.png') }}" width="400" height="255" alt="" aria-hidden="true" class="pointer-events-none absolute -top-8 left-3.5 hidden w-55 max-w-none opacity-65 2xl:block">
      <img src="{{ Vite::asset('resources/images/graphics/stork.png') }}" width="240" height="383" alt="" aria-hidden="true" class="pointer-events-none absolute -top-13 right-20 z-10 hidden w-40 max-w-none opacity-65 2xl:block">

      <x-section-title :title="$title" :surtitle="$surtitle" align="center" tone="brown" />

      <div class="flex flex-col gap-4 md:gap-6">
        @if ($gridCards)
          <ul class="grid grid-cols-2 gap-4 md:gap-6 lg:grid-cols-4">
            @foreach ($gridCards as $card)
              <li class="h-40 md:h-62">
                <x-category-card :card="$card" />
              </li>
            @endforeach
          </ul>
        @endif

        @if ($lastRowCards || $box)
          <div class="flex flex-col gap-4 md:gap-6 lg:min-h-62 lg:flex-row">
            @if ($lastRowCards)
              <ul class="grid grid-cols-2 gap-4 md:gap-6 lg:flex lg:flex-1">
                @foreach ($lastRowCards as $card)
                  <li class="h-40 md:h-62 lg:h-auto lg:flex-1">
                    <x-category-card :card="$card" />
                  </li>
                @endforeach
              </ul>
            @endif

            @if ($box)
              <x-paper-box class="lg:flex-1">
                <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between xl:gap-4">
                  <div class="flex flex-col gap-3 xl:max-w-110">
                    @if ($box['title'])
                      <h3 class="font-serif text-title-3 font-bold">{{ $box['title'] }}</h3>
                    @endif

                    @if ($box['text'])
                      <div class="rich-text">
                        {!! $box['text'] !!}
                      </div>
                    @endif
                  </div>

                  @if ($box['links'])
                    <ul class="flex flex-col gap-2 xl:w-70 xl:shrink-0">
                      @foreach ($box['links'] as $link)
                        <li>
                          <x-button
                            :link="$link"
                            size="lg"
                            color="neutral"
                            class="w-full justify-between"
                          />
                        </li>
                      @endforeach
                    </ul>
                  @endif
                </div>
              </x-paper-box>
            @endif
          </div>
        @endif
      </div>
    </div>
  @elseif ($preview)
    <p class="bg-bg-el-soft p-8 text-center text-text">Choisir les catégories à afficher dans le panneau du bloc.</p>
  @endif
</x-section>
