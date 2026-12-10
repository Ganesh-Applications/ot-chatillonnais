import L from 'leaflet';
import 'leaflet.markercluster';

// Châtillon-sur-Seine : vue par défaut quand aucun résultat n'a de coordonnées
const DEFAULT_CENTER = [47.858, 4.574];
const DEFAULT_ZOOM = 10;

// Fond de carte OpenStreetMap, sans clé. Sa politique d'usage exclut un trafic important :
// pour la production, prévoir un fournisseur de tuiles (MapTiler, Stadia, CARTO avec clé…) en changeant ces deux constantes
const TILES_URL = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const TILES_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>';

// Durée de la mise en évidence de la carte de liste ciblée par un pin
const HIGHLIGHT_DURATION = 2000;

/**
 * Cartes des offres de la page (partials/listing-map.blade.php)
 */
export function initListingMaps()
{
  document.querySelectorAll('[data-listing-map]').forEach(initListingMap);
}

/**
 * Carte des offres, liée à une liste de cartes [data-post-id] :
 * - vue carte des listes : points de tous les résultats filtrés, reçus avec chaque réponse FacetWP (FWP.settings.map_markers),
 *   liste = .facetwp-template ;
 * - bandeau « Fiches et carte » : points fixes dans data-markers, liste = le bandeau ([data-listing-scope]).
 * Liens avec la liste : clic sur un pin → défilement jusqu'à sa carte ; survol d'une carte → pin mis en évidence
 */
