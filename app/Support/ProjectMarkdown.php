<?php

declare(strict_types=1);

namespace App\Support;

use Composer\InstalledVersions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use League\CommonMark\Extension\NormalizeHeadings\NormalizeHeadingsExtension;

final class ProjectMarkdown
{
    public function license(): ?HtmlString
    {
        return $this->read(InstalledVersions::getInstallPath('sirius/utils'), 'LICENSE.md');
    }

    public function packageChanges(): ?HtmlString
    {
        return $this->read(InstalledVersions::getInstallPath('sirius/utils'), 'CHANGELOG.md');
    }

    public function docsChanges(): ?HtmlString
    {
        return $this->read(base_path(), 'CHANGELOG.md');
    }

    private function read(?string $directory, string $filename): ?HtmlString
    {
        if ($directory === null) {
            return null;
        }

        $path = $directory . '/' . $filename;
        if (!File::isFile($path) || !File::isReadable($path)) {
            return null;
        }

        $text = trim(Str::replaceMatches('/\A# Changelog\h*(?:\R|\z)/i', '', File::get($path)));
        if ($text === '') {
            return null;
        }

        return new HtmlString(Str::markdown($text, [
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
            'normalize_headings' => ['min_level' => 3, 'rebase_to_min_level' => true],
        ], [new NormalizeHeadingsExtension]));
    }
}
