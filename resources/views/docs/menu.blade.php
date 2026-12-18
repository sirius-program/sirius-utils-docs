<x-sirius::menu label="Documentation">
    <x-sirius::menu.category title="Workspace">
        <x-sirius::menu.item name="Dashboard" icon="heroicon-o-squares-2x2"
            :link="route('dashboard')" :active="$slug === null" wire:navigate />
    </x-sirius::menu.category>
    @foreach(['Getting started' => $guides, 'Helper categories' => $helpers] as $name => $items)
        <x-sirius::menu.category :title="$name" class="mt-4">
            @foreach($items as $key => $item)
                <x-sirius::menu.item :name="$item['title']" :icon="'heroicon-o-'.$item['icon']"
                    :link="route('docs', $key)" :active="$slug === $key" wire:navigate />
            @endforeach
        </x-sirius::menu.category>
    @endforeach
</x-sirius::menu>

