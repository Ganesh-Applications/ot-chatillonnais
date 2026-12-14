{{-- Titre de bandeau : surtitre et titre surligné, slots « aside » et « illustration » --}}

@props([
  'title' => ['', '', ''],
  'surtitle' => null,
  'align' => 'left',
  'size' => '2',
  'tone' => 'page',
  'tag' => 'h2',
])

@php
  [$titleBefore, $titleHighlight, $titleAfter] = $title;
  $hasTitle = $titleBefore . $titleHighlight . $titleAfter !== '';
  $hasAside = isset($aside) && $aside->isNotEmpty();
  $hasIllustration = isset($illustration) && $illustration->isNotEmpty();
  $centered = $align === 'center';
  $small = (string) $size === '3';
@endphp

@if ($hasTitle || $surtitle || $hasAside)
  <div {{ $attributes->class([
    'relative flex flex-col',
    'items-center text-center' => $centered,
    'items-start' => ! $centered,
  ]) }}>
    <div @class([
      'relative flex flex-col gap-2 md:gap-3',
      'items-center' => $centered,
      'items-start' => ! $centered,
      'md:mx-28' => $hasAside && $centered,
      'md:mr-28' => $hasAside && ! $centered,
    ])>
      @if ($hasIllustration)
        {{ $illustration }}
      @endif

      @if ($surtitle)
        <p class="text-xl font-light uppercase md:text-2xl">{{ $surtitle }}</p>
      @endif

      @if ($hasTitle)
        {{-- Mots surlignés : fond débordant d'1 unité de chaque côté --}}
        <{{ $tag }} @class([
          'font-serif font-bold',
          'text-title-3' => $small,
          'text-4xl/tight md:text-title-2' => ! $small,
        ])>{{ $titleBefore }}@if ($titleHighlight)<span @class([
          '-mx-1 box-decoration-clone px-1 py-0.5',
          'bg-bg-page' => $tone === 'brown',
          'bg-bg-section' => $tone !== 'brown',
        ])>{{ $titleHighlight }}</span>@endif{{ $titleAfter }}</{{ $tag }}>
      @endif
    </div>

    @if ($hasAside)
      <div class="mt-6 md:absolute md:right-0 md:bottom-0 md:mt-0">
        {{ $aside }}
      </div>
    @endif
  </div>
@endif
