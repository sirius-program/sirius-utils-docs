# Sirius Utils implementation plan

**Status** — Phases 1–8 complete. All 57 checklist items verified within the local scope described below.

Build `sirius/utils` in the empty sibling directory `../sirius-utils`. Install it locally in this Laravel documentation project. Maintain this file as the shared progress checklist. Version numbers, tags, releases and publication belong to the project owner and are outside this plan.

## How to use this checklist

- Use four spaces per indentation level in all source and configuration files, including YAML and GitHub Actions workflows. Do not use tabs for indentation.
- Work in phase order. First obtain explicit implementation approval.
- For **each feature**, write focused Pest tests, implement the behavior, then immediately update its English documentation and runnable examples in `sirius-utils-docs`. Apply the same rule to subsequent changes.
- Check a task only after its behavior, tests and documentation are verified. Check completed tasks individually as work progresses. Leave blocked tasks open and record the blocker next to them.
- Run `composer test` in both projects before declaring a phase or the overall implementation complete. Record the result, environment and any untested combinations in the verification log. Run the docs production build and browser checks whenever UI or examples change.
- Keep the existing Livewire navigation, Sirius UI theme, Diglactic breadcrumbs, section links, footer and English UI. Keep global search disabled.

## Phase 1 — Bootstrap the package and integrate it locally

### 1.1 Package foundation

- [x] Initialize the empty package directory with Composer metadata, MIT license, README, PSR-4 namespace `Sirius\Utils\`, source, config, translations and test directories. Use modern syntax compatible with PHP 8.3.
- [x] Support Laravel 12 and 13 on PHP 8.3, 8.4 and 8.5. Use compatible Illuminate components, Carbon, Brick Math, Symfony VarDumper, OpenSSL, Intl and the required Unicode extensions. Resolve dependencies on the minimum supported PHP runtime.
- [x] Declare a Composer conflict with `sirius-program/sirius-helpers` to prevent competing global functions. Document the migration path and differences in encryption, URL encoding and return types.
- [x] Suggest `giggsey/libphonenumber-for-php` as an optional dependency. Keep the base installation usable without it or a REST Countries API key.
- [x] Register `SiriusServiceProvider` through Laravel package discovery. Merge and publish `config/sirius-utils.php` and translation files. Test defaults, overrides, publishing and configuration caching.
- [x] Configure Pest, Orchestra Testbench, Pint and PHPStan/Larastan. Make `composer test` run style checks, static analysis and tests. Add GitHub Actions for compatible PHP/Laravel combinations and phone dependency presence/absence.

### 1.2 Documentation project integration

- [x] Register a Composer path repository pointing at `../sirius-utils` with symlinking enabled. Require the local package using a package-specific development constraint without lowering project-wide stability.
- [x] Verify the lockfile, symlink or Windows junction, automatic provider discovery and config resolution. Confirm package edits are visible in docs without copying source files. Document the required sibling checkout layout.
- [x] Add a Testbench boot test and a docs integration smoke test. Run both test scripts and establish a baseline before adding feature code.

## Phase 2 — Shared API and immutable wrappers

- [x] Create `Support\SiriusString`, `Support\SiriusNumber`, `Support\SiriusDateTime` and `Support\SiriusArray`. Extract shared contracts and concerns only for common behavior.
- [x] Implement the root `Sirius` entry point, Laravel facade, container bindings and autoloaded global helpers. Test every entry point against the same factories.

| Wrapper | Factory | Global helper | Facade and instance method |
| --- | --- | --- | --- |
| SiriusString | make | sString | string |
| SiriusNumber | make | sNumber | number |
| SiriusDateTime | make | sDateTime | dateTime |
| SiriusArray | make | sArray | array |

- [x] Support both `sirius($data)->string()` and `sirius()->string($data)`, with equivalent forms for the other wrappers. Explicit method arguments take precedence over stored input. Distinguish omitted arguments from explicit null. Prevent state leakage across requests or separate calls.
- [x] Implement immutable transformations, `value()`, `getOriginal()` and `reset()`. Test branching chains, original input preservation, defensive copies of mutable dates and reset after multiple transformations.
- [x] Implement `toString()`, `__toString()` and `toStr(): Illuminate\Support\Stringable`. Use JSON for arrays and surface encoding errors. Keep Laravel static utilities separate from wrapped values.
- [x] Implement valid cross-wrapper conversions through `asString()`, `asNumber()`, `asDateTime()` and `asArray()`. The converted value becomes the new original. Document supported input pairs and reject ambiguous conversions.
- [x] Add typed exceptions for invalid inputs, failed conversions, unavailable dependencies, encryption failures and external services. Boolean predicates return false on non-matches.
- [x] Implement chainable `dump()`, terminating `dd()` and safe `__debugInfo()` with Symfony VarDumper. Verify termination in a subprocess and redact sensitive encryption data, original plaintext and credentials from debug output.
- [x] Prepare opt-in Laravel Stringable and Collection macros, disabled by default. Register only implemented methods, preserve existing macros and test both configuration states.

## Phase 3 — String helpers

### 3.1 Reversible encoding and initials

- [x] Implement chainable `urlSafe()` and `urlUnsafe()` using unpadded Base64URL for arbitrary bytes. Verify empty input, Unicode, binary data, invalid alphabets, malformed lengths and round trips.
- [x] Implement `toInitials(int $length = 2)` using Unicode-aware uppercase initials and whitespace boundaries. Zero selects every word, negative lengths throw, empty input returns an empty string. Test single words, accents, repeated spaces and the first two of three words.
- [x] Expose the approved optional Stringable macro for initials and verify equivalent output.

### 3.2 Authenticated encryption

- [x] Implement `aesEncrypt(?string $salt = null)` and `aesDecrypt(?string $salt = null)` with AES-256-CBC. Read key material through `config('app.key')` and handle Laravel base64 keys. Reject missing or unusable keys.
- [x] Use a fresh random salt for HKDF key derivation, treating the optional argument as extra context. Bind the envelope version and context to derivation. Use Laravel Encrypter for random IV generation and MAC verification. Encode the versioned envelope with Base64URL.
- [x] Test non-deterministic output, binary and Unicode round trips, wrong keys or context, unsupported envelopes, truncated input and tampering. Never return unauthenticated plaintext or expose secrets in errors. Document that legacy ciphertext requires migration before switching packages.

### 3.3 Phone numbers

- [x] Implement `isPhoneNumberFragment(): bool` independently of libphonenumber. Allow digits, plus signs, hyphens, parentheses and spaces. Require at least one digit. Test single digits, punctuation-only input, letters and empty strings.
- [x] Implement `toPhoneNumber(bool $zeroPrefix = false, ?string $countryCode = null)` and `sanitizePhoneNumber()` with the same parameters. Validate through the optional PHP port of libphonenumber. Use the explicit ISO alpha-2 region, then `sirius-utils.country_code` with default `ID`.
- [x] Return readable international or national formatting from the first method and digits only from the second. Verify Indonesian outputs such as `6281234567890` and `081234567890`. Respect national rules where no zero prefix exists.
- [x] Test valid international inputs, invalid numbers, region overrides and absent dependency. Provide an actionable `MissingDependencyException` only when the dependency is needed.

## Phase 4 — Number helpers

### 4.1 Numeric state and arithmetic

- [x] Accept integers, floats and canonical numeric strings. Implement explicit `parseLocalized()` with strict locale validation. Document float input limitations and recommend decimal strings for exact money values.
- [x] Use Brick Math for exact decimal operations. Keep numeric state separate from display output. Implement chainable `toInt()` with truncation toward zero and `toFloat()`. Provide terminal `toNumber(): int|float` and exact decimal string `toDecimal()`. Test overflow and invalid inputs.
- [x] Implement `round()`, `ceil()` and `floor()` with `int $decimal = 0`, including negative precision. Default rounding to HALF_UP. Test ties and negative values in both directions.
- [x] Implement `toCent()` and `fromCent()` with factor 100 and HALF_UP for fractional cents. Verify exact conversion of 12.50 to 1250 and back, negatives and values with more than two decimals.
- [x] Implement `toRoman()` for integers 1–3999. Reject zero, negatives, fractions and larger values.

### 4.2 Localized presentation

- [x] Resolve locale from the argument, `sirius-utils.currency_locale`, then the active app locale. Resolve currency from the argument, `sirius-utils.currency`, then locale region. Default both overrides to null. Document and test a configurable fallback for locales without a region.
- [x] Implement `format(?string $locale = null, ?int $decimal = null)` and `toCurrency(?string $locale = null, ?string $currency = null, ?int $decimal = null)`. Verify grouping, precision, currency and locale independence, including USD in Indonesian formatting.
- [x] Implement `spell(?string $locale = null)` with Intl. Preserve currency context after `toCurrency()` and spell the numeric value without reparsing formatted text.
- [x] Match ICU 77.1 Indonesian spellout by normalizing `kosong` to `nol` and `titik` to `koma`. Verify zero, signed decimals and currency for `id`, `id_ID` and `id-ID` on ICU 72.1 and 77.1.
- [x] Cover English and Indonesian currency wording for USD and IDR with extensible translations. Verify singular, plural, fractional units, negatives, `seribu rupiah` and `two dollars and fifty cents`. Document unsupported language and currency combinations.

## Phase 5 — Date and time helpers

- [x] Accept date strings, supported numeric inputs, DateTimeInterface and Carbon. Store CarbonImmutable internally. Respect explicit timezones, otherwise use the app timezone. Reject impossible dates. Provide explicit `fromTimestamp()` to avoid numeric ambiguity.
- [x] Implement `format(string $format = 'Y-m-d H:i:s')` and terminal `toCarbon(): Carbon\Carbon` returning an independent mutable copy. Test timezone conversion, leap days, DST boundaries and original input preservation.
- [x] Implement `toLongMonth()`, `toShortMonth()`, `toLongDay()` and `toShortDay()` using the active locale. Support month numbers 1–12 and ISO weekdays 1–7, Monday through Sunday. Test numeric and date inputs, localized names and out-of-range values.
- [x] Implement static `getAllMonths($formatter, $format)` and `getAllDays($formatter, $format, $startingDay)`. Create the default IntlDateFormatter at runtime with the active locale, FULL date and NONE time. Default to ICU `MMMM` for months and `EEEE` for days.
- [x] Preserve numeric keys. Return months keyed 1–12 and weekdays keyed by ISO number. Default to START_WITH_SUNDAY with key order 7, 1–6. Support START_WITH_MONDAY with order 1–7. Test custom formatters and patterns without mutating caller state.

## Phase 6 — Array helpers

- [x] Implement `sortKeysBy(array $listOfKeys = [])` and alias `sortKeyByListOf()`. Preserve requested key order, numeric keys and null values. Ignore missing or repeated keys, omit unlisted keys and preserve the current array for an empty list.
- [x] Implement `toArr(): array` and `collect(): Illuminate\Support\Collection`. Verify stable original values, reset, JSON conversion and the optional Collection macro.
- [x] Implement IteratorAggregate, Countable, read-only ArrayAccess and JsonSerializable. Test foreach, explicit iterator traversal in a while loop, independent iterators, null offsets and rejected writes.

## Phase 7 — Sirius utilities

### 7.1 Local operations

- [x] Implement `calculateDistanceInMeters($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000): float` using Haversine. Validate finite coordinates, latitude ±90, longitude ±180 and a positive radius. Test identical points, symmetry, date-line crossings, near-antipodal points and custom radii without automatic rounding.
- [x] Implement recursive `setNullIfBlank(mixed $data, bool $keepZero = false, bool $keepEmptyArray = false, bool $keepEmptyString = false): mixed`. Convert numeric zero, string zero, empty arrays, empty strings and whitespace to null unless preserved. Retain booleans, objects, nonblank values and array keys.
- [x] Test each flag independently and together. Verify the supplied nested example yields `[null, 1, null, 2, null, 3, [null, 2, null]]`.

### 7.2 Country details

- [x] Implement `getCountry(string $countryCode): array` using Laravel HTTP Client and REST Countries. Normalize alpha-2 and alpha-3 codes to uppercase. Require a configured API key for requests and use bearer authentication. Document the response shape and keep credentials out of logs.
- [x] Cache only validated successful country responses under `sirius-country-{CODE}`, forever by default. Support configurable TTL, cache store, disabled caching, timeout and bounded retries. Implement `forgetCountry()`.
- [x] Use HTTP fakes and prevent stray network requests. Verify missing credentials, invalid codes, authentication errors, missing countries, rate limits, timeouts, malformed payloads, cache hits, expiry and invalidation. No real API key is required for tests.

## Phase 8 — Integration and acceptance

- [x] Audit every method across direct factories, globals, facade and bound instances. Check immutable chains, terminal values, optional dependencies, exception messages, macro collisions and configuration caching.
- [x] Audit the English docs for each feature. Include signatures, parameters, defaults, return types, basic and chained examples, expected outputs, edge cases, exceptions, dependencies and configuration. Replace placeholder examples as features ship and remove stale availability claims.
- [x] Verify welcome page, dashboard, sidebar, breadcrumbs, On this page, previous/next links, footer, mobile navigation and both themes. Confirm Livewire navigation and all documented routes work with the internal package.
- [x] Verify clean package installation, docs path installation and migration guidance. Review the supported CI matrix and distinguish local results from remote results.
- [x] Run `composer test` in both projects and `npm run build` in docs. Resolve failures, record evidence below and review all remaining unchecked tasks with the owner.

## Verification log

| Phase or task | Environment | Checks and result | Remaining work |
| --- | --- | --- | --- |
| Planning only | PHP 8.5.13, ICU 77.1 | Read-only Intl probe confirmed lowercase `nol` for Indonesian zero | Implementation awaits approval |
| 1.1 Package | Windows, PHP 8.3.37 and 8.5.13, Laravel 13.48.0, no phone library | Composer resolved on PHP 8.3. Both composer test runs passed Pint, Larastan and 3 Pest tests with 14 assertions. | PHP 8.4 and remaining combinations are configured in CI but have not run locally. |
| 1.1 Compatibility | Isolated Windows checkout, PHP 8.3.37, Laravel 12.77.0 with libphonenumber | composer test passed with 3 tests and 14 assertions. | Remote GitHub Actions has not run. |
| 1.2 Integration | PHP 8.5.13, Laravel 13.48.0, Windows junction | composer test passed Pint, PHPStan and 11 Pest tests with 71 assertions. Verified provider discovery, source identity, cached config, both publishing tags, production build and Chromium navigation on desktop and mobile. | Remote docs CI requires a readable sibling repository. |
| 2 Package | Windows, PHP 8.5.13 / Laravel 13 and isolated PHP 8.3.37 / Laravel 12 with the phone library | Both composer test runs passed Pint, Larastan, Rector and 26 tests with 148 assertions. Verified metadata-only dumps and dd termination in a subprocess. | PHP 8.4, the remaining matrix combinations and Linux-only Peck have not run locally. |
| 2 Documentation | Windows, PHP 8.5.13 / Laravel 13 | composer test passed 13 tests with 105 assertions. Production build passed. Chromium verified all nine guide links and sections, desktop and 360px layouts, and Livewire navigation between Installation, Immutable wrappers and String. | GitHub Actions has not run locally. |
| 3 String helpers | Windows, PHP 8.5 / Laravel 13 without libphonenumber | composer test passed with 69 tests and 281 assertions. Three formatting tests skipped as expected. | PHP 8.4 and Linux-only Peck remain unverified locally. |
| 3 Optional phone library | Isolated Windows checkout, PHP 8.3 / Laravel 12 with libphonenumber 9 | composer test passed with 71 tests and 292 assertions. Only the missing-dependency test was skipped. | Both dependency states were covered across the two runs. |
| 3 Documentation | PHP 8.5 / Laravel 13 | composer test passed with 20 tests and 158 assertions. Production build passed. Chromium verified ten sections, syntax highlighting language, copying, Livewire navigation and 320px layout. | Remote CI has not been run. |
| 4 Number helpers | Windows, PHP 8.5 / Laravel 13, ICU 77.1 | composer test passed with 113 tests and 416 assertions. Native Indonesian zero was nol. | Three optional phone tests skipped. PHP 8.4, remaining matrix combinations and Linux-only Peck were not run locally. |
| 4 Compatibility | Isolated Windows copy, PHP 8.3 / Laravel 12, ICU 72.1 with libphonenumber | composer test passed with 115 tests and 427 assertions. Native Indonesian zero was kosong. | Only the missing-dependency test skipped. |
| 4 Documentation | Windows, PHP 8.5 / Laravel 13 | composer test passed with 21 tests and 192 assertions. Production build passed. Chromium verified ten sections and links, highlighted code, copy feedback, currency outputs, Livewire navigation and 320px layout. | Vite reported a chunk size warning. Remote CI has not run. |
| 4 Indonesian zero | PHP 8.3 / ICU 72.1 and PHP 8.5 / ICU 77.1 | Five regression cases failed before the fix on ICU 72.1. Both environments now spell zero as nol. Package composer test passed 116 and 114 tests respectively. Docs passed 21 tests, the build and a Chromium check. | Phone dependency skips as above. ICU still determines the decimal separator. |
| 4 Indonesian decimal separator | PHP 8.3 / ICU 72.1 and PHP 8.5 / ICU 77.1 | Normalized titik to koma. Compared 40,002 spell() outputs per locale for id, id_ID, en and en_US. All matched across both environments. Package composer test passed 117 and 115 tests respectively. Docs passed 21 tests, production build and Chromium check. | Optional phone skips as above. The comparison covers sampled inputs and locales only. |
| 5 Date and time | Windows, PHP 8.5 / Laravel 13, ICU 77.1 | composer test passed 134 tests with 500 assertions, including 19 date tests covering timezone handling, DST, immutable chains and localized calendar lists. | Three optional phone tests skipped. PHP 8.4, other matrix combinations and Linux-only Peck remain unverified locally. |
| 5 Compatibility | Isolated Windows copy, PHP 8.3 / Laravel 12, ICU 72.1 with libphonenumber | composer test passed 136 tests with 511 assertions. | Only the missing-dependency phone test skipped. |
| 5 Documentation | Windows, PHP 8.5 / Laravel 13 | composer test passed 22 tests with 220 assertions. Production build passed. Chromium verified eight sections and links, highlighting, copy feedback, Livewire navigation and the 320px layout. | Vite reported a chunk size warning. Remote CI has not run. |
| 6 Array helpers | Windows, PHP 8.5 / Laravel 13 | composer test passed 143 tests with 545 assertions. Verified key selection, collection macros, immutable exports, iteration, read-only offsets and JSON. | Three optional phone tests skipped. PHP 8.4, other matrix combinations and Linux-only Peck remain unverified locally. |
| 6 Compatibility | Isolated Windows copy, PHP 8.3 / Laravel 12 with libphonenumber | composer test passed 145 tests with 556 assertions. | Only the missing-dependency phone test skipped. |
| 6 Documentation | Windows, PHP 8.5 / Laravel 13 | composer test passed 23 tests with 245 assertions. Production build passed. Chromium verified seven sections and links, highlighting, copy feedback, JSON output, Livewire navigation and the 320px layout. | Vite reported a chunk size warning. Remote CI has not run. |
| 7 Sirius utilities | Windows, PHP 8.5 / Laravel 13 | composer test passed 193 tests with 695 assertions, including 50 utility tests. HTTP fakes covered REST Countries v5, caching and failures with stray requests blocked. | Three optional phone tests skipped. A Windows service manifest write failed on the first parallel run. Both Pest and composer test passed on rerun. No live API call was made. |
| 7 Compatibility | Isolated Windows copy, PHP 8.3 / Laravel 12 with libphonenumber | composer test passed 195 tests with 706 assertions. | Missing-dependency test skipped. PHP 8.4, other matrix combinations and Linux-only Peck remain unverified locally. |
| 7 Documentation | Windows, PHP 8.5 / Laravel 13 | composer test passed 25 tests with 281 assertions. Production build passed. Chromium verified nine sections and links, copy feedback, highlighting, distance outputs, Livewire navigation and 320px layout. | Vite reported a chunk size warning. Remote CI has not run. |
| 8 API acceptance | Windows, PHP 8.5 / Laravel 13 without the optional phone library | composer test passed 200 tests with 821 assertions. Verified seven entry paths, immutable chains, terminal types, exceptions and macro collisions. Three phone formatting tests skipped. | No live country service credentials used. |
| 8 Compatibility | Windows, PHP 8.3 / Laravel 12 with libphonenumber 9 | composer test passed 202 tests with 832 assertions. Only the missing-dependency test skipped. | Reviewed the 12-job CI matrix. PHP 8.4, remaining version and phone combinations, Linux-only Peck and remote GitHub Actions were not run locally. |
| 8 Installation and migration | Fresh sibling copies, PHP 8.5 / Laravel 13 | Composer validated both manifests. Fresh installs, package discovery, path junction, migrations, config and translation publishing, cached overrides and macros passed. The isolated package and docs suites passed. Reviewed legacy conflict and migration guidance. | Migration guidance was reviewed without production data. |
| 8 Docs and UI | Windows, PHP 8.5 / Laravel 13, Chromium | composer test passed 27 tests with 487 assertions. npm ci and production build passed in a fresh checkout. The workspace production build passed. Verified welcome, dashboard, all ten guide routes, desktop sidebar, mobile drawer at 320px, both themes, Livewire navigation, breadcrumbs, section links, previous and next, and footer. | Vite reported a chunk size warning. No browser errors observed. No checklist items remain open. |

### Full compatibility matrix — 2026-12-19

This local Windows run supersedes the earlier PHP matrix coverage gaps. Each row used a separate package checkout with its own Composer resolution. The runtime, installed framework version and phone library state were checked before running `composer test` (Pint, Larastan, Rector and Pest). All 12 runs exited successfully.

| PHP | ICU | Laravel | Brick Math | libphonenumber | Passed | Skipped | Assertions | Result |
| --- | --- | --- | --- | --- | ---: | ---: | ---: | --- |
| 8.3.37 | 72.1 | 12.77.0 | 0.14.8 | off | 200 | 3 | 821 | Pass |
| 8.3.37 | 72.1 | 12.77.0 | 0.14.8 | 9.0.45 | 202 | 1 | 832 | Pass |
| 8.3.37 | 72.1 | 13.48.0 | 1.0.0 | off | 200 | 3 | 821 | Pass |
| 8.3.37 | 72.1 | 13.48.0 | 1.0.0 | 9.0.45 | 202 | 1 | 832 | Pass |
| 8.4.29 | 77.1 | 12.77.0 | 0.14.8 | off | 200 | 3 | 821 | Pass |
| 8.4.29 | 77.1 | 12.77.0 | 0.14.8 | 9.0.45 | 202 | 1 | 832 | Pass |
| 8.4.29 | 77.1 | 13.48.0 | 1.0.0 | off | 200 | 3 | 821 | Pass |
| 8.4.29 | 77.1 | 13.48.0 | 1.0.0 | 9.0.45 | 202 | 1 | 832 | Pass |
| 8.5.13 | 77.1 | 12.77.0 | 0.14.8 | off | 200 | 3 | 821 | Pass |
| 8.5.13 | 77.1 | 12.77.0 | 0.14.8 | 9.0.45 | 202 | 1 | 832 | Pass |
| 8.5.13 | 77.1 | 13.48.0 | 1.0.0 | off | 200 | 3 | 821 | Pass |
| 8.5.13 | 77.1 | 13.48.0 | 1.0.0 | 9.0.45 | 202 | 1 | 832 | Pass |

Without the optional library, three phone formatting tests skip. With it installed, only the missing-dependency test skips. Both branches passed on every PHP and Laravel pairing.

An additional output comparison matched 145 shared samples across all 12 installations, including calendar labels, Indonesian and English spellout, currencies, decimal parsing, DST, text, arrays, blank normalization and distance. Three additional phone samples (ID, US and SG) matched across the six installations with phone support. No package behavior needed correction.

The Laravel 13.48.0 docs app passed `composer test` on PHP 8.4.29 and 8.5.13 (27 tests and 487 assertions each). The docs build passed with a Vite chunk size warning. Chromium verified the installation guide and copy action at 320px.

The docs lockfile requires PHP 8.4.1 or newer, even though the library supports PHP 8.3. The PHP 8.3 platform check rejected the locked dependencies as expected. The installation guide and README now explain this distinction and the docs workflow targets both PHP 8.4 and 8.5. The package requirements are unchanged.

Remote GitHub Actions and Linux-only Peck have not been run locally.
