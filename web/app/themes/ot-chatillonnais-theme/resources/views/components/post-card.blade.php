<a href="{{ $url }}" {{ $attributes->class('relative block pt-6 text-text') }}>

  <x-tape :color="$tapeColor" class="absolute top-px left-1/2 -translate-x-1/2" />

  <div class="aspect-[480/274] overflow-hidden bg-bg-el-soft">
    @if ($imageId)
      {!! wp_get_attachment_image($imageId, 'medium_large', false, ['class' => 'size-full object-cover']) !!}
    @endif
  </div>

  <div class="mt-4 flex flex-col items-start gap-4">
    <x-tag :label="$tagLabel" :sublabel="$tagSublabel" :color="$tagColor" />

    <div class="flex flex-col gap-2">
      <h3 class="text-2xl/7 font-extrabold uppercase">{{ $title }}</h3>

      <p class="text-base/[22px]">{{ $excerpt }}</p>
    </div>

    <x-button>{{ __('Voir plus', 'ot-chatillonnais') }}</x-button>
  </div>

  @if ($isFavorite)
    <div class="absolute top-10 right-4">
      <span {{$attributes->class('flex size-10 items-center justify-center rounded-full bg-badge-red-soft-bg') }}>
        <img src="{{ Vite::asset('resources/images/icons/heart.svg') }}" width="24" height="24" alt="">
      </span>
    </div>
  @endif
</a>