function initListingMap(el)
{
  const frame = el.closest('[data-listing-map-frame]');

  // Points fixes (bandeau) ou FacetWP (vue carte des listes)
  const staticMarkers = el.dataset.markers ? JSON.parse(el.dataset.markers) : null;
  const scope = staticMarkers ? el.closest('[data-listing-scope]') ?? document : document;
  const cardSelector = staticMarkers ? '[data-post-id]' : '.facetwp-template [data-post-id]';

  const map = L.map(el, { zoomControl: false }).setView(DEFAULT_CENTER, DEFAULT_ZOOM);

  L.tileLayer(TILES_URL, {
    attribution: TILES_ATTRIBUTION,
    maxZoom: 19,
  }).addTo(map);

  // Pin Figma : goutte + pastille. Le conteneur intérieur permet de l'agrandir sans toucher au positionnement Leaflet
  const pinIcon = L.divIcon({
    className: 'listing-map__pin',
    html: `<span><img src="${el.dataset.pin}" width="30" height="42" alt=""><img src="${el.dataset.pinDot}" width="18" height="16" alt=""></span>`,
    iconSize: [30, 42],
    iconAnchor: [15, 41],
  });

  // Regroupement des points proches : pastille avec le nombre de points
  const cluster = L.markerClusterGroup({
    showCoverageOnHover: false,
    iconCreateFunction: (group) => L.divIcon({
      className: 'listing-map__cluster',
      html: `<span>${group.getChildCount()}</span>`,
      iconSize: [40, 40],
    }),
  }).addTo(map);

  // Pins par identifiant de post
  const layers = new Map();
  let currentKey = null;

  function render(markers)
  {
    // « Afficher plus » relance FacetWP sans changer les résultats : on garde la vue de l'utilisateur
    const key = markers.map((marker) => marker.id).join(',');
    if (key === currentKey) return;
    currentKey = key;

    cluster.clearLayers();
    layers.clear();

    markers.forEach((marker) => {
      const layer = L.marker([marker.lat, marker.lng], { icon: pinIcon, title: marker.title })
        .on('click', () => showInList(marker));

      layers.set(marker.id, layer);
      cluster.addLayer(layer);
    });

    if (markers.length) {
      map.fitBounds(cluster.getBounds(), { padding: [48, 48], maxZoom: 13 });
    } else {
      map.setView(DEFAULT_CENTER, DEFAULT_ZOOM);
    }
  }

  //-- Clic sur un pin : défilement jusqu'à la carte de la liste, en chargeant les résultats suivants si besoin

  // Pin dont on attend la carte pendant les « Afficher plus » successifs
  let pending = null;

  function showInList(marker)
  {
    pending = marker;
    continueShowInList();
  }

  function continueShowInList()
  {
    const marker = pending;
    const card = scope.querySelector(cardSelector.replace('[data-post-id]', `[data-post-id="${marker.id}"]`));

    if (card) {
      pending = null;
      focusCard(card);
      return;
    }

    // Le pin n'est plus dans les résultats (filtres changés entre-temps)
    if (!layers.has(marker.id)) {
      pending = null;
      return;
    }

    // Bandeau : toutes les cartes sont déjà affichées
    const loadMore = staticMarkers ? null : document.querySelector('.facetwp-load-more');

    // Plus rien à charger : la carte n'apparaîtra pas dans la liste, on affiche une bulle sur la carte
    if (!loadMore || loadMore.classList.contains('facetwp-hidden')) {
      pending = null;
      L.popup({ offset: [0, -38] }).setLatLng(layers.get(marker.id).getLatLng()).setContent(popup(marker)).openOn(map);
      return;
    }

    // Page suivante ; la suite reprend à la réponse de FacetWP (facetwp-loaded)
    loadMore.click();
  }

  function focusCard(card)
  {
    card.scrollIntoView({ behavior: 'smooth', block: 'center' });

    card.dataset.highlighted = '';
    clearTimeout(card.highlightTimer);
    card.highlightTimer = setTimeout(() => delete card.dataset.highlighted, HIGHLIGHT_DURATION);
  }

  //-- Survol d'une carte de la liste : met en évidence son pin, ou le groupe qui le contient

  let highlighted = null;

  function highlightPin(id)
  {
    unhighlightPin();

    const layer = layers.get(id);
    if (!layer) return;

    // Pin seul, ou groupe qui le contient au zoom actuel (null s'il est hors de la vue)
    highlighted = cluster.getVisibleParent(layer);
    highlighted?.getElement()?.classList.add('is-highlighted');
    highlighted?.setZIndexOffset(1000);
  }

  function unhighlightPin()
  {
    highlighted?.getElement()?.classList.remove('is-highlighted');
    highlighted?.setZIndexOffset(0);
    highlighted = null;
  }

  // Délégation : les cartes sont remplacées à chaque filtrage
  scope.addEventListener('mouseover', (event) => {
    const card = event.target.closest?.(cardSelector);
    if (card && !card.contains(event.relatedTarget)) highlightPin(Number(card.dataset.postId));
  });

  scope.addEventListener('mouseout', (event) => {
    const card = event.target.closest?.(cardSelector);
    if (card && !card.contains(event.relatedTarget)) unhighlightPin();
  });

  // Le zoom recompose les groupes : l'élément mis en évidence disparaît
  map.on('zoomstart', unhighlightPin);

  //-- Points : fixes (bandeau) ou réponses FacetWP

  if (staticMarkers) {
    render(staticMarkers);
  } else {
    document.addEventListener('facetwp-loaded', () => {
      render(window.FWP?.settings?.map_markers ?? []);

      if (pending) continueShowInList();
    });

    // Script chargé à la demande : FacetWP a pu finir son premier chargement avant
    if (window.FWP?.loaded) render(window.FWP.settings?.map_markers ?? []);
  }

  //-- Boutons de zoom
  frame.querySelector('[data-map-zoom="in"]')?.addEventListener('click', () => map.zoomIn());
  frame.querySelector('[data-map-zoom="out"]')?.addEventListener('click', () => map.zoomOut());
}

/**
 * Contenu de la bulle d'un point : nom, ville, lien vers la fiche
 */
function popup(marker)
{
  const link = document.createElement('a');
  link.href = marker.url;
  link.className = 'listing-map__popup';

  const title = document.createElement('strong');
  title.textContent = marker.title;
  link.append(title);

  if (marker.city) {
    const city = document.createElement('span');
    city.textContent = marker.city;
    link.append(city);
  }

  return link;
}
