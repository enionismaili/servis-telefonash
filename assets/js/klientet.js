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
