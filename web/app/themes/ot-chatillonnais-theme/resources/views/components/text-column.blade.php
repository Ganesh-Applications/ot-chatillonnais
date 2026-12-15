{{-- Colonne de texte (TextSectionBlock::column) : 'wide' seule dans le bandeau, 'half' à deux colonnes --}}
@props([
  'column',
  'paper' => false,
  'layout' => 'wide',
])

@php
  $half = $layout === 'half';
@endphp

<div {{ $attributes->class(['flex min-w-0 flex-col items-start gap-8']) }}>
  <x-section-title :title="$column['title']" :size="$half ? '3' : '2'" :tone="$paper ? 'brown' : 'page'" />

  <x-content :items="$column['body']" :paper="$paper" :buttons="$half ? 'list' : 'inline'" />
</div>
