{{-- Bandeau « Carrousel de fiches » : prochains événements ou fiches choisies --}}
<x-section :attributes="$attributes" width="large">
  @if ($posts)
    <div data-carousel role="region" aria-roledescription="{{ __('carrousel', 'ot-chatillonnais') }}" aria-label="{{ $label }}" class="flex flex-col gap-10 text-text">
      <x-section-title :title="$title" :surtitle="$surtitle" align="center">
        {{-- Abeille, en mode « Prochains événements » --}}
        <x-slot:illustration>
          @if ($showBee)
            <img src="{{ Vite::asset('resources/images/graphics/bee.png') }}" width="294" height="230" alt="" aria-hidden="true" class="pointer-events-none absolute -top-21 right-full mr-18 hidden 2xl:block">
          @endif
        </x-slot:illustration>

        <x-slot:aside>
          <x-carousel-arrows />
        </x-slot:aside>
      </x-section-title>

      <ul data-carousel-track class="carousel-track -mr-[calc((100vw-100%)/2)] gap-6">
        @foreach ($posts as $post)
          <li class="w-[85%] sm:w-100 md:w-120">
            <x-post-card :post="$post" />
          </li>
        @endforeach
      </ul>
    </div>
  @elseif ($preview)
    <p class="bg-bg-el-soft p-8 text-center text-text">{{ $emptyMessage }}</p>
  @endif
</x-section>
