<?php

declare(strict_types=1);

return [
    'guides' => [
        'introduction' => [
            'title'       => 'Introduction',
            'icon'        => 'book-open',
            'description' => 'Sirius Utils is a collection of helpers for everyday tasks in Laravel applications.',
            'body'        => 'Sirius Utils is still in development. Choose a category to see how to solve a common problem with PHP or Laravel. We’ll add API documentation as each helper becomes available.',
        ],
        'installation' => [
            'title'       => 'Installation',
            'icon'        => 'arrow-down-tray',
            'description' => 'This documentation app uses a local Composer package. Keep sirius-utils and sirius-utils-docs in sibling directories.',
            'body'        => 'Run these commands from sirius-utils-docs. Composer links the package and Laravel discovers its service provider automatically. The two publish commands are optional. They copy the configuration and translations into your application.',
            'code'        => "composer install\ncomposer show sirius/utils\nphp artisan vendor:publish --tag=sirius-utils-config\nphp artisan vendor:publish --tag=sirius-utils-lang",
            'note'        => 'The default country code is ID. Set SIRIUS_UTILS_COUNTRY_CODE to override it. No API key or phone library is needed for setup. Run php artisan tinker to try the built-in PHP and Laravel examples while the helpers are in development.',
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
