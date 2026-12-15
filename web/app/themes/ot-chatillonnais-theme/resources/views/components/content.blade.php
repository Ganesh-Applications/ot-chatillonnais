{{-- Contenu flexible (ContentPartial::format) : boutons côte à côte ('inline') ou en liste pleine largeur ('list') --}}
@props([
  'items' => [],
  'paper' => false,
  'buttons' => 'inline',
])

@if ($items)
  <div {{ $attributes->class(['flex w-full flex-col gap-4 text-lg/tight md:text-xl/tight']) }}>
    @foreach ($items as $item)
      @switch ($item['layout'])
        @case ('text')
          <div class="rich-text">{!! $item['text'] !!}</div>
          @break

        @case ('box')
          <x-paper-box class="mt-6 mb-2">
            <div class="rich-text">{!! $item['text'] !!}</div>
          </x-paper-box>
          @break

        @case ('buttons')
          <ul @class(['flex gap-2', 'flex-col' => $buttons === 'list', 'flex-wrap pt-4' => $buttons !== 'list'])>
            @foreach ($item['links'] as $link)
              <li>
                <x-button :link="$link" size="md" :color="$paper ? 'primary' : 'neutral'" :class="$buttons === 'list' ? 'w-full justify-between' : ''" />
              </li>
            @endforeach
          </ul>
          @break

        @case ('accordion')
          <div class="flex flex-col gap-4">
            @foreach ($item['items'] as $question)
              <details name="{{ $item['name'] }}" class="group border-b-2 border-accordion-border">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 pb-3 font-bold [&::-webkit-details-marker]:hidden">
                  {{ $question['question'] }}

                  <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-button-subtle-icon-bg transition-transform group-open:rotate-180">
                    <img src="{{ Vite::asset('resources/images/icons/chevron-down.svg') }}" width="20" height="20" alt="">
                  </span>
                </summary>

                @if (! empty($question['answer']))
                  <div class="rich-text pb-4">{!! $question['answer'] !!}</div>
                @endif
              </details>
            @endforeach
          </div>
          @break
      @endswitch
    @endforeach
  </div>
@endif
