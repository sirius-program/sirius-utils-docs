const patterns = {
    php: /(?<comment>\/\/[^\n]*|\/\*[\s\S]*?\*\/|#[^\n]*)|(?<string>'(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*")|(?<variable>\$[\w]+)|(?<keyword>\b(?:use|as|new|return|fn|function|try|catch|throw|echo|true|false|null)\b)|(?<number>\b\d+(?:\.\d+)?\b)|(?<call>\b\w+(?=\s*\())|(?<type>\b[A-Z]\w*)|(?<operator>->|::|=>|[=+*])/g,
    shell: /(?<comment>#[^\n]*)|(?<string>'[^']*'|"[^"]*")|(?<keyword>^\s*[\w-]+)|(?<variable>--[\w-]+)|(?<call>\b(?:artisan|install|show|vendor:publish|tinker)\b)/gm,
};

const colors = {
    comment: 'text-slate-600 dark:text-slate-400 italic',
    string: 'text-emerald-800 dark:text-emerald-300',
    variable: 'text-blue-800 dark:text-sky-300',
    keyword: 'text-purple-800 dark:text-purple-300',
    number: 'text-orange-800 dark:text-orange-300',
    call: 'text-indigo-700 dark:text-indigo-300',
    type: 'text-teal-800 dark:text-teal-300',
    operator: 'text-rose-700 dark:text-rose-300',
};

function resetButton(button) {
    button.querySelector('[data-copy-icon]').hidden = false;
    button.querySelector('[data-copied-icon]').hidden = true;
    button.querySelector('[data-copy-label]').textContent = 'Copy';
    button.closest('[data-code-block]').querySelector('[data-copy-status]').textContent = '';
    button.disabled = false;
}

function prepareExamples() {
    // Livewire may restore a cached page while a copy confirmation was visible.
    document.querySelectorAll('[data-copy-code]:disabled').forEach(resetButton);
    for (const code of document.querySelectorAll('[data-code-block] code[data-language]')) {
        const pattern = patterns[code.dataset.language];
        if (!pattern || code.childElementCount) continue;

        const source = code.textContent;
        const content = document.createDocumentFragment();
        let offset = 0;
        for (const token of source.matchAll(pattern)) {
            const kind = Object.keys(token.groups).find(key => token.groups[key] !== undefined);
            const span = document.createElement('span');
            span.className = colors[kind];
            span.textContent = token[0];
            content.append(source.slice(offset, token.index), span);
            offset = token.index + token[0].length;
        }
        content.append(source.slice(offset));
        code.replaceChildren(content);
    }
}

async function copySource(code) {
    if (navigator.clipboard?.writeText) {
        try {
            await navigator.clipboard.writeText(code.textContent);
            return true;
        } catch {
            // Fall back to a selectable range when clipboard permission is denied.
        }
    }

    const selection = window.getSelection();
    if (!selection) return false;
    const range = document.createRange();
    range.selectNodeContents(code);
    selection.removeAllRanges();
    selection.addRange(range);
    try {
        // Local HTTP sites may lack the asynchronous Clipboard API.
        if (document.execCommand('copy')) {
            selection.removeAllRanges();
            return true;
        }
    } catch {
        // Keep the source selected for manual copying.
    }
    return false;
}

document.addEventListener('click', async event => {
    const button = event.target.closest('[data-copy-code]');
    if (!button || button.disabled) return;

    const block = button.closest('[data-code-block]');
    const label = button.querySelector('[data-copy-label]');
    const status = block.querySelector('[data-copy-status]');
    button.disabled = true;
    const copied = await copySource(block.querySelector('code'));
    button.querySelector('[data-copy-icon]').hidden = copied;
    button.querySelector('[data-copied-icon]').hidden = !copied;
    label.textContent = copied ? 'Copied!' : 'Press Ctrl/Cmd+C';
    status.textContent = copied ? 'Code copied to clipboard.' : 'Code selected. Copy it manually.';
    setTimeout(() => resetButton(button), 1800);
});

prepareExamples();
document.addEventListener('livewire:navigated', prepareExamples);
