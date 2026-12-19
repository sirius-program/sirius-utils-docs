# Sirius Utils documentation

Keep two sibling directories named `sirius-utils` and `sirius-utils-docs`. Composer links the local library into `vendor/sirius/utils` using a symlink or Windows junction. Both projects must be present before installing dependencies.

Run `composer install` in the package. For a fresh docs checkout, run `composer setup` here, then `composer test`. Use PHP 8.4.1 or later in the 8.4 or 8.5 series for the locked docs dependencies. Pest 5 requires PHP 8.4 and the locked Symfony components require PHP 8.4.1. Run `composer check-platform-reqs --lock` before installing. Run `npm run dev` while editing the UI. Source edits in the package are visible immediately. After changing the package manifest, run `composer update sirius/utils` here and review the lockfile.

The docs workflow checks out the sibling package from the same GitHub owner by default. Set the repository variable `SIRIUS_UTILS_REPOSITORY` to override the owner/repository. A private package repository requires a read-only `SIRIUS_UTILS_READ_TOKEN` secret. The package itself has an independent compatibility workflow.

## AI Agent Skill

Open the [AI Agent Skill guide](http://sirius-utils-docs.test/getting-started/ai-agent-skill) on Laravel Herd or visit `/getting-started/ai-agent-skill` on your local server. The [guide source](config/docs.php) includes Boost, standalone and manual installation, example prompts and recovery steps.

Boost settings and generated skills are local to this checkout. Run `php artisan boost:install` or, for an existing setup, `php artisan boost:update` interactively. Select `sirius/utils` and `sirius-utils-development` alongside your existing selections. Check `php artisan sirius-utils:skills:status` and look for the skill and its references under your agent’s skills directory. Restart the agent after updating.

## Maintaining the guides

The menu, breadcrumbs and named Livewire routes use the group and page order in `config/docs.php`. Add introductory pages under `started` and API pages under `helpers`. The License page reads the installed package’s `LICENSE.md`. The Changelog tabs read the package and docs root `CHANGELOG.md` files independently.

Each API guide in `config/docs.php` identifies its package class with `api`. List the relevant method names in each topic's `methods` array. A topic can override the class for shared entry points. The page reads signatures from the linked package. Keep the English explanations, edge cases, examples and expected outputs in the topic. Run `php artisan test --filter=ApiReferenceTest` to check coverage and `composer test` to verify the complete app.

The package workflow covers PHP 8.3, 8.4 and 8.5 with Laravel 12 and 13, both with and without the optional phone library. The docs workflow tests PHP 8.4 and 8.5 with Laravel 13 and Node.js 22. A local test run covers the installed environment only.

See [the implementation checklist](IMPLEMENTATION_PLAN.md) for verification results. The running app includes the [installation guide](/getting-started/installation) and [migration notes](/getting-started/wrappers#migration).
