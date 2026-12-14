{{-- Bandeau « FAQ » : questions en accordéon, photo et décor optionnels --}}
<x-section :attributes="$attributes" width="wide">
  {{-- Décor optionnel (App\Blocks\Concerns\HasDecor), sur grand écran seulement --}}
  <x-slot:background>
    <x-decor :name="$decor" />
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
      <x-section-title :title="$title" />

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

    {{-- Photo inclinée et scotchée --}}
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
