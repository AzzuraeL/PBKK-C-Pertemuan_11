document.addEventListener('DOMContentLoaded', () => {
  // Interactive category filter pills on the landing page featured grid
  const filterButtons = document.querySelectorAll('[data-category-filter]');
  const productItems = document.querySelectorAll('[data-product-category]');
  const emptyState = document.getElementById('landing-filter-empty');

  if (filterButtons.length > 0 && productItems.length > 0) {
    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const selected = btn.getAttribute('data-category-filter') || 'all';

        filterButtons.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');

        let visibleCount = 0;
        productItems.forEach((card) => {
          const itemCat = card.getAttribute('data-product-category');
          const matches = selected === 'all' || itemCat === selected;
          card.classList.toggle('d-none', !matches);
          if (matches) {
            visibleCount += 1;
          }
        });

        if (emptyState) {
          emptyState.classList.toggle('d-none', visibleCount > 0);
        }
      });
    });
  }

  // Quantity stepper on product detail page
  document.querySelectorAll('[data-qty-stepper]').forEach((wrapper) => {
    const input = wrapper.querySelector('input[type="number"]');
    const minus = wrapper.querySelector('[data-qty-minus]');
    const plus = wrapper.querySelector('[data-qty-plus]');
    if (!input || !minus || !plus) {
      return;
    }

    const min = parseInt(input.getAttribute('min') || '1', 10);
    const max = parseInt(input.getAttribute('max') || '99', 10);

    minus.addEventListener('click', () => {
      const current = parseInt(input.value || '1', 10);
      input.value = String(Math.max(min, current - 1));
    });

    plus.addEventListener('click', () => {
      const current = parseInt(input.value || '1', 10);
      input.value = String(Math.min(max, current + 1));
    });
  });
});
