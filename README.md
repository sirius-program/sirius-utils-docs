# Sirius Utils documentation

Keep two sibling directories named `sirius-utils` and `sirius-utils-docs`. Composer links the local library into `vendor/sirius/utils` using a symlink or Windows junction. Both projects must be present before installing dependencies.

Run `composer install` in the package. For a fresh docs checkout, run `composer setup` here, then `composer test`. Use PHP 8.5 for the docs development tools. Run `npm run dev` while editing the UI. Source edits in the package are visible immediately. After changing the package manifest, run `composer update sirius/utils` here and review the lockfile.

The docs workflow checks out the sibling package from the same GitHub owner by default. Set the repository variable `SIRIUS_UTILS_REPOSITORY` to override the owner/repository. A private package repository requires a read-only `SIRIUS_UTILS_READ_TOKEN` secret. The package itself has an independent compatibility workflow.

See [the implementation checklist](IMPLEMENTATION_PLAN.md) for feature status. The [installation guide](/docs/installation) is available in the running app.
