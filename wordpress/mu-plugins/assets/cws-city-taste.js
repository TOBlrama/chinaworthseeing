(() => {
    'use strict';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const arrowStep = 200;
    const dragThreshold = 6;

    document.querySelectorAll('[data-taste-carousel]').forEach((carousel) => {
        const viewport = carousel.querySelector('[data-taste-viewport]');
        const track = viewport.firstElementChild;
        const controls = carousel.querySelector('[data-taste-controls]');
        const previous = controls.querySelector('[data-taste-direction="-1"]');
        const next = controls.querySelector('[data-taste-direction="1"]');
        let gesture = null;
        let suppressClick = false;

        const maxScroll = () => Math.max(0, viewport.scrollWidth - viewport.clientWidth);

        function updateControls() {
            const end = maxScroll();
            const canScroll = end > 1;
            const left = viewport.scrollLeft;

            controls.hidden = !canScroll;
            viewport.tabIndex = canScroll ? 0 : -1;
            viewport.classList.toggle('is-scrollable', canScroll);
            previous.disabled = left <= 1;
            next.disabled = left >= end - 1;
        }

        function scrollTo(left) {
            viewport.scrollTo({
                left: Math.min(maxScroll(), Math.max(0, left)),
                behavior: reducedMotion.matches ? 'auto' : 'smooth',
            });
        }

        function moveBy(direction) {
            scrollTo(viewport.scrollLeft + direction * arrowStep);
        }

        previous.addEventListener('click', () => moveBy(-1));
        next.addEventListener('click', () => moveBy(1));
        viewport.addEventListener('scroll', updateControls, { passive: true });

        const resizeObserver = new ResizeObserver(updateControls);
        resizeObserver.observe(viewport);
        resizeObserver.observe(track);
        updateControls();

        viewport.addEventListener('keydown', (event) => {
            if (event.target !== viewport || !maxScroll() || event.altKey || event.ctrlKey || event.metaKey) {
                return;
            }
            switch (event.key) {
                case 'ArrowLeft':
                    moveBy(-1);
                    break;
                case 'ArrowRight':
                    moveBy(1);
                    break;
                case 'Home':
                    scrollTo(0);
                    break;
                case 'End':
                    scrollTo(maxScroll());
                    break;
                default:
                    return;
            }
            event.preventDefault();
        });

        viewport.addEventListener('pointerdown', (event) => {
            suppressClick = false;
            if (event.pointerType !== 'mouse' || event.button !== 0 || !maxScroll() ||
                event.target.closest('video, button, input, textarea, select')) {
                return;
            }

            viewport.scrollTo({ left: viewport.scrollLeft, behavior: 'instant' });
            gesture = {
                id: event.pointerId,
                startX: event.clientX,
                startY: event.clientY,
                startLeft: viewport.scrollLeft,
                lastX: event.clientX,
                lastTime: event.timeStamp,
                velocity: 0,
                dragging: false,
            };
            viewport.classList.add('is-pointer-down');
        });

        viewport.addEventListener('dragstart', (event) => event.preventDefault());

        window.addEventListener('pointermove', (event) => {
            if (!gesture || event.pointerId !== gesture.id) {
                return;
            }

            const distance = gesture.startX - event.clientX;
            if (!gesture.dragging) {
                if (Math.abs(distance) <= dragThreshold ||
                    Math.abs(distance) < Math.abs(gesture.startY - event.clientY)) {
                    return;
                }
                gesture.dragging = true;
                suppressClick = true;
                viewport.setPointerCapture(event.pointerId);
                viewport.classList.add('is-dragging');
            }

            const elapsed = Math.max(1, event.timeStamp - gesture.lastTime);
            gesture.velocity = (gesture.lastX - event.clientX) / elapsed;
            gesture.lastX = event.clientX;
            gesture.lastTime = event.timeStamp;
            viewport.scrollLeft = gesture.startLeft + distance;
        });

        function finishDrag(event) {
            if (!gesture || event.pointerId !== gesture.id) {
                return;
            }

            const { dragging, lastTime, velocity } = gesture;
            gesture = null;
            viewport.classList.remove('is-pointer-down', 'is-dragging');

            if (viewport.hasPointerCapture(event.pointerId)) {
                viewport.releasePointerCapture(event.pointerId);
            }

            if (dragging && event.type === 'pointerup' && !reducedMotion.matches &&
                event.timeStamp - lastTime < 90) {
                const glide = Math.max(-340, Math.min(340, velocity * 135));
                scrollTo(viewport.scrollLeft + glide);
            }
        }

        window.addEventListener('pointerup', finishDrag);
        window.addEventListener('pointercancel', finishDrag);
        viewport.addEventListener('lostpointercapture', finishDrag);

        viewport.addEventListener('click', (event) => {
            if (suppressClick && event.detail > 0) {
                event.preventDefault();
                event.stopPropagation();
            }
            suppressClick = false;
        }, true);
    });
})();
