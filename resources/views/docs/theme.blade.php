<x-sirius::button variant="ghost" aria-label="Toggle theme" x-bind:aria-pressed="dark"
    x-on:click="dark = document.documentElement.classList.toggle('dark'); localStorage.theme = dark ? 'dark' : 'light'">
    <span x-show="!dark"><x-sirius::icon name="heroicon-o-moon"/></span>
    <span x-show="dark" x-cloak><x-sirius::icon name="heroicon-o-sun"/></span>
    @if($showLabel ?? false)<span class="hidden sm:inline">Theme</span>@endif
</x-sirius::button>

