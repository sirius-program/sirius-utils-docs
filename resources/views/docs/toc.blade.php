<nav aria-label="On this page"
    class="order-first self-start rounded-xl border border-(--sir-color-border) p-4 text-sm xl:sticky xl:top-24 xl:order-last xl:max-h-[calc(100dvh-8rem)] xl:overflow-y-auto xl:rounded-none xl:border-0 xl:border-l xl:pl-5">
    <p class="mb-4 font-semibold">On this page</p>
    <p class="mb-2 text-xs text-(--sir-color-muted)">{{ $title }}</p>
    <ul class="grid gap-2">
        @foreach($sections as $id => $label)
            <li>
                <x-sirius::link :href="'#'.$id" class="text-(--sir-color-muted)! hover:text-(--sir-color-text)!">
                    {{ $label }}
                </x-sirius::link>
            </li>
        @endforeach
    </ul>
</nav>
