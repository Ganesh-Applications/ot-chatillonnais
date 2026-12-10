{{-- Bandeau « FAQ » : titre, texte et questions en accordéon (<details> natifs, une seule ouverte à la fois),
     photo scotchée optionnelle à droite et décor optionnel à gauche --}}
<x-section :attributes="$attributes" width="wide">
  {{-- Décor : même logique que le bandeau Texte (hauteur de la section + 160px de chaque côté, ratio conservé,
       décalé hors de la fenêtre à gauche). Masqué sous lg pour ne pas passer sous le texte. --}}
  <x-slot:background>
    @if ($decor === 'grapes')
      <img src="{{ Vite::asset('resources/images/graphics/grapes.svg') }}" width="990" height="1205" alt="" aria-hidden="true" class="pointer-events-none absolute -top-40 left-0 hidden h-[calc(100%+20rem)] w-auto max-w-none -translate-x-2/5 -rotate-4 xl:block">
    @elseif ($decor === 'oak')
      <img src="{{ Vite::asset('resources/images/graphics/oakleaf.svg') }}" width="967" height="1187" alt="" aria-hidden="true" class="pointer-events-none absolute -top-40 left-0 hidden h-[calc(100%+20rem)] w-auto max-w-none -translate-x-4/9 -scale-y-100 -rotate-175 xl:block">
    @endif
  </x-slot:background>

  <div @class([
    'grid items-start gap-12 text-text lg:gap-6',
    'lg:grid-cols-2' => $showImage,
  ])>

    {{-- Texte et questions ; sans photo, colonne centrée --}}
    <div @class([
      'flex min-w-0 flex-col items-start gap-10',
      'mx-auto w-full max-w-152' => ! $showImage,
    ])>
      @php([$titleBefore, $titleHighlight, $titleAfter] = $title)

      @if ($titleBefore . $titleHighlight . $titleAfter !== '')
        {{-- Mots entre crochets surlignés (App\Blocks\Concerns\HighlightsTitle) --}}
        <h2 class="font-serif text-4xl/tight font-bold md:text-title-2">{{ $titleBefore }}@if ($titleHighlight)<span class="-mx-1 bg-bg-section box-decoration-clone px-1 py-0.5">{{ $titleHighlight }}</span>@endif{{ $titleAfter }}</h2>
      @endif

      @if ($content || $questions)
        <div class="flex w-full flex-col gap-4">
          @if ($content)
            <div class="rich-text text-lg/tight md:text-xl/tight">
              {!! $content !!}
            </div>
          @endif

          @foreach ($questions as $item)
            <details name="{{ $accordionName }}" class="group border-b-2 border-accordion-border">
              <summary class="flex cursor-pointer list-none items-center justify-between gap-4 pb-3 text-lg/tight font-bold md:text-xl/tight [&::-webkit-details-marker]:hidden">
                {{ $item['question'] }}

                <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-button-subtle-icon-bg transition-transform group-open:rotate-180">
                  <img src="{{ Vite::asset('resources/images/icons/chevron-down.svg') }}" width="20" height="20" alt="">
                </span>
              </summary>

              @if (! empty($item['answer']))
                <div class="rich-text pb-4 text-lg/tight md:text-xl/tight">
                  {!! $item['answer'] !!}
                </div>
              @endif
            </details>
          @endforeach
        </div>
      @endif
    </div>

    {{-- Photo carrée inclinée (comme le bandeau Image et texte, en miroir), à 128px du texte ; scotch en % de la photo --}}
    @if ($showImage)
      <div class="relative mx-auto aspect-square w-full max-w-136 lg:w-[calc(100%_-_var(--spacing)_*_26)] lg:mr-0 lg:ml-26 lg:justify-self-start">
        <div class="absolute inset-0 rotate-4 overflow-hidden bg-bg-el-soft">
          @if ($image)
            {!! wp_get_attachment_image($image, 'large', false, ['class' => 'absolute inset-0 size-full object-cover']) !!}
          @endif
        </div>

        <img src="{{ Vite::asset('resources/images/graphics/tape-white.png') }}" width="267" height="102" alt="" class="pointer-events-none absolute -top-1/10 left-1/2 w-2/5 -translate-x-1/2 rotate-3">
      </div>
    @endif

  </div>
</x-section>
