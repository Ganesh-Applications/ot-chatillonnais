{{-- Bandeau « Image et texte » : photo inclinée à côté du texte --}}
<x-section :attributes="$attributes" width="wide">
  <div class="grid items-start gap-12 text-text lg:grid-cols-2 lg:gap-6">

    {{-- Photo inclinée, scotch et cercle optionnel --}}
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
      <x-section-title :title="$title" />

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
                <x-paper-box class="mt-6">
                  <div class="rich-text text-lg/tight md:text-xl/tight">
                    {!! $box !!}
                  </div>
                </x-paper-box>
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
