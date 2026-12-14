{{-- Carte de catégorie (données de CategoryField::card) --}}

@props(['card', 'size' => 'lg'])

@php
  // Classes écrites en entier pour que Tailwind les détecte. Pas de jeton « badge » vert ni violet :
  // ceux des tags, aux mêmes teintes (fond 100, icône 500), les remplacent.
  [$badgeClasses, $labelClasses] = match ($card['color']) {
    'red' => ['bg-badge-red-soft-bg text-badge-red-soft-icon', 'text-text-on-image-soft-red'],
    'green' => ['bg-tag-green-soft-bg text-tag-green-soft-text', 'text-text-on-image-soft-green'],
    'purple' => ['bg-tag-purple-soft-bg text-tag-purple-soft-text', 'text-text-on-image-soft-purple'],
    default => ['bg-badge-blue-soft-bg text-badge-blue-soft-icon', 'text-text-on-image-soft-blue'],
  };

  [$badgeSize, $labelSize] = $size === 'sm'
    ? ['size-10 [&_svg]:size-6', 'text-xl']
    : ['size-12 md:size-16 [&_svg]:size-7.5 md:[&_svg]:size-10', 'text-lg md:text-2xl'];
@endphp

<a href="{{ $card['url'] }}" {{ $attributes->class(['group relative isolate flex size-full items-center justify-center overflow-hidden bg-text p-4']) }}>
  <span aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
    @if ($card['image'])
      {!! wp_get_attachment_image($card['image'], 'large', false, ['class' => 'size-full object-cover transition-transform duration-500 group-hover:scale-105', 'alt' => '']) !!}
    @endif
    <span class="absolute inset-0 bg-overlay-image-medium"></span>
  </span>

  <span class="flex flex-col items-center gap-3 text-center">
    @if ($card['icon'])
      <span class="flex shrink-0 items-center justify-center rounded-full {{ $badgeSize }} {{ $badgeClasses }}">
        {!! $card['icon'] !!}
      </span>
    @endif

    <span class="font-bold {{ $labelSize }} {{ $labelClasses }}">{{ $card['name'] }}</span>
  </span>
</a>
