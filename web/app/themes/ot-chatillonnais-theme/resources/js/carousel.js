/**
 * Carrousels (hero de la page d'accueil, carrousel de fiches…), sans bibliothèque :
 * le défilement est natif (utilitaire CSS carousel-track : défilement horizontal + scroll-snap),
 * le script ne fait que piloter les flèches.
 *
 * Structure attendue :
 *   [data-carousel]             conteneur commun (les flèches peuvent être n'importe où dedans, ex. à côté du titre)
 *     [data-carousel-track]     piste défilante, une diapositive par enfant direct
 *     [data-carousel-prev]      bouton « précédent » (composant x-carousel-arrows)
 *     [data-carousel-next]      bouton « suivant »
 *   data-carousel-loop          (sur le conteneur) après la dernière diapositive, revient à la première et inversement
 *   data-carousel-autoplay="6000"  (sur le conteneur) défilement automatique toutes les 6000 ms (voir initAutoplay)
 *
 * Un clic fait défiler d'une diapositive. Sans boucle, les boutons sont désactivés aux extrémités ;
 * quand tout tient à l'écran, le conteneur reçoit data-carousel-static (pour masquer les flèches en CSS si besoin).
 */
export function initCarousels()
{
  document.querySelectorAll('[data-carousel]').forEach(initCarousel);
}

function initCarousel(root)
{
  const track = root.querySelector('[data-carousel-track]');
  if (!track) return;

  const prev = root.querySelector('[data-carousel-prev]');
  const next = root.querySelector('[data-carousel-next]');
  const loop = root.hasAttribute('data-carousel-loop');
  const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';

  // Marge de 1px : scrollLeft peut être fractionnaire selon le zoom
  const atStart = () => track.scrollLeft <= 1;
  const atEnd = () => track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;

  // Distance entre deux diapositives (largeur + écart), ou largeur de la piste s'il n'y en a qu'une
  function step()
  {
    const [first, second] = track.children;

    return first && second ? second.offsetLeft - first.offsetLeft : track.clientWidth;
  }

  function update()
  {
    const scrollable = track.scrollWidth > track.clientWidth + 1;

    root.toggleAttribute('data-carousel-static', !scrollable);
    if (prev) prev.disabled = !scrollable || (!loop && atStart());
    if (next) next.disabled = !scrollable || (!loop && atEnd());
  }

  function go(direction)
  {
    if (loop && direction > 0 && atEnd()) {
      track.scrollTo({ left: 0, behavior });
    } else if (loop && direction < 0 && atStart()) {
      track.scrollTo({ left: track.scrollWidth, behavior });
    } else {
      track.scrollBy({ left: direction * step(), behavior });
    }
  }

  prev?.addEventListener('click', () => go(-1));
  next?.addEventListener('click', () => go(1));

  initMouseDrag(track, behavior);

  const delay = Number.parseInt(root.dataset.carouselAutoplay ?? '', 10);
  if (delay > 0) {
    initAutoplay({ root, track, prev, next, delay, reducedMotion: behavior === 'auto', advance: () =>
    {
      // Toujours en boucle : après la dernière diapositive, retour à la première
      if (atEnd()) {
        track.scrollTo({ left: 0, behavior });
      } else {
        go(1);
      }
    } });
  }

  // Mise à jour des flèches au défilement (souris, doigt, clavier) et au redimensionnement
  let frame = null;
  track.addEventListener('scroll', () =>
  {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(update);
  }, { passive: true });

  new ResizeObserver(update).observe(track);
  update();
}

// Distance (px) à partir de laquelle un appui devient un glisser : en dessous, c'est un simple clic
const DRAG_THRESHOLD = 5;

/**
 * Glisser à la souris : le doigt et le trackpad font déjà défiler la piste nativement, pas la souris.
 * Pendant le glisser, la piste reçoit data-dragging (scroll-snap coupé, curseur « main fermée », pas de sélection
 * de texte : voir l'utilitaire carousel-track) ; au relâchement, elle se cale sur la diapositive la plus proche.
 * Le clic qui suit un glisser est annulé pour ne pas ouvrir la fiche sous la souris.
 */
