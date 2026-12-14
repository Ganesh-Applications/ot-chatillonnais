{{-- Bandeau « Galerie » : mosaïque à lignes de même hauteur (flex-grow proportionnel au ratio) --}}
<x-section :attributes="$attributes" width="full">
  <x-section-title :title="$title" align="center" class="mb-10 text-text" />

  @if ($images || $placeholders)
    <ul class="flex flex-wrap gap-4 [--row-h:--spacing(48)] after:grow-300 after:content-[''] md:[--row-h:--spacing(68)]">
      @foreach ($images as $image)
        <li class="h-(--row-h) overflow-hidden bg-bg-el-soft" style="flex: {{ $image['ratio'] * 100 }} 1 calc({{ $image['ratio'] }} * var(--row-h))">
          {!! wp_get_attachment_image($image['id'], 'large', false, ['class' => 'size-full object-cover']) !!}
        </li>
      @endforeach

      @foreach ($placeholders as $ratio)
        <li class="h-(--row-h) bg-bg-el-soft" style="flex: {{ $ratio * 100 }} 1 calc({{ $ratio }} * var(--row-h))"></li>
      @endforeach
    </ul>
  @endif
</x-section>
