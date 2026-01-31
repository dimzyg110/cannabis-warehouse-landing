(() => {
  const toggle = document.querySelector('[data-nav-toggle]');
  const panel = document.querySelector('[data-mobile-nav]');
  if (!toggle || !panel) return;

  const setOpen = (open) => {
    panel.dataset.open = open ? 'true' : 'false';
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  };

  setOpen(false);

  toggle.addEventListener('click', () => {
    const open = panel.dataset.open === 'true';
    setOpen(!open);
  });

  panel.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (link) setOpen(false);
  });
})();
