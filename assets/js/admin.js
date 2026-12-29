// Para fshirjes kerkohet konfirmimi.
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// Rreshtat me status tjeter fshihen, pa u ringarkuar faqja.
const statusFilter = document.getElementById('status-filter');

if (statusFilter) {
    const rows = document.querySelectorAll('#requests tbody tr');
    const results = document.getElementById('filter-results');

    function filterRequests() {
        let count = 0;

        for (const row of rows) {
            row.hidden = statusFilter.value !== '' && row.dataset.status !== statusFilter.value;
            count += Number(!row.hidden);
        }

        if (count === 0) {
            results.textContent = 'Nuk ka kërkesa me këtë status.';
        } else {
            results.textContent = count === 1 ? '1 kërkesë' : `${count} kërkesa`;
        }
    }

    statusFilter.closest('.list-tools').hidden = false;
    statusFilter.addEventListener('change', filterRequests);
    filterRequests();
}

// Data ruhet si 2026-12-29 17:30:00, prandaj mund te krahasohet si tekst.
const dateSort = document.getElementById('date-sort');

if (dateSort) {
    const body = document.querySelector('#requests tbody');

    function compareRequests(first, second) {
        // Kur koha eshte e njejte, vendos ID-ja.
        return first.dataset.created.localeCompare(second.dataset.created)
            || first.dataset.id - second.dataset.id;
    }

    function sortRequests() {
        const rows = [...body.rows].sort(compareRequests);

        if (dateSort.value === 'newest') {
            rows.reverse();
        }

        body.append(...rows);
    }

    dateSort.addEventListener('change', sortRequests);
    sortRequests();
}
