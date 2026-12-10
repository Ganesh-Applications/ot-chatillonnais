{{-- Bandeau « Texte sur image » : image de fond assombrie, en retrait de 16px sur les côtés (comme le hero),
     titre centré et texte dans une colonne de 608px. Pas de marges verticales : il est collé aux bandeaux voisins. --}}
<section {{ $attributes->class(['px-4']) }}>
  <div class="relative isolate overflow-hidden px-4 pt-16 pb-20 text-text-on-image-white md:pt-28 md:pb-36">

    {{-- Image + voile ; sans image, fond sombre pour garder le texte lisible --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-text">
      @if ($image)
        {!! wp_get_attachment_image($image, 'full', false, ['class' => 'size-full object-cover', 'alt' => '']) !!}
      @endif
      <div class="absolute inset-0 bg-overlay-image-medium"></div>
    </div>

    <div class="mx-auto flex max-w-152 flex-col items-center gap-4">
      @if ($title)
        <h2 class="text-center font-serif text-4xl/tight font-bold md:text-title-2">{{ $title }}</h2>
      @endif

      @if ($content)
        <div class="rich-text w-full text-lg/tight font-light md:text-xl/tight">
          {!! $content !!}
        </div>
      @endif
    </div>

  </div>
</section>
