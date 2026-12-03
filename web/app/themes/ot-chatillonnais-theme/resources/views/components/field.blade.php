@props([
  // subtle : fond clair (recherche) ; neutral-reverse : fond foncé (newsletter du footer)
  'color' => 'subtle',
  // Libellé du champ pour les lecteurs d'écran
  'label',
  // Libellé du bouton d'envoi pour les lecteurs d'écran
  'buttonLabel',
])

{{--
  Champ texte arrondi avec bouton d'envoi en pastille à droite (Figma « field »).
  À placer dans un <form> : les attributs passés au composant (type, name, placeholder, required…) vont sur l'<input>.
  Icône par défaut : flèche ; slot « icon » pour la remplacer.
  La facette FacetWP « search » génère son propre markup : ses styles sont dupliqués dans resources/css/facetwp.css
--}}
@php
  // Classes écrites en entier pour que Tailwind les détecte
  [$bgClasses, $placeholderClasses, $iconBg] = match ($color) {
    'neutral-reverse' => ['bg-field-neutral-reverse-bg', 'placeholder:text-field-neutral-reverse-text', 'bg-field-neutral-reverse-icon-bg'],
    default => ['bg-field-subtle-bg', 'placeholder:text-field-subtle-text', 'bg-field-subtle-icon-bg'],
  };
@endphp

<div class="flex w-full items-center overflow-clip rounded-3xl pl-6 {{ $bgClasses }}">
  <label class="min-w-0 flex-1">
    <span class="sr-only">{{ $label }}</span>

    <input
      {{ $attributes->merge(['type' => 'text'])->class([
        'w-full bg-transparent text-base/[18px] font-bold text-text outline-none [&::-webkit-search-cancel-button]:hidden',
        $placeholderClasses,
      ]) }}
    >
  </label>

  <button type="submit" class="flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-full p-2.5 {{ $iconBg }}">
    @isset($icon)
      {{ $icon }}
    @else
      <img src="{{ Vite::asset('resources/images/icons/arrow-up-right.svg') }}" width="20" height="20" alt="">
    @endisset
    <span class="sr-only">{{ $buttonLabel }}</span>
  </button>
</div>
