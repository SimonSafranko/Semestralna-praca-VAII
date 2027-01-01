/*Pomáhalo AI*/

/**
 * Filtrovanie a triedenie zoznamu ponúk áut priamo v prehliadači (bez opätovného načítania stránky).
 *
 * Údaje o aute číta z data-* atribútov riadkov tabuľky (data-name, data-fuel, data-price, ...).
 * Pri každej zmene vo formulári filtrov skryje nevyhovujúce riadky a zvyšné zoradí.
 */
class CarListFilter {
    constructor(form, table) {
        this.form = form;
        this.tbody = table.querySelector('tbody');
        this.rows = Array.from(this.tbody.querySelectorAll('tr'));
        this.counter = document.getElementById('car-count');
        this.emptyMessage = document.getElementById('car-empty');

        // Pri každej zmene filtra prepočítame zoznam
        this.form.addEventListener('input', () => this.update());
        this.form.addEventListener('change', () => this.update());
        // Po kliknutí na „Zrušiť filtre“ sa hodnoty vymažú až po udalosti reset, preto update odložíme
        this.form.addEventListener('reset', () => setTimeout(() => this.update()));
        // Formulár sa nikam neodosiela (Enter vo vyhľadávaní)
        this.form.addEventListener('submit', (event) => event.preventDefault());

        this.form.hidden = false;
        this.update();
    }

    /**
     * Aktuálne hodnoty z formulára filtrov.
     */
    getCriteria() {
        const fields = this.form.elements;
        return {
            text: normalizeText(fields.search.value),
            fuel: fields.fuel.value,
            maxPrice: parseInt(fields.maxPrice.value, 10),
            onlyValid: fields.onlyValid.checked,
            sort: fields.sort.value,
        };
    }

    /**
     * Vyhovuje riadok (auto) všetkým zadaným filtrom?
     */
    matches(row, criteria) {
        const car = row.dataset;

        if (criteria.text !== '' && !normalizeText(car.name).includes(criteria.text)) {
            return false;
        }
        if (criteria.fuel !== '' && car.fuel !== criteria.fuel) {
            return false;
        }
        if (!Number.isNaN(criteria.maxPrice) && Number(car.price) > criteria.maxPrice) {
            return false;
        }
        if (criteria.onlyValid && car.valid !== '1') {
            return false;
        }
        return true;
    }

    /**
     * Skryje nevyhovujúce riadky, vyhovujúce zoradí a aktualizuje počet zobrazených ponúk.
     */
    update() {
        const criteria = this.getCriteria();
        const visibleRows = this.rows.filter((row) => this.matches(row, criteria));
        visibleRows.sort((a, b) => compareCars(a.dataset, b.dataset, criteria.sort));

        for (const row of this.rows) {
            row.hidden = true;
        }
        // appendChild presunie existujúci riadok na koniec tabuľky, takto vznikne nové poradie
        for (const row of visibleRows) {
            row.hidden = false;
            this.tbody.appendChild(row);
        }

        this.counter.textContent = `Zobrazené ${visibleRows.length} z ${this.rows.length} ${pluralOffers(this.rows.length)}`;
        this.emptyMessage.hidden = visibleRows.length > 0;
    }
}

/**
 * Porovnanie dvoch áut podľa zvoleného spôsobu triedenia (pre Array.sort).
 */
function compareCars(a, b, sort) {
    switch (sort) {
        case 'price-asc':
            return Number(a.price) - Number(b.price);
        case 'price-desc':
            return Number(b.price) - Number(a.price);
        case 'year-desc':
            return Number(b.year) - Number(a.year);
        case 'mileage-asc':
            return Number(a.mileage) - Number(b.mileage);
        default:
            // najnovšie: dátum je v tvare 2026-10-02 09:15:00, takže stačí porovnať texty
            return b.created.localeCompare(a.created);
    }
}

/**
 * Text na porovnávanie: malé písmená bez diakritiky (aby „skoda“ našlo aj „Škoda“).
 */
function normalizeText(text) {
    return text.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}

/**
 * Slovenský tvar slova ponuka za spojením „z N“: z 1 ponuky, z 2 ponúk, z 5 ponúk.
 */
function pluralOffers(count) {
    return count === 1 ? 'ponuky' : 'ponúk';
}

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

// Filter ponúk spustíme len na stránke, kde je formulár filtrov aj tabuľka
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('car-filter');
    const table = document.querySelector('.data-table');
    if (form && table) {
        new CarListFilter(form, table);
    }
    if (document.querySelector('.chat')) {
        setInterval(refreshChat, 5000);
    }
});

/** Stiahne konverzáciu zo servera a vymení zoznam správ. */
async function refreshChat() {
    const chat = document.querySelector('.chat');
    if (!chat) {
        return;
    }
    const response = await fetch(chat.dataset.url);

    if (!response.ok) {
        return;
    }

    const html = await response.text();

    const newPage = new DOMParser().parseFromString(html, 'text/html');

    const newChat = newPage.querySelector('.chat');

    if (newChat) {
        chat.innerHTML = newChat.innerHTML;
    }
}