# Sirius Utils implementation plan

**Status** — Phases 1–8 complete (57/57). Phases 9–15 complete (39/39).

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

## AI Agent Skill roadmap

The skill helps developers use `sirius/utils` in their Laravel applications. Keep package maintenance rules in the package's `AGENTS.md`. All instructions, metadata, examples and user documentation are in English. The agent can reply in the user's language.

Each phase follows the testing, documentation and verification rules above. Record results under the verification log as work proceeds. Keep the skill in the package and use the same files for Boost, standalone and manual installation. The installed package determines the skill content. There is no independent skill version or release process.

## Phase 9 — AI Skill Foundation and Laravel Boost Integration

### 9.1 Package resources

- [x] Add discovery and metadata tests. Create `resources/boost/skills/sirius-utils-development/SKILL.md` with matching directory and YAML name, a task-specific description and concise entry instructions.
- [x] Add `agents/openai.yaml` with the display name **Sirius Utils Development** and a starter prompt. Validate both metadata files and their consistency.
- [x] Add `resources/boost/guidelines/core.blade.php` with package conventions, activation guidance and a pointer to the skill. Keep detailed examples in the references.

### 9.2 Discovery and maintenance

- [x] Verify that a Laravel consumer with Boost can discover the skill and guidelines through Composer. Confirm that a consumer without Boost can still install, boot and use the package. Composer installation alone must never write to an agent directory.
- [x] Update the package `AGENTS.md` to require coordinated changes to implementation, tests, English docs, relevant skill references, generated signatures, applicable prompt scenarios, checklist and verification log. Retain four-space indentation and the `composer test` requirement.

**Acceptance criteria** — Boost discovers the expected package resources, the package works without Boost, and installing dependencies does not modify consumer agent settings.

## Phase 10 — Skill References and Agent Behavior

### 10.1 Entry instructions and routing

- [x] Keep `SKILL.md` below 300 lines. Include a task-to-API decision table, links to focused references and instructions to load only the material needed for the current task.
- [x] Cover requests that omit the package name. Prefer suitable Sirius Utils helpers, follow established application conventions and use native PHP or Laravel where appropriate. Limit refactoring to the requested scope and preserve existing behavior.
- [x] Require the agent to verify the installed API, configuration and dependencies. Never invent methods, parameters, defaults or return types. Explain missing dependencies and obtain approval before changing them unless already authorized.

### 10.2 Reference library

- [x] Write `references/getting-started.md` for factories, the facade, bound inputs, global helpers, immutable chains and terminal values. Favor global helpers for transformations and `Sirius::` for utilities.
- [x] Write `string.md` and `number.md` for encoding, encryption, initials, phone handling, exact decimals, rounding, locale-aware formatting and currency spellout. Include precision and credential-handling pitfalls.
- [x] Write `date-time.md`, `array.md` and `utilities.md` for timezones, calendar indices, array keys and iteration, distance, blank normalization and country lookups. Include invalid inputs and expected results.
- [x] Write `configuration.md`, `exceptions.md`, `testing.md`, `best-practices.md` and `migration.md`. Include optional dependencies, safe debugging, legacy data, configuration caching and HTTP fakes.
- [x] Distribute relevant examples across controllers, actions, Eloquent accessors and mutators, form requests, API resources, Blade, Livewire, services, Pest and PHPUnit. Pair common mistakes with working alternatives and explain when each API fits.

**Acceptance criteria** — All eleven references are reachable from the skill. A consumer can select an API, understand its dependencies and follow a checked example without loading the entire reference library.

## Phase 11 — API Reference Generator and Validation

### 11.1 Generated signatures

- [x] Inventory public consumer APIs, global functions, facade targets, optional macros and supported entry points. Distinguish internal classes and document exclusions. Map each public operation to a reference.
- [x] Implement `composer skills:generate` using PHP Reflection. Render stable signatures with parameter names, types, defaults and return types inside explicit generated sections. Preserve all handwritten content and reject missing or ambiguous section markers.
- [x] Implement read-only `composer skills:check`. Report stale signatures, undocumented public operations, invalid metadata, missing files and broken reference links with actionable diagnostics. Verify that successive generation runs produce identical files.

### 11.2 Examples and activation scenarios

- [x] Test controlled executable examples against expected values. Use Laravel integration tests for framework-dependent examples, fake external services and avoid executing arbitrary Markdown content.
- [x] Add positive, negative and ambiguous prompt scenarios with expected behavior, including unsupported APIs. Validate the scenarios automatically and provide a separate procedure for recording real agent activation results.
- [x] Run `skills:check` through `composer test` and the package CI workflow. Prove a deliberate API or reference mismatch fails the check in an isolated fixture and that regeneration repairs it.

**Acceptance criteria** — Checks detect API drift without modifying files. Regeneration preserves prose, examples pass and prompt fixture validation is reported separately from live model evaluation.

## Phase 12 — Standalone Skill Installer

### 12.1 Agent selection

- [x] Expose `php artisan sirius-utils:skills:install` in the Laravel console. Map Codex to `.agents/skills/sirius-utils-development/` and Claude Code to `.claude/skills/sirius-utils-development/` under the consuming project only.
- [x] Use Laravel Prompts for interactive multiselect and detect existing agent directories. Support repeatable `--agent=codex`, `--agent=claude-code`, `--all` and non-interactive operation. Test unknown agents, contradictory options, missing selections and cancellation.
- [x] Detect Boost and recommend its native installation flow. Allow standalone installation to independent destinations. Protect Boost-managed files from takeover, including with `--force`.

### 12.2 File safety

- [x] Produce one operation plan for preview and execution. `--dry-run` reports creations, updates, skips and conflicts without writing files, directories, manifests or backups.
- [x] Track ownership and checksums per agent in a project-local manifest. Keep repeated installations idempotent. Preserve unowned files and manual edits by default. Back up modified files before any explicitly authorized replacement with `--force`.
- [x] Restrict writes to validated project paths. Reject traversal, unsafe symlinks, junction escapes and tampered manifest paths. Roll back partial multi-agent writes and restore the prior manifest on failure.

**Acceptance criteria** — Fresh, repeated and multi-agent installation pass in temporary fixtures. Previews match actual changes. Conflict, write-failure and path-safety tests leave unrelated files intact.

## Phase 13 — Skill Update, Status and Uninstall

### 13.1 Inspect and update

- [x] Implement `php artisan sirius-utils:skills:status` as a read-only comparison of package files, the manifest and installed copies. Identify absent, current, outdated, locally modified, missing, unmanaged and Boost-managed files.
- [x] Implement `php artisan sirius-utils:skills:update`. Use checksums to distinguish upstream changes from local edits. Add new files, refresh unchanged managed files and retire obsolete owned files safely.

### 13.2 Remove and recover

- [x] Implement `php artisan sirius-utils:skills:uninstall`. Remove only verified installer-owned files and empty managed directories. Preserve unrelated content, backups, other agents and Boost installations.
- [x] Reuse agent selection, preview, conflict handling, backup and rollback rules for update and uninstall. Test partial installs, corrupted manifests, missing files, user edits, repeated commands and interrupted writes in isolated directories.

**Acceptance criteria** — Each command reports the actual state and a usable exit status. A complete install, inspect, update and uninstall cycle leaves user-owned files intact.

## Phase 14 — Documentation and Real-world Integration

### 14.1 Consumer documentation

- [x] Add **AI Agent Skill** under **Getting Started**, between **Installation** and **Immutable Wrappers**. Use the existing Livewire routes, Sirius UI components, Diglactic breadcrumbs, section navigation, highlighted copyable examples and footer.
- [x] Cover Overview, Supported AI Agents, Installation with Laravel Boost, Standalone Installation, Manual Installation, Updating the Skill, Checking Installation Status, Uninstalling the Skill, Example Prompts, Troubleshooting and Frequently Asked Questions.
- [x] Provide tested commands, expected outcomes, examples of implicit activation, conflict recovery and guidance for other agents using Boost or manual installation. Link the guide from both READMEs.

### 14.2 Consumer integration

- [x] Install the package skill in `sirius-utils-docs` through Laravel Boost. Preserve existing agent selections, skills and custom instructions. Verify the managed files, guidelines and reference paths against the local Composer package.
- [x] Test guide navigation, section links, previous and next destinations, copied commands, dark and light themes, and the mobile menu. Verify that rendering documentation does not run installers or contact external services.

**Acceptance criteria** — The docs application is a working Boost consumer. Users can choose a supported installation method and follow the complete lifecycle from the English guide.

## Phase 15 — Compatibility Testing and Acceptance

### 15.1 Package and consumer verification

- [x] Run the package matrix for PHP 8.3, 8.4 and 8.5 with Laravel 12 and 13, with and without the optional phone library. Confirm deterministic generated references across supported runtimes.
- [x] Verify clean consumer installs with Boost, without Boost and through manual copying. Exercise Codex, Claude Code and multi-agent project layouts. Check Windows and Linux path behavior where available and record untested environments.
- [x] Exercise the activation scenarios with available agents. Record agent names, prompts, observed choices and limitations. Distinguish installation checks and automated fixtures from actual model behavior.

