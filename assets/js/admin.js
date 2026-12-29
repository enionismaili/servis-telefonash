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
