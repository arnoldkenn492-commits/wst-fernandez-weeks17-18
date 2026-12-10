// DevTools 5-Panel Lab controller (Obsidian Desk & Tech Studio)
class devtoolsLabController {
    constructor(outputId) {
        this.outputEl = document.getElementById(outputId);
    }

    // Fetches live JSON from api-demo.php so Network panel records the request
    async fetchStudioApi() {
        try {
            const response = await fetch('api-demo.php', { headers: { Accept: 'application/json' } });
            const payload = await response.json();
            if (this.outputEl) {
                this.outputEl.textContent = JSON.stringify(payload, null, 2);
            }
            console.info('[ObsidianLab] Loaded api-demo.php:', payload);
        } catch (err) {
            console.error('[ObsidianLab] Network fetch failed:', err);
        }
    }

    // Emits a structured demo error for Console panel inspection
    logDemoError() {
        console.warn('[ObsidianLab] Simulated diagnostic warning triggered by user.');
        console.error(new Error('Demo stack trace for Console panel verification'));
    }

    // Computes a sample quote with local variables visible in Sources breakpoints
    inspectQuoteScope() {
        const unitPrice = 1890;
        const quantity = 5;
        const subtotal = unitPrice * quantity;
        const discount = quantity >= 5 ? subtotal * 0.10 : 0;
        const finalTotal = subtotal - discount;
        console.table([{ unitPrice, quantity, subtotal, discount, finalTotal }]);
        return finalTotal;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const lab = new devtoolsLabController('apiOutput');
    lab.fetchStudioApi();

    document.getElementById('runApiBtn')?.addEventListener('click', () => lab.fetchStudioApi());
    document.getElementById('runErrBtn')?.addEventListener('click', () => lab.logDemoError());
    document.getElementById('runScopeBtn')?.addEventListener('click', () => lab.inspectQuoteScope());
});
