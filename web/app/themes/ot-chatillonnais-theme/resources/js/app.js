import { initHeader } from '@scripts/header';
import { initFilters } from '@scripts/filters';
import { initSearchDialog } from '@scripts/search-dialog';

initHeader();
initFilters();
initSearchDialog();

// Leaflet n'est chargé que sur les pages avec une carte (vue carte des listes, bandeau « Fiches et carte »)
if (document.querySelector('[data-listing-map]')) {
  import('@scripts/listing-map').then(({ initListingMaps }) => initListingMaps());
}
