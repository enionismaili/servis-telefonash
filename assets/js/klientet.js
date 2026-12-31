const searchField = document.getElementById('service-search');

if (searchField) {
    const body = document.querySelector('#service-prices tbody');
    const rows = [...body.rows];
    const results = document.getElementById('service-results');
    const order = document.getElementById('price-order');
    const size = document.getElementById('page-size');
    const previous = document.getElementById('previous-page');
    const next = document.getElementById('next-page');
    const pageLabel = document.getElementById('price-page');
    const normalize = (value) => value.toLocaleLowerCase('sq').normalize('NFD').replace(/\p{M}/gu, '');
    let page = 1;

    function sortServices() {
        const direction = order.value === 'desc' ? -1 : 1;
        rows.sort((first, second) => {
            if (order.value !== 'name') {
                const difference = Number(first.dataset.price) - Number(second.dataset.price);
                if (difference !== 0) {
                    return difference * direction;
                }
            }

            return first.cells[0].textContent.trim().localeCompare(second.cells[0].textContent.trim(), 'sq');
        });
        body.append(...rows);
        resetPage();
    }

    function renderPage() {
        const query = normalize(searchField.value.trim());
        const matches = rows.filter((row) => normalize(row.textContent).includes(query));
        const perPage = Number(size.value);
        const total = Math.ceil(matches.length / perPage);
        const start = (page - 1) * perPage;

        rows.forEach((row) => { row.hidden = true; });
        matches.slice(start, start + perPage).forEach((row) => { row.hidden = false; });

        previous.disabled = page === 1;
        next.disabled = page >= total;
        previous.closest('.price-pages').hidden = total <= 1;
        pageLabel.textContent = `Faqja ${page} nga ${total}`;
        if (matches.length === 0) {
            results.textContent = 'Nuk u gjet asnjë shërbim.';
        } else {
            results.textContent = `Po shfaqen ${start + 1}–${Math.min(start + perPage, matches.length)} nga ${matches.length}.`;
        }
    }

    function resetPage() {
        page = 1;
        renderPage();
    }

    searchField.closest('.service-search').hidden = false;
    searchField.addEventListener('input', resetPage);
    size.addEventListener('change', resetPage);
    order.addEventListener('change', sortServices);
    previous.addEventListener('click', () => {
        page--;
        renderPage();
    });
    next.addEventListener('click', () => {
        page++;
        renderPage();
    });
    sortServices();
}

const descriptionField = document.getElementById('description');

if (descriptionField) {
    const limit = document.getElementById('description-limit');
    function updateDescriptionCount() {
        limit.textContent = `${descriptionField.value.length} / ${descriptionField.maxLength} shenja`;
    }

    descriptionField.addEventListener('input', updateDescriptionCount);
    updateDescriptionCount();
}

const togglePassword = document.getElementById('toggle-password');

if (togglePassword) {
    const passwords = togglePassword.getAttribute('aria-controls').split(' ').map((id) => document.getElementById(id));
    togglePassword.addEventListener('click', () => {
        const visible = passwords[0].type === 'password';
        passwords.forEach((field) => {
            field.type = visible ? 'text' : 'password';
        });
        togglePassword.textContent = visible ? 'Fshih fjalëkalimin' : 'Shfaq fjalëkalimin';
    });
}

const prevTip = document.getElementById('prev-tip');
const nextTip = document.getElementById('next-tip');

if (prevTip && nextTip) {
    const tips = document.querySelectorAll('.tip');
    let i = 0;

    function showTip() {
        tips.forEach((tip, index) => {
            tip.hidden = index !== i;
        });
    }

    prevTip.addEventListener('click', () => {
        i = (i - 1 + tips.length) % tips.length;
        showTip();
    });

    nextTip.addEventListener('click', () => {
        i = (i + 1) % tips.length;
        showTip();
    });
}
