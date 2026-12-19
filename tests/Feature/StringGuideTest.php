<?php

test('the string guide links its sections and renders the package examples', function (): void {
    $page = config('docs.helpers.string');
    $response = $this->get('/helpers/string')->assertOk();
    foreach ($page['topics'] as $id => $topic) {
        $response->assertSee('href="#' . $id . '"', false)
            ->assertSee('id="' . $id . '"', false)
            ->assertSee($topic['code']);
    }

    expect(sString('Ada Lovelace')->toInitials()->toString())->toBe($page['result'])
        ->and($page['topics']['initials']['output'])->toBe([
            sString('Ada Lovelace')->toInitials()->value(),
            sString('Émilie  Marie Dupont')->toInitials()->value(),
            sString('Émilie  Marie Dupont')->toInitials(0)->value(),
        ])
        ->and(sString('Hello!')->urlSafe()->value())->toBe('SGVsbG8h');
});

test('the encryption example runs with the linked package and Laravel application key', function (): void {
    $token = sString('Order 42')->aesEncrypt('orders')->toString();
    expect(sString($token)->aesDecrypt('orders')->value())->toBe('Order 42');
});
