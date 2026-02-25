document.addEventListener('DOMContentLoaded', () => {

  const productsBox = document.getElementById('shopProducts');

  if (!productsBox) return;

  /* ================= CATEGORY CLICK (AJAX) ================= */
  document.querySelectorAll('.category-circle-item').forEach(item => {

    item.addEventListener('click', function (e) {
      e.preventDefault();

      const url = this.getAttribute('href');

      // active class
      document.querySelectorAll('.category-circle-item')
        .forEach(i => i.classList.remove('active'));
      this.classList.add('active');

      loadProducts(url);
    });

  });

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
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(res => res.text())
    .then(html => {
      productsBox.innerHTML = html;
      window.history.pushState({}, '', url);
    })
    .catch(() => {
      alert('Something went wrong. Please try again.');
    })
    .finally(() => {
      productsBox.classList.remove('loading');
    });
  }

});
