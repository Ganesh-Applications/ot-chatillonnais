{{-- Bandeau « Texte » : une ou deux colonnes, fond page ou brun --}}
@php
  $twoColumns = count($columns) > 1;
@endphp

<x-section :attributes="$attributes" :tone="$dark ? 'brown' : 'page'" :width="$twoColumns ? 'wide' : 'narrow'">
  {{-- Décor optionnel (App\Blocks\Concerns\HasDecor), sur grand écran seulement --}}
  <x-slot:background>
    <x-decor :name="$decor" />
  </x-slot:background>

  <div class="flex flex-col gap-12 text-text lg:flex-row lg:gap-6">
    @foreach ($columns as $column)
      <div class="flex min-w-0 flex-1 flex-col items-start gap-8">
        {{-- Titre : mots entre crochets surlignés (fond inversé sur fond brun) --}}
        <x-section-title :title="$column['title']" :size="$twoColumns ? '3' : '2'" :tone="$dark ? 'brown' : 'page'" />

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
                      :link="$link"
                      size="md"
                      :color="$dark ? 'primary' : 'neutral'"
                      :class="$twoColumns ? 'w-full justify-between' : ''"
                    />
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
