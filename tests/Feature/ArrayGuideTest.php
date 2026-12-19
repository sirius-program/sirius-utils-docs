<?php

test('the array guide links each example and matches the local package', function (): void {
    $page = config('docs.helpers.array');
    $response = $this->get('/helpers/array')->assertOk();
    foreach ($page['topics'] as $id => $topic) {
        $response->assertSee('href="#' . $id . '"', false)
            ->assertSee('id="' . $id . '"', false)
            ->assertSee($topic['code']);
    }

    $row = sArray(['id' => 7, 'name' => 'Ayu', 'private' => true]);
    $public = $row->sortKeysBy(['name', 'id']);
    expect($public->toString())->toBe($page['result'])
        ->and($public->collect()->all())->toBe(iterator_to_array($public))
        ->and($page['topics']['json']['output'])->toBe([
            json_encode($public, JSON_THROW_ON_ERROR),
            sArray([4 => null])->toString(),
            sArray([1, 2])->toString(),
        ]);
});
