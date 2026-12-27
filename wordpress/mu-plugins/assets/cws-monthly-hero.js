(() => {
    const hero = document.querySelector('.cws-month-hero');
    const image = hero?.querySelector('.cws-month-hero__image');
    if (!image) return;

    const showPhoto = () => image.classList.add('is-loaded');
    const hideBrokenPhoto = () => { image.hidden = true; };

    if (image.complete) {
        if (image.naturalWidth) showPhoto();
        else hideBrokenPhoto();
    } else {
        image.addEventListener('load', showPhoto, { once: true });
        image.addEventListener('error', hideBrokenPhoto, { once: true });
    }
})();
