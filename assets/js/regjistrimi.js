const password = document.getElementById('password');
const confirmation = document.getElementById('confirmation');

function checkPasswords() {
    if (password.value === confirmation.value || confirmation.value === '') {
        confirmation.setCustomValidity('');
    } else {
        confirmation.setCustomValidity('Fjalëkalimet nuk përputhen.');
    }
}

password.addEventListener('input', checkPasswords);
confirmation.addEventListener('input', checkPasswords);
