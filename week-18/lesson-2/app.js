// Lightweight deferred table filter for Obsidian Desk & Tech Studio (Week 18 Lesson 2)
class directoryFilter {
    constructor(inputId, countId) {
        this.inputEl = document.getElementById(inputId);
        this.countEl = document.getElementById(countId);
        this.rows = Array.from(document.querySelectorAll('.catalogTable tbody tr'));
    }

    init() {
        if (!this.inputEl) return;
        this.inputEl.addEventListener('input', () => this.applyFilter());
    }

    applyFilter() {
        const term = this.inputEl.value.trim().toLowerCase();
        let visible = 0;
        for (const row of this.rows) {
            const match = row.textContent.toLowerCase().includes(term);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        }
        if (this.countEl) {
            this.countEl.textContent = String(visible);
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const filter = new directoryFilter('quickFilter', 'visibleCount');
    filter.init();
});