function initMouseDrag(track, behavior)
{
  let drag = null;
  let preventClick = false;

  track.addEventListener('pointerdown', (event) =>
  {
    if (event.pointerType !== 'mouse' || event.button !== 0) return;

    drag = { pointerId: event.pointerId, x: event.clientX, scrollLeft: track.scrollLeft, moved: false };
  });

  track.addEventListener('pointermove', (event) =>
  {
    if (!drag || event.pointerId !== drag.pointerId) return;

    const distance = event.clientX - drag.x;

    if (!drag.moved) {
      if (Math.abs(distance) < DRAG_THRESHOLD) return;

      drag.moved = true;
      track.setPointerCapture(event.pointerId);
      track.setAttribute('data-dragging', '');
    }

    track.scrollLeft = drag.scrollLeft - distance;
  });

  function end(event)
  {
    if (!drag || event.pointerId !== drag.pointerId) return;

    const moved = drag.moved;
    drag = null;

    if (!moved) return;

    preventClick = true;
    track.removeAttribute('data-dragging');
    track.scrollTo({ left: nearestSlideLeft(track), behavior });
  }

  track.addEventListener('pointerup', end);
  track.addEventListener('pointercancel', end);

  // Phase de capture : le clic est arrêté avant d'atteindre le lien de la fiche
  track.addEventListener('click', (event) =>
  {
    if (!preventClick) return;

    preventClick = false;
    event.preventDefault();
    event.stopPropagation();
  }, true);

  // Un nouvel appui sans glisser ne doit pas hériter d'un clic à annuler
  track.addEventListener('pointerdown', () => { preventClick = false; }, true);

  // Pas de glisser-déposer natif des images et des liens (il interromprait le glisser)
  track.addEventListener('dragstart', (event) => event.preventDefault());
}

// Position de défilement de la diapositive la plus proche, limitée à la fin de la piste
function nearestSlideLeft(track)
{
  const slides = [...track.children];
  if (!slides.length) return track.scrollLeft;

  const origin = slides[0].offsetLeft;
  const max = track.scrollWidth - track.clientWidth;
  const positions = slides.map((slide) => Math.min(slide.offsetLeft - origin, max));

  return positions.reduce((best, left) =>
    Math.abs(left - track.scrollLeft) < Math.abs(best - track.scrollLeft) ? left : best
  );
}

/**
 * Défilement automatique : passe à la diapositive suivante toutes les `delay` ms.
 * - jamais si l'utilisateur demande moins d'animations (prefers-reduced-motion) ;
 * - en pause tant que la souris survole le carrousel, que le focus clavier est dedans ou que l'onglet est caché ;
 * - arrêté pour de bon dès que l'utilisateur prend la main (flèches, glisser, doigt, trackpad) : il garde le contrôle.
 * Pendant le défilement automatique, la piste est en aria-live="off" (pas d'annonce à chaque diapositive) ;
 * à l'arrêt, elle repasse en « polite » pour annoncer les diapositives choisies par l'utilisateur.
 */
function initAutoplay({ root, track, prev, next, delay, reducedMotion, advance })
{
  if (reducedMotion) return;

  let timer = null;
  let stopped = false;
  const pauses = new Set();

  function schedule()
  {
    clearTimeout(timer);
    if (stopped || pauses.size || document.hidden) return;

    timer = setTimeout(() =>
    {
      advance();
      schedule();
    }, delay);
  }

  const pause = (reason) => { pauses.add(reason); schedule(); };
  const resume = (reason) => { pauses.delete(reason); schedule(); };

  function stop()
  {
    stopped = true;
    clearTimeout(timer);
    track.setAttribute('aria-live', 'polite');
  }

  root.addEventListener('mouseenter', () => pause('hover'));
  root.addEventListener('mouseleave', () => resume('hover'));
  root.addEventListener('focusin', () => pause('focus'));
  root.addEventListener('focusout', (event) =>
  {
    if (!root.contains(event.relatedTarget)) resume('focus');
  });
  document.addEventListener('visibilitychange', schedule);

  prev?.addEventListener('click', stop);
  next?.addEventListener('click', stop);
  track.addEventListener('pointerdown', stop);
  // Défilement horizontal au trackpad
  track.addEventListener('wheel', (event) =>
  {
    if (Math.abs(event.deltaX) > Math.abs(event.deltaY)) stop();
  }, { passive: true });

  track.setAttribute('aria-live', 'off');
  schedule();
}
