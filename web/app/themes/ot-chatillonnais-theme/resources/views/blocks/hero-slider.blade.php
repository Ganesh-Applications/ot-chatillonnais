{{-- Bandeau « Hero slider » : diapositives plein écran, jusqu'au bas de l'écran --}}
@php
  $hasArrows = count($slides) > 1;
@endphp

@if ($slides)
  <section {{ $attributes->class(['px-4 pb-4']) }}>
    <div
      data-carousel
      @if ($hasArrows) data-carousel-loop @endif
      @if ($autoplayDelay) data-carousel-autoplay="{{ $autoplayDelay }}" @endif
      role="region"
      aria-roledescription="{{ __('carrousel', 'ot-chatillonnais') }}"
      aria-label="{{ __('À la une', 'ot-chatillonnais') }}"
      class="relative h-[clamp(28rem,calc(100svh-var(--spacing-header)-var(--spacing)*4),51.5rem)] overflow-hidden bg-text"
    >
      <ul data-carousel-track class="carousel-track h-full">
        @foreach ($slides as $slide)
          <li
            role="group"
            aria-roledescription="{{ __('diapositive', 'ot-chatillonnais') }}"
            aria-label="{{ sprintf(__('%1$d sur %2$d', 'ot-chatillonnais'), $loop->iteration, count($slides)) }}"
            class="relative isolate flex h-full w-full items-center justify-center px-4 pb-16 text-center text-text-on-image-white"
          >
            {{-- Photo + voile ; la première est prioritaire (au-dessus de la ligne de flottaison) --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
              @if ($slide['image'])
                {!! wp_get_attachment_image($slide['image'], 'full', false, [
                  'class' => 'size-full object-cover',
                  'alt' => '',
                  'sizes' => '100vw',
                  'loading' => $loop->first ? 'eager' : 'lazy',
                  'fetchpriority' => $loop->first ? 'high' : 'auto',
                ]) !!}
              @endif
              <div class="absolute inset-0 bg-overlay-image-soft"></div>
            </div>

            <div class="flex max-w-246 flex-col items-center gap-8">
              <div class="flex flex-col items-center gap-4">
                @if ($slide['title'])
                  <{{ $loop->first ? 'h1' : 'h2' }} class="font-serif text-4xl/tight font-bold md:text-[4rem]/[4.5rem]">{{ $slide['title'] }}</{{ $loop->first ? 'h1' : 'h2' }}>
                @endif

                @if ($slide['text'])
                  <p class="max-w-127 text-lg/tight md:text-xl/tight">{{ $slide['text'] }}</p>
                @endif
              </div>

              @if ($slide['link'])
                <div class="relative">
                  <x-button
                    :link="$slide['link']"
                    size="lg"
                    color="primary"
                  />

                  {{-- Flèche dessinée pointant vers le bouton, sous lui et légèrement à droite de son milieu (maquette) --}}
                  <img src="{{ Vite::asset('resources/images/graphics/handdrawn-arrow-white.png') }}" width="148" height="95" alt="" aria-hidden="true" class="pointer-events-none absolute top-full left-1/2 mt-10 -ml-8 hidden h-auto w-37 max-w-none -rotate-[162.29deg] md:block">
                </div>
              @endif
            </div>
          </li>
        @endforeach
      </ul>

      @if ($hasArrows)
        <x-carousel-arrows color="primary" class="absolute bottom-8 left-1/2 -translate-x-1/2" />
      @endif
    </div>
  </section>
@endif
