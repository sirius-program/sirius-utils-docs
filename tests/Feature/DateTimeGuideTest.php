<?php

use Sirius\Utils\Support\SiriusDateTime;

test('the date guide links each example and matches the local package', function (): void {
    $page = config('docs.helpers.date-time');
    $response = $this->get('/helpers/date-time')->assertOk();
    foreach ($page['topics'] as $id => $topic) {
        $response->assertSee('href="#' . $id . '"', false)
            ->assertSee('id="' . $id . '"', false)
            ->assertSee($topic['code']);
    }

    expect(sDateTime('2024-02-29')->toString())->toBe($page['result'])
        ->and(SiriusDateTime::fromTimestamp(0, 'Asia/Jakarta')->toString())->toBe('1970-01-01 07:00:00');

    app()->setLocale('id_ID');
    expect($page['topics']['week-order']['output'])->toBe([
        SiriusDateTime::getAllDays(format: 'EEE')[1],
        SiriusDateTime::getAllDays(startingDay: SiriusDateTime::START_WITH_MONDAY)[1],
    ]);
});
