// Tag inputs: type and press Enter, or pick a suggestion. Each tag is submitted as name[].
(() => {
    const exclusive = ['None', 'None known'];

    document.querySelectorAll('[data-tag-input]').forEach((root) => {
        const box = root.querySelector('.tag-input-box');
        const typed = box.querySelector('input[type="text"]');
        const quickButtons = [...root.querySelectorAll('[data-quick]')];
        let tags = JSON.parse(root.dataset.values);

        const render = () => {
            box.querySelectorAll('.tag-input-tag').forEach((tag) => tag.remove());

            tags.forEach((value) => {
                const tag = document.createElement('span');
                tag.className = `tag-input-tag ${root.dataset.tone}`;
                tag.append(value);

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = `${root.dataset.tagInput}[]`;
                hidden.value = value;

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = '×';
                remove.setAttribute('aria-label', `Remove ${value}`);
                remove.addEventListener('click', () => {
                    tags = tags.filter((other) => other !== value);
                    render();
                });

                tag.append(hidden, remove);
                box.insertBefore(tag, typed);
            });

            quickButtons.forEach((button) => {
                button.hidden = tags.includes(button.dataset.quick);
            });
        };

        const add = (text) => {
            const value = text.trim().slice(0, 80);

            if (value && !tags.includes(value)) {
                tags = exclusive.includes(value) ? [value] : [...tags.filter((tag) => !exclusive.includes(tag)), value];
                render();
            }
        };

        const addTyped = () => {
            typed.value.split(',').forEach(add);
            typed.value = '';
        };

        typed.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ',') {
                event.preventDefault();
                addTyped();
            } else if (event.key === 'Backspace' && typed.value === '') {
                tags = tags.slice(0, -1);
                render();
            }
        });
        typed.addEventListener('blur', addTyped);
        typed.form.addEventListener('submit', addTyped);
        quickButtons.forEach((button) => button.addEventListener('click', () => add(button.dataset.quick)));
        render();
    });
})();
