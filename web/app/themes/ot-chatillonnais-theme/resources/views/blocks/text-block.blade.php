{{-- Bandeau « Texte » : une ou deux colonnes (titre, texte riche, boutons), sur le fond de la page ou sur fond brun
     à bords déchirés ($dark), avec décor optionnel à gauche.
     Une colonne : 608px, titre 2, boutons côte à côte. Deux colonnes : 1240px, titres 3, boutons en liste pleine largeur.
     Boutons neutres sur le fond de la page, primaires sur fond brun. --}}
@php
  $twoColumns = count($columns) > 1;
@endphp

<x-section :attributes="$attributes" :tone="$dark ? 'brown' : 'page'" :width="$twoColumns ? 'wide' : 'narrow'">
  {{-- Décor : hauteur de la section + 160px en haut et en bas (rogné par la section), ratio de l'image conservé
       (attributs width/height), décalé hors de la fenêtre à gauche comme dans la maquette (grappe ~2/5, feuille ~4/9
       de sa largeur). Masqué sous xl pour ne pas passer sous le texte. --}}
  <x-slot:background>
    @if ($decor === 'grapes')
      <img src="{{ Vite::asset('resources/images/graphics/grapes.svg') }}" width="990" height="1205" alt="" aria-hidden="true" class="pointer-events-none absolute -top-40 left-0 hidden h-[calc(100%+20rem)] w-auto max-w-none -translate-x-2/5 -rotate-4 xl:block">
    @elseif ($decor === 'oak')
      <img src="{{ Vite::asset('resources/images/graphics/oakleaf.svg') }}" width="967" height="1187" alt="" aria-hidden="true" class="pointer-events-none absolute -top-40 left-0 hidden h-[calc(100%+20rem)] w-auto max-w-none -translate-x-4/9 -scale-y-100 -rotate-175 xl:block">
    @endif
  </x-slot:background>

  <div class="flex flex-col gap-12 text-text lg:flex-row lg:gap-6">
    @foreach ($columns as $column)
      <div class="flex min-w-0 flex-1 flex-col items-start gap-8">
        {{-- Titre : mots entre crochets surlignés (fond inversé sur fond brun) --}}
        @php([$titleBefore, $titleHighlight, $titleAfter] = $column['title'])
        @if ($titleBefore . $titleHighlight . $titleAfter !== '')
          <h2 @class([
            'font-serif font-bold',
            'text-title-3' => $twoColumns,
            'text-4xl/tight md:text-title-2' => ! $twoColumns,
          ])>{{ $titleBefore }}@if ($titleHighlight)<span @class(['-mx-1 box-decoration-clone px-1 py-0.5', 'bg-bg-page' => $dark, 'bg-bg-section' => ! $dark])>{{ $titleHighlight }}</span>@endif{{ $titleAfter }}</h2>
        @endif

        @if ($column['content'] || $column['links'])
          <div class="flex w-full flex-col gap-4">
            @if ($column['content'])
              <div class="rich-text text-lg/tight md:text-xl/tight">
                {!! $column['content'] !!}
              </div>
            @endif

            @if ($column['links'])
              <ul @class([
                'flex gap-2',
                'flex-col' => $twoColumns,
                'flex-wrap pt-4' => ! $twoColumns,
              ])>
                @foreach ($column['links'] as $link)
                  <li>
                    <x-button
                      :href="$link['url']"
                      size="md"
                      :color="$dark ? 'primary' : 'neutral'"
                      :class="$twoColumns ? 'w-full justify-between' : ''"
                      :target="$link['target'] ?: null"
                      :rel="$link['target'] === '_blank' ? 'noopener' : null"
                    >
                      {{ $link['title'] ?: __('En savoir plus', 'ot-chatillonnais') }}
                    </x-button>
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        @endif
      </div>
    @endforeach
  </div>
</x-section>
