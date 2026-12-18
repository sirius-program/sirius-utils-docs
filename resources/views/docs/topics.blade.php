@foreach($page['topics'] as $id => $topic)
    <section id="{{ $id }}" class="space-y-3">
        <h2 class="text-xl font-semibold">{{ $topic['title'] }}</h2>
        <p>{{ $topic['body'] }}</p>
        <x-code-block :text="$topic['code']"/>
    </section>
@endforeach
