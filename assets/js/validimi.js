// Fusha e tregon rregullin me data-rule. Te njejtat kontrolle perseriten ne server.
const rules = {
    name: { regex: /^\p{L}[\p{L}\p{M} .'’-]{1,99}$/u, message: 'Emri duhet të ketë 2 deri në 100 shkronja, pa numra.' },
    email: { regex: /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/u, message: 'Shkruaj një email të vlefshëm.' },
    password: { regex: /^(?=.*\p{L})(?=.*[0-9]).{8,}$/u, message: 'Fjalëkalimi duhet të ketë të paktën 8 shenja, me shkronja dhe numra.' },
    confirmation: { regex: /.+/, message: 'Përsërit fjalëkalimin.' },
    accepted: { regex: /\S/, message: 'Duhet t’i pranosh kushtet.' },
    text: { regex: /\S/, message: 'Plotëso fushën.' },
    price: { regex: /^\d{1,6}([.,]\d{1,2})?$/, message: 'Shkruaj një çmim si 15 ose 15,50.' },
    choice: { regex: /^\S+$/, message: 'Zgjidh një nga opsionet e listës.' },
    photo: { regex: /^$|\.(jpe?g|png|webp)$/i, message: 'Zgjidh një foto JPG, PNG ose WebP.' },
};
const maxPhotoSize = 2 * 1024 * 1024;

function findError(field) {
    const rule = rules[field.dataset.rule];

    if (field.dataset.rule === 'password' && !field.required && field.value === '') {
        return '';
    }

    const value = field.dataset.rule === 'password' ? field.value : field.value.trim();
    if (field.dataset.rule === 'accepted') {
        return field.checked ? '' : rule.message;
    }

    if (field.dataset.rule === 'confirmation') {
        return field.value === field.form.elements.password.value ? '' : 'Fjalëkalimet nuk përputhen.';
    }

    if (!rule.regex.test(value)) {
        return rule.message;
    }

    if (field.dataset.rule === 'email' && (field.validity.typeMismatch || value.length > 254)) {
        return rule.message;
    }

    if (field.dataset.rule === 'password' && (new TextEncoder().encode(value).length > 72 || value.includes('\0'))) {
        return 'Fjalëkalimi mund të ketë deri në 72 bajte.';
    }

    if (field.type === 'file' && field.files.length > 0 && field.files[0].size > maxPhotoSize) {
        return 'Fotoja mund të jetë deri në 2 MB.';
    }

    return '';
}

function showError(field, message) {
    let error = document.getElementById(`${field.id}-error`);

    if (!error) {
        // Gabimi del pas shpjegimit te fushes, nese ajo ka nje te tille.
        const hint = document.getElementById(field.getAttribute('aria-describedby'));
        error = document.createElement('p');
        error.id = `${field.id}-error`;
        error.className = 'field-error';
        error.setAttribute('role', 'alert');
        (hint ?? field.closest('.checkbox-label') ?? field).after(error);
    }

    error.textContent = message;
    error.hidden = message === '';
    field.setAttribute('aria-invalid', String(message !== ''));
}

function checkField(field) {
    const message = findError(field);
    showError(field, message);

    return message === '';
}

document.querySelectorAll('.account-form').forEach((form) => {
    const fields = [...form.querySelectorAll('[data-rule]')];

    // Mesazhet i shfaqim vete, jo shfletuesi.
    form.noValidate = true;

    fields.forEach((field) => field.addEventListener('change', () => checkField(field)));

    form.addEventListener('submit', (event) => {
        const wrong = fields.filter((field) => !checkField(field));

        if (wrong.length > 0) {
            event.preventDefault();
            wrong[0].focus();
        }
    });
});
