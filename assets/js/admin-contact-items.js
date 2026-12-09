(function () {
    'use strict';

    document.addEventListener('click', function (event) {
        const addButton = event.target.closest('[data-contact-add]');
        if (addButton) {
            const repeater = addButton.closest('.stories-contact-repeater');
            const template = repeater.querySelector('[data-contact-template]');
            const rows = repeater.querySelector('[data-contact-items]');
            const index = repeater.dataset.nextIndex;
            const fragment = template.content.cloneNode(true);

            fragment.querySelectorAll('[id], [for], [name]').forEach(function (element) {
                ['id', 'for', 'name'].forEach(function (attribute) {
                    if (element.hasAttribute(attribute)) {
                        element.setAttribute(attribute, element.getAttribute(attribute).split('__INDEX__').join(index));
                    }
                });
            });

            rows.append(fragment);
            repeater.dataset.nextIndex = String(Number(index) + 1);
            const newRow = rows.lastElementChild;
            if (newRow) {
                const firstField = newRow.querySelector('select');
                if (firstField) firstField.focus();
            }
            return;
        }

        const removeButton = event.target.closest('[data-contact-remove]');
        if (removeButton) {
            const row = removeButton.closest('[data-contact-row]');
            if (row) row.remove();
        }
    });
})();
