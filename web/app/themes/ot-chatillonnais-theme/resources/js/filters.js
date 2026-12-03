const $ = window.jQuery;

/**
 * Barre de filtres des listes (archives, recherche) : pop-up « Filtres » et liste déroulante « Lieu ».
 * Le filtrage lui-même est géré par FacetWP.
 */
export function initFilters()
{
  const dialog = document.querySelector('[data-filters-dialog]');
  if (!dialog) return;

  //-- Pop-up « Filtres » : les facettes s'appliquent dès qu'on coche,
  //   « Afficher les résultats » referme simplement la pop-up
  $('[data-filters-open]').on('click', () => dialog.showModal());
  $(dialog).on('click', '[data-filters-close]', () => dialog.close());

  // Clic sur le fond (hors du contenu de la pop-up)
  $(dialog).on('click', (event) => {
    if (event.target === dialog) dialog.close();
  });

  $(dialog).on('click', '[data-filters-reset]', () => window.FWP?.reset());

  //-- Liste déroulante « Lieu » : fermeture au clic extérieur et à Échap
  $(document)
    .on('click', (event) => {
      $('details[data-dropdown][open]').each(function ()
      {
        if (!this.contains(event.target)) this.open = false;
      });
    })
    .on('keydown', (event) => {
      if (event.key === 'Escape') $('details[data-dropdown][open]').prop('open', false);
    });

  //-- Vue grille / vue carte : l'URL de la page change à chaque filtrage (AJAX),
  //   on part donc de l'URL courante pour garder les filtres
  $('[data-view-toggle]').on('click', function (event)
  {
    event.preventDefault();

    const url = new URL(window.location.href);
    const target = new URL(this.href, window.location.href);

    if (target.searchParams.get('view') === 'map') {
      url.searchParams.set('view', 'map');
    } else {
      url.searchParams.delete('view');
    }

    window.location.href = url.toString();
  });
}
