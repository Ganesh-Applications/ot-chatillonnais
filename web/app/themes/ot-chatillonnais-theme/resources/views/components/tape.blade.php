@props(['color' => 'white'])

<img
  src="{{ Vite::asset('resources/images/graphics/tape-' . $color . '.png') }}"
  {{ $attributes->class('pointer-events-none h-[55px] w-[145px] rotate-[0.67deg]') }}
>