### 15.2 Final review

- [x] Run `composer skills:check`, `composer test` in both projects and `npm run build` in docs. Verify the docs PHP 8.4 and 8.5 workflow targets, browser behavior and CI wiring. Resolve regressions and rerun affected checks.
- [x] Update the verification log with versions, pass and skip counts, installer safety results, integration evidence, untested cases and any remaining blockers. Review open checklist items with the owner before declaring completion.

**Acceptance criteria** — Results are reproducible from a clean checkout. The log separates local checks, remote CI and live agent evaluations. Every unfinished item is explicitly identified.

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

### Phases 9–15 — AI Agent Skill verification

#### Development checks

| Scope | Package Pest results | Docs Pest results |
| --- | --- | --- |
| 9–10 Discovery, metadata and references | 201 passed, 3 skipped, 827 assertions | 28 passed, 491 assertions |
| 11 Generator and activation fixtures | 203 passed, 3 skipped, 843 assertions | 28 passed, 491 assertions |
| 12–13 Standalone lifecycle | 219 passed, 3 skipped, 951 assertions | 28 passed, 491 assertions |
| 14–15 Guide and final local run | 219 passed, 3 skipped, 951 assertions | 29 passed, 544 assertions |

Both working directories passed `composer validate --strict` and `composer test`. Package `composer skills:check` passed independently and runs in `composer test` through `test.php`. Tests change a copied API section, verify read-only failure, regenerate twice, compare with the expected content and reject malformed markers or missing files.

#### Windows package matrix

Each table cell reports passed tests / skipped tests / assertions for one complete `composer test` run in an isolated Composer installation. Each run checked the same committed-format references. The two right columns differ only in optional phone support.

| PHP | ICU | Laravel | Without phone library | libphonenumber 9.0.45 |
| --- | --- | --- | --- | --- |
| 8.3.37 | 72.1 | 12.77.0 | 219 / 3 / 951 | 221 / 1 / 962 |
| 8.3.37 | 72.1 | 13.48.0 | 219 / 3 / 951 | 221 / 1 / 962 |
| 8.4.29 | 77.1 | 12.77.0 | 219 / 3 / 951 | 221 / 1 / 962 |
| 8.4.29 | 77.1 | 13.48.0 | 219 / 3 / 951 | 221 / 1 / 962 |
| 8.5.13 | 77.1 | 12.77.0 | 219 / 3 / 951 | 221 / 1 / 962 |
| 8.5.13 | 77.1 | 13.48.0 | 219 / 3 / 951 | 221 / 1 / 962 |

Three formatting cases skip when the library is absent. The missing-library case skips when installed. Two initial PHP 8.4 / Laravel 13 jobs hit concurrent replacements of Testbench’s services.php on Windows. Enabling Testbench’s per-worker cache when Pest supplies TEST_TOKEN fixed the collision. All 12 jobs passed on rerun.

#### Installation and documentation

- Laravel Boost 2.11.2 discovered the linked package and guidelines. After selecting the package and skill, `php artisan boost:update --no-discover --no-interaction` generated the matching 13 files and added the package guideline in docs. The previous seven skills and existing instructions were preserved. The project ignores local Boost settings and generated directories. A fresh checkout requires opt-in.
- A separate Laravel 13 docs consumer started with empty agent directories. Composer did not create a skill. Boost produced matching copies for Codex and Claude Code. Status recognized both destinations. Standalone installation refused takeover with `--force --dry-run`.
- Without Boost, Testbench exercised both agents individually and together. The 16 installer cases covered selection, previews, repeat runs, ownership, stale and missing files, tampering, local changes, backups, uninstall, junctions and recovery after a simulated second-agent failure. All 16 passed with 108 assertions on Ubuntu under WSL with PHP 8.5.2, including the Linux symlink case. A manual shell copy in an empty Linux destination matched the full source directory.
- The docs suite passed on PHP 8.4.29 and 8.5.13 with Laravel 13.48.0, 29 tests and 544 assertions each. Rendering the guide required no installer or Laravel HTTP request. `npm run build` passed with a chunk-size warning and an optional Fontaine notice.
- Chromium verified Livewire navigation from Installation to AI Agent Skill to Immutable wrappers, breadcrumbs, 11 section links, theme switching, highlighting, the copy confirmation, footer navigation and the mobile menu. All eight clipboard payloads matched the displayed commands with an instrumented clipboard. A 320 px viewport had no horizontal page overflow.
- Both GitHub workflows call `composer ci:check`, which includes `composer test`. Linux Peck passed in both projects after allowing the required metadata filename term `openai`. Remote GitHub Actions and the complete Linux matrix were not exercised.

