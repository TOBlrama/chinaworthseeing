(() => {
  document.querySelectorAll('.cwsu-secret button').forEach(button => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.getAttribute('aria-controls'));
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.textContent = show ? 'Hide' : 'Show';
      button.setAttribute('aria-pressed', String(show));
    });
  });
  document.querySelectorAll('.cwsu-card form').forEach(form => {
    form.addEventListener('submit', () => {
      form.setAttribute('aria-busy', 'true');
      const submit = form.querySelector('.cwsu-primary[type=submit]');
      if (submit) { submit.disabled = true; submit.textContent = 'Please wait…'; }
    });
  });
})();

(() => {
  const form = document.querySelector('[data-profile]');
  if (!form) return;
  const {display_name: name, religion, custom_religion: custom, bio, picture, remove_picture: remove} = form.elements;
  const photo = document.querySelector('#cws-photo');
  const password = document.querySelector('#cws-pass-dialog');
  const avatar = document.querySelector('.cwsu-profile .portrait .cwsu-avatar');
  const problem = photo.querySelector('[role=alert]');
  const clear = photo.querySelector('.quiet');
  let preview = '';
  function refresh() {
    name.setCustomValidity(name.value.trim() ? '' : 'Enter a display name.');
    const display = name.value.trim() || 'Traveler';
    document.querySelector('#cws-full').textContent = display;
    if (!avatar.querySelector('img')) avatar.textContent = Array.from(display)[0].toUpperCase();
    custom.disabled = religion.value !== 'other';
    document.querySelector('#cws-custom').hidden = custom.disabled;
    document.querySelector('#cws-count').textContent = bio.value.length + ' / ' + bio.maxLength;
  }
  function edited() {
    const notice = form.querySelector('[role=status]');
    if (notice) notice.hidden = true;
    refresh();
  }
  form.addEventListener('input', edited);
  form.addEventListener('submit', () => {
    const submit = form.querySelector('.primary');
    submit.disabled = true;
    submit.textContent = 'Saving…';
  });
  refresh();
  document.querySelector('#cws-change').onclick = () => {
    password.showModal();
    password.querySelector('input[name=current]').focus();
  };
  document.querySelector('#cws-camera').onclick = () => {
    clear.hidden = !avatar.querySelector('img');
    problem.hidden = true;
    photo.showModal();
  };
  for (const dialog of [photo, password]) {
    dialog.querySelector('.close').onclick = () => dialog.close();
  }
  if (password.querySelector('[role=alert]')) password.showModal();
  password.addEventListener('close', () => {
    password.querySelector('form').reset();
    password.querySelectorAll('[aria-pressed=true]').forEach(button => button.click());
    const alert = password.querySelector('[role=alert]');
    if (alert) alert.hidden = true;
  });
  clear.onclick = () => {
    picture.value = '';
    remove.value = '1';
    if (preview) URL.revokeObjectURL(preview);
    preview = '';
    avatar.replaceChildren();
    edited();
    photo.close();
  };
  // Validate a candidate before replacing an earlier pending selection.
  photo.querySelector('.primary').onclick = () => {
    const picker = picture.cloneNode();
    picker.removeAttribute('form');
    picker.removeAttribute('id');
    picker.onchange = async () => {
      const file = picker.files[0];
      if (!file) return;
      const url = URL.createObjectURL(file);
      const image = new Image();
      image.alt = '';
      try {
        if (!['image/png','image/jpeg'].includes(file.type) || file.size > 2097152) {
          throw new Error('Choose a JPG or PNG up to 2 MB.');
        }
        image.src = url;
        await image.decode();
        if (!photo.open) return;
        const {naturalWidth: w, naturalHeight: h} = image;
        if (Math.max(w,h) > 4096 || w * h > 8000000) {
          throw new Error('Use up to 8 megapixels and 4096 pixels per side.');
        }
        picture.files = picker.files;
        remove.value = '';
        if (preview) URL.revokeObjectURL(preview);
        preview = url;
        avatar.replaceChildren(image);
        edited();
        photo.close();
      } catch (error) {
        problem.textContent = error instanceof DOMException ? 'Unable to read that photo. Try another image.' : error.message;
        problem.hidden = false;
      } finally {
        if (url !== preview) URL.revokeObjectURL(url);
      }
    };
    picker.click();
  };
})();
