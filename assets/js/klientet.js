const searchField = document.getElementById('service-search');

if (searchField) {
    const rows = document.querySelectorAll('#service-prices tbody tr');
    const results = document.getElementById('service-results');
    const normalize = (value) => value.toLocaleLowerCase('sq').normalize('NFD').replace(/\p{M}/gu, '');

    function filterServices() {
        const query = normalize(searchField.value.trim());
        let count = 0;
        for (const row of rows) {
            row.hidden = !normalize(row.textContent).includes(query);
            count += Number(!row.hidden);
        }

        if (query === '') {
            results.textContent = '';
        } else if (count === 0) {
            results.textContent = 'Nuk u gjet asnjë shërbim.';
        } else {
            results.textContent = count === 1 ? 'U gjet 1 shërbim.' : `U gjetën ${count} shërbime.`;
        }
    }

    searchField.closest('.service-search').hidden = false;
    searchField.addEventListener('input', filterServices);
    filterServices();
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
