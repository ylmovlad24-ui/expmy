/**
 * Фильтрация карточек блога по категориям
 */

document.addEventListener('DOMContentLoaded', function() {
  const filters = document.querySelectorAll('.blog-filter');
  const cards = document.querySelectorAll('.blog-card');

  if (!filters.length || !cards.length) {
    return;
  }

  filters.forEach(function(filter) {
    filter.addEventListener('click', function() {
      var category = this.getAttribute('data-filter');

      // Update active filter
      filters.forEach(function(f) {
        f.classList.remove('blog-filter--active');
      });
      this.classList.add('blog-filter--active');

      // Filter cards
      cards.forEach(function(card) {
        if (category === 'all') {
          card.classList.remove('hidden');
        } else {
          var cardCategory = card.getAttribute('data-category');
          if (cardCategory === category) {
            card.classList.remove('hidden');
          } else {
            card.classList.add('hidden');
          }
        }
      });
    });
  });
});
