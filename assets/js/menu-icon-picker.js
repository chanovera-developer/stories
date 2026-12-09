(function () {
    'use strict';

    const pickerConfig = window.storiesMenuIconPicker;
    if (!pickerConfig || !pickerConfig.icons) return;

    function closePicker(grid, restoreFocus) {
        if (!grid || grid.hidden) return;

        grid.hidden = true;
        const toggle = grid.closest('.stories-menu-icon-field').querySelector('.stories-menu-icon-toggle');
        toggle.setAttribute('aria-expanded', 'false');

        if (restoreFocus) {
            toggle.focus();
        }
    }

    function closeOtherPickers(activeGrid) {
        document.querySelectorAll('.stories-menu-icon-grid:not([hidden])').forEach(function (grid) {
            if (grid !== activeGrid) closePicker(grid, false);
        });
    }

    function addOption(grid, key, label, svg, selected) {
        const option = document.createElement('button');
        option.type = 'button';
        option.className = 'stories-menu-icon-option';
        option.dataset.icon = key;
        option.setAttribute('aria-pressed', selected ? 'true' : 'false');

        const preview = document.createElement('span');
        preview.className = 'stories-menu-icon-option-preview';
        preview.setAttribute('aria-hidden', 'true');
        if (svg) preview.innerHTML = svg;

        const text = document.createElement('span');
        text.className = 'stories-menu-icon-option-label';
        text.textContent = label;

        option.append(preview, text);
        grid.append(option);
    }

    function populatePicker(field) {
        const grid = field.querySelector('.stories-menu-icon-grid');
        if (grid.dataset.populated === 'true') return;

        const input = field.querySelector('input[name^="stories_menu_icon["]');
        const selectedIcon = input.value;
        addOption(grid, '', pickerConfig.noIcon, '', !selectedIcon);

        Object.keys(pickerConfig.icons).forEach(function (key) {
            const icon = pickerConfig.icons[key];
            addOption(grid, key, icon.label, icon.svg, selectedIcon === key);
        });

        grid.dataset.populated = 'true';
    }

    document.addEventListener('click', function (event) {
        const toggle = event.target.closest('.stories-menu-icon-toggle');
        if (toggle) {
            const field = toggle.closest('.stories-menu-icon-field');
            const grid = field.querySelector('.stories-menu-icon-grid');

            if (!grid.hidden) {
                closePicker(grid, false);
                return;
            }

            closeOtherPickers(grid);
            populatePicker(field);
            grid.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');

            const selectedOption = grid.querySelector('[aria-pressed="true"]') || grid.querySelector('.stories-menu-icon-option');
            if (selectedOption) selectedOption.focus();
            return;
        }

        const option = event.target.closest('.stories-menu-icon-option');
        if (option) {
            const field = option.closest('.stories-menu-icon-field');
            const grid = field.querySelector('.stories-menu-icon-grid');
            const input = field.querySelector('input[name^="stories_menu_icon["]');
            const preview = field.querySelector('.stories-menu-icon-preview');
            const label = field.querySelector('.stories-menu-icon-label');
            const iconKey = option.dataset.icon;
            const icon = iconKey ? pickerConfig.icons[iconKey] : null;

            input.value = iconKey;
            preview.innerHTML = icon ? icon.svg : '';
            label.textContent = icon ? icon.label : pickerConfig.noIcon;
            grid.querySelectorAll('.stories-menu-icon-option').forEach(function (gridOption) {
                gridOption.setAttribute('aria-pressed', gridOption === option ? 'true' : 'false');
            });
            closePicker(grid, true);
            return;
        }

        if (!event.target.closest('.stories-menu-icon-field')) {
            closeOtherPickers(null);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        const openGrid = document.querySelector('.stories-menu-icon-grid:not([hidden])');
        if (openGrid) {
            event.preventDefault();
            closePicker(openGrid, true);
        }
    });
})();
