{{-- Bandeau « Carte illustrée » : texte à gauche, carte du Châtillonnais et ses lieux à droite --}}
<x-section :attributes="$attributes" width="large">
  <x-slot:background>
    <x-decor name="oak" from="2xl" />
  </x-slot:background>

  <div class="grid items-center gap-12 text-text lg:grid-cols-2 lg:gap-6">
    <div class="flex min-w-0 flex-col items-start gap-8">
      <x-section-title :title="$title" :surtitle="$surtitle" />

      @if ($content)
        <div class="rich-text text-lg/tight md:text-xl/tight">
          {!! $content !!}
        </div>
      @endif

      @if ($link)
        <x-button
          :link="$link"
          size="lg"
          color="primary"
        />
      @endif
    </div>

    <div class="flex min-w-0 flex-col gap-6">
      <div class="@container relative">
        <img src="{{ Vite::asset('resources/images/graphics/map-chatillonnais.svg') }}" width="875" height="708" alt="{{ __('Carte du Châtillonnais', 'ot-chatillonnais') }}" class="h-auto w-full">

        @foreach ($places as $place)
          @php
            // Classes écrites en entier pour que Tailwind les détecte
            $imageClasses = match ($place['imagePosition']) {
              'bottom' => 'top-full left-1/2 -mt-4 -translate-x-1/2',
              'left' => 'right-full top-1/2 -mr-4 -translate-y-1/2',
              'right' => 'left-full top-1/2 -ml-4 -translate-y-1/2',
              default => 'bottom-full left-1/2 -mb-4 -translate-x-1/2',
            };
          @endphp

          <div class="absolute w-max -translate-x-1/2" style="left: {{ $place['x'] }}%; top: {{ $place['y'] }}%">
            {{-- Mobile : pastille --}}
            <span aria-hidden="true" class="block size-3 rounded-full border-2 border-white {{ App\Fields\CategoryField::chipClasses($place['color'])['dot'] }} md:hidden"></span>

            {{-- md et plus : dessin et étiquette --}}
            <div class="relative hidden md:block">
              @if ($place['image'])
                {!! wp_get_attachment_image($place['image'], 'medium', false, [
                  'class' => 'sticker-outline pointer-events-none absolute z-10 size-[20cqw] max-w-none object-contain ' . $imageClasses,
                  'alt' => '',
                ]) !!}
              @endif

              <x-map-chip :name="$place['name']" :city="$place['city']" :url="$place['url']" :color="$place['color']" class="relative" />
            </div>
          </div>
        @endforeach
      </div>

      {{-- Mobile : étiquettes en liste --}}
      @if ($places)
        <ul class="flex flex-wrap gap-2 md:hidden">
          @foreach ($places as $place)
            <li>
              <x-map-chip :name="$place['name']" :city="$place['city']" :url="$place['url']" :color="$place['color']" />
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</x-section>
