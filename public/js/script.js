/*Pomáhalo AI*/

// Pred odoslaním formulára s atribútom data-confirm (napr. zmazanie ponuky) sa opýta na potvrdenie
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !confirm(message)) {
        event.preventDefault();
    }
});

// Povinné textové pole (textarea) nesmie obsahovať len medzery; atribút pattern pri textarea nefunguje
document.addEventListener('input', (event) => {
    const field = event.target;
    if (field.matches('textarea[required]')) {
        field.setCustomValidity(field.value.trim() === '' ? 'Vyplňte toto pole.' : '');
    }
});
