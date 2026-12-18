<?php

declare(strict_types=1);

return [
    'guides' => [
        'introduction' => [
            'title'       => 'Introduction',
            'icon'        => 'book-open',
            'description' => 'Sirius Utils is a collection of helpers for everyday tasks in Laravel applications.',
            'body'        => 'Start with the immutable wrappers to try the shared API. The category pages still use PHP and Laravel examples while the specialized helpers are in development.',
        ],
        'installation' => [
            'language'    => 'shell',
            'title'       => 'Installation',
            'icon'        => 'arrow-down-tray',
            'description' => 'This documentation app uses a local Composer package. Keep sirius-utils and sirius-utils-docs in sibling directories.',
            'body'        => 'Run these commands from sirius-utils-docs. Composer links the package and Laravel discovers its service provider automatically. The two publish commands are optional. They copy the configuration and translations into your application.',
            'code'        => "composer install\ncomposer show sirius/utils\nphp artisan vendor:publish --tag=sirius-utils-config\nphp artisan vendor:publish --tag=sirius-utils-lang",
            'note'        => 'The default country code is ID. Set SIRIUS_UTILS_COUNTRY_CODE to override it. No API key or phone library is needed for setup. Run php artisan tinker to try the built-in PHP and Laravel examples while the helpers are in development.',
        ],
        'wrappers' => [
            'title'       => 'Immutable wrappers',
            'icon'        => 'cube',
            'description' => 'Wrap a value, branch into independent chains, and choose an output type. Try each example in Laravel Tinker.',
            'topics'      => [
                'factories' => [
                    'title' => 'Create a wrapper',
                    'body'  => 'Each make($data) factory in Sirius\Utils\Support returns its own wrapper. Use a string or null, a finite number or plain decimal string, a date object or ISO date, or an array. Calendar indices 1–12 stay integers. Decimal strings retain their digits. Invalid values throw InvalidInputException.',
                    'code'  => <<<'PHP'
                        use Sirius\Utils\Support\SiriusString;
                        use Sirius\Utils\Support\SiriusNumber;
                        use Sirius\Utils\Support\SiriusDateTime;
                        use Sirius\Utils\Support\SiriusArray;
                        SiriusString::make('Ada')->value(); // "Ada"
                        SiriusNumber::make('12.50')->value(); // "12.50"
                        SiriusDateTime::make('2024-02-29')->value()->day; // 29
                        SiriusArray::make(['a' => 1])->value(); // ["a" => 1]
                        PHP,
                ],
                'branches' => [
                    'title' => 'Branch and reset',
                    'body'  => 'map(callable $transform) validates the result and returns a new wrapper of the same type. value() returns the current value. getOriginal() returns the first input. reset() starts again from that input. Date objects are copied and current dates use CarbonImmutable. Arrays use PHP copy-on-write semantics, so treat nested objects as shared references.',
                    'code'  => <<<'PHP'
                        $base = Sirius\Utils\Support\SiriusNumber::make(4);
                        $branch = $base->map(fn ($n) => $n * 2)->map(fn ($n) => $n + 1);
                        $branch->value(); // 9
                        $base->value(); // 4
                        $branch->reset()->value(); // 4
                        PHP,
                ],
                'entry-points' => [
                    'title' => 'Factories and shortcuts',
                    'body'  => 'Use Sirius\Utils\Sirius directly or import Sirius\Utils\Facades\Sirius as a Laravel facade. Both expose string(), number(), dateTime() and array(). Each accepts one optional $data argument. The matching global helpers are sString(), sNumber(), sDateTime() and sArray().',
                    'code'  => <<<'PHP'
                        use Sirius\Utils\Sirius;
                        use Sirius\Utils\Facades\Sirius as Utils;
                        Sirius::string('Ada')->value(); // "Ada"
                        Utils::number(42)->value(); // 42
                        sArray(['id' => 7])->value(); // ["id" => 7]
                        sDateTime('2026-01-01')->value()->year; // 2026
                        PHP,
                ],
                'inputs' => [
                    'title' => 'Input precedence',
                    'body'  => 'sirius($data) returns an independent input holder. A method argument overrides its stored value, even when null. With no input, defaults are an empty string, zero, the current time and an empty array. Only the string factory accepts explicit null and normalizes it to an empty string.',
                    'code'  => <<<'PHP'
                        $input = sirius('Ada');
                        $input->string()->value(); // "Ada"
                        $input->string(null)->value(); // ""
                        sirius()->number(7)->value(); // 7
                        sirius(7)->number(0)->value(); // 0
                        PHP,
                ],
                'text' => [
                    'title' => 'Return text',
                    'body'  => 'toString() and PHP string casting return native strings. toStr() returns Illuminate\Support\Stringable. Arrays use JSON and invalid UTF-8 raises ConversionException. Dates render as Y-m-d H:i:s in their own timezone without the offset or fractional seconds.',
                    'code'  => <<<'PHP'
                        sArray(['name' => 'Ada'])->toString(); // {"name":"Ada"}
                        (string) sNumber('1.20'); // "1.20"
                        sString('hello')->toStr()->upper()->toString(); // "HELLO"
                        PHP,
                ],
                'convert' => [
                    'title' => 'Change wrapper type',
                    'body'  => 'asString() accepts every wrapper. asNumber() accepts a number or decimal string. asDateTime() accepts a date wrapper or ISO date string. asArray() accepts arrays and JSON strings containing an array or object. These methods return new wrappers whose original input is the converted value. Numeric timestamps and JSON scalars are ambiguous and rejected.',
                    'code'  => <<<'PHP'
                        sString('12.50')->asNumber()->getOriginal(); // "12.50"
                        sString('2024-02-29')->asDateTime()->value()->day; // 29
                        sString('[1,2]')->asArray()->value(); // [1, 2]
                        sArray(['a' => 1])->asString()->value(); // {"a":1}
                        PHP,
                ],
                'errors' => [
                    'title' => 'Handle errors',
                    'body'  => 'Catch Sirius\Utils\Exceptions\InvalidInputException for invalid factory or map inputs. ConversionException covers unsupported conversions and JSON errors. MissingDependencyException, EncryptionException and ExternalServiceException are reserved for upcoming phone, encryption and external API features.',
                    'code'  => <<<'PHP'
                        try {
                            sString('1,50')->asNumber();
                        } catch (Sirius\Utils\Exceptions\ConversionException $error) {
                            echo $error->getMessage(); // Invalid decimal string.
                        }
                        PHP,
                ],
                'debug' => [
                    'title' => 'Inspect a chain',
                    'body'  => 'dump() shows the wrapper class and current type through Symfony VarDumper, then returns the same instance. dd() shows the same metadata and exits. Neither method prints the original input or the payload. Avoid dumping value() directly when it contains credentials.',
                    'code'  => <<<'PHP'
                        sString('Ada')->dump()->value(); // Returns "Ada" after dumping metadata
                        sArray(['id' => 7])->dd(); // Shows SiriusArray and array, then exits
                        PHP,
                ],
                'macros' => [
                    'title' => 'Enable Laravel macros',
                    'body'  => 'Publish the config and set macros to true in config/sirius-utils.php. Rebuild cached configuration and restart long-running workers. The optional sirius() macro wraps a Laravel Stringable or Collection. Existing macros with the same name keep their behavior. Global functions work with either setting.',
                    'code'  => <<<'PHP'
                        str('Ada')->sirius()->value(); // "Ada"
                        collect(['id' => 7])->sirius()->value(); // ["id" => 7]
                        PHP,
                ],
            ],
        ],
    ],
    'helpers' => [
        'string' => [
            'title'       => 'String',
            'icon'        => 'language',
            'color'       => '#2563eb',
            'description' => 'Transform text, change case, and generate slugs.',
            'body'        => 'Turn an article title into a URL slug.',
            'code'        => "Illuminate\Support\Str::slug('Learning Laravel');",
            'result'      => 'learning-laravel',
        ],
        'array' => [
            'title'       => 'Array',
            'icon'        => 'squares-2x2',
            'color'       => '#8950df',
            'description' => 'Access, filter, and transform array data.',
            'body'        => 'Read a nested array value using dot notation.',
            'code'        => "data_get(['profile' => ['name' => 'Ayu']], 'profile.name');",
            'result'      => 'Ayu',
        ],
        'number' => [
            'title'       => 'Number',
            'icon'        => 'hashtag',
            'color'       => '#059669',
            'description' => 'Format numbers, currencies, and percentages.',
            'body'        => 'Format a price with thousands separators and two decimal places.',
            'code'        => "number_format(12500, 2, '.', ',');",
            'result'      => '12,500.00',
        ],
        'date-time' => [
            'title'       => 'Date & Time',
            'icon'        => 'calendar-days',
            'color'       => '#e78113',
            'description' => 'Work with dates, times, and intervals.',
            'body'        => 'Calculate the due date seven days after a transaction.',
            'code'        => "Illuminate\Support\Carbon::parse('2026-01-28')->addDays(7)->toDateString();",
            'result'      => '2026-02-04',
        ],
        'file' => [
            'title'       => 'File',
            'icon'        => 'folder-open',
            'color'       => '#e14b86',
            'description' => 'Work with file paths, extensions, and sizes.',
            'body'        => 'Get a file extension without opening the file.',
            'code'        => "pathinfo('report.pdf', PATHINFO_EXTENSION);",
            'result'      => 'pdf',
        ],
        'url' => [
            'title'       => 'URL',
            'icon'        => 'link',
            'color'       => '#0895b6',
            'description' => 'Build URLs and manage query parameters.',
            'body'        => 'Convert search filters into a URL query string.',
            'code'        => "http_build_query(['category' => 'books', 'page' => 2]);",
            'result'      => 'category=books&page=2',
        ],
    ],
];
