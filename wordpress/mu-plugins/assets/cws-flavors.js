(() => {
    'use strict';
    const gallery = document.querySelector('.cws-flavors');
    if (!gallery) {
        function reveal() {
            if (!location.hash.startsWith('#food-')) return;
            const target = document.getElementById(location.hash.slice(1));
            if (!target) return;
            for (let parent = target.parentElement; parent; parent = parent.parentElement) {
                if (parent.matches('details')) parent.open = true;
            }
            // The horizontal taste rail is a native scroll container. Center it as well as the page.
            const card = target.closest('.cws-taste-item');
            const position = () => {
                const element = card && target === card ? card.querySelector('figure') : target;
                element.scrollIntoView({behavior: 'instant', block: 'center', inline: 'center'});
                if (card && target === card) {
                    const top = element.getBoundingClientRect().top;
                    const inset = (document.querySelector('#masthead')?.getBoundingClientRect().bottom || 0) + 18;
                    window.scrollBy({top: top - Math.max(inset, 86), behavior: 'instant'});
                }
            };
            position();
            const highlight = target === card ? card.querySelector('.cws-taste-item-copy') : target;
            highlight.classList.add('cws-food-highlight');
            highlight.addEventListener('animationend', () => highlight.classList.remove('cws-food-highlight'), {once: true});
        }
        window.addEventListener('pageshow', event => { if (!event.persisted) reveal(); });
        window.addEventListener('hashchange', reveal);
        return;
    }

    const cards = Array.from(gallery.querySelectorAll('.cws-food-card'));
    const groups = gallery.querySelectorAll('[data-filter]');
    const filters = gallery.querySelector('.cws-food-filters');
    const empty = gallery.querySelector('.cws-food-empty');
    const cityOptions = Array.from(gallery.querySelectorAll('[data-filter="city"] button'));
    const extras = cityOptions.slice(7);
    const more = document.createElement('button');
    more.type = 'button';
    more.dataset.more = '';
    if (extras.length) extras[0].before(more);

    const state = {city: '', category: '', expanded: false};
    function update() {
        groups.forEach(group => {
            const selected = state[group.dataset.filter];
            group.querySelectorAll('button[value]').forEach(button => {
                button.setAttribute('aria-pressed', String(button.value === selected));
            });
        });
        more.textContent = state.expanded ? 'Fewer places −' : 'More places +';
        more.setAttribute('aria-expanded', String(state.expanded));
        extras.forEach(button => { button.hidden = !state.expanded && state.city !== button.value; });
        let count = 0;
        cards.forEach(card => {
            const match = (!state.city || card.dataset.city.split(' ').includes(state.city)) &&
                (!state.category || card.dataset.category === state.category);
            card.hidden = !match;
            if (match) count++;
        });
        empty.hidden = count > 0;
        const label = count === 1 ? gallery.dataset.one : gallery.dataset.many;
        gallery.querySelector('[role="status"]').textContent = label.replace('%d', count);
    }
    function save() {
        history.replaceState({...history.state, cwsFlavors: {...state, y: window.scrollY}}, '');
    }
    gallery.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        const wasEmpty = empty.contains(button);
        if (button.hasAttribute('data-reset')) {
            Object.assign(state, {city: '', category: '', expanded: false});
        } else if (button === more) {
            state.expanded = !state.expanded;
        } else {
            state[button.closest('[data-filter]').dataset.filter] = button.value;
        }
        update();
        if (wasEmpty) cityOptions[0].focus();
        save();
    });
    const previous = history.state?.cwsFlavors;
    if (previous) Object.assign(state, previous);
    filters.hidden = false;
    update();
    // Keep the state on this history entry only, including reloads without a back-forward cache.
    window.addEventListener('pagehide', save);
    gallery.addEventListener('click', event => { if (event.target.closest('a')) save(); });
    window.addEventListener('pageshow', event => {
        if (!event.persisted && previous) {
            requestAnimationFrame(() => window.scrollTo({top: previous.y, behavior: 'instant'}));
        }
    });
})();
