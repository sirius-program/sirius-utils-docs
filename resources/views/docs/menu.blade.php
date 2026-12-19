<x-sirius::menu label="Documentation">
    @foreach($groups as $section => $group)
        <x-sirius::menu.category :title="$group['label']" :class="$loop->first ? '' : 'mt-4'">
            @foreach(config("docs.$section") as $slug => $item)
                @php($target = $section.'.'.$slug)
                <x-sirius::menu.item :name="$item['title']" :icon="'heroicon-o-'.$item['icon']"
                    :link="route($target)" :active="$name === $target" wire:navigate />
            @endforeach
        </x-sirius::menu.category>
    @endforeach
</x-sirius::menu>
