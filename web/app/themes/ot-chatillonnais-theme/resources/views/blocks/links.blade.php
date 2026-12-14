{{-- Bandeau « Titre et liens » : texte à gauche, liens en boutons à droite --}}
<x-section :attributes="$attributes" width="large">
  <div class="grid items-center gap-12 text-text lg:grid-cols-2 lg:gap-6">
    <div class="flex min-w-0 flex-col items-start gap-8">
      <x-section-title :title="$title" :surtitle="$surtitle" />

      @if ($content)
        <div class="rich-text text-lg/tight md:text-xl/tight">
          {!! $content !!}
        </div>
      @endif
    </div>

    @if ($links)
      <ul class="grid gap-4 sm:grid-cols-2">
        @foreach ($links as $link)
          <li>
            <x-button
              :link="$link"
              size="lg"
              color="neutral"
              class="w-full justify-between text-left whitespace-normal!"
            />
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</x-section>
