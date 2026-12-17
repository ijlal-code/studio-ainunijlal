/* Shared-element concept inspired by Motion Prompt #161, MIT © 2026 Shohei Ohtaki. */
(() => {
  const dialog = document.getElementById('model-dialog');
  if (!dialog || typeof dialog.showModal !== 'function') return;
  const title = document.getElementById('model-dialog-title');
  const image = document.getElementById('model-dialog-image');
  const download = document.getElementById('model-download');
  const sketch = document.getElementById('model-sketch');
  const prompt = document.getElementById('model-prompt');
  const copy = document.getElementById('copy-model-prompt');
  const status = document.getElementById('model-copy-status');
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  let opener = null, sourceImage = null, busy = false;
  document.querySelectorAll('[data-model-button]').forEach(button => { button.hidden = false; });
  function transition(from, to, update) {
    if (!document.startViewTransition || motion.matches || !from || !to) { update(); return; }
    busy = true;
    from.style.viewTransitionName = 'model-photo';
    const clear = () => { from.style.viewTransitionName = ''; to.style.viewTransitionName = ''; busy = false; };
    try {
      const animation = document.startViewTransition(() => {
        from.style.viewTransitionName = '';
        to.style.viewTransitionName = 'model-photo';
        update();
      });
      animation.finished.then(clear, clear);
    } catch (_) { clear(); update(); }
  }
  document.addEventListener('click', event => {
    const button = event.target.closest('[data-model-button]');
    const link = button ? button.closest('.model-card').querySelector('[data-open-model]') : event.target.closest('[data-open-model]');
    if (!link) return;
    event.preventDefault();
    if (busy || dialog.open) return;
    opener = button || link;
    sourceImage = link.querySelector('img');
    title.textContent = `Model ${link.dataset.id}`;
    image.src = link.dataset.image;
    image.alt = link.dataset.comparison === '1' ? `Perbandingan sketsa dan hasil foto model ${link.dataset.id}` : `Sketsa model foto ${link.dataset.id}`;
    download.href = link.dataset.download;
    sketch.href = link.dataset.model;
    status.textContent = '';
    transition(sourceImage, image, () => dialog.showModal());
  });
  function closeDialog() {
    if (busy || !dialog.open) return;
    transition(image, sourceImage, () => dialog.close());
  }
  dialog.querySelector('[data-close-model]').addEventListener('click', closeDialog);
  dialog.addEventListener('click', event => { if (event.target === dialog) closeDialog(); });
  dialog.addEventListener('cancel', event => { event.preventDefault(); closeDialog(); });
  dialog.addEventListener('close', () => { if (opener) opener.focus(); });
  copy.addEventListener('click', async () => {
    try {
      if (navigator.clipboard && window.isSecureContext) await navigator.clipboard.writeText(prompt.textContent.trim());
      else {
        const temporary = document.createElement('textarea'); temporary.value = prompt.textContent.trim();
        temporary.setAttribute('readonly', ''); temporary.style.cssText = 'position:fixed;left:-9999px;top:0';
        document.body.appendChild(temporary); temporary.select();
        const success = document.execCommand('copy'); temporary.remove();
        if (!success) throw new Error('copy unavailable');
      }
      status.textContent = 'Prompt berhasil disalin.';
    } catch (_) { status.textContent = 'Tidak dapat menyalin otomatis. Silakan pilih dan salin teks prompt.'; }
  });
})();
