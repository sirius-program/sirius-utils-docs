@if(isset($page['sections']))
    @include('docs.project')
@elseif(isset($page['topics']))
    @include('docs.topics')
@elseif(isset($page['code']))
    <x-sirius::card id="example" body-class="space-y-4">
        <x-slot:header><h2 class="text-lg font-semibold">{{ $sections['example'] }}</h2></x-slot:header>
        <p>{{ $page['body'] }}</p>
        <x-code-block :text="$page['code']" :language="$page['language'] ?? 'php'"/>
    </x-sirius::card>
    @isset($page['note'])
        <p>{{ $page['note'] }}</p>
    @endisset
@else
    <section id="helpers" class="space-y-3">
        <h2 class="text-xl font-semibold">{{ $sections['helpers'] }}</h2>
        <ul class="divide-y divide-(--sir-color-border)">
            @foreach(config('docs.helpers') as $slug => $helper)
                <li class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr] sm:gap-4">
                    <x-sirius::link wire:navigate :href="route('helpers.'.$slug)">{{ $helper['title'] }}</x-sirius::link>
                    <span>{{ $helper['description'] }}</span>
                </li>
            @endforeach
        </ul>
    </section>
    <section id="status">
        <h2 class="mb-3 text-xl font-semibold">{{ $sections['status'] }}</h2>
        <p class="mb-4">{{ $page['body'] }}</p>
        <x-code-block :text="$page['example']"/>
        <p class="mt-4">See <x-sirius::link wire:navigate :href="route('started.wrappers')">Immutable wrappers</x-sirius::link>
            to learn how to chain methods, retrieve values and switch between data types.</p>
    </section>
@endif

<nav aria-label="Page navigation" class="flex flex-wrap justify-between gap-4 pt-3 text-sm">
    <x-sirius::link wire:navigate :href="$previous ? route($previous) : route('home')" rel="prev">
        ← {{ $pages[$previous]['title'] ?? 'Home' }}
    </x-sirius::link>
    @if($next)
        <x-sirius::link wire:navigate :href="route($next)" rel="next">
            {{ $pages[$next]['title'] }} →
        </x-sirius::link>
    @endif
</nav>
