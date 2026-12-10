document.addEventListener('DOMContentLoaded', () => {
    const catalog = document.querySelector('[data-project-catalog]');
    if (!catalog) {
        return;
    }

    const controls = catalog.querySelector('[data-project-filters]');
    const search = catalog.querySelector('#project-search');
    const language = catalog.querySelector('#project-technology');
    const category = catalog.querySelector('#project-category');
    const sections = catalog.querySelectorAll('[data-project-section]');
    const featured = catalog.querySelector('[data-project-featured]');
    const github = catalog.querySelector('[data-project-github]');
    const loading = catalog.querySelector('[data-project-loading]');
    const status = catalog.querySelector('[data-project-feed-status]');
    const normalized = (value) => value.trim().toLowerCase();

    function fillOptions(select, heading, values) {
        const previous = select.value;
        const options = new Map();
        for (const value of values) {
            options.set(normalized(value), value);
        }
        const sorted = [...options.values()].sort((a, b) => a.localeCompare(b));
        select.replaceChildren(new Option(heading, ''), ...sorted.map((value) => new Option(value, normalized(value))));
        select.value = options.has(previous) ? previous : '';
    }

    function updateOptions() {
        const cards = [...catalog.querySelectorAll('[data-project-card]')];
        fillOptions(language, 'All technologies', cards.flatMap((card) => JSON.parse(card.dataset.technology)));
        fillOptions(category, 'All categories', cards.map((card) => card.dataset.category));
    }

    function filterProjects() {
        const query = normalized(search.value);
        for (const section of sections) {
            const cards = [...section.querySelectorAll('[data-project-card]')];
            let results = 0;
            for (const card of cards) {
                const technology = JSON.parse(card.dataset.technology).map(normalized);
                const matches = normalized(card.textContent).replace(/\s+/g, ' ').includes(query)
                    && (!language.value || technology.includes(language.value))
                    && (!category.value || normalized(card.dataset.category) === category.value);
                card.hidden = !matches;
                if (matches) {
                    results += 1;
                }
            }
            if (cards.length > 0) {
                const empty = section.querySelector('[data-project-empty]');
                empty.textContent = 'No projects match your search.';
                empty.hidden = results > 0;
            }
        }
    }

    async function loadRepositories() {
        loading.hidden = false;
        github.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(catalog.dataset.githubFeed, { headers: { Accept: 'application/json' } });
            if (!response.ok) {
                throw new Error('Repository feed unavailable');
            }

            const data = await response.json();
            if (typeof data.featured === 'string') {
                featured.innerHTML = data.featured;
            }
            github.innerHTML = data.github;
            if (data.status === 'unavailable') {
                status.textContent = 'GitHub repositories are temporarily unavailable. You can still open the GitHub profile.';
            } else if (!github.querySelector('[data-project-card]')) {
                status.textContent = 'No public repositories are listed in this section.';
            } else if (data.status === 'stale') {
                status.textContent = 'Showing the last available GitHub repository list.';
            }
            status.hidden = status.textContent === '';
            updateOptions();
            filterProjects();
        } catch {
            status.textContent = 'GitHub repositories are temporarily unavailable. You can still open the GitHub profile.';
            status.hidden = false;
        } finally {
            loading.hidden = true;
            github.setAttribute('aria-busy', 'false');
        }
    }

    search.addEventListener('input', filterProjects);
    language.addEventListener('change', filterProjects);
    category.addEventListener('change', filterProjects);
    updateOptions();
    controls.hidden = false;
    loadRepositories();
});
