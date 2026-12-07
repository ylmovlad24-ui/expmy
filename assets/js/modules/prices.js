/* ===== PRICES PAGE — Табы и калькулятор срочности ===== */

const priceConfig = {
  hourlyRate: 1500,
  urgencyMultiplier: {
    standard: 1.0,
    expedited: 1.5,
    urgent: 2.0
  },
  judicialHours: {
    autoTech: { I: 32, II: 54, III: 95 },
    autoTrade: { I: 26, II: 44, III: 75 },
    parts: { I: 26, II: 44, III: 75 }
  },
  informalHours: {
    autoTech: { I: 24, II: 40, III: 68 },
    autoTrade: { I: 17, II: 29, III: 49 },
    parts: { I: 17, II: 29, III: 49 }
  }
};

function calculateCost(hours, urgency = 'standard') {
  if (typeof hours === 'string') return null;
  return Math.round(hours * priceConfig.hourlyRate * priceConfig.urgencyMultiplier[urgency]);
}

function formatPrice(price) {
  return price.toLocaleString('ru-RU') + ' ₽';
}

function updateJudicialPrices(urgency) {
  const rows = document.querySelectorAll('.prices-judicial-table__row');
  rows.forEach(row => {
    const serviceKey = row.dataset.service;
    const cells = row.querySelectorAll('.prices-judicial-table__cell');

    if (serviceKey && priceConfig.judicialHours[serviceKey]) {
      const hours = priceConfig.judicialHours[serviceKey];
      for (let i = 0; i < 3; i++) {
        const cat = ['I', 'II', 'III'][i];
        const cost = calculateCost(hours[cat], urgency);
        cells[i].textContent = formatPrice(cost);
      }
    }
  });
}

function updateInformalPrices(urgency) {
  const rows = document.querySelectorAll('.prices-informal-table__row');
  rows.forEach(row => {
    const serviceKey = row.dataset.service;
    const cells = row.querySelectorAll('.prices-informal-table__cell');

    if (serviceKey && priceConfig.informalHours[serviceKey]) {
      const hours = priceConfig.informalHours[serviceKey];
      for (let i = 0; i < 3; i++) {
        const cat = ['I', 'II', 'III'][i];
        const cost = calculateCost(hours[cat], urgency);
        cells[i].textContent = formatPrice(cost);
      }
    }
  });
}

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

function initUrgencyButtons() {
  const urgencyBtns = document.querySelectorAll('.prices-urgency__btn');
  let currentUrgency = 'standard';

  urgencyBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      urgencyBtns.forEach(b => b.classList.remove('prices-urgency__btn--active'));
      btn.classList.add('prices-urgency__btn--active');
      currentUrgency = btn.dataset.urgency;
      updateJudicialPrices(currentUrgency);
      updateInformalPrices(currentUrgency);
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initTabs();
  initUrgencyButtons();
  updateJudicialPrices('standard');
  updateInformalPrices('standard');
});
