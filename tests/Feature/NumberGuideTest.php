<?php

use Sirius\Utils\Support\SiriusNumber;

test('the number guide links each copyable example and uses the local package', function (): void {
    $page = config('docs.helpers.number');
    $response = $this->get('/helpers/number')->assertOk();
    foreach ($page['topics'] as $id => $topic) {
        $response->assertSee('href="#' . $id . '"', false)
            ->assertSee('id="' . $id . '"', false)
            ->assertSee($topic['code']);
    }

    expect(sNumber('12500.00')->toDecimal())->toBe($page['result'])
        ->and(SiriusNumber::parseLocalized('1.234,56', 'id_ID')->toDecimal())->toBe('1234.56')
        ->and($page['topics']['currency-words']['output'])->toBe([
            sNumber(1000)->toCurrency('id_ID', 'IDR')->spell()->value(),
            sNumber('2.50')->toCurrency('en_US', 'USD')->spell()->value(),
            sNumber('2.50')->toCurrency('en_US', 'USD')->spell('id')->value(),
        ]);
});
