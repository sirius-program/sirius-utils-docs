<?php

use Sirius\Utils\Facades\Sirius;

test('the wrapper guide links each example from the table of contents', function (): void {
    $response = $this->get('/getting-started/wrappers')->assertOk()->assertSee('Immutable wrappers');

    foreach (config('docs.started.wrappers.topics') as $id => $topic) {
        $response->assertSee('href="#' . $id . '"', false)
            ->assertSee('id="' . $id . '"', false)
            ->assertSee($topic['code']);
    }
});

test('the linked package loads global helpers and the facade in Laravel', function (): void {
    expect(sirius('Ada')->string()->value())->toBe('Ada')
        ->and(Sirius::number('12.50')->value())->toBe('12.50');
});
