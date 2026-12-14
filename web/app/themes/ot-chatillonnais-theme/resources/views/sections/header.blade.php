{{-- Bandeau fixe, réduit au défilement (data-scrolled) --}}
<header data-header class="group/header fixed inset-x-0 top-[var(--wp-admin--admin-bar--height,0px)] z-100 flex h-header items-center gap-8 bg-bg-page px-8 shadow-lg transition-[height] data-scrolled:h-header-scrolled">
  <a href="{{ home_url('/') }}" class="shrink-0">
    <img src="{{ Vite::asset('resources/images/logos/otc.svg') }}" alt="{{ $siteName }}" class="h-20 group-data-scrolled/header:hidden">
    <img src="{{ Vite::asset('resources/images/logos/otc-leaf.svg') }}" alt="{{ $siteName }}" class="hidden h-12 group-data-scrolled/header:block">
  </a>

  @if ($primaryNavigation)
    <div class="relative hidden h-12 min-w-0 flex-1 xl:block">
      <div data-header-menu class="absolute top-0 right-0 flex max-w-full flex-col items-end rounded-lg [&.is-open]:bg-bg-el-soft [&.is-open]:shadow-lg">
        <nav aria-label="{{ $primaryNavigationName }}" id="primary-navigation">
          <ul class="flex items-center gap-4 px-6 py-3 leading-6 font-bold text-text 2xl:gap-8 2xl:px-8">
            @foreach ($primaryNavigation as $item)
              <li class="flex items-center gap-4 2xl:gap-8" @if ($item->hasSubmenu) data-submenu-trigger="{{ $item->id }}" @endif>
                @unless ($loop->first)
                  <span aria-hidden="true" class="h-4 w-px bg-utility-bar-separator"></span>
                @endunless

                <a
                  href="{{ $item->url }}"
                  @if ($item->active) aria-current="page" @endif
                  @if ($item->hasSubmenu) aria-expanded="false" aria-controls="submenu-{{ $item->id }}" @endif
                  class="whitespace-nowrap transition-colors hover:text-text-link aria-[current=page]:text-text-link aria-expanded:text-text-link"
                >
                  {{ $item->label }}
                </a>
              </li>
            @endforeach
          </ul>
        </nav>

        {{-- Panneau des sous-menus --}}
        <div data-submenu-panel hidden class="max-w-full px-12 pt-4 pb-10">
          @foreach ($primaryNavigation as $item)
            @continue (! $item->hasSubmenu)

            <nav aria-label="{{ $item->label }}" id="submenu-{{ $item->id }}" data-submenu="{{ $item->id }}" hidden class="flex flex-wrap items-start gap-x-14 gap-y-8">
              @if ($item->columns)
                <div class="flex flex-wrap gap-x-12 gap-y-8 2xl:gap-x-20">
                  @foreach ($item->columns as $column)
                    <div class="flex flex-col gap-6">
                      @if ($column['title'])
                        <p class="font-bold">{!! $column['title'] !!}</p>
                      @endif

                      <ul class="flex flex-col gap-3">
                        @foreach ($column['links'] as $link)
                          <li>
                            <a href="{{ $link->url }}" @if ($link->active) aria-current="page" @endif class="whitespace-nowrap transition-colors hover:text-text-link aria-[current=page]:text-text-link">
                              {!! $link->label !!}
                            </a>
                          </li>
                        @endforeach
                      </ul>
                    </div>
                  @endforeach
                </div>
              @endif

              @if ($item->cards)
                <ul class="flex flex-wrap gap-4">
                  @foreach ($item->cards as $card)
                    <li class="h-58 w-46">
                      <x-category-card :card="$card" size="sm" />
                    </li>
                  @endforeach
                </ul>
              @endif
            </nav>
          @endforeach
        </div>
      </div>
    </div>
  @endif
</header>
