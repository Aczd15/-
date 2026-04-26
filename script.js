(() => {
  const form = document.querySelector('.invite-form');
  if (!form) return;

  form.addEventListener('submit', () => {
    const button = form.querySelector('button[type="submit"]');
    if (button) {
      button.disabled = true;
      button.textContent = 'Отправка...';
    }
  });
})();
