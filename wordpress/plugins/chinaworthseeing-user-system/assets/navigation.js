(() => {
  const menu = document.querySelector('#site-navigation .cwsu-menu');
  if (!menu) return;
  const toggle = menu.querySelector('.cwsu-toggle');
  const options = menu.querySelector('.cwsu-options');
  const desktop = matchMedia('(min-width:783px)');
  const navToggle = document.querySelector('#site-navigation #toggle');
  const mega = document.querySelector('#site-navigation .cws-mega-menu');
  let timer;
  function setOpen(open) {
    clearTimeout(timer);
    if (open && mega?.classList.contains('is-open')) {
      mega.classList.remove('is-open');
      mega.querySelectorAll('.is-open').forEach(item => item.classList.remove('is-open'));
      mega.querySelectorAll('[aria-expanded="true"]').forEach(item => {
        item.setAttribute('aria-expanded', 'false');
        item.setAttribute('aria-label', 'Open ' + item.dataset.label + ' submenu');
      });
    }
    menu.classList.toggle('expanded', open);
    toggle.setAttribute('aria-expanded', String(open));
    options.inert = !open;
  }
  const flip = () => setOpen(options.inert);
  toggle.addEventListener('click', flip);
  menu.querySelector('.cwsu-trigger').addEventListener('click', event => {
    if (!desktop.matches) {
      event.preventDefault();
      flip();
    }
  });
  menu.addEventListener('pointerenter', e => {
    if (desktop.matches && e.pointerType === 'mouse') setOpen(true);
  });
  menu.addEventListener('pointerleave', e => {
    if (desktop.matches && e.pointerType === 'mouse') {
      timer = setTimeout(() => {
        if (!menu.querySelector(':focus-visible')) setOpen(false);
      }, 200);
    }
  });
  menu.addEventListener('focusout', () => {
    setTimeout(() => { if (!menu.contains(document.activeElement)) setOpen(false); }, 0);
  });
  document.addEventListener('pointerdown', e => { if (!menu.contains(e.target)) setOpen(false); });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !options.inert) {
      e.preventDefault();
      e.stopImmediatePropagation();
      setOpen(false);
      toggle.focus();
    }
  }, true);
  navToggle?.addEventListener('change', () => setOpen(false));
  mega?.addEventListener('pointerenter', () => setOpen(false));
  desktop.addEventListener('change', () => setOpen(false));
  window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
})();
