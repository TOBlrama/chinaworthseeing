(() => {
  'use strict';

  document.querySelectorAll('[data-itinerary]').forEach(route => {
    const controls = [...route.querySelectorAll('[data-stop]')];
    const cards = [...route.querySelectorAll('.cws-bj-stop')];
    const title = route.querySelector('[data-route-title]');
    const description = route.querySelector('[data-route-description]');
    let hovered = null;
    let focused = null;
    let tapped = null;

    function render() {
      const activeId = hovered ?? focused ?? tapped ?? cards[0].dataset.stop;
      const card = cards.find(item => item.dataset.stop === activeId);
      controls.forEach(item => {
        const active = item.dataset.stop === activeId;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-pressed', String(active));
      });
      title.textContent = card.querySelector('strong').textContent;
      description.textContent = card.querySelector('.cws-bj-stop-description').textContent;
    }

    controls.forEach(item => {
      let pointerType = '';
      item.addEventListener('pointerenter', event => {
        if (event.pointerType === 'touch') return;
        tapped = null;
        hovered = item.dataset.stop;
        render();
      });
      item.addEventListener('pointerleave', () => {
        hovered = null;
        render();
      });
      item.addEventListener('pointerdown', event => {
        pointerType = event.pointerType;
        focused = null;
      });
      item.addEventListener('focus', () => {
        if (item.matches(':focus-visible')) focused = item.dataset.stop;
        render();
      });
      item.addEventListener('blur', () => {
        focused = null;
        render();
      });
      item.addEventListener('click', event => {
        if (pointerType === 'touch' || pointerType === 'pen') {
          tapped = tapped === item.dataset.stop ? null : item.dataset.stop;
        } else if (event.detail === 0) {
          focused = item.dataset.stop;
        }
        render();
      });
    });
    render();
  });
})();
