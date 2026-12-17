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
  let opener = null;
  document.addEventListener('click', event => {
    const link = event.target.closest('[data-open-model]');
    if (!link) return;
    event.preventDefault();
    opener = link;
    title.textContent = `Model ${link.dataset.id}`;
    image.src = link.dataset.image;
    image.alt = link.dataset.comparison === '1' ? `Perbandingan sketsa dan hasil foto model ${link.dataset.id}` : `Sketsa model foto ${link.dataset.id}`;
    download.href = link.dataset.download;
    sketch.href = link.dataset.model;
    status.textContent = '';
    dialog.showModal();
  });
  dialog.querySelector('[data-close-model]').addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
  dialog.addEventListener('close', () => { image.removeAttribute('src'); if (opener) opener.focus(); });
  copy.addEventListener('click', async () => {
    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(prompt.textContent.trim());
      } else {
        const temporary = document.createElement('textarea');
        temporary.value = prompt.textContent.trim();
        temporary.setAttribute('readonly', '');
        temporary.style.cssText = 'position:fixed;left:-9999px;top:0';
        document.body.appendChild(temporary);
        temporary.select();
        const success = document.execCommand('copy');
        temporary.remove();
        if (!success) throw new Error('copy unavailable');
      }
      status.textContent = 'Prompt berhasil disalin.';
    } catch (_) {
      status.textContent = 'Tidak dapat menyalin otomatis. Silakan pilih dan salin teks prompt.';
    }
  });
})();
