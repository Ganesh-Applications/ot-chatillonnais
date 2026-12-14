{{-- Enveloppe des bandeaux : marges verticales, conteneur centré, fond page ou brun --}}

@props([
  'width' => 'narrow',
  'tone' => 'page',
])

@php
  // Classes écrites en entier pour que Tailwind les détecte
  $widthClasses = match ($width) {
    'wide' => 'max-w-310',
    'large' => 'max-w-372',
    'full' => 'max-w-472',
    default => 'max-w-152',
  };
@endphp

@if ($tone === 'brown')
  <section {{ $attributes->class(['relative overflow-clip']) }}>
    <img src="{{ Vite::asset('resources/images/graphics/bg-section-edge.svg') }}" width="1920" height="48" alt="" class="block h-12 w-full">

    <div class="relative overflow-clip bg-bg-section px-4 pt-16 pb-24">
      {{ $background ?? '' }}

      <div class="relative mx-auto w-full {{ $widthClasses }}">
        {{ $slot }}
      </div>
    </div>

    <img src="{{ Vite::asset('resources/images/graphics/bg-section-edge.svg') }}" width="1920" height="48" alt="" class="block h-12 w-full rotate-180">
  </section>
@else
  <section {{ $attributes->class(['relative overflow-clip px-4 py-16 md:py-28']) }}>
    {{ $background ?? '' }}

    <div class="relative mx-auto w-full {{ $widthClasses }}">
      {{ $slot }}
    </div>
  </section>
@endif
