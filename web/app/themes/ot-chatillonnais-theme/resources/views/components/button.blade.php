{{--Sans href : span (bouton visuel dans un élément déjà cliquable, ex. post-card), button ou summary (déclencheur d'un <details>)--}}
{{-- sm : cartes ; md : bandeau de filtres, pop-up --}}

@props([
  'href' => null,
  'as' => 'span',
  'size' => 'sm',
  'color' => 'subtle',
  'icon' => null,
])

{{-- Bouton arrondi avec pastille icône à droite. Prop « icon » : nom d'un fichier de resources/images/icons (sans .svg) ; absent ou introuvable → icône par défaut de la couleur --}}
@php
  $tag = $href ? 'a' : $as;

  // Classes écrites en entier pour que Tailwind les détecte
  [$sizeClasses, $iconSizeClasses, $iconSize] = match ($size) {
    'md' => ['gap-3.5 pl-6 text-sm/[18px]', 'size-10 p-2.5', 24],
    default => ['gap-3 pl-5 text-xs/[18px]', 'size-8', 20],
  };

  [$colorClasses, $iconBg, $defaultIcon] = match ($color) {
    'primary' => ['bg-button-primary-bg text-button-primary-text', 'bg-button-primary-icon-bg', 'arrow-up-right-primary'],
    'red' => ['bg-button-red-bg text-button-red-text', 'bg-button-red-icon-bg', 'arrow-up-right'],
    'neutral' => ['bg-button-neutral-bg text-button-neutral-text', 'bg-button-neutral-icon-bg', 'arrow-up-right-neutral'],
    default => ['bg-button-subtle-bg text-button-subtle-text', 'bg-button-subtle-icon-bg', 'arrow-up-right'],
  };

  $iconFile = $icon ? basename($icon, '.svg') : null;
  $iconFile = $iconFile && file_exists(resource_path("images/icons/{$iconFile}.svg")) ? $iconFile : $defaultIcon;
@endphp

<{{ $tag }}
  @if ($href) href="{{ $href }}" @endif
  @if ($tag === 'button') type="button" @endif
  {{ $attributes->class([
    'inline-flex shrink-0 list-none items-center overflow-clip rounded-3xl font-bold whitespace-nowrap uppercase [&::-webkit-details-marker]:hidden',
    'cursor-pointer' => $tag !== 'span',
    $sizeClasses,
    $colorClasses,
  ]) }}
>
  {{ $slot }}

  <span class="flex shrink-0 items-center justify-center rounded-full {{ $iconSizeClasses }} {{ $iconBg }}">
    <img src="{{ Vite::asset("resources/images/icons/{$iconFile}.svg") }}" width="{{ $iconSize }}" height="{{ $iconSize }}" alt="" class="object-contain">
  </span>
</{{ $tag }}>
