const $ = window.jQuery;

/**
 * Pop-up de recherche globale. Le formulaire envoie vers la page de résultats (?s=&_search=)
 */
export function initSearchDialog()
{
  const dialog = document.querySelector('[data-search-dialog]');
  if (!dialog) return;

  $(document).on('click', '[data-search-open]', (event) => {
    event.preventDefault();
    dialog.showModal();
    dialog.querySelector('input[name="_search"]')?.select();
  });

  $(dialog).on('click', '[data-search-close]', () => dialog.close());

  // Clic sur le fond (hors du contenu de la pop-up)
  $(dialog).on('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
}
