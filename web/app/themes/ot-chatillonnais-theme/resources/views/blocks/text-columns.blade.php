{{-- Bandeau « Texte 2 colonnes » : fond page ou papier --}}
<x-section :attributes="$attributes" :tone="$paper ? 'brown' : 'page'" width="wide">
  <x-slot:background>
    <x-decor :name="$decor" />
  </x-slot:background>

  <div class="flex flex-col gap-12 text-text lg:flex-row lg:gap-6">
    @foreach ($columns as $column)
      <x-text-column :column="$column" :paper="$paper" layout="half" class="flex-1" />
    @endforeach
  </div>
</x-section>
