@foreach($page['topics'] as $id => $topic)
    <section id="{{ $id }}" class="space-y-3">
        <h2 class="text-xl font-semibold">{{ $topic['title'] }}</h2>
        <p class="wrap-anywhere">{{ $topic['body'] }}</p>
        <x-code-block :language="$topic['language'] ?? 'php'" :text="$topic['code']"/>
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
