document.addEventListener('DOMContentLoaded', () => {

  const productsBox = document.getElementById('shopProducts');
  const productsTitle = document.getElementById('shopProductsTitle');
  const productsSummary = document.getElementById('shopProductsSummary');
  const filterForm = document.querySelector('[data-shop-filter-form]');
  const sortField = document.querySelector('[data-shop-sort]');

  if (!productsBox) return;

  /* ================= CATEGORY CLICK (AJAX) ================= */
  document.querySelectorAll('.shop-category-chip').forEach(item => {

    item.addEventListener('click', function (e) {
      e.preventDefault();

      const url = this.getAttribute('href');

      // active class
      document.querySelectorAll('.shop-category-chip')
        .forEach(i => i.classList.remove('active'));
      this.classList.add('active');

      loadProducts(url);
    });

  });

  if (filterForm) {
    filterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(filterForm);
      const query = new URLSearchParams();

      formData.forEach((value, key) => {
        if (String(value).trim() !== '') query.set(key, value);
      });

      loadProducts(`${filterForm.action}?${query.toString()}`);
    });
  }

  if (sortField && filterForm) {
    sortField.addEventListener('change', function () {
      filterForm.requestSubmit();
    });
  }

  /* ================= PAGINATION CLICK (AJAX) ================= */
  document.addEventListener('click', function (e) {

    const pageLink = e.target.closest('.pagination a');
    if (!pageLink) return;

    e.preventDefault();

    const url = pageLink.getAttribute('href');
    loadProducts(url);
  });

  /* ================= AJAX LOADER FUNCTION ================= */
  function loadProducts(url) {

    productsBox.classList.add('loading'); // optional loader class

    fetch(url, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    })
    .then(res => {
      if (!res.ok) throw new Error('Shop request failed');
      return res.json();
    })
    .then(data => {
      productsBox.innerHTML = data.html;
      if (productsTitle && data.title) productsTitle.textContent = data.title;
      if (productsSummary && data.summary) productsSummary.textContent = data.summary;
      window.history.pushState({}, '', url);
      productsBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    })
    .catch(() => {
      window.showSiteToast?.('Something went wrong. Please try again.', 'error');
    })
    .finally(() => {
      productsBox.classList.remove('loading');
    });
  }

});
