@if(isset($page['topics']))
    @include('docs.topics')
@elseif(isset($page['code']))
    <x-sirius::card id="example" body-class="space-y-4">
        <x-slot:header><h2 class="text-lg font-semibold">{{ $sections['example'] }}</h2></x-slot:header>
        <p>{{ $page['body'] }}</p>
        <x-code-block :text="$page['code']" :language="$page['language'] ?? 'php'"/>
        @isset($page['result'])
            <x-slot:footer>
                <h2 id="result" class="mb-2 font-semibold">{{ $sections['result'] }}</h2>
                <x-sirius::code :text="$page['result']"/>
            </x-slot:footer>
        @endisset
    </x-sirius::card>
    @isset($page['note'])
        <p>{{ $page['note'] }}</p>
    @endisset
    @isset($page['result'])
        <p class="text-sm">This example uses built-in PHP or Laravel features. The Sirius Utils API is still in development.</p>
    @endisset
@else
    <section id="status">
        <h2 class="mb-3 text-xl font-semibold">{{ $sections['status'] }}</h2>
        <p>{{ $page['body'] }}</p>
    </section>
@endif

<nav aria-label="Page navigation" class="flex flex-wrap justify-between gap-4 pt-3 text-sm">
    <x-sirius::link wire:navigate :href="$previous ? route('docs', $previous) : route('dashboard')" rel="prev">
        ← {{ $pages[$previous]['title'] ?? 'Dashboard' }}
    </x-sirius::link>
    @if($next)
        <x-sirius::link wire:navigate :href="route('docs', $next)" rel="next">
            {{ $pages[$next]['title'] }} →
        </x-sirius::link>
    @endif
</nav>
