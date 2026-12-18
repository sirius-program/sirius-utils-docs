<div id="docs-top" x-data="{ dark: document.documentElement.classList.contains('dark') }">
    <x-slot:title>Laravel helpers</x-slot:title>
    <header class="border-b border-(--sir-color-border)">
        <div class="mx-auto flex min-h-20 max-w-[1228px] items-center justify-between px-5 sm:px-6">
            <a wire:navigate href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-xl bg-(--sir-color-primary) text-(--sir-color-on-primary)">
                    <x-sirius::icon name="heroicon-o-square-3-stack-3d" size="lg"/>
                </span>
                <span class="text-xl tracking-tight">Sirius <strong>Utils</strong>
                    <small class="block text-[10px] font-semibold tracking-[.2em]">FOR LARAVEL PHP</small>
                </span>
            </a>
            <nav aria-label="Main navigation" class="flex items-center gap-2 text-sm font-semibold sm:gap-7">
                <a class="hover:text-(--sir-color-primary)" href="{{ route('dashboard') }}" wire:navigate aria-label="Documentation"><span class="sm:hidden">Docs</span><span class="hidden sm:inline">Documentation</span></a>
                <a class="hidden items-center gap-1 hover:text-(--sir-color-primary) sm:flex" href="https://github.com/sirius-program">
                    GitHub <x-sirius::icon name="heroicon-o-arrow-up-right" size="sm"/>
                </a>
                <div class="border-(--sir-color-border) sm:border-l sm:pl-3">
                    @include('docs.theme', ['showLabel' => true])
                </div>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-[1228px] px-5 pb-8 sm:px-6">
        <section class="grid items-center gap-12 py-14 lg:grid-cols-2 lg:gap-[8%] lg:pt-28 lg:pb-22">
            <div>
                <h1 class="text-[clamp(2.4rem,5vw,4.25rem)] leading-[1.06] font-bold tracking-[-.06em]">
                    Laravel helpers.<br><span class="text-(--sir-color-primary)">Less repetition.</span>
                </h1>
                <p class="mt-7 max-w-lg text-lg leading-[1.7]">
                    Explore common Laravel tasks with Sirius Utils. Try the examples in Tinker to work with text, read nested arrays, and format numbers.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-sirius::button as="a" wire:navigate :href="route('docs', 'introduction')" variant="primary" size="lg">
                        Get started <x-sirius::icon name="heroicon-o-arrow-right" size="sm"/>
                    </x-sirius::button>
                    <x-sirius::button as="a" href="#example" variant="outline" size="lg">View examples</x-sirius::button>
                </div>
                <p class="mt-5 text-xs">Sirius Utils is in development. These examples use built-in PHP and Laravel features.</p>
                <p class="mt-8 flex items-center gap-4 text-xs font-semibold">
                    PHP <span aria-hidden="true">·</span> Laravel <span aria-hidden="true">·</span> Livewire
                </p>
            </div>

            <x-sirius::card id="terminal" class="overflow-hidden bg-blue-50 shadow-xl shadow-blue-950/10 dark:bg-[#121d31] dark:text-blue-100"
                header-class="flex justify-between bg-blue-100/50 dark:bg-white/4 font-mono text-[11px] text-(--sir-color-muted)"
                body-class="p-5 sm:p-6 font-mono text-xs leading-[22px] [overflow-wrap:anywhere]">
                <x-slot:header>
                    <span aria-hidden="true" class="tracking-widest opacity-60">● ● ●</span>
                    <span>your-laravel-app</span><span>zsh</span>
                </x-slot:header>
                <p class="text-(--sir-color-muted)"># Start Laravel Tinker</p>
                <p class="mt-2 font-semibold"><span class="text-(--sir-color-primary)">$</span> php artisan tinker</p>
                @foreach(['string', 'number'] as $key)
                    <div class="mt-5 border-t border-(--sir-color-border) pt-4">
                        <p class="text-(--sir-color-muted)"># {{ $helpers[$key]['body'] }}</p>
                        <p class="my-1"><span class="text-(--sir-color-primary)">&gt;</span> {{ $helpers[$key]['code'] }}</p>
                        <p class="text-emerald-700 dark:text-emerald-300">= "{{ $helpers[$key]['result'] }}"</p>
                    </div>
                @endforeach
                <p aria-hidden="true" class="mt-5 text-(--sir-color-primary)">&gt; ▊</p>
            </x-sirius::card>
        </section>

        <section id="example" class="border-t border-(--sir-color-border) pt-12 pb-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="font-mono text-[11px] font-semibold tracking-widest text-(--sir-color-primary) uppercase">Examples</p>
                <h2 class="text-2xl font-semibold tracking-tight">Three everyday Laravel tasks</h2>
            </div>
            <div class="mt-9 grid gap-8 md:grid-cols-3 md:gap-0 md:divide-x md:divide-(--sir-color-border)">
                @foreach(['string', 'array', 'number'] as $key)
                    <article class="md:px-8 md:first:pl-0 md:last:pr-0">
                        <p class="font-mono text-[11px] tracking-widest uppercase">0{{ $loop->iteration }} / {{ $helpers[$key]['title'] }}</p>
                        <h3 class="mt-4 text-lg font-semibold">{{ $helpers[$key]['body'] }}</h3>
                        <p class="mt-3 mb-5 text-(--sir-color-muted)">{{ $helpers[$key]['description'] }}</p>
                        <x-sirius::link wire:navigate :href="route('docs', $key)">View {{ $helpers[$key]['title'] }} example →</x-sirius::link>
                    </article>
                @endforeach
            </div>
        </section>
        @include('docs.footer')
    </main>
</div>


