{{-- Décor de bandeau (slot « background » de x-section), visible à partir de « from » --}}

@props(['name' => 'none', 'from' => 'xl'])

@php($visible = $from === '2xl' ? '2xl:block' : 'xl:block')

@if ($name === 'grapes')
  <img src="{{ Vite::asset('resources/images/graphics/grapes.svg') }}" width="990" height="1205" alt="" aria-hidden="true" {{ $attributes->class(["pointer-events-none absolute -top-40 left-0 hidden h-[calc(100%+20rem)] w-auto max-w-none -translate-x-2/5 -rotate-4 {$visible}"]) }}>
@elseif ($name === 'oak')
  <img src="{{ Vite::asset('resources/images/graphics/oakleaf.svg') }}" width="967" height="1187" alt="" aria-hidden="true" {{ $attributes->class(["pointer-events-none absolute -top-40 left-0 hidden h-[calc(100%+20rem)] w-auto max-w-none -translate-x-4/9 -scale-y-100 -rotate-175 {$visible}"]) }}>
@endif
