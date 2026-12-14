{{-- Flèches précédent / suivant d'un carrousel (resources/js/carousel.js) --}}

@props(['color' => 'subtle'])

@php
  // Classes écrites en entier pour que Tailwind les détecte
  [$bg, $icon] = match ($color) {
    'primary' => ['bg-button-primary-icon-bg', 'arrow-bold-primary'],
    default => ['bg-button-subtle-icon-bg', 'arrow-bold'],
  };
@endphp

<div {{ $attributes->class(['flex items-center gap-3']) }}>
  <button type="button" data-carousel-prev aria-label="{{ __('Précédent', 'ot-chatillonnais') }}" class="flex size-10 cursor-pointer items-center justify-center rounded-full {{ $bg }} p-2 backdrop-blur-[5px] transition-opacity disabled:cursor-default disabled:opacity-40">
    <img src="{{ Vite::asset("resources/images/icons/{$icon}.svg") }}" width="24" height="24" alt="" class="-rotate-90">
  </button>

  <button type="button" data-carousel-next aria-label="{{ __('Suivant', 'ot-chatillonnais') }}" class="flex size-10 cursor-pointer items-center justify-center rounded-full {{ $bg }} p-2 backdrop-blur-[5px] transition-opacity disabled:cursor-default disabled:opacity-40">
    <img src="{{ Vite::asset("resources/images/icons/{$icon}.svg") }}" width="24" height="24" alt="" class="rotate-90">
  </button>
</div>
