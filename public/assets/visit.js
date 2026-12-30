(() => {
    const form = document.getElementById('visit-form');
    const items = document.getElementById('items');
    const medicines = document.getElementById('medicines');
    const patient = document.getElementById('patient');
    const teethInputs = document.getElementById('teeth-inputs');
    const rupees = (amount) => '₹' + amount.toLocaleString('en-IN');
    const number = (input) => Number(input.value) || 0;
    let nextIndex = 1000;

    const addRow = (body, templateId) => {
        const html = document.getElementById(templateId).innerHTML.replaceAll('__INDEX__', nextIndex++);
        body.insertAdjacentHTML('beforeend', html);
        return body.lastElementChild;
    };

    const showNote = (id, label, text) => {
        const note = document.getElementById(id);
        note.hidden = !text;
        note.textContent = text ? `${label}: ${text}` : '';
    };

    const refresh = () => {
        const subtotal = [...items.querySelectorAll('[data-item]')].reduce(
            (sum, row) => sum + number(row.querySelector('[data-qty]')) * number(row.querySelector('[data-rate]')), 0);
        const total = subtotal - number(form.elements.discount);
        const paidInput = form.elements.paid;
        const paid = paidInput.value !== '' ? number(paidInput) : (form.elements.mode.value === 'Pay later' ? 0 : total);
        const amounts = { subtotal, total, paid, due: total - paid };

        for (const [key, amount] of Object.entries(amounts)) {
            form.querySelector(`[data-total="${key}"]`).textContent = rupees(amount);
        }

        const chosen = patient.selectedOptions[0];
        showNote('allergies', 'Allergies', chosen?.dataset.allergies);
        showNote('conditions', 'Medical conditions', chosen?.dataset.conditions);

        const names = [...medicines.querySelectorAll('[name$="[medicine]"]')].map((input) => input.value).filter(Boolean);
        const review = {
            patient: patient.value ? chosen.textContent : '—',
            diagnosis: form.elements.diagnosis.value || '—',
            medicines: names.join(', ') || '—',
            bill: `${rupees(total)} · paid ${rupees(paid)} · due ${rupees(total - paid)}`,
        };

        for (const [key, text] of Object.entries(review)) {
            form.querySelector(`[data-review="${key}"]`).textContent = text;
        }
    };

    const syncTeeth = () => {
        teethInputs.replaceChildren(...[...form.querySelectorAll('.tooth.on')].map((tooth) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'teeth[]';
            input.value = tooth.dataset.tooth;
            return input;
        }));
    };

    form.addEventListener('click', (event) => {
        const tooth = event.target.closest('[data-tooth]');

        if (tooth) {
            tooth.setAttribute('aria-pressed', tooth.classList.toggle('on'));
            syncTeeth();
        }

        if (event.target.closest('[data-remove]')) {
            event.target.closest('tr').remove();
            refresh();
        }
    });

    document.getElementById('add-item').addEventListener('click', () => {
        addRow(items, 'item-template').querySelector('input').focus();
        refresh();
    });

    document.getElementById('add-medicine').addEventListener('change', (event) => {
        const choice = event.target.selectedOptions[0];

        if (choice.value) {
            const row = addRow(medicines, 'medicine-template');

            for (const column of ['medicine', 'dose', 'frequency', 'duration']) {
                row.querySelector(`[name$="[${column}]"]`).value = choice.dataset[column];
            }
        }

        event.target.value = '';
        refresh();
    });

    // Picking a treatment from the catalog fills in its price.
    items.addEventListener('change', (event) => {
        if (event.target.matches('[list="treatments"]')) {
            const match = [...document.querySelectorAll('#treatments option')].find((option) => option.value === event.target.value);

            if (match) {
                event.target.closest('tr').querySelector('[data-rate]').value = match.dataset.price;
                refresh();
            }
        }
    });

    form.addEventListener('input', refresh);
    form.addEventListener('submit', () => {
        document.getElementById('save-visit').disabled = true;
    });
    window.addEventListener('pageshow', () => {
        document.getElementById('save-visit').disabled = false;
        syncTeeth();
        refresh();
    });
})();
