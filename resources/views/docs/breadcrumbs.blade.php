<x-sirius::breadcrumb label="Breadcrumb" separator-icon="heroicon-o-chevron-right">
    @foreach($breadcrumbs as $crumb)
        @if($loop->last)
            <x-sirius::breadcrumb.item current>{{ $crumb->title }}</x-sirius::breadcrumb.item>
        @else
            <x-sirius::breadcrumb.item :link="$crumb->url" wire:navigate>{{ $crumb->title }}</x-sirius::breadcrumb.item>
        @endif
    @endforeach
</x-sirius::breadcrumb>