#### Agent behavior

The automated fixture check validates the structure of `tests/Fixtures/skill-prompts.json` and the presence of all three intent categories. Separately, an independent Codex agent evaluated the following prompts using the supplied skill description and references.

| Prompt | Observed decision |
| --- | --- |
| Show 12.05 in Indonesian words and IDR in a Laravel invoice resource. | Use an exact decimal string, Indonesian spellout and explicit IDR formatting. |
| Normalize 081234567890 for storage in our Laravel app. | Check libphonenumber and the ID region before sanitizing to international digits. |
| Write a database index migration for the orders table. | Skip the skill and use a Laravel migration. |
| Add a responsive sidebar to the dashboard. | Skip the skill and follow the application's UI conventions. |
| Make the name URL friendly. Should we be able to get the original back? | Clarify whether the user wants a slug or reversible Base64URL. |
| Use Sirius Utils to calculate compound interest with toInterest(). | Identify the missing API and ask for compounding and rounding rules. |

This review observed model decisions with supplied metadata. Native automatic discovery in a fresh Codex session remains unmeasured. Claude Code was unavailable for live prompt evaluation. Its installation layout was verified separately. No implementation checklist items remain open.

### CI follow-up — IDR precision

The submitted Actions log showed six failures involving whole-rupiah rounding. The original runner's ICU version was absent. Ubuntu under WSL (PHP 8.5.2, ICU 74.2) reported two digits by default. Forcing the formatter to report zero IDR fraction digits in a disposable copy reproduced all six observed outputs. The workflow now prints PHP, ICU and the native IDR precision for each job.

The package defaults IDR to two decimals for both display and spellout. Explicit precision still wins, and other currencies retain Intl defaults. The isolated zero-digit simulation passed all 21 formatting and spelling cases after the fix. The same 21 tests (77 assertions) passed in each of the 12 Windows matrix environments. The full unmodified-runtime Pest suite on WSL and Windows package `composer test` each passed 220 tests with 956 assertions and three optional phone cases skipped. Docs `composer test` passed 29 tests with 544 assertions. The docs build passed with a chunk-size warning and the rendered Number guide contained the revised precision rule. Remote Actions results for this fix remain unverified.

### Documentation navigation and project files

The docs now use grouped Livewire routes under /getting-started and /helpers, following the sirius-cruddy-docs structure. The sidebar, breadcrumbs and article links follow the same page order. The package license and separate package and documentation changelogs load from local Markdown at request time.

On Windows with PHP 8.5.13, `composer test` passed in docs (31 tests, 619 assertions) and the package (220 tests, 956 assertions, three optional phone tests skipped). Nine focused tests passed with isolated route and configuration caches enabled (147 assertions). The build passed with a Vite chunk-size warning. Chromium verified redirects, license text, both Sirius UI tabs, keyboard navigation, Livewire transitions and the mobile menu at 320 px.

### Introduction and helper navigation

The Introduction now links to the five helper guides and demonstrates immutable string transformations. Chromium verified the copy button and Livewire navigation through String, Number, Date & Time, Array and Sirius Utilities in that order. The mobile Introduction fit a 320 px viewport. The package README links to the GitHub docs repository and uses the same example and guide order.

On Windows with PHP 8.5.13, `composer test` passed in docs (32 tests, 626 assertions) and the package (220 tests, 956 assertions, three optional phone tests skipped). The docs build passed with the existing Vite chunk-size warning.

### Laravel consumer installation

A fresh Laravel 13.48.0 application installed sirius/utils from the GitHub VCS repository on dev-master. Tinker printed AL before configuration was published. Both publish tags produced the expected files. After installing the optional phone library, 081234567890 normalized to 6281234567890. Chromium verified the five copy buttons and the installation section link at 320 px.

On Windows with PHP 8.5.13, `composer test` passed in docs (33 tests, 630 assertions) and the package (220 tests, 956 assertions, three optional phone tests skipped). The production build passed with the existing Vite chunk-size warning.

### Sirius Helpers 1.3.0 migration notes

- [x] Compare the legacy and current source, document breaking changes in the 2.0.0 package changelog and verify the migration example and changelog page.

On Windows with PHP 8.5.13 and Laravel 13.48.0 in docs, `composer skills:generate` and `composer skills:check` passed. Both `composer test` runs passed with 220 package tests (956 assertions, three optional phone tests skipped) and 32 docs tests (629 assertions). No production data was migrated.
