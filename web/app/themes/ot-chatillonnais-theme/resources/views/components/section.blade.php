{{-- Enveloppe commune des bandeaux (blocs de app/Blocks) : section pleine largeur, marges verticales
     standard et conteneur centré. Prop « width » : narrow (608px), wide (1240px = 2 × 608 + 24), full (1888px = 1920 - 2 × 16).
     Prop « tone » : page (fond de la page) ou brown (fond brun avec bords déchirés en haut et en bas).
     Les attributs du bloc (classe wp-block-*, ancre) sont transmis avec :attributes="$attributes".
     Slot « background » (<x-slot:background>) : décor placé dans la section elle-même, hors du conteneur centré.
     overflow-clip (et non overflow-hidden) : coupe les décors qui dépassent sans créer de zone de défilement,
     ce qui casserait les éléments sticky du contenu (carte du bandeau « Fiches et carte »). --}}

@props([
  'width' => 'narrow',
  'tone' => 'page',
])

@php
  // Classes écrites en entier pour que Tailwind les détecte
  $widthClasses = match ($width) {
    'wide' => 'max-w-310',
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
