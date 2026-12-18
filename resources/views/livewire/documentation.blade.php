@use('Diglactic\Breadcrumbs\Breadcrumbs')

<div x-data="{ dark: document.documentElement.classList.contains('dark') }">
    @php($title = $page['title'] ?? 'Dashboard')
    <x-slot:title>{{ $title }}</x-slot:title>

    <aside class="fixed inset-y-0 left-0 hidden w-64 flex-col gap-8 overflow-y-auto border-r border-(--sir-color-border) px-4 py-2.5 lg:flex">
        <a wire:navigate href="{{ route('home') }}" class="flex items-center gap-3 font-semibold">
            <span class="grid size-8 place-items-center rounded-lg bg-(--sir-color-primary) text-(--sir-color-on-primary)">
                <x-sirius::icon name="heroicon-o-cube" />
            </span>
            Sirius Utils
        </a>
        @include('docs.menu')
    </aside>

    <div class="lg:ml-64">
        <header class="sticky top-0 z-10 flex min-h-16 items-center gap-2 border-b border-(--sir-color-border) bg-(--sir-color-surface) px-4 py-2 sm:gap-3 lg:px-8">
            <div class="lg:hidden">
                <x-sirius::button variant="ghost" icon="heroicon-o-bars-3" aria-label="Open menu"
                    data-sir-dialog-open="docs-menu" aria-haspopup="dialog" aria-controls="docs-menu" />
            </div>
            <div class="mr-auto min-w-0">
                <p class="font-semibold">{{ $title }}</p>
                {{ Breadcrumbs::view('docs.breadcrumbs') }}
            </div>
            @include('docs.theme')
            <div class="hidden sm:block">
                <x-sirius::button as="a" wire:navigate :href="route('docs', 'introduction')" variant="outline" size="sm">
                    Guide
                </x-sirius::button>
            </div>
        </header>

        <main id="docs-top" tabindex="-1" class="mx-auto max-w-[84rem] scroll-mt-16 px-5 pt-10 pb-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 xl:grid-cols-[minmax(0,1fr)_12rem] xl:gap-10">
                <article class="mx-auto w-full min-w-0 max-w-4xl space-y-7 [&_[id]]:scroll-mt-24">
                    <div>
                        <h1 class="mb-2 text-3xl font-semibold">{{ $title }}</h1>
                        <p>{{ $page['description'] ?? 'Welcome to the Sirius Utils documentation.' }}</p>
                    </div>
                    @if($page)
                        @include('docs.article')
                    @else
                        <x-sirius::card id="intro">
                            <x-slot:header><h2 class="text-lg font-semibold">{{ $sections['intro'] }}</h2></x-slot:header>
                            <p class="mb-4">Explore common Laravel tasks with practical examples you can run in Tinker.</p>
                            <x-sirius::link wire:navigate :href="route('docs', 'introduction')">Read the introduction</x-sirius::link>
                        </x-sirius::card>
                    @endif
                </article>
                @include('docs.toc')
            </div>
            @include('docs.footer')
        </main>
    </div>

    <x-sirius::slideover id="docs-menu" header="Sirius Utils" side="left" size="sm">
        @include('docs.menu')
    </x-sirius::slideover>
</div>



