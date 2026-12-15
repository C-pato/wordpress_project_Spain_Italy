// Calls module: student/teacher and open/past filters
(function () {
    'use strict';

    // Only run on pages that contain the calls list
    var root = document.querySelector('[data-erasmus-calls]');
    if (!root) {
        return;
    }

    var buttons = root.querySelectorAll('.erasmus-calls__filter');
    var cards = root.querySelectorAll('.erasmus-call-card');
    var empty = root.querySelector('.erasmus-calls__empty');

    // Current filters (same as the buttons that start active)
    var state = { audience: 'student', status: 'open' };

    function applyFilters() {
        var visible = 0;

        cards.forEach(function (card) {
            var show =
                card.dataset.audience === state.audience &&
                card.dataset.status === state.status;
            card.hidden = !show;
            if (show) {
                visible++;
            }
        });

        if (empty) {
            empty.hidden = visible > 0;
        }
    }

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            var group = button.dataset.filter;
            state[group] = button.dataset.value;

            // Update the buttons of the same group
            buttons.forEach(function (other) {
                if (other.dataset.filter === group) {
                    var active = other === button;
                    other.classList.toggle('is-active', active);
                    other.setAttribute('aria-pressed', active ? 'true' : 'false');
                }
            });

            applyFilters();
        });
    });

    applyFilters();
})();