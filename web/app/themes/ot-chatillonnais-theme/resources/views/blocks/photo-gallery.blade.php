{{-- Bandeau « Galerie » : titre centré et mosaïque en pleine largeur.
     Lignes de même hauteur (192px, 272px dès md) sans JS : chaque photo a une base proportionnelle à son ratio
     et grandit dans la même proportion pour remplir la ligne ; le recadrage (object-cover) absorbe l'écart.
     flex-grow = ratio × 100 : un facteur inférieur à 1 (photo en portrait) ne prendrait qu'une partie de l'espace libre.
     Élément ::after en fin de liste (grow 300) : la dernière ligne, souvent incomplète, ne s'étire qu'en partie. --}}
<x-section :attributes="$attributes" width="full">
  @php([$titleBefore, $titleHighlight, $titleAfter] = $title)

  @if ($titleBefore . $titleHighlight . $titleAfter !== '')
    {{-- Mots entre crochets surlignés (App\Blocks\Concerns\HighlightsTitle) --}}
    <h2 class="mb-10 text-center font-serif text-4xl/tight font-bold text-text md:text-title-2">{{ $titleBefore }}@if ($titleHighlight)<span class="-mx-1 bg-bg-section box-decoration-clone px-1 py-0.5">{{ $titleHighlight }}</span>@endif{{ $titleAfter }}</h2>
  @endif

  @if ($images || $placeholders)
    <ul class="flex flex-wrap gap-4 [--row-h:--spacing(48)] after:grow-300 after:content-[''] md:[--row-h:--spacing(68)]">
      @foreach ($images as $image)
        <li class="h-(--row-h) overflow-hidden bg-bg-el-soft" style="flex: {{ $image['ratio'] * 100 }} 1 calc({{ $image['ratio'] }} * var(--row-h))">
          {!! wp_get_attachment_image($image['id'], 'large', false, ['class' => 'size-full object-cover']) !!}
        </li>
      @endforeach

      @foreach ($placeholders as $ratio)
        <li class="h-(--row-h) bg-bg-el-soft" style="flex: {{ $ratio * 100 }} 1 calc({{ $ratio }} * var(--row-h))"></li>
      @endforeach
    </ul>
  @endif
</x-section>
