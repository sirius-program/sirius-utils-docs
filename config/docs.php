<?php

declare(strict_types=1);

use Sirius\Utils\Sirius;
use Sirius\Utils\Support\SiriusArray;
use Sirius\Utils\Support\SiriusDateTime;
use Sirius\Utils\Support\SiriusNumber;
use Sirius\Utils\Support\SiriusString;
use Sirius\Utils\Support\Value;

return [
    'groups' => [
        'started' => ['label' => 'Getting Started', 'prefix' => 'getting-started'],
        'helpers' => ['label' => 'Helpers', 'prefix' => 'helpers'],
    ],
    'started' => [
        'introduction' => [
            'title'       => 'Introduction',
            'icon'        => 'book-open',
            'description' => 'Sirius Utils helps you prepare data for Laravel applications. Turn a name into initials, spell out an invoice total or build a localized calendar without writing the same formatting logic in every view.',
            'body'        => 'Each transformation returns a new wrapper, so you can reuse the original value. Try this example in Laravel Tinker after installation.',
            'example'     => <<<'PHP'
                $name = sString('Ada Lovelace');
                $name->toInitials()->toString(); // "AL"
                $name->toString(); // "Ada Lovelace"
                PHP,
        ],
        'installation' => [
            'title'       => 'Installation',
            'icon'        => 'arrow-down-tray',
            'description' => 'Add Sirius Utils to an existing Laravel application. Run the following commands from the directory that contains artisan and composer.json.',
            'topics'      => [
                'requirements' => [
                    'title'    => 'Requirements',
                    'body'     => 'Use Laravel 12 or 13 with PHP 8.3 or later and the Intl, Mbstring and OpenSSL extensions. Check the PHP version and enabled modules used by your terminal. If your app uses sirius-program/sirius-helpers, review the migration notes in Immutable wrappers first. The packages define conflicting global functions.',
                    'language' => 'shell',
                    'code'     => "php artisan --version\nphp -v\nphp -m",
                ],
                'install' => [
                    'title'    => 'Install with Composer',
                    'body'     => 'Register the GitHub repository in your application, then require the development branch. You need read access to the repository. The dev-master constraint applies only to Sirius Utils. Commit composer.json and composer.lock so other environments install the same revision.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        composer config repositories.sirius-utils vcs https://github.com/sirius-program/sirius-utils.git
                        composer require "sirius/utils:dev-master"
                        SHELL,
                ],
                'verify' => [
                    'title'    => 'Verify the installation',
                    'body'     => 'Laravel discovers the service provider automatically. Check the installed package, then try the initials helper in Laravel Tinker. The last command should print AL.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        composer show sirius/utils
                        php artisan tinker --execute="echo sString('Ada Lovelace')->toInitials()->toString();"
                        SHELL,
                ],
                'configuration' => [
                    'title'    => 'Optional configuration',
                    'body'     => 'The defaults work immediately. Publish the configuration to customize config/sirius-utils.php or publish the translations to change currency names in lang/vendor/sirius-utils. Run only the commands you need.',
                    'language' => 'shell',
                    'code'     => "php artisan vendor:publish --tag=sirius-utils-config\nphp artisan vendor:publish --tag=sirius-utils-lang",
                ],
                'phones' => [
                    'title'    => 'Optional phone support',
                    'body'     => 'Install libphonenumber if you use toPhoneNumber() or sanitizePhoneNumber(). The default region is Indonesia. Set SIRIUS_UTILS_COUNTRY_CODE in your application environment to use another two-letter region code.',
                    'language' => 'shell',
                    'code'     => 'composer require giggsey/libphonenumber-for-php',
                ],
                'countries' => [
                    'title' => 'Optional country lookups',
                    'body'  => 'Only getCountry() needs a REST Countries API key. Set REST_COUNTRIES_API_KEY in your application environment and keep it out of version control. If your deployment caches configuration, rebuild the cache after changing these settings.',
                ],
            ],
        ],
        'ai-agent-skill' => [
            'title'       => 'AI Agent Skill',
            'icon'        => 'command-line',
            'description' => 'Install the Sirius Utils skill for your coding agent and keep its guidance in sync with your Laravel project.',
            'topics'      => [
                'overview' => [
                    'title'    => 'Overview',
                    'body'     => 'The sirius-utils-development skill helps an agent choose helpers, check method signatures and write tests against your installed package. Start by checking which package your application uses. Composer alone leaves agent folders untouched.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        composer show sirius/utils
                        SHELL,
                ],
                'supported-ai-agents' => [
                    'title' => 'Supported AI Agents',
                    'body'  => 'Codex reads .agents/skills/sirius-utils-development and Claude Code reads .claude/skills/sirius-utils-development. Other agents can use Laravel Boost if supported, or a manual copy in their project skill directory. Choose one installation method per destination.',
                ],
                'laravel-boost' => [
                    'title'    => 'Installation with Laravel Boost',
                    'body'     => 'If you use Boost, select your agents, sirius/utils and sirius-utils-development during setup. Enable guidelines to include the package summary. For an existing installation, run php artisan boost:update interactively and select the new package when prompted. Check boost.json and the generated SKILL.md.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        php artisan boost:install
                        SHELL,
                ],
                'standalone' => [
                    'title'    => 'Standalone Installation',
                    'body'     => 'From the Laravel project root, preview the files and then install. Omit the agent flag for an interactive list with detected folders preselected. Repeat --agent for multiple agents or use --all alone. For automation, pass an explicit selection with --no-interaction. Each destination gets a .sirius-utils.json ownership manifest.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        php artisan sirius-utils:skills:install --agent=codex --dry-run
                        php artisan sirius-utils:skills:install --agent=codex --no-interaction
                        SHELL,
                ],
                'manual' => [
                    'title'    => 'Manual Installation',
                    'body'     => 'Copy the entire skill directory from vendor/sirius/utils/resources/boost/skills into an unused destination. Keep agents/openai.yaml and all eleven references beside SKILL.md in their original folders. This shell example stops if the Codex directory already exists. You manage future changes yourself.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        target=.agents/skills/sirius-utils-development
                        mkdir -p .agents/skills && mkdir "$target" &&
                            cp -R vendor/sirius/utils/resources/boost/skills/sirius-utils-development/. "$target/"
                        SHELL,
                ],
                'update' => [
                    'title'    => 'Updating the Skill',
                    'body'     => 'After upgrading sirius/utils, run php artisan boost:update for Boost installations. For standalone copies, review the preview first. Update restores missing files, adds new references and removes obsolete owned files. For a manual copy, compare both folders and merge local changes.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        php artisan sirius-utils:skills:update --agent=codex --dry-run
                        php artisan sirius-utils:skills:update --agent=codex
                        SHELL,
                ],
                'status' => [
                    'title'    => 'Checking Installation Status',
                    'body'     => 'Status checks both agents without writing. Current files match the package. Outdated files match an older installation. Modified files contain local edits. Missing files were previously owned. Unmanaged files have no ownership record. Absent means no copy was found. For Boost-managed destinations, verify files through Boost.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        php artisan sirius-utils:skills:status
                        SHELL,
                ],
                'uninstall' => [
                    'title'    => 'Uninstalling the Skill',
                    'body'     => 'Preview removal before uninstalling. This removes standalone files for the selected agent and keeps unrelated content. For Boost, change your skill selection in boost:install and verify the agent directory. For manual copies, remove only the files you copied.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        php artisan sirius-utils:skills:uninstall --agent=claude-code --dry-run
                        php artisan sirius-utils:skills:uninstall --agent=claude-code
                        SHELL,
                ],
                'example-prompts' => [
                    'title' => 'Example Prompts',
                    'body'  => 'Start a new session in the project. Try “Show 12.05 in Indonesian words and IDR in a Laravel invoice resource.” Look for an exact decimal string and explicit locale. Then try “Normalize 081234567890 for storage in our Laravel app.” The agent should check the optional phone library and region. Neither request needs to name the skill.',
                ],
                'troubleshooting' => [
                    'title'    => 'Troubleshooting',
                    'body'     => 'If the agent misses the skill, check its directory, restart the session and mention sirius-utils-development explicitly. For conflicts, compare your edits first. With --force the installer backs up modified owned files under .sirius-utils-backups before replacing them. A preview creates no backup. Restore damaged manifests from a trusted copy. Force cannot take over Boost or unmanaged files.',
                    'language' => 'shell',
                    'code'     => <<<'SHELL'
                        php artisan sirius-utils:skills:update --agent=codex --force --dry-run
                        SHELL,
                ],
                'faq' => [
                    'title' => 'Frequently Asked Questions',
                    'body'  => 'Does this require Boost? No. The standalone commands ship with Sirius Utils. Can I combine methods? Yes, for separate destinations such as Boost for Codex and standalone for Claude Code. Is there a separate skill version? The installed package supplies the matching skill. Activation depends on the agent and its settings.',
                ],
            ],
        ],
        'wrappers' => [
            'api'         => Value::class,
            'title'       => 'Immutable wrappers',
            'icon'        => 'cube',
            'description' => 'Wrap a value, branch into independent chains, and choose an output type. Try each example in Laravel Tinker.',
            'topics'      => [
                'factories' => [
                    'methods' => ['make'],
                    'title'   => 'Create a wrapper',
                    'body'    => 'Call make() on a concrete wrapper in Sirius\Utils\Support. In shared signatures, static represents the wrapper you call. Use a string or null, a finite number or plain decimal string, a date object or ISO date, or an array. Calendar indices 1–12 stay integers. Decimal strings retain their digits. Invalid values throw InvalidInputException.',
                    'code'    => <<<'PHP'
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
                    'methods' => ['map', 'value', 'getOriginal', 'reset'],
                    'title'   => 'Branch and reset',
                    'body'    => 'map() applies the callback to the underlying value, validates the result and returns a new wrapper of the same type. value() exposes the current display when a number or date has been formatted. getOriginal() returns the first input. reset() starts again from that input. Date objects are copied and current dates use CarbonImmutable. Arrays use PHP copy-on-write semantics, so treat nested objects as shared references.',
                    'code'    => <<<'PHP'
                        $base = Sirius\Utils\Support\SiriusNumber::make(4);
                        $branch = $base->map(fn ($n) => $n * 2)->map(fn ($n) => $n + 1);
                        $branch->value(); // 9
                        $base->value(); // 4
                        $branch->reset()->value(); // 4
                        PHP,
                ],
                'entry-points' => [
                    'api'     => Sirius::class,
                    'methods' => ['string', 'number', 'dateTime', 'array'],
                    'title'   => 'Factories and shortcuts',
                    'body'    => 'Use Sirius\Utils\Sirius directly or import Sirius\Utils\Facades\Sirius as a Laravel facade. Both expose string(), number(), dateTime() and array(). Each accepts one optional $data argument. The matching global helpers are sString(), sNumber(), sDateTime() and sArray(). Omit the date argument for the current time. Passing null explicitly raises InvalidInputException.',
                    'code'    => <<<'PHP'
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
                    'methods' => ['toString', 'toStr', '__toString'],
                    'title'   => 'Return text',
                    'body'    => 'toString() and PHP string casting return native strings. toStr() returns Illuminate\Support\Stringable. Arrays use JSON and invalid UTF-8 raises ConversionException. Dates render as Y-m-d H:i:s in their own timezone without the offset or fractional seconds.',
                    'code'    => <<<'PHP'
                        sArray(['name' => 'Ada'])->toString(); // {"name":"Ada"}
                        (string) sNumber('1.20'); // "1.20"
                        sString('hello')->toStr()->upper()->toString(); // "HELLO"
                        PHP,
                ],
                'convert' => [
                    'methods' => ['asString', 'asNumber', 'asDateTime', 'asArray'],
                    'title'   => 'Change wrapper type',
                    'body'    => 'asString() accepts every wrapper. asNumber() accepts a number or decimal string. asDateTime() accepts a date wrapper or ISO date string. asArray() accepts arrays and JSON strings containing an array or object. These methods return new wrappers whose original input is the converted value. Numeric timestamps and JSON scalars are ambiguous and rejected.',
                    'code'    => <<<'PHP'
                        sString('12.50')->asNumber()->getOriginal(); // "12.50"
                        sString('2024-02-29')->asDateTime()->value()->day; // 29
                        sString('[1,2]')->asArray()->value(); // [1, 2]
                        sArray(['a' => 1])->asString()->value(); // {"a":1}
                        PHP,
                ],
                'errors' => [
                    'title' => 'Handle errors',
                    'body'  => 'Catch Sirius\Utils\Exceptions\InvalidInputException for invalid factory or map inputs. ConversionException covers unsupported conversions and JSON errors. Phone and encryption helpers use MissingDependencyException and EncryptionException. Country lookups raise ExternalServiceException for service failures.',
                    'code'  => <<<'PHP'
                        try {
                            sString('1,50')->asNumber();
                        } catch (Sirius\Utils\Exceptions\ConversionException $error) {
                            echo $error->getMessage(); // Invalid decimal string.
                        }
                        PHP,
                ],
                'debug' => [
                    'methods' => ['dump', 'dd', '__debugInfo'],
                    'title'   => 'Inspect a chain',
                    'body'    => 'dump() shows the wrapper class and current type through Symfony VarDumper, then returns the same instance. dd() shows the same metadata and exits. Neither method prints the original input or the payload. Avoid dumping value() directly when it contains credentials.',
                    'code'    => <<<'PHP'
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
                'migration' => [
                    'title' => 'Migrate from Sirius Helpers',
                    'body'  => 'The legacy sirius-program/sirius-helpers package defines conflicting global helpers. Keep a separate copy of the original application with its keys and decoder. Back up data, decode legacy URLs and encrypted fields there, then encode them with the new helpers in a controlled migration. Verify round trips before switching traffic. Avoid logging plaintext. Update call sites to keep the new wrapper returned by each transformation.',
                    'code'  => <<<'PHP'
                        // Replace the legacy get() call with value() and keep the new wrapper.
                        $name = sString('Ada Lovelace');
                        $label = $name->toInitials();
                        $name->value(); // "Ada Lovelace"
                        $label->value(); // "AL"
                        $label->toString(); // "AL" as a native string
                        $label->toStr()->lower()->toString(); // "al" via Laravel Stringable
                        sNumber('12.50')->toDecimal(); // "12.50" with its exact scale
                        sNumber('12.50')->toNumber(); // 12.5 as a native float
                        sArray(['id' => 7])->toArr(); // ['id' => 7] as a PHP array
                        PHP,
                ],
            ],
        ],
        'license' => [
            'title'       => 'License',
            'icon'        => 'scale',
            'description' => 'Read the terms for using, modifying and distributing Sirius Utils.',
            'sections'    => ['license-text' => 'License text'],
        ],
        'changelog' => [
            'title'       => 'Changelog',
            'icon'        => 'clock',
            'description' => 'Follow changes to the Laravel package and this documentation site.',
            'sections'    => ['release-notes' => 'Release notes'],
        ],
    ],
    'helpers' => [
        'string' => [
            'api'         => SiriusString::class,
            'title'       => 'String',
            'icon'        => 'language',
            'color'       => '#2563eb',
            'description' => 'Encode bytes, extract initials, encrypt text and format phone numbers.',
            'body'        => 'Get initials from a name.',
            'code'        => "sString('Ada Lovelace')->toInitials()->toString();",
            'result'      => 'AL',
            'topics'      => [
                'example' => [
                    'methods' => ['urlSafe'],
                    'title'   => 'Encode with urlSafe()',
                    'body'    => 'Start with sString($text). Each transformation returns a new SiriusString. Call value() or toString() to read the result. urlSafe() encodes arbitrary bytes as unpadded Base64URL. It does not encrypt the input or format a URL slug.',
                    'code'    => <<<'PHP'
                        $safe = sString('Hello!')->urlSafe();
                        $safe->value(); // "SGVsbG8h"
                        sString("\xfb\xff")->urlSafe()->value(); // "-_8"
                        PHP,
                ],
                'result' => [
                    'methods' => ['urlUnsafe'],
                    'title'   => 'Decode the result with urlUnsafe()',
                    'body'    => 'urlUnsafe() accepts canonical unpadded Base64URL. Extra padding, whitespace, invalid characters and malformed lengths throw Sirius\Utils\Exceptions\InvalidInputException. Empty strings round-trip unchanged.',
                    'code'    => <<<'PHP'
                        sString('SGVsbG8h')->urlUnsafe()->value(); // "Hello!"
                        sString('東京')->urlSafe()->urlUnsafe()->value(); // "東京"
                        PHP,
                ],
                'initials' => [
                    'methods' => ['toInitials'],
                    'title'   => 'Extract initials',
                    'output'  => ['AL', 'ÉM', 'ÉMD'],
                    'body'    => 'toInitials(int $length = 2) uppercases the first Unicode grapheme of each whitespace-separated word. Zero includes every word. Blank input returns an empty string. Negative lengths and invalid UTF-8 throw InvalidInputException.',
                    'code'    => <<<'PHP'
                        sString('Ada Lovelace')->toInitials()->toString();
                        sString('Émilie  Marie Dupont')->toInitials()->value();
                        sString('Émilie  Marie Dupont')->toInitials(0)->value();
                        PHP,
                ],
                'initials-macro' => [
                    'title' => 'Laravel Stringable macro',
                    'body'  => 'After publishing config/sirius-utils.php, set macros to true and refresh any cached configuration. The optional toInitials(int $length = 2) macro returns Illuminate\Support\Stringable, so Laravel chains continue. Existing macros keep their behavior.',
                    'code'  => <<<'PHP'
                        str('Ada Byron King')->toInitials(0)->lower()->toString(); // "abk"
                        PHP,
                ],
                'encryption' => [
                    'methods' => ['aesEncrypt'],
                    'title'   => 'Encrypt with AES-256-CBC',
                    'body'    => 'aesEncrypt(?string $salt = null) returns a SiriusString containing versioned, URL-safe ciphertext. Configure a 32-byte APP_KEY in raw or Laravel base64 form. The optional salt argument adds context to HKDF-SHA256. Each call uses fresh random salt and a fresh IV. Laravel Encrypter authenticates the ciphertext. Store the returned string, not the wrapper, which retains its original input.',
                    'code'    => <<<'PHP'
                        $token = sString('Order 42')->aesEncrypt('orders')->toString();
                        sString($token)->aesDecrypt('orders')->value(); // "Order 42"
                        PHP,
                ],
                'decryption' => [
                    'methods' => ['aesDecrypt'],
                    'title'   => 'Decrypt and handle errors',
                    'body'    => 'aesDecrypt(?string $salt = null) requires the same key and context. It returns a SiriusString and throws Sirius\Utils\Exceptions\EncryptionException on failure. Missing keys, unsupported versions and altered data are rejected. Keep old keys available for migration. Decode legacy ciphertext with its original library and re-encrypt it before switching packages.',
                    'code'    => <<<'PHP'
                        $token = sString('Order 42')->aesEncrypt()->value();
                        try {
                            sString($token)->aesDecrypt('wrong context');
                        } catch (Sirius\Utils\Exceptions\EncryptionException $error) {
                            echo 'Cannot decrypt this value.';
                        }
                        PHP,
                ],
                'fragment' => [
                    'methods' => ['isPhoneNumberFragment'],
                    'title'   => 'Recognize a phone fragment',
                    'body'    => 'isPhoneNumberFragment() checks for at least one ASCII digit. Spaces, parentheses, plus signs and hyphens are allowed anywhere. This does not validate a complete number and works without the phone library.',
                    'code'    => <<<'PHP'
                        sString('+62')->isPhoneNumberFragment(); // true
                        sString('(021) 123-456')->isPhoneNumberFragment(); // true
                        sString('---')->isPhoneNumberFragment(); // false
                        sString('123abc')->isPhoneNumberFragment(); // false
                        PHP,
                ],
                'phone-setup' => [
                    'language' => 'shell',
                    'title'    => 'Install phone support',
                    'body'     => 'Full parsing, validation and formatting require the optional PHP port of libphonenumber. Run the Composer command in the consuming Laravel application. Without it, toPhoneNumber() and sanitizePhoneNumber() throw Sirius\Utils\Exceptions\MissingDependencyException. Other helpers still work.',
                    'code'     => <<<'PHP'
                        composer require giggsey/libphonenumber-for-php
                        PHP,
                ],
                'phone-format' => [
                    'methods' => ['toPhoneNumber'],
                    'title'   => 'Format a phone number',
                    'body'    => 'toPhoneNumber(bool $zeroPrefix = false, ?string $countryCode = null) returns a SiriusString. Use an ISO alpha-2 region such as ID or US to parse local numbers. If omitted, sirius-utils.country_code defaults to ID. An international prefix identifies the number’s own region. Invalid regions and invalid numbers throw InvalidInputException. Set zeroPrefix to true for national formatting. Countries such as the US do not add a leading zero.',
                    'code'    => <<<'PHP'
                        $phone = sString('081234567890');
                        $phone->toPhoneNumber(false, 'ID')->value(); // "+62 812-3456-7890"
                        $phone->toPhoneNumber(true, 'ID')->value(); // "0812-3456-7890"
                        sString('2025550123')->toPhoneNumber(true, 'US')->value(); // "(202) 555-0123"
                        PHP,
                ],
                'phone-digits' => [
                    'methods' => ['sanitizePhoneNumber'],
                    'title'   => 'Keep only phone digits',
                    'body'    => 'sanitizePhoneNumber(bool $zeroPrefix = false, ?string $countryCode = null) validates the number using the same region and exception rules. It returns a SiriusString with digits only. The default includes the calling code without a plus sign. National mode follows local prefix rules. Extensions are excluded.',
                    'code'    => <<<'PHP'
                        $phone = sString('+62 812-3456-7890');
                        $phone->sanitizePhoneNumber()->value(); // "6281234567890"
                        $phone->sanitizePhoneNumber(true)->value(); // "081234567890"
                        sString('61234567')->sanitizePhoneNumber(true, 'SG')->value(); // "61234567"
                        PHP,
                ],
            ],
        ],
        'number' => [
            'api'         => SiriusNumber::class,
            'title'       => 'Number',
            'icon'        => 'hashtag',
            'color'       => '#059669',
            'description' => 'Parse localized input, round exact decimals and format money.',
            'body'        => 'Read a price without losing its decimal places.',
            'code'        => "sNumber('12500.00')->toDecimal();",
            'result'      => '12500.00',
            'topics'      => [
                'parse' => [
                    'methods' => ['parseLocalized'],
                    'title'   => 'Parse localized input',
                    'body'    => 'sNumber($data) accepts integers, finite floats and plain decimal strings with a dot. Use a string for money because a float can lose digits before it reaches the wrapper. SiriusNumber::parseLocalized(string $data, ?string $locale = null) accepts a complete localized decimal, checks grouping and returns a SiriusNumber with the normalized input as its original. InvalidInputException covers bad separators, trailing text and invalid locales.',
                    'code'    => <<<'PHP'
                        use Sirius\Utils\Support\SiriusNumber;
                        SiriusNumber::parseLocalized('1.234,56', 'id_ID')->value(); // "1234.56"
                        sNumber('9007199254740993.01')->toDecimal(); // "9007199254740993.01"
                        PHP,
                ],
                'convert' => [
                    'methods' => ['toInt', 'toFloat', 'toNumber', 'toDecimal'],
                    'title'   => 'Convert numbers',
                    'body'    => 'toInt() truncates toward zero. toFloat() explicitly converts to a native float. Both return new wrappers. toNumber() returns an int or float, and toDecimal() returns an exact decimal string. Native conversions can lose precision and throw ConversionException on overflow or underflow. Use getOriginal() to recover the input.',
                    'code'    => <<<'PHP'
                        $price = sNumber('-12.90');
                        $price->toInt()->value(); // -12
                        $price->toFloat()->value(); // -12.9
                        $price->toNumber(); // -12.9
                        $price->toDecimal(); // "-12.90"
                        PHP,
                ],
                'rounding' => [
                    'methods' => ['round', 'ceil', 'floor'],
                    'title'   => 'Round with signed precision',
                    'body'    => 'round(int $decimal = 0) uses HALF_UP, so ties round away from zero. ceil() rounds toward positive infinity and floor() toward negative infinity with the same parameter. Negative precision rounds to tens, hundreds and larger units. Each returns a wrapper with a float for value() and the exact result for toDecimal(). Precision is limited to ±10,000 places.',
                    'code'    => <<<'PHP'
                        sNumber('1.005')->round(2)->value(); // 1.01
                        sNumber(-1.25)->ceil()->value(); // -1.0
                        sNumber(-1.25)->floor()->value(); // -2.0
                        sNumber(1250)->round(-2)->value(); // 1300.0
                        PHP,
                ],
                'cents' => [
                    'methods' => ['toCent', 'fromCent'],
                    'title'   => 'Convert cents',
                    'body'    => 'toCent() multiplies by 100 and rounds fractional cents HALF_UP. Its value is an integer when it fits, otherwise a decimal string. fromCent() divides by 100 exactly. Both return new wrappers. The factor is always 100 regardless of currency.',
                    'code'    => <<<'PHP'
                        sNumber('12.50')->toCent()->value(); // 1250
                        sNumber(1250)->fromCent()->toDecimal(); // "12.50"
                        sNumber('-1.005')->toCent()->value(); // -101
                        PHP,
                ],
                'roman' => [
                    'methods' => ['toRoman'],
                    'title'   => 'Roman numerals',
                    'body'    => 'toRoman() accepts whole numbers from 1 through 3999. Zero, fractions, negatives and larger values throw InvalidInputException. The new wrapper displays uppercase numerals while retaining its numeric value for further operations.',
                    'code'    => <<<'PHP'
                        $roman = sNumber(1994)->toRoman();
                        $roman->value(); // "MCMXCIV"
                        $roman->toNumber(); // 1994
                        PHP,
                ],
                'locale' => [
                    'title' => 'Locale and currency settings',
                    'body'  => 'Pass a locale such as id_ID or en-US. Otherwise the wrapper reads sirius-utils.currency_locale, then the active Laravel locale. For currency, the explicit code takes priority over sirius-utils.currency and the locale region. Both overrides default to null. For language-only locales such as en or id, set sirius-utils.fallback_currency or SIRIUS_UTILS_FALLBACK_CURRENCY. It defaults to USD.',
                    'code'  => <<<'PHP'
                        sNumber(20)->toCurrency('en_US')->value(); // "$20.00"
                        sNumber(20)->toCurrency('id_ID', 'USD')->value(); // "US$20,00"
                        PHP,
                ],
                'format' => [
                    'methods' => ['format'],
                    'title'   => 'Group decimal digits',
                    'body'    => 'format(?string $locale = null, ?int $decimal = null) returns a wrapper with localized grouping. Omit decimal to keep the current scale. Supply 0–10,000 decimal places for fixed precision. Display rounding uses HALF_UP and leaves the underlying amount unchanged.',
                    'code'    => <<<'PHP'
                        sNumber('1234.50')->format('id_ID')->value(); // "1.234,50"
                        sNumber(12345678)->format('en_IN')->value(); // "1,23,45,678"
                        sNumber('1.005')->format('en_US', 2)->value(); // "1.01"
                        PHP,
                ],
                'currency' => [
                    'methods' => ['toCurrency'],
                    'title'   => 'Format a currency',
                    'body'    => 'toCurrency(?string $locale = null, ?string $currency = null, ?int $decimal = null) uses a three-letter currency code. IDR defaults to two decimal places to preserve sen across ICU versions. Other currencies use the Intl default. Pass 0 as the third argument to round to whole units. Invalid locale, code syntax or precision raises InvalidInputException. The wrapper keeps the exact amount for further calculations. ICU versions can differ in spacing and symbol placement.',
                    'code'    => <<<'PHP'
                        $amount = sNumber('12500.50')->toCurrency('id_ID', 'USD');
                        $amount->value(); // "US$12.500,50"
                        $amount->toDecimal(); // "12500.50"
                        sNumber('12.50')->toCurrency('en_US', 'JPY')->value(); // "¥13"
                        PHP,
                ],
                'spell' => [
                    'methods' => ['spell'],
                    'title'   => 'Spell numbers',
                    'body'    => 'spell(?string $locale = null) uses Intl to write numbers in words. It preserves the native spelling and capitalization, so Indonesian zero reads nol on ICU 77.1 and kosong on ICU 72.1. The examples use ICU 77.1. Use toDecimal() to recover the exact amount. ConversionException signals a value outside the supported native range or precision.',
                    'code'    => <<<'PHP'
                        sNumber(0)->spell('id')->value(); // "nol"
                        sNumber(0)->spell('id_ID')->value(); // "nol"
                        sNumber('12.05')->spell('id_ID')->value(); // "dua belas koma nol lima"
                        sNumber(1000)->spell('en_US')->value(); // "one thousand"
                        PHP,
                ],
                'currency-words' => [
                    'title'  => 'Spell currency amounts',
                    'output' => ['seribu rupiah', 'two dollars and fifty cents', 'dua dolar dan lima puluh sen'],
                    'body'   => 'After toCurrency(), spell() uses the amount rounded to the display precision and keeps the currency. Pass a locale to change the language. English and Indonesian include USD and IDR. Missing translations or more than two significant fractional places raise ConversionException. Run php artisan vendor:publish --tag=sirius-utils-lang to customize lang/vendor/sirius-utils/{language}/currency.php. Each currency needs major and minor units with one and other forms. Use the keys "negative" and "and" for the sign and conjunction.',
                    'code'   => <<<'PHP'
                        sNumber(1000)->toCurrency('id_ID', 'IDR')->spell()->value();
                        $price = sNumber('2.50')->toCurrency('en_US', 'USD');
                        $price->spell()->value();
                        $price->spell('id')->value();
                        PHP,
                ],
            ],
        ],
        'date-time' => [
            'api'         => SiriusDateTime::class,
            'title'       => 'Date & Time',
            'icon'        => 'calendar-days',
            'color'       => '#e78113',
            'description' => 'Parse dates, preserve timezones and build localized calendar labels.',
            'body'        => 'Start with an ISO date.',
            'code'        => "sDateTime('2024-02-29')->toString();",
            'result'      => '2024-02-29 00:00:00',
            'topics'      => [
                'input' => [
                    'methods' => ['now'],
                    'title'   => 'Dates and timezones',
                    'body'    => 'sDateTime() and SiriusDateTime::now() use the current time in the app timezone. Supply YYYY-MM-DD, an ISO date with time, or a DateTimeInterface object such as Carbon. Explicit offsets and object timezones take priority over app.timezone. The wrapper keeps an immutable snapshot. Impossible dates, local times skipped by daylight saving and relative text raise InvalidInputException.',
                    'code'    => <<<'PHP'
                        sDateTime('2024-02-29')->toString(); // "2024-02-29 00:00:00"
                        sDateTime('2024-02-29T18:00:00+07:00')->value()->timezoneName; // "+07:00"
                        sDateTime(new DateTimeImmutable('2024-02-29', new DateTimeZone('UTC')));
                        PHP,
                ],
                'timestamps' => [
                    'methods' => ['fromTimestamp'],
                    'title'   => 'Unix timestamps',
                    'body'    => 'Integers 1–12 are calendar indices. Use fromTimestamp(int $timestamp, DateTimeZone|string|null $timezone = null) for Unix seconds, including negative values. The default timezone is app.timezone. getOriginal() returns the supplied seconds. reset() restores the initial instant and timezone.',
                    'code'    => <<<'PHP'
                        use Sirius\Utils\Support\SiriusDateTime;
                        $epoch = SiriusDateTime::fromTimestamp(0, 'Asia/Jakarta');
                        $epoch->toString(); // "1970-01-01 07:00:00"
                        $epoch->getOriginal(); // 0
                        PHP,
                ],
                'format' => [
                    'methods' => ['format'],
                    'title'   => 'Format a date',
                    'body'    => 'format(string $format = \'Y-m-d H:i:s\') accepts PHP date patterns and returns a new wrapper. value(), toStr() and a string cast expose the formatted text. Each new format starts from the underlying date. A calendar index alone cannot be formatted as a full date.',
                    'code'    => <<<'PHP'
                        $date = sDateTime('2024-02-29T23:45:12+07:00');
                        $label = $date->format('d/m/Y');
                        $label->value(); // "29/02/2024"
                        $label->format('H:i P')->toString(); // "23:45 +07:00"
                        $label->getOriginal(); // "2024-02-29T23:45:12+07:00"
                        PHP,
                ],
                'carbon' => [
                    'methods' => ['toCarbon'],
                    'title'   => 'Convert to Carbon',
                    'body'    => 'toCarbon() returns an independent mutable Carbon instance with the original timezone and microseconds. Convert the copy to a different timezone or use map() to keep working with an immutable chain. Both format() and toCarbon() throw InvalidInputException on a calendar index.',
                    'code'    => <<<'PHP'
                        $date = sDateTime('2024-02-29T23:45:12+07:00');
                        $date->toCarbon()->utc()->format('H:i'); // "16:45"
                        $date->format('H:i')->value(); // "23:45"
                        $date->map(fn ($day) => $day->addDay())->format('Y-m-d')->value(); // "2024-03-01"
                        PHP,
                ],
                'months' => [
                    'methods' => ['toLongMonth', 'toShortMonth'],
                    'title'   => 'Month names',
                    'body'    => 'toLongMonth() and toShortMonth() use the active Laravel locale when called. Pass a local date or an integer from 1 through 12. The wrapper retains the numeric index or date, so you can change the label without parsing text.',
                    'code'    => <<<'PHP'
                        app()->setLocale('en');
                        sDateTime(2)->toLongMonth()->value(); // "February"
                        sDateTime('2024-01-01')->toShortMonth()->value(); // "Jan"
                        app()->setLocale('id');
                        sDateTime(12)->toLongMonth()->value(); // "Desember"
                        PHP,
                ],
                'weekdays' => [
                    'methods' => ['toLongDay', 'toShortDay'],
                    'title'   => 'Weekday names',
                    'body'    => 'toLongDay() and toShortDay() use ISO weekday numbers from Monday (1) through Sunday (7). For a date, the weekday follows its own timezone. Invalid indices throw InvalidInputException.',
                    'code'    => <<<'PHP'
                        app()->setLocale('en');
                        sDateTime('2024-01-01')->toLongDay()->value(); // "Monday"
                        sDateTime(6)->toShortDay()->value(); // "Sat"
                        app()->setLocale('id');
                        sDateTime(7)->toLongDay()->value(); // "Minggu"
                        PHP,
                ],
                'lists' => [
                    'methods' => ['getAllMonths', 'getAllDays'],
                    'title'   => 'Build calendar lists',
                    'body'    => 'getAllMonths() and getAllDays() return arrays for calendar menus. Both accept an optional IntlDateFormatter and an ICU pattern. Without a formatter, each call creates one with the active locale, FULL date style and NONE time style. Use MMMM for full month names and EEEE for full weekdays. Both are defaults. ICU patterns differ from the PHP patterns used by format().',
                    'code'    => <<<'PHP'
                        use Sirius\Utils\Support\SiriusDateTime;
                        app()->setLocale('en');
                        SiriusDateTime::getAllMonths()[2]; // "February"
                        SiriusDateTime::getAllDays()[7]; // "Sunday"
                        SiriusDateTime::getAllMonths(format: 'MMM')[2]; // "Feb"
                        SiriusDateTime::getAllDays(format: 'EEE')[1]; // "Mon"
                        PHP,
                ],
                'week-order' => [
                    'title'  => 'Choose the first weekday',
                    'output' => ['Sen', 'Senin'],
                    'body'   => 'Months keep keys 1–12. Weekdays keep their ISO keys even when the iteration order changes. START_WITH_SUNDAY is the default. Pass START_WITH_MONDAY for a Monday-first calendar. Other values throw InvalidInputException. The helper clones your formatter before applying the pattern, preserving its timezone and settings.',
                    'code'   => <<<'PHP'
                        use Sirius\Utils\Support\SiriusDateTime;
                        $formatter = new IntlDateFormatter('id_ID', IntlDateFormatter::FULL, IntlDateFormatter::NONE);
                        $days = SiriusDateTime::getAllDays($formatter, 'EEE');
                        array_keys($days); // [7, 1, 2, 3, 4, 5, 6]
                        $days[1]; // "Sen"
                        $week = SiriusDateTime::getAllDays($formatter, 'EEEE', SiriusDateTime::START_WITH_MONDAY);
                        array_keys($week); // [1, 2, 3, 4, 5, 6, 7]
                        $week[1]; // "Senin"
                        PHP,
                ],
            ],
        ],
        'array' => [
            'api'         => SiriusArray::class,
            'title'       => 'Array',
            'icon'        => 'squares-2x2',
            'color'       => '#8950df',
            'description' => 'Select keys in order, iterate over values and convert arrays to collections or JSON.',
            'body'        => 'Put the name first and omit private fields.',
            'code'        => "sArray(['id' => 7, 'name' => 'Ayu', 'private' => true])->sortKeysBy(['name', 'id'])->toString();",
            'result'      => '{"name":"Ayu","id":7}',
            'topics'      => [
                'sort' => [
                    'methods' => ['sortKeysBy', 'sortKeyByListOf'],
                    'title'   => 'Select and order keys',
                    'body'    => 'sortKeysBy(array $listOfKeys = []) returns a new wrapper with only the requested keys, in the order of their first appearance. Missing and repeated keys are ignored. Pass an empty list to keep the current array. sortKeyByListOf() is an alias.',
                    'code'    => <<<'PHP'
                        $row = sArray(['id' => 7, 'name' => 'Ayu', 'private' => true]);
                        $public = $row->sortKeysBy(['name', 'missing', 'id', 'name']);
                        $public->value(); // ['name' => 'Ayu', 'id' => 7]
                        $public->sortKeyByListOf(['id'])->value(); // ['id' => 7]
                        $public->sortKeysBy()->value(); // ['name' => 'Ayu', 'id' => 7]
                        PHP,
                ],
                'keys' => [
                    'title' => 'Keep numeric keys and null values',
                    'body'  => 'Keys follow PHP array rules. A numeric string such as "8" matches integer 8, while "08" stays a separate string key. Keys with null values are included. Supply integers or strings in the key list. Other types throw InvalidInputException.',
                    'code'  => <<<'PHP'
                        $items = sArray(['08' => 'code', 8 => null, -1 => false]);
                        $items->sortKeysBy([-1, '8', '08'])->value();
                        // [-1 => false, 8 => null, '08' => 'code']
                        PHP,
                ],
                'export' => [
                    'methods' => ['toArr'],
                    'title'   => 'Export or reset an array',
                    'body'    => 'toArr() returns a native PHP array with the current keys and values. getOriginal() retrieves the first input. reset() starts a new chain from that input. PHP arrays use copy-on-write. Objects inside the array are still shared.',
                    'code'    => <<<'PHP'
                        $row = sArray(['id' => 7, 'name' => 'Ayu'])->sortKeysBy(['name']);
                        $row->toArr(); // ['name' => 'Ayu']
                        $row->getOriginal(); // ['id' => 7, 'name' => 'Ayu']
                        $row->reset()->sortKeysBy(['id'])->toArr(); // ['id' => 7]
                        PHP,
                ],
                'collection' => [
                    'methods' => ['collect'],
                    'title'   => 'Work with Laravel collections',
                    'body'    => 'collect() creates a new Illuminate\Support\Collection from the current array. To start from a collection, set macros to true in config/sirius-utils.php and refresh cached configuration. The optional sirius() macro preserves the collection keys and leaves an existing macro of the same name in place.',
                    'code'    => <<<'PHP'
                        $row = sArray(['id' => 7, 'name' => 'Ayu']);
                        $collection = $row->collect();
                        $collection->forget('id')->all(); // ['name' => 'Ayu']
                        $row->toArr(); // ['id' => 7, 'name' => 'Ayu']
                        // With macros enabled
                        collect([3 => null, 'id' => 7])->sirius()->sortKeysBy(['id', 3])->toArr();
                        // ['id' => 7, 3 => null]
                        PHP,
                ],
                'iteration' => [
                    'methods' => ['getIterator', 'count'],
                    'title'   => 'Iterate and count',
                    'body'    => 'Use foreach directly on the wrapper. count() reports the current number of entries, including null values. Each call to getIterator() starts an independent generator. In a while loop, check valid() so a null value does not end the loop.',
                    'code'    => <<<'PHP'
                        $items = sArray([4 => null, 'name' => 'Ayu']);
                        count($items); // 2
                        foreach ($items as $key => $value) {
                            echo $key . PHP_EOL;
                        }
                        $cursor = $items->getIterator();
                        while ($cursor->valid()) {
                            echo $cursor->key() . PHP_EOL;
                            $cursor->next();
                        }
                        PHP,
                ],
                'offsets' => [
                    'methods' => ['offsetExists', 'offsetGet', 'offsetSet', 'offsetUnset'],
                    'title'   => 'Read keys safely',
                    'body'    => 'Bracket access returns null for missing or invalid keys. On this wrapper, isset() checks key existence, so it returns true for an entry containing null. Assignment, appending and unset() throw LogicException. Use map() to create a new wrapper with updated data.',
                    'code'    => <<<'PHP'
                        $row = sArray(['name' => 'Ayu', 'email' => null]);
                        $row['name']; // "Ayu"
                        isset($row['email']); // true
                        isset($row['missing']); // false
                        $updated = $row->map(fn (array $data) => array_replace($data, ['name' => 'Dina']));
                        $updated['name']; // "Dina"
                        $row['name']; // "Ayu"
                        PHP,
                ],
                'json' => [
                    'methods' => ['jsonSerialize'],
                    'title'   => 'Serialize to JSON',
                    'output'  => ['{"name":"Ayu","id":7}', '{"4":null}', '[1,2]'],
                    'body'    => 'json_encode() serializes the current values in key order. Sequential integer keys starting at zero produce a JSON list. Sparse or named keys produce an object. toString() preserves Unicode and throws ConversionException if encoding fails. Use asString()->asArray() to read the encoded data back into a wrapper.',
                    'code'    => <<<'PHP'
                        $row = sArray(['id' => 7, 'name' => 'Ayu', 'private' => true]);
                        $public = $row->sortKeysBy(['name', 'id']);
                        json_encode($public, JSON_THROW_ON_ERROR); // {"name":"Ayu","id":7}
                        $public->asString()->asArray()->toArr(); // ['name' => 'Ayu', 'id' => 7]
                        sArray([4 => null])->toString(); // {"4":null}
                        sArray([1, 2])->toString(); // [1,2]
                        PHP,
                ],
            ],
        ],
        'utilities' => [
            'api'         => Sirius::class,
            'title'       => 'Sirius Utilities',
            'icon'        => 'globe-alt',
            'color'       => '#0d9488',
            'description' => 'Measure distances, normalize nested values and look up country details.',
            'body'        => 'Measure a one-degree arc along the equator.',
            'code'        => 'round(\Sirius\Utils\Sirius::calculateDistanceInMeters(0, 0, 0, 1), 2);',
            'result'      => '111194.93',
            'topics'      => [
                'distance' => [
                    'methods' => ['calculateDistanceInMeters'],
                    'title'   => 'Measure distance in meters',
                    'output'  => ['111194.93', '222389.85'],
                    'body'    => 'calculateDistanceInMeters() uses the Haversine formula for the shortest arc on a sphere. Supply degrees and a radius in meters. The result is unrounded. Latitudes outside ±90, longitudes outside ±180, nonfinite values and nonpositive radii throw InvalidInputException.',
                    'code'    => <<<'PHP'
                        use Sirius\Utils\Sirius;
                        $meters = Sirius::calculateDistanceInMeters(0, 0, 0, 1);
                        round($meters, 2); // 111194.93
                        round(sirius()->calculateDistanceInMeters(0, 179, 0, -179), 2); // 222389.85
                        Sirius::calculateDistanceInMeters(0, 0, 0, 90, earthRadius: 2); // π
                        PHP,
                ],
                'blank' => [
                    'methods' => ['setNullIfBlank'],
                    'title'   => 'Normalize blank values',
                    'body'    => 'setNullIfBlank() walks nested arrays and preserves keys. It replaces 0, 0.0, "0", empty arrays, empty strings and whitespace-only strings with null. It leaves objects, booleans and nonblank values unchanged.',
                    'code'    => <<<'PHP'
                        use Sirius\Utils\Sirius;
                        $data = [0, 1, '', 2, null, 3, ['', 2, []]];
                        Sirius::setNullIfBlank($data);
                        // [null, 1, null, 2, null, 3, [null, 2, null]]
                        sirius(['active' => false, 'email' => ' '])->setNullIfBlank();
                        // ['active' => false, 'email' => null]
                        PHP,
                ],
                'flags' => [
                    'title' => 'Keep selected values',
                    'body'  => 'Each flag applies at every level. keepZero preserves numeric zero and the exact string "0". keepEmptyArray preserves empty arrays. keepEmptyString preserves empty and whitespace-only strings, including their original spacing.',
                    'code'  => <<<'PHP'
                        use Sirius\Utils\Sirius;
                        $data = ['0', [], ' '];
                        sirius($data)->setNullIfBlank(keepZero: true); // ['0', null, null]
                        Sirius::setNullIfBlank($data, keepEmptyArray: true); // [null, [], null]
                        Sirius::setNullIfBlank($data, keepEmptyString: true); // [null, null, ' ']
                        Sirius::setNullIfBlank($data, true, true, true); // ['0', [], ' ']
                        PHP,
                ],
                'country' => [
                    'methods' => ['getCountry'],
                    'title'   => 'Look up a country',
                    'body'    => 'Set REST_COUNTRIES_API_KEY in the server environment and refresh cached configuration. getCountry(string $countryCode): array trims and uppercases an ISO alpha-2 or alpha-3 code. Laravel sends the key as a bearer token to the REST Countries v5 API. Keep it out of URLs, examples and request logs. Publish settings with php artisan vendor:publish --tag=sirius-utils-config.',
                    'code'    => <<<'PHP'
                        use Sirius\Utils\Sirius;
                        $country = Sirius::getCountry('id');
                        $country['names']['common']; // "Indonesia"
                        $country['codes']['alpha_2']; // "ID"
                        $country['codes']['alpha_3']; // "IDN"
                        PHP,
                ],
                'response' => [
                    'title' => 'Read the country record',
                    'body'  => 'The helper returns the single matching record inside data.objects, including any additional fields provided by the service. It checks the requested code and a nonblank common name. Use the nested keys directly. See https://restcountries.com/docs/countries for the full field reference.',
                    'code'  => <<<'PHP'
                        use Sirius\Utils\Facades\Sirius;
                        $country = Sirius::getCountry('IDN');
                        $country['region'] ?? null; // "Asia"
                        $country['names']['common']; // "Indonesia"
                        PHP,
                ],
                'cache' => [
                    'methods' => ['forgetCountry'],
                    'title'   => 'Cache and refresh a country',
                    'body'    => 'Only valid records are cached. By default the key sirius-country-{CODE} lasts forever in the default Laravel cache store. ID and IDN have separate entries. A valid hit needs no HTTP request or API key. forgetCountry(string $countryCode): bool removes one entry from the configured store. The next lookup fetches it again.',
                    'code'    => <<<'PHP'
                        use Sirius\Utils\Sirius;
                        Sirius::getCountry('id'); // Stores sirius-country-ID
                        Sirius::getCountry('ID'); // Reads the same entry
                        Sirius::forgetCountry('ID'); // Removes sirius-country-ID
                        PHP,
                ],
                'settings' => [
                    'title' => 'Configure caching and retries',
                    'body'  => 'In config/sirius-utils.php, countries.enabled controls cache reads and writes. Set it to false to request fresh data every time. store defaults to null for the Laravel default store. ttl is null for indefinite storage or a positive integer in seconds. timeout is a positive integer in seconds per attempt, default 10. retries defaults to 2 extra attempts. Choose 0–3 for connection failures and HTTP 5xx responses. Authentication and rate limit errors are returned immediately.',
                    'code'  => <<<'PHP'
                        config([
                            'sirius-utils.countries.enabled' => true,
                            'sirius-utils.countries.store' => null,
                            'sirius-utils.countries.ttl' => 3600,
                            'sirius-utils.countries.timeout' => 5,
                            'sirius-utils.countries.retries' => 1,
                        ]);
                        config('sirius-utils.countries.ttl'); // 3600
                        PHP,
                ],
                'errors' => [
                    'title' => 'Handle lookup errors',
                    'body'  => 'InvalidInputException signals an invalid code or configuration value. ExternalServiceException covers missing credentials, connection failures, rejected credentials (401 or 403), a missing country (404), rate limits (429) and invalid responses. The exception code carries the HTTP error status when available. Failed responses are never cached.',
                    'code'  => <<<'PHP'
                        use Sirius\Utils\Exceptions\ExternalServiceException;
                        use Sirius\Utils\Sirius;
                        try {
                            $country = Sirius::getCountry('ID');
                        } catch (ExternalServiceException $error) {
                            if ($error->getCode() !== 404) {
                                throw $error;
                            }
                            $country = null;
                        }
                        PHP,
                ],
                'testing' => [
                    'title' => 'Test without network access',
                    'body'  => 'In a Laravel test, prevent stray requests and fake the exact v5 endpoint. Disable caching for this test so that an existing record cannot mask a missing request. Use a dummy token and provide the same nested data.objects list as the API.',
                    'code'  => <<<'PHP'
                        use Illuminate\Support\Facades\Http;
                        use Sirius\Utils\Sirius;
                        Http::preventStrayRequests();
                        config(['sirius-utils.countries.api_key' => 'test-only', 'sirius-utils.countries.enabled' => false]);
                        $record = ['codes' => ['alpha_2' => 'ID'], 'names' => ['common' => 'Indonesia']];
                        Http::fake([
                            'https://api.restcountries.com/countries/v5/codes.alpha_2/ID' =>
                                Http::response(['data' => ['objects' => [$record]]]),
                        ]);
                        Sirius::getCountry('id')['names']['common']; // "Indonesia"
                        Http::assertSentCount(1);
                        PHP,
                ],
            ],
        ],
    ],
];
