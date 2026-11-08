/*Pomáhalo AI*/

// Pred odoslaním formulára s atribútom data-confirm (napr. zmazanie ponuky) sa opýta na potvrdenie
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !confirm(message)) {
        event.preventDefault();
    }
});
