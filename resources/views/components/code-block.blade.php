@props(['text', 'language' => 'php', 'prompt' => null])

<div data-code-block @class([
    'flex min-w-0 items-start gap-2' => $prompt !== null,
    'overflow-hidden rounded-(--sir-radius) border border-(--sir-color-border) bg-slate-50 dark:bg-[#101a2b]' => $prompt === null,
])>
    @if($prompt !== null)
        <span aria-hidden="true" class="pt-1 text-(--sir-color-primary)">{{ $prompt }}</span>
    @endif
    <div @class([
        'flex items-center justify-between border-b border-(--sir-color-border) bg-slate-100 py-1 pr-2 pl-4 dark:bg-white/5' => $prompt === null,
        'order-last shrink-0' => $prompt !== null,
    ])>
        @if($prompt === null)
            <span class="font-mono text-xs font-semibold text-(--sir-color-muted)">{{ $language === 'php' ? 'PHP' : 'Shell' }}</span>
        @endif
        <x-sirius::button data-copy-code variant="ghost" size="sm" aria-label="Copy code" title="Copy code">
            <span data-copy-icon><x-sirius::icon name="heroicon-o-clipboard-document" size="sm"/></span>
            <span data-copied-icon hidden class="text-emerald-700 dark:text-emerald-300"><x-sirius::icon name="heroicon-o-check" size="sm"/></span>
            <span data-copy-label @class(['sr-only' => $prompt !== null])>Copy</span>
        </x-sirius::button>
        <span role="status" class="sr-only" data-copy-status></span>
    </div>
    <pre @class([
        'min-w-0 font-mono',
        'overflow-x-auto p-4 text-sm leading-6' => $prompt === null,
        'grow whitespace-pre-wrap pt-1 [overflow-wrap:anywhere]' => $prompt !== null,
    ])><x-sirius::code block :text="$text" :data-language="$language"/></pre>
</div>
