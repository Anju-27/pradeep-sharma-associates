(() => {
  const categoryButtons = document.querySelectorAll('.portfolio-category-button');
  categoryButtons.forEach(button => {
    button.addEventListener('click', () => {
      const showAll = button.dataset.category === 'all';
      categoryButtons.forEach(item => {
        const selected = item === button;
        item.setAttribute('aria-expanded', String(selected));
      });
      document.querySelectorAll('.portfolio-category').forEach(panel => {
        panel.hidden = !(showAll || panel.id === button.getAttribute('aria-controls'));
      });
      if (window.ScrollTrigger) window.ScrollTrigger.refresh();
    });
  });
})();

(() => {
  const preview = document.getElementById('experience-preview');
  const rows = document.querySelectorAll('.experience-row');
  if (!preview || !rows.length) return;

  const activate = row => {
    if (row.getAttribute('aria-pressed') === 'true') return;
    rows.forEach(item => item.setAttribute('aria-pressed', String(item === row)));
    preview.src = row.dataset.image;
    preview.alt = row.querySelector('.experience-row-title').textContent + ' architectural perspective';
  };

  rows.forEach(row => {
    const preload = new Image();
    preload.src = row.dataset.image;
    row.addEventListener('pointerenter', event => {
      if (event.pointerType !== 'touch') activate(row);
    });
    row.addEventListener('focus', () => activate(row));
    row.addEventListener('click', () => activate(row));
  });
})();
