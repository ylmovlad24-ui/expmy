/* ===== PRICES PAGE — Табы ===== */

function initTabs() {
  const tabs = document.querySelectorAll('.prices-tab');
  const panels = document.querySelectorAll('.prices-table-panel');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('prices-tab--active'));
      panels.forEach(p => p.classList.remove('prices-table-panel--active'));

      tab.classList.add('prices-tab--active');
      document.getElementById('panel-' + tab.dataset.tab).classList.add('prices-table-panel--active');
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initTabs();
});
