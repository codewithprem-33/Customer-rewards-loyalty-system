document.addEventListener('click', function (event) {
  const button = event.target.closest('[data-copy]');
  if (!button) return;
  navigator.clipboard.writeText(button.dataset.copy).then(() => {
    const old = button.textContent; button.textContent = 'Copied!';
    setTimeout(() => button.textContent = old, 1500);
  }).catch(() => alert('Clipboard unavailable. Select and copy the codes manually.'));
});
