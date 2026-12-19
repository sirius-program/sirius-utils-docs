<?php

use App\Support\MethodSignature;
use Sirius\Utils\Sirius;
use Sirius\Utils\Support\SiriusArray;
use Sirius\Utils\Support\SiriusDateTime;
use Sirius\Utils\Support\SiriusNumber;
use Sirius\Utils\Support\SiriusString;
use Sirius\Utils\Support\Value;

test('the guides display the installed package signatures and cover each public operation', function (): void {
    $documented = [];
    foreach (config('docs.started') + config('docs.helpers') as $slug => $page) {
        if (!isset($page['api'])) {
            continue;
        }

        $response = $this->get(route(isset(config('docs.started')[$slug]) ? "started.$slug" : "helpers.$slug"))->assertOk();
        foreach ($page['topics'] as $topic) {
            $class = $topic['api'] ?? $page['api'];
            foreach ($topic['methods'] ?? [] as $method) {
                $response->assertSee(MethodSignature::render($class, $method));
                $documented[$class][] = $method;
            }
        }
    }

    foreach ([Sirius::class, Value::class, SiriusArray::class, SiriusDateTime::class, SiriusNumber::class, SiriusString::class] as $class) {
        foreach ((new ReflectionClass($class))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $owner = is_subclass_of($class, Value::class) && method_exists(Value::class, $method->name) ? Value::class : $class;
            expect($documented[$owner])->toContain($method->name);
        }
    }
});

test('signatures retain default values and terminal types', function (): void {
    expect(MethodSignature::render(SiriusNumber::class, 'toCurrency'))->toBe('toCurrency(?string $locale = null, ?string $currency = null, ?int $decimal = null): SiriusNumber')
        ->and(MethodSignature::render(SiriusArray::class, 'sortKeysBy'))->toBe('sortKeysBy(array $listOfKeys = []): SiriusArray')
        ->and(MethodSignature::render(SiriusDateTime::class, 'toCarbon'))->toBe('toCarbon(): Carbon\Carbon');
});
