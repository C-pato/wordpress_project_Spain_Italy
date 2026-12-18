// Filter student and teacher calls by status (Open/Past) and sort them by publication date or deadline.
// Automatically move expired calls to Past and update results without reloading the page.

(() => {
    // Each list item can supply data-published and data-deadline.
    // Use YYYY-MM-DD or an exact time such as 2027-03-13T12:00:00+01:00.
    const schoolDate = new Intl.DateTimeFormat('sv-SE', {
        timeZone: 'Europe/Rome', year: 'numeric', month: '2-digit', day: '2-digit'
    });

    function readDate(value, deadline) {
        if (!value || !/^\d{4}-\d{2}-\d{2}(T\d{2}:\d{2}(:\d{2})?(Z|[+-]\d{2}:\d{2}))?$/.test(value)) return null;
        const day = value.slice(0, 10);
        const date = new Date(day);
        if (isNaN(date.getTime()) || date.toISOString().slice(0, 10) !== day) return null;
        if (value.length > 10) {
            const time = Date.parse(value);
            return Number.isFinite(time) ? time : null;
        }
        // Find local midnight in Rome, including daylight saving changes.
        // Date-only deadlines stay open through the entire selected day.
        const midnight = date.getTime() + (deadline ? 86400000 : 0);
        const target = new Date(midnight).toISOString().slice(0, 10);
        const early = midnight - 7200000;
        return schoolDate.format(early) === target ? early : midnight - 3600000;
    }

    function sortCards(list, order) {
        const byDeadline = order === 'deadline' || order === 'latest';
        const descending = order === 'newest' || order === 'latest';
        const items = Array.from(list.children, card => ({
            card,
            time: byDeadline ? readDate(card.dataset.deadline, true) : readDate(card.dataset.published, false)
        }));
        items.sort((a, b) => {
            if (a.time === null || b.time === null) return Number(a.time === null) - Number(b.time === null);
            return descending ? b.time - a.time : a.time - b.time;
        });
        items.forEach(({card}, index) => {
            if (card !== list.children[index]) list.insertBefore(card, list.children[index]);
        });
    }

    function setup(page) {
        const grid = page.querySelector('.erasmus-calls__grid');
        if ((!grid && !page.querySelector('.erasmus-calls__section')) || page.dataset.callsReady) return;
        page.dataset.callsReady = 'true';
        const filters = page.querySelector('.erasmus-calls__filters') || document.createElement('div');
        filters.className = 'erasmus-calls__filters';
        if (!filters.parentElement) page.prepend(filters);
        Object.assign(filters.style, {display:'flex', alignItems:'center', flexWrap:'wrap', gap:'16px'});
        const empty = page.querySelector('.erasmus-calls__empty') || document.createElement('p');
        if (!empty.parentElement) {
            empty.className = 'erasmus-calls__empty';
            empty.setAttribute('role', 'status');
            empty.textContent = 'There are no calls in this category.';
            page.append(empty);
        }

        // Reuse the WordPress buttons. Build them only for the bare section template.
        function buttons(key, choices) {
            let items = [...filters.querySelectorAll('button[data-filter="' + key + '"]')];
            if (!items.length) {
                const group = document.createElement('div');
                group.className = 'erasmus-calls__group';
                group.style.cssText = 'display:flex;flex-wrap:wrap;gap:8px';
                for (const [value, text] of Object.entries(choices)) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'erasmus-calls__filter';
                    button.dataset.filter = key;
                    button.dataset.value = value;
                    button.textContent = text;
                    group.append(button);
                    items.push(button);
                }
                filters.append(group);
            }
            const state = {};
            function choose(selected) {
                state.value = selected.dataset.value;
                for (const item of items) {
                    const active = item === selected;
                    item.setAttribute('aria-pressed', String(active));
                    item.classList.toggle('is-active', active);
                    if (!grid) item.style.cssText = 'border:2px solid #123eed;border-radius:30px;padding:8px 18px;font-weight:600;cursor:pointer;' +
                        (active ? 'background:#123eed;color:white' : 'background:white;color:#123eed');
                }
            }
            choose(items.find(item => item.getAttribute('aria-pressed') === 'true') || items[0]);
            items.forEach(item => item.addEventListener('click', () => {
                choose(item);
                filterCalls();
            }));
            return state;
        }
        const audience = buttons('audience', {student:'Student calls', teacher:'Teacher calls'});
        const status = buttons('status', {open:'Open calls', past:'Past calls'});
        const sort = document.createElement('select');
        sort.setAttribute('aria-label', 'Sort calls by date');
        sort.style.cssText = 'margin-inline-start:auto;width:auto;max-width:100%;border:2px solid #123eed;border-radius:30px;background-color:white;color:#123eed;padding:6px 32px 6px 14px;font:inherit;font-weight:600;cursor:pointer';
        sort.add(new Option('Newest first', 'newest'));
        sort.add(new Option('Oldest first', 'oldest'));
        sort.add(new Option('Earliest deadline', 'deadline'));
        sort.add(new Option('Latest deadline', 'latest'));
        filters.append(sort);
        let timer;
        const observer = new MutationObserver(filterCalls);
        function filterCalls() {
            observer.disconnect();
            clearTimeout(timer);
            const now = Date.now();
            let nextExpiry = Infinity;
            let count = 0;
            if (grid) {
                for (const card of grid.children) {
                    const deadline = readDate(card.dataset.deadline, true);
                    let category = card.dataset.status;
                    if (deadline !== null) {
                        category = deadline <= now ? 'past' : 'open';
                        if (deadline > now) nextExpiry = Math.min(nextExpiry, deadline);
                    }
                    // Leave cards with unknown metadata to the site's own filter.
                    if (card.dataset.audience && category) {
                        card.hidden = card.dataset.audience !== audience.value || category !== status.value;
                    }
                    if (!card.hidden) count++;
                }
                sortCards(grid, sort.value);
            }
            page.querySelectorAll('.erasmus-calls__section').forEach(section => {
                section.hidden = section.dataset.audience !== audience.value;
                const lists = {};
                section.querySelectorAll('.erasmus-calls__status').forEach(group => {
                    group.hidden = section.hidden || group.dataset.status !== status.value;
                    lists[group.dataset.status] = group.querySelector('.erasmus-calls__list');
                });
                if (!lists.open || !lists.past) return;

                // Keep undated cards in the group chosen by WordPress.
                const cards = [...lists.open.children, ...lists.past.children];
                for (const card of cards) {
                    const deadline = readDate(card.dataset.deadline, true);
                    if (deadline === null) continue;
                    const destination = deadline <= now ? lists.past : lists.open;
                    if (card.parentElement !== destination) destination.append(card);
                    if (deadline > now) nextExpiry = Math.min(nextExpiry, deadline);
                }
                if (!section.hidden) {
                    const selected = lists[status.value];
                    sortCards(selected, sort.value);
                    count += selected.children.length;
                }
            });
            empty.hidden = count > 0;
            if (Number.isFinite(nextExpiry)) {
                timer = setTimeout(filterCalls, Math.min(nextExpiry - now, 86400000));
            }
            observer.observe(page, { childList: true, subtree: true, attributes: true,
                attributeFilter: ['data-deadline', 'data-published', 'data-status', 'data-audience'] });
        }
        filters.addEventListener('change', filterCalls);
        document.addEventListener('visibilitychange', filterCalls);
        filterCalls();
    }

    function start() {
        document.querySelectorAll('.erasmus-calls').forEach(setup);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, {once: true});
    } else start();
})();
