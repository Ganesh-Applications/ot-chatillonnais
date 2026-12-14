{{-- Étiquette d'un lieu de la carte illustrée --}}

@props([
  'name',
  'city' => null,
  'url',
  'color' => 'blue',
])

@php($classes = App\Fields\CategoryField::chipClasses($color))

<a href="{{ $url }}" {{ $attributes->class(['block w-max max-w-60 rounded-2xl p-1 transition-transform hover:scale-105', $classes['bg']]) }}>
  <span class="flex flex-col items-center gap-0.5 rounded-xl border px-4 py-2 text-center text-xs {{ $classes['border'] }} {{ $classes['text'] }}">
    <span class="font-semibold uppercase">{{ $name }}</span>

    @if ($city)
      <span>{{ ucfirst(mb_strtolower($city)) }}</span>
    @endif
  </span>
</a>
