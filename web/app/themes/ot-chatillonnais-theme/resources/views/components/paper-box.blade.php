{{-- Encadré papier avec scotch --}}

@props([
  'tape' => true,
  'tapeClass' => 'left-1/2 -translate-x-1/2',
])

<div {{ $attributes->class(['relative']) }}>
  <div class="relative h-full overflow-hidden px-10 py-8">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
      <div class="absolute inset-0 bg-(--primitives-color-common-brown-700)"></div>
      <img src="{{ Vite::asset('resources/images/graphics/texture-paper.jpg') }}" alt="" class="absolute size-full max-w-none object-cover opacity-90 mix-blend-luminosity">
    </div>

    <div class="relative flex h-full flex-col justify-center">
      {{ $slot }}
    </div>
  </div>

  @if ($tape)
    <img src="{{ Vite::asset('resources/images/graphics/tape-black.png') }}" width="268" height="110" alt="" class="pointer-events-none absolute -top-4 h-10 w-32 rotate-180 object-cover {{ $tapeClass }}">
  @endif
</div>
