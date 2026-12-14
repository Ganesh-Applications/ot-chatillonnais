const $ = window.jQuery;

export function initHeader()
{
  const $header = $('[data-header]');
  if (!$header.length) return;

  //-- Défilement : data-scrolled dès que la page n'est plus en haut (bandeau réduit)
  const updateScrolled = () => $header.attr('data-scrolled', window.scrollY > 0 ? '' : null);
  updateScrolled();
  $(window).on('scroll', updateScrolled);

  const $triggers = $header.find('[data-submenu-trigger]');
  const $menu = $header.find('[data-header-menu]');
  const $panel = $header.find('[data-submenu-panel]');
  const $submenus = $panel.find('[data-submenu]');

  if (!$triggers.length || !$panel.length) return;

  let openId = null;

  // Ouvre le sous-menu `id`, ou ferme tout si `id` vaut null
  function show(id)
  {
    openId = id;

    $triggers.each(function ()
    {
      $(this).children('a').attr('aria-expanded', $(this).data('submenu-trigger') === id);
    });

    $submenus.each(function ()
    {
      $(this).prop('hidden', $(this).data('submenu') !== id);
    });

    // Le menu se déplie en encadré
    $menu.toggleClass('is-open', id !== null);
    $panel.prop('hidden', id === null);
  }

  //-- Ouverture au clic ; un second clic referme
  $triggers.children('a').on('click', function (event) {
    event.preventDefault();
    const id = $(this).parent().data('submenu-trigger');
    show(openId === id ? null : id);
  });

  //-- Fermeture : clic en dehors du menu ou touche Échap
  $(document).on('click', (event) => {
    if (openId !== null && !$menu[0].contains(event.target)) show(null);
  });

  $(document).on('keydown', (event) => {
    if (event.key !== 'Escape' || openId === null) return;
    $triggers.filter(`[data-submenu-trigger="${openId}"]`).children('a').trigger('focus');
    show(null);
  });
}
