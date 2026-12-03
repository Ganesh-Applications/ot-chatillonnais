{{-- Carte en ligne. Données : App\View\Components\PostCard.
     data-post-id : ciblée au clic sur son pin (resources/js/listing-map.js), data-highlighted pendant la mise en évidence --}}
<a href="{{ $url }}" data-post-id="{{ $postId }}" {{ $attributes->class('group relative flex text-text outline-offset-4 outline-(--primitives-color-brand-blue-500) transition-[outline-color] data-highlighted:outline-2') }}>
  {{-- Image en absolute : elle remplit la hauteur de la carte sans la définir (hauteur dictée par le contenu) --}}
  <div class="relative w-32 shrink-0 overflow-hidden bg-bg-el-soft sm:w-60">
    @if ($imageId)
      {!! wp_get_attachment_image($imageId, 'medium', false, ['class' => 'absolute inset-0 size-full object-cover']) !!}
    @endif
  </div>

  <div class="flex min-w-0 flex-1 flex-col items-start justify-center gap-3 border-y border-r border-(--primitives-color-common-brown-900) p-4 pr-16">
    <x-tag :label="$type" :sublabel="$location" />

    <div class="flex flex-col gap-2">
      <h3 class="line-clamp-1 text-xl font-bold uppercase">{{ $title }}</h3>

      {{-- Hauteur fixe : toujours 3 lignes réservées, tronquées au-delà --}}
      <p class="line-clamp-3 min-h-[3lh]">{{ $excerpt }}</p>
    </div>
  </div>

  <span class="absolute top-4 right-4 flex size-8 items-center justify-center rounded-full bg-button-subtle-icon-bg p-2 backdrop-blur-[5px]">
    <img src="{{ Vite::asset('resources/images/icons/arrow-up-right.svg') }}" width="20" height="20" alt="">
  </span>
</a>
