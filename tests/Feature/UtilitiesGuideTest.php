<?php

use Illuminate\Support\Facades\Http;
use Sirius\Utils\Sirius;

test('the utilities guide links each example and matches the local package', function (): void {
    $page = config('docs.helpers.utilities');
    $response = $this->get('/helpers/utilities')->assertOk();

    foreach ($page['topics'] as $id => $topic) {
        $response->assertSee('href="#' . $id . '"', false)
            ->assertSee('id="' . $id . '"', false)
            ->assertSee($topic['code']);
    }

    expect((string) round(Sirius::calculateDistanceInMeters(0, 0, 0, 1), 2))->toBe($page['result']);
});

test('the utility examples normalize blanks and look up countries offline', function (): void {
    Http::preventStrayRequests();
    config(['sirius-utils.countries.api_key' => 'test-only', 'sirius-utils.countries.enabled' => false]);
    $record = ['codes' => ['alpha_2' => 'ID'], 'names' => ['common' => 'Indonesia']];

    Http::fake([
        'https://api.restcountries.com/countries/v5/codes.alpha_2/ID' => Http::response(['data' => ['objects' => [$record]]]),
    ]);

    expect(Sirius::getCountry('id')['names']['common'])->toBe('Indonesia')
        ->and(sirius(['0', [], ' '])->setNullIfBlank(keepZero: true))->toBe(['0', null, null])
        ->and(config('docs.helpers.utilities.topics.distance.output'))->toBe([
            (string) round(Sirius::calculateDistanceInMeters(0, 0, 0, 1), 2),
            (string) round(sirius()->calculateDistanceInMeters(0, 179, 0, -179), 2),
        ]);

    Http::assertSentCount(1);
});
