/* Student name: Fares Alhazmy | Student ID: 2335994 */

// Dashboard: double-click a row to edit it, Escape cancels
document.querySelectorAll('tr[data-edit]').forEach((row) => {
  row.addEventListener('dblclick', () => {
    window.location.href = row.dataset.edit;
  });
});
document.addEventListener('keydown', (event) => {
  const cancel = document.querySelector('a.cancel');
  if (event.key === 'Escape' && cancel) {
    window.location.href = cancel.href;
  }
});

// Add page: client-side validation and search suggestions
const form = document.getElementById('add-form');
if (form) {
  const ticker = document.getElementById('ticker');
  const list = document.getElementById('suggestions');
  const hint = document.getElementById('market-hint');
  let timer;
  let items = [];
  let active = -1;

  form.addEventListener('submit', (event) => {
    const errors = {
      ticker: /^[A-Za-z0-9.\-]{1,10}$/.test(ticker.value.trim())
        ? '' : 'Enter a ticker of 1 to 10 letters or numbers.',
      quantity: Number(form.quantity.value) > 0 ? '' : 'Shares must be a number greater than 0.',
      price: Number(form.price.value) > 0 ? '' : 'Price must be a number greater than 0.',
    };
    Object.keys(errors).forEach((name) => {
      document.getElementById(name + '-error').innerText = errors[name];
    });
    if (Object.values(errors).some((message) => message !== '')) {
      event.preventDefault();
    }
  });

  function showMarket() {
    const text = ticker.value.trim();
    if (text === '') {
      hint.innerText = '';
    } else if (/^[0-9]+$/.test(text)) {
      hint.innerText = 'Saudi market (Tadawul), prices in SAR';
    } else {
      hint.innerText = 'US market, prices in USD';
    }
  }

  function close() {
    list.hidden = true;
    active = -1;
  }

  function choose(symbol) {
    ticker.value = symbol;
    showMarket();
    close();
    form.quantity.focus();
  }

  async function search() {
    const query = ticker.value.trim();
    if (query === '') {
      close();
      return;
    }
    try {
      const response = await fetch('../controllers/suggestions.php?q=' + encodeURIComponent(query));
      const data = await response.json();
      if (query !== ticker.value.trim()) return; // the user has typed more since
      items = data.suggestions || [];
      list.innerHTML = '';
      items.forEach((stock) => {
        const li = document.createElement('li');
        const symbol = document.createElement('strong');
        const name = document.createElement('span');
        symbol.textContent = stock.symbol;
        name.textContent = stock.name;
        li.append(symbol, name);
        li.addEventListener('mousedown', (event) => {
          event.preventDefault();
          choose(stock.symbol);
        });
        list.appendChild(li);
      });
      list.hidden = items.length === 0;
      active = -1;
    } catch (error) {
      console.error(error);
      close();
    }
  }

  ticker.addEventListener('input', () => {
    showMarket();
    clearTimeout(timer);
    timer = setTimeout(search, 250);
  });
  ticker.addEventListener('blur', close);

  // Arrow keys move through the list, Enter picks, Escape closes
  ticker.addEventListener('keydown', (event) => {
    if (list.hidden) return;
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      event.preventDefault();
      const step = event.key === 'ArrowDown' ? 1 : -1;
      active = (active + step + items.length) % items.length;
      Array.from(list.children).forEach((li, i) => li.classList.toggle('active', i === active));
    } else if (event.key === 'Enter' && active >= 0) {
      event.preventDefault();
      choose(items[active].symbol);
    } else if (event.key === 'Escape') {
      close();
    }
  });
}
