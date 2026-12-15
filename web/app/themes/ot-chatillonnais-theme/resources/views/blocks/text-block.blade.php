{{-- Bandeau « Texte » : une colonne, fond page ou papier --}}
<x-section :attributes="$attributes" :tone="$paper ? 'brown' : 'page'">
  <x-slot:background>
    <x-decor :name="$decor" />
  </x-slot:background>

  <x-text-column :column="$column" :paper="$paper" class="text-text" />
</x-section>
