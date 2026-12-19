@inject('markdown', 'App\Support\ProjectMarkdown')

@foreach($sections as $id => $heading)
    <section id="{{ $id }}" class="space-y-4 wrap-anywhere [&_h3]:text-xl [&_h3]:font-semibold [&_h4]:mt-5 [&_h4]:font-semibold [&_p]:mt-4 [&_ul]:mt-2 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-5 [&_a]:underline [&_code]:text-(--sir-color-primary)">
        <h2 class="text-xl font-semibold">{{ $heading }}</h2>
        @if($name === 'started.license')
            <div>{{ $markdown->license() ?? 'The package license is currently unavailable.' }}</div>
        @else
            <x-sirius::tabs id="utils-changelog" label="Changelog sources"
                :items="['package' => 'Package', 'documentation' => 'Documentation']">
                <x-slot:panel-package>
                    {{ $markdown->packageChanges() ?? 'Package changes are currently unavailable.' }}
                </x-slot:panel-package>
                <x-slot:panel-documentation>
                    {{ $markdown->docsChanges() ?? 'Documentation changes are currently unavailable.' }}
                </x-slot:panel-documentation>
            </x-sirius::tabs>
        @endif
    </section>
@endforeach
