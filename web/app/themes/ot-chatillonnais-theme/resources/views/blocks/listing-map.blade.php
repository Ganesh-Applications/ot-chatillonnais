{{-- Bandeau « Fiches et carte » : fiches choisies en ligne (x-post-card) à côté de leur carte (partials/listing-map).
     Même mise en page que la vue carte des listes ; data-listing-scope relie la carte aux fiches de ce bandeau.
     La carte (Leaflet) n'est chargée que sur le site : dans l'éditeur, son cadre reste vide. --}}
<x-section :attributes="$attributes" width="full">
  @if ($posts)
    <div data-listing-scope class="grid items-start gap-x-14 gap-y-14 lg:grid-cols-[minmax(0,988fr)_minmax(0,742fr)]">
      <div class="flex min-w-0 flex-col gap-6">
        @foreach ($posts as $post)
          <x-post-card :post="$post" layout="line" />
        @endforeach
      </div>

      @include('partials.listing-map', ['markers' => $markers])
    </div>
  @elseif ($preview)
    <p class="bg-bg-el-soft p-8 text-center text-text">Choisir les fiches à afficher dans le panneau du bloc.</p>
  @endif
</x-section>
