<nav aria-label="Fil d'Ariane" {{ $attributes->class('rounded-3xl bg-bg-on-image px-6 py-2') }}>
  <ol class="flex items-center gap-2">
    <li>
      <a href="{{ home_url('/') }}">
        <img src="{{ Vite::asset('resources/images/icons/home.svg') }}" alt="Accueil">
      </a>
    </li>

    @foreach ($items as $item)
      <li class="flex items-center gap-2">
        <img src="{{ Vite::asset('resources/images/icons/small-arrow-right.svg') }}" alt="">

        @if ($item['url'] && ! $item['current'])
          <a href="{{ $item['url'] }}" class="hover:underline">{{ $item['title'] }}</a>
        @else
          <span @if ($item['current']) aria-current="page" @endif>{{ $item['title'] }}</span>
        @endif
      </li>
    @endforeach
  </ol>
</nav>
