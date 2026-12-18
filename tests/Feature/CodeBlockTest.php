<?php

test('examples offer copying in the correct language', function (string $path, string $language, ?int $count): void {
    $response = $this->get($path)->assertOk();

    expect(substr_count($response->getContent(), 'data-copy-code='))->toBe($count ?? count(config($path === '/docs/string' ? 'docs.helpers.string.topics' : 'docs.guides.wrappers.topics')));
    $response->assertSee('data-language="' . $language . '"', false)
        ->assertSee('Copy code');
})->with([
    ['/', 'shell', 3],
    ['/docs/installation', 'shell', 1],
    ['/docs/string', 'php', null],
    ['/docs/wrappers', 'php', null],
]);

test('code blocks escape markup and preserve the unformatted source', function (): void {
    $source = "echo '<script>alert(1)</script>';\n    // & < >";
    $this->blade('<x-code-block :text="$source" />', ['source' => $source])
        ->assertSee($source)
        ->assertDontSee('<script>', false);
});
