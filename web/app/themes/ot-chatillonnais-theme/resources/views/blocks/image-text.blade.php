{{-- Bandeau « Image et texte » : photo inclinée (scotch + cercle dessiné optionnel) à côté d'un titre surligné, d'un texte,
     d'un encadré optionnel et d'un texte de suite. Photo à gauche ou à droite.
 --}}
<x-section :attributes="$attributes" width="wide">
  <div class="grid items-start gap-12 text-text lg:grid-cols-2 lg:gap-6">

    {{-- Photo carrée inclinée (sur mobile, 4/5 de la largeur avec le cercle, pour qu'il (5/4 de la photo) tienne dans l'écran ; 544px max ; en lg, largeur de colonne moins sa marge de 104px pour ne pas déborder), à 128px du texte (104px de marge + 24px entre colonnes),
         scotch et cercle positionnés en % de la photo --}}
    <div @class([
      'relative mx-auto aspect-square max-w-136 lg:w-[calc(100%_-_var(--spacing)_*_26)]',
      $showCircle ? 'w-4/5' : 'w-full',
      'lg:mr-26 lg:ml-0 lg:justify-self-end' => ! $imageRight,
      'lg:order-last lg:mr-0 lg:ml-26 lg:justify-self-start' => $imageRight,
    ])>
      <div class="absolute inset-0 -rotate-5 overflow-hidden bg-bg-el-soft">
        @if ($image)
          {!! wp_get_attachment_image($image, 'large', false, ['class' => 'absolute inset-0 size-full object-cover']) !!}
        @endif
      </div>

      {{-- Scotch en haut de la photo --}}
      <img src="{{ Vite::asset('resources/images/graphics/tape-white.png') }}" width="267" height="102" alt="" class="pointer-events-none absolute -top-1/10 left-1/5 w-2/5 -rotate-5">

      {{-- Cercle dessiné autour de la photo --}}
      @if ($showCircle)
        <img src="{{ Vite::asset('resources/images/graphics/handdrawn-circle.png') }}" width="1165" height="1043" alt="" class="pointer-events-none absolute -top-1/25 -left-1/8 w-5/4 max-w-none mix-blend-multiply">
      @endif
    </div>

    {{-- Texte --}}
    <div class="flex min-w-0 flex-col items-start gap-8">
      @php([$titleBefore, $titleHighlight, $titleAfter] = $title)

      @if ($titleBefore . $titleHighlight . $titleAfter !== '')
        {{-- Mots surlignés : fond brun débordant d'1 unité de chaque côté --}}
        <h2 class="font-serif text-4xl/tight font-bold md:text-title-2">{{ $titleBefore }}@if ($titleHighlight)<span class="-mx-1 bg-bg-section box-decoration-clone px-1 py-0.5">{{ $titleHighlight }}</span>@endif{{ $titleAfter }}</h2>
      @endif

      @if ($content || $box || $contentAfter)
        <div class="flex w-full flex-col gap-4">
          @if ($content)
            <div class="rich-text text-lg/tight md:text-xl/tight">
              {!! $content !!}
            </div>
          @endif

          @if ($box || $contentAfter)
            <div class="flex w-full flex-col gap-6">
              {{-- Encadré : papier texturé (fond + texture en luminosité) et scotch noir --}}
              @if ($box)
                <div class="relative mt-6">
                  <div class="relative overflow-hidden px-10 py-8">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                      <div class="absolute inset-0 bg-(--primitives-color-common-brown-700)"></div>
                      <img src="{{ Vite::asset('resources/images/graphics/texture-paper.jpg') }}" alt="" class="absolute size-full max-w-none object-cover opacity-90 mix-blend-luminosity">
                    </div>

                    <div class="rich-text relative text-lg/tight md:text-xl/tight">
                      {!! $box !!}
                    </div>
                  </div>

                  <img src="{{ Vite::asset('resources/images/graphics/tape-black.png') }}" width="268" height="110" alt="" class="pointer-events-none absolute -top-6 left-1/2 h-12 w-2/7 -translate-x-1/2 rotate-180 object-cover">
                </div>
              @endif

              @if ($contentAfter)
                <div class="rich-text text-lg/tight md:text-xl/tight">
                  {!! $contentAfter !!}
                </div>
              @endif
            </div>
          @endif
        </div>
      @endif
    </div>

  </div>
</x-section>
