import '@fontsource-variable/plus-jakarta-sans';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Chart = Chart;

const rupiah = (v, short = false) => {
    const n = Number(v) || 0;
    if (short) {
        const a = Math.abs(n), s = n < 0 ? '-' : '';
        if (a >= 1e9) return `${s}Rp ${(a / 1e9).toLocaleString('id-ID', { maximumFractionDigits: 1 })} M`;
        if (a >= 1e6) return `${s}Rp ${(a / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
        if (a >= 1e3) return `${s}Rp ${(a / 1e3).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`;
    }
    return (n < 0 ? '-' : '') + 'Rp ' + Math.abs(Math.round(n)).toLocaleString('id-ID');
};
window.rupiah = rupiah;

const css = (v) => getComputedStyle(document.documentElement).getPropertyValue(v).trim();

function applyChartTheme() {
    Chart.defaults.font.family = "'Plus Jakarta Sans Variable', system-ui, sans-serif";
    Chart.defaults.font.size = 11.5;
    Chart.defaults.color = css('--muted');
    Chart.defaults.borderColor = css('--grid');
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.boxWidth = 8;
    Chart.defaults.plugins.tooltip.backgroundColor = '#0f172a';
    Chart.defaults.plugins.tooltip.padding = 12;
    Chart.defaults.plugins.tooltip.cornerRadius = 10;
    Chart.defaults.plugins.tooltip.titleFont = { weight: '600' };
    Chart.defaults.plugins.tooltip.callbacks.label = (ctx) => {
        const v = ctx.parsed.y ?? ctx.parsed;
        return ` ${ctx.dataset.label || ctx.label}: ${rupiah(typeof v === 'object' ? ctx.raw : v)}`;
    };
}
applyChartTheme();

/** Gradient fill helper */
window.gradient = (ctx, color, alpha = 0.35) => {
    const c = ctx.chart.ctx, area = ctx.chart.chartArea;
    if (!area) return color;
    const g = c.createLinearGradient(0, area.top, 0, area.bottom);
    g.addColorStop(0, color + Math.round(alpha * 255).toString(16).padStart(2, '0'));
    g.addColorStop(1, color + '00');
    return g;
};

window.moneyAxis = { ticks: { callback: (v) => rupiah(v, true) }, grid: { color: () => css('--grid') }, border: { display: false } };

/** Alpine: register a chart that re-renders on theme change */
window.makeChart = (el, configFn) => {
    let chart = new Chart(el, configFn());
    window.addEventListener('theme-changed', () => { applyChartTheme(); chart.destroy(); chart = new Chart(el, configFn()); });
    return chart;
};

Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try { localStorage.setItem('theme', this.dark ? 'dark' : 'light'); } catch (e) {}
        window.dispatchEvent(new Event('theme-changed'));
    },
});

/** Format input nominal ribuan */
Alpine.data('moneyInput', (initial = '') => ({
    raw: initial ? String(Math.round(Number(initial))) : '',
    get display() { return this.raw ? Number(this.raw).toLocaleString('id-ID') : ''; },
    set display(v) { this.raw = String(v).replace(/[^\d]/g, ''); },
}));

/** Markdown sangat ringan untuk jawaban AI */
window.miniMd = (t) => {
    const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const inline = (s) => esc(s).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>').replace(/\*(.+?)\*/g, '<em>$1</em>');
    const lines = t.split('\n');
    let html = '', list = null;
    for (const line of lines) {
        const ul = line.match(/^\s*[-•]\s+(.*)/), ol = line.match(/^\s*\d+\.\s+(.*)/);
        if (ul || ol) {
            const type = ul ? 'ul' : 'ol';
            if (list !== type) { if (list) html += `</${list}>`; html += `<${type}>`; list = type; }
            html += `<li>${inline((ul || ol)[1])}</li>`;
        } else {
            if (list) { html += `</${list}>`; list = null; }
            if (line.trim()) html += `<p>${inline(line)}</p>`;
        }
    }
    if (list) html += `</${list}>`;
    return html;
};

Alpine.data('assistantChat', (askUrl, suggestions = []) => ({
    messages: [],
    input: '',
    loading: false,
    suggestions,
    async send(q) {
        const question = (q ?? this.input).trim();
        if (!question || this.loading) return;
        this.input = '';
        this.messages.push({ role: 'user', content: question });
        this.loading = true;
        this.$nextTick(() => this.scroll());
        try {
            const res = await fetch(askUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ question, history: this.messages.slice(-7, -1) }),
            });
            const data = await res.json();
            this.messages.push({ role: 'assistant', content: data.answer || 'Maaf, terjadi kesalahan.', engine: data.engine });
        } catch (e) {
            this.messages.push({ role: 'assistant', content: 'Koneksi gagal. Coba lagi.' });
        }
        this.loading = false;
        this.$nextTick(() => this.scroll());
    },
    scroll() { const el = this.$refs.log; if (el) el.scrollTop = el.scrollHeight; },
}));

Alpine.data('receiptScanner', (cfg) => ({
    step: 'upload', // upload, processing, review
    preview: null,
    progress: 0,
    status: '',
    error: '',
    engine: '',
    stored: '',
    ocrText: '',
    form: { description: '', amount: '', date: new Date().toISOString().slice(0, 10), category_id: '', payment_method: 'cash', account_id: cfg.defaultAccount, notes: '' },
    items: [],
    drag: false,
    async handle(file) {
        if (!file) return;
        if (!file.type.startsWith('image/')) { this.error = 'File harus berupa gambar (JPG/PNG/WebP).'; return; }
        this.error = '';
        this.preview = URL.createObjectURL(file);
        this.step = 'processing';
        this.progress = 5;
        this.status = 'Mengunggah struk…';
        const fd = new FormData();
        fd.append('receipt', file);
        try {
            const up = await fetch(cfg.uploadUrl, { method: 'POST', body: fd, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': cfg.csrf } });
            if (!up.ok) throw new Error((await up.json()).message || 'Upload gagal');
            const data = await up.json();
            this.stored = data.stored;
            if (data.result) { this.fill(data.result); return; }

            this.status = 'Memuat mesin OCR…';
            this.progress = 15;
            const { createWorker } = await import('tesseract.js');
            const base = window.location.origin + '/vendor/tesseract';
            const worker = await createWorker(['ind', 'eng'], 1, {
                workerPath: base + '/worker.min.js',
                corePath: base + '/core',
                langPath: base + '/lang',
                logger: (m) => {
                    if (m.status === 'recognizing text') { this.status = 'Membaca teks struk…'; this.progress = 30 + Math.round(m.progress * 65); }
                    else if (m.status) { this.status = 'Menyiapkan OCR (' + m.status + ')…'; }
                },
            });
            const { data: { text } } = await worker.recognize(file);
            await worker.terminate();
            this.ocrText = text;
            this.status = 'Menganalisis hasil…';
            this.progress = 97;
            const pr = await fetch(cfg.parseUrl, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': cfg.csrf }, body: JSON.stringify({ text }) });
            this.fill((await pr.json()).result);
        } catch (e) {
            console.error(e);
            this.error = 'Gagal memproses struk: ' + e.message + '. Anda tetap bisa mengisi data secara manual.';
            this.step = 'review';
        }
    },
    fill(r) {
        this.engine = r.engine;
        this.form.description = r.merchant ? 'Belanja ' + r.merchant : 'Belanja';
        this.form.amount = r.total ? String(Math.round(r.total)) : '';
        this.form.date = r.date || this.form.date;
        this.form.category_id = r.category_id ? String(r.category_id) : '';
        this.form.payment_method = r.payment_method || 'cash';
        this.items = r.items || [];
        this.form.notes = this.items.length ? this.items.map((i) => `${i.qty > 1 ? i.qty + '× ' : ''}${i.name} — ${rupiah(i.price)}`).join('\n') : '';
        this.progress = 100;
        this.step = 'review';
    },
    reset() { this.step = 'upload'; this.preview = null; this.items = []; this.error = ''; this.stored = ''; this.ocrText = ''; },
}));

window.Alpine = Alpine;
Alpine.start();
