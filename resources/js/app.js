import Alpine from 'alpinejs';

const FRACTIONS = [[0, ''], [0.25, '¼'], [0.33, '⅓'], [0.5, '½'], [0.67, '⅔'], [0.75, '¾'], [1, '']];
const METRIC = /^(g|kg|ml|l)\b/;
const STOP = /^((de|em|com|sem|a|para)$|\()/;

function formatAmount(value, text) {
    if (METRIC.test(text)) {
        return String(value >= 20 ? Math.round(value / 5) * 5 : Math.round(value * 10) / 10).replace('.', ',');
    }
    const whole = Math.floor(value + 0.001);
    const [near, symbol] = FRACTIONS.reduce((best, f) => (Math.abs(f[0] - (value - whole)) < Math.abs(best[0] - (value - whole)) ? f : best));
    const total = near === 1 ? whole + 1 : whole;
    return [total || (symbol ? '' : '¼'), symbol].filter(Boolean).join(' ');
}

function inflect(word, plural) {
    const [head, ...tail] = word.split('-');
    const isPlural = /s$/.test(head) && head !== 'gás';
    let next = head;
    if (plural && !isPlural) {
        next = /ão$/.test(head) ? head.replace(/ão$/, 'ões') : head + (/[rz]$/.test(head) ? 'es' : 's');
    } else if (!plural && isPlural) {
        next = /ões$/.test(head) ? head.replace(/ões$/, 'ão') : head.replace(/([rz])es$/, '$1').replace(/s$/, '');
    }
    return [next, ...tail].join('-');
}

/** Ajusta "2 xícaras de arroz" para "1 xícara de arroz" quando a quantidade muda. */
function agree(text, value) {
    if (METRIC.test(text)) return text;
    let open = true;
    return text.split(' ').map((word) => {
        if (STOP.test(word)) open = false;
        return open ? inflect(word, value >= 2) : word;
    }).join(' ');
}

Alpine.data('recipe', (base) => ({
    base,
    servings: base,
    awake: null,
    canStayAwake: 'wakeLock' in navigator,
    line(amount, text) {
        if (amount === null) return text;
        if (this.servings === this.base) return `${formatAmount(amount, text)} ${text}`;
        const value = (amount * this.servings) / this.base;
        return `${formatAmount(value, text)} ${agree(text, value)}`;
    },
    async toggleAwake() {
        if (this.awake) {
            await this.awake.release();
            this.awake = null;
            return;
        }
        try {
            this.awake = await navigator.wakeLock.request('screen');
            this.awake.addEventListener('release', () => { this.awake = null; });
        } catch { this.canStayAwake = false; }
    },
}));

/** Botões de formatação do campo de texto (Markdown). */
Alpine.data('markdown', () => ({
    wrap(before, after, sample) {
        const el = this.$refs.text;
        const { selectionStart: a, selectionEnd: b } = el;
        const chosen = el.value.slice(a, b) || sample;
        el.setRangeText(before + chosen + after, a, b, 'end');
        el.setSelectionRange(a + before.length, a + before.length + chosen.length);
        el.focus();
    },
    prefix(mark) {
        const el = this.$refs.text;
        const start = el.value.lastIndexOf('\n', el.selectionStart - 1) + 1;
        el.setRangeText(mark, start, start, 'end');
        el.focus();
    },
}));

Alpine.start();
