(() => {
    const form = document.getElementById('visit-form');
    const items = document.getElementById('items');
    const medicines = document.getElementById('medicines');
    const teethInputs = document.getElementById('teeth-inputs');
    const saveButton = document.getElementById('save-visit');
    const pages = [...form.querySelectorAll('[data-step]')];
    const stepButtons = [...document.querySelectorAll('[data-go]')].filter((button) => button.classList.contains('step'));
    const allergies = JSON.parse(form.dataset.allergies);
    const allergyMedicines = JSON.parse(form.dataset.allergyMedicines);
    const rupees = (amount) => '₹' + amount.toLocaleString('en-IN');
    const number = (input) => Number(input.value) || 0;
    let nextIndex = 1000;
    let current = 1;

    const firstInvalid = (page) => [...page.querySelectorAll('input, select, textarea')].find((field) => !field.checkValidity());

    const show = (step) => {
        current = step;
        pages.forEach((page) => {
            page.hidden = Number(page.dataset.step) !== step;
        });
        stepButtons.forEach((button) => {
            const buttonStep = Number(button.dataset.go);
            button.classList.toggle('on', buttonStep === step);
            button.classList.toggle('done', buttonStep < step);
            button.querySelector('.n').textContent = buttonStep < step ? '✓' : buttonStep;
        });
        refresh();
    };

    // Moving forward stops at the first step that still has a mistake in it.
    const go = (target) => {
        const blocked = pages.find((page) => Number(page.dataset.step) < target && firstInvalid(page));
        const step = blocked ? Number(blocked.dataset.step) : target;
        show(step);

        if (blocked) {
            firstInvalid(blocked).reportValidity();
        } else {
            window.scrollTo(0, 0);
        }

        return !blocked;
    };

    const addRow = (body, templateId) => {
        const html = document.getElementById(templateId).innerHTML.replaceAll('__INDEX__', nextIndex++);
        body.insertAdjacentHTML('beforeend', html);
        return body.lastElementChild;
    };

    // Matches known ingredients for the allergy, and the allergy's own words in the medicine name.
    const allergiesTo = (medicine) => {
        const name = medicine.toLowerCase();
        const simplify = (text) => text.toLowerCase().replace(/s$/, '');

        return allergies.filter((allergy) => {
            const known = Object.keys(allergyMedicines).find((key) => simplify(key) === simplify(allergy));
            const words = allergy.toLowerCase().split(/[,;/]+/).map((word) => word.trim()).filter((word) => word.length > 3);
            return [...(known ? allergyMedicines[known] : []), ...words].some((word) => name.includes(word));
        });
    };

    const refresh = () => {
        let subtotal = 0;

        items.querySelectorAll('[data-item]').forEach((row) => {
            const amount = number(row.querySelector('[data-qty]')) * number(row.querySelector('[data-rate]'));
            row.querySelector('[data-amount]').textContent = rupees(amount);
            subtotal += amount;
        });

        const total = subtotal - number(form.elements.discount);
        const paidInput = form.elements.paid;
        const paid = paidInput.value !== '' ? number(paidInput) : (form.elements.mode.value === 'Pay later' ? 0 : total);

        for (const [key, amount] of Object.entries({ subtotal, total, paid, due: total - paid })) {
            form.querySelector(`[data-total="${key}"]`).textContent = rupees(amount);
        }

        const prescribed = [...medicines.querySelectorAll('[data-medicine]')].map((row) => {
            const name = row.querySelector('[name$="[medicine]"]').value;
            const matches = allergiesTo(name);
            const warning = row.querySelector('[data-allergy]');
            warning.hidden = matches.length === 0;
            warning.textContent = `Allergy: ${matches.join(', ')}`;
            return { name, matches };
        }).filter(({ name }) => name);

        const conflicts = prescribed.filter(({ matches }) => matches.length);

        document.querySelectorAll('[data-allergy-summary]').forEach((alert) => {
            alert.hidden = conflicts.length === 0;
            alert.textContent = 'Allergy warning: ' + conflicts.map(({ name, matches }) => `${name} (${matches.join(', ')})`).join('; ');
        });

        const review = {
            diagnosis: form.elements.diagnosis.value,
            treatment: form.elements.treatment_done.value,
            teeth: [...form.querySelectorAll('.tooth.on')].map((tooth) => tooth.dataset.tooth).join(', '),
            medicines: prescribed.map(({ name }) => name).join(', '),
            instructions: [...form.querySelectorAll('[name="instructions[]"]:checked')].map((input) => input.value).join('; '),
            bill: `${rupees(total)} · paid ${rupees(paid)} · due ${rupees(total - paid)}`,
        };

        for (const [key, text] of Object.entries(review)) {
            form.querySelector(`[data-review="${key}"]`).textContent = text || '—';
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

    document.addEventListener('click', (event) => {
        const goButton = event.target.closest('[data-go]');
        const tooth = event.target.closest('[data-tooth]');

        if (goButton) {
            go(Number(goButton.dataset.go));
        }

        if (tooth) {
            tooth.setAttribute('aria-pressed', tooth.classList.toggle('on'));
            syncTeeth();
            refresh();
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

    document.getElementById('add-blank-medicine').addEventListener('click', () => {
        addRow(medicines, 'medicine-template').querySelector('input').focus();
        refresh();
    });

    document.getElementById('add-medicine').addEventListener('change', (event) => {
        const choice = event.target.selectedOptions[0];

        if (choice.value) {
            const row = addRow(medicines, 'medicine-template');

            for (const column of ['medicine', 'dose', 'frequency', 'duration', 'timing']) {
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

            if (match?.dataset.price) {
                event.target.closest('tr').querySelector('[data-rate]').value = match.dataset.price;
                refresh();
            }
        }
    });

    form.addEventListener('input', refresh);

    // Enter should not save a half-finished visit.
    form.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && event.target.matches('input')) {
            event.preventDefault();
        }
    });

    form.addEventListener('submit', (event) => {
        if (current !== 5 || !go(5)) {
            event.preventDefault();
            return;
        }

        saveButton.disabled = true;
    });

    window.addEventListener('pageshow', () => {
        saveButton.disabled = false;
        syncTeeth();
        refresh();
    });

    form.noValidate = true;
    show(Number(form.dataset.startStep));
})();
