@use('App\Support\MethodSignature')

@foreach($page['topics'] as $id => $topic)
    <section id="{{ $id }}" class="space-y-3">
        <h2 class="text-xl font-semibold">{{ $topic['title'] }}</h2>
        @isset($topic['methods'])
            <div class="flex flex-wrap gap-2 text-sm">
                @foreach($topic['methods'] as $method)
                    <x-sirius::code class="min-w-0 whitespace-normal! wrap-anywhere" :text="MethodSignature::render($topic['api'] ?? $page['api'], $method)"/>
                @endforeach
            </div>
        @endisset
        <p class="wrap-anywhere">{{ $topic['body'] }}</p>
        @isset($topic['code'])
            <x-code-block :language="$topic['language'] ?? 'php'" :text="$topic['code']"/>
        @endisset
        @isset($topic['output'])
            <x-sirius::card :id="'output-'.$id" body-class="flex flex-wrap items-center gap-3">
                <span class="text-sm font-semibold">Output</span>
                @foreach($topic['output'] as $output)
                    <x-sirius::code :text="$output"/>
                @endforeach
            </x-sirius::card>
        @endisset
    </section>
@endforeach
