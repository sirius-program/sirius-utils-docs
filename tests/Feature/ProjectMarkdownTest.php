<?php

use App\Support\ProjectMarkdown;
use Composer\InstalledVersions;
use Illuminate\Support\Facades\File;

test('the license page displays the package license', function (): void {
    $license = file(InstalledVersions::getInstallPath('sirius/utils') . '/LICENSE.md', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $this->get(route('started.license'))->assertOk()
        ->assertSee('id="license-text"', false)
        ->assertSee($license[0])->assertSee($license[1]);
});

test('the changelog separates the two Markdown sources in Sirius tabs', function (): void {
    $reader = new ProjectMarkdown;
    $package = $reader->packageChanges()->toHtml();
    $docs = $reader->docsChanges()->toHtml();
    expect($package)->not->toBe($docs);

    $this->get(route('started.changelog'))->assertOk()
        ->assertSee('role="tablist"', false)
        ->assertSeeInOrder(['Changelog sources', 'Package', 'Documentation'])
        ->assertSeeInOrder([trim($package), trim($docs)], false)
        ->assertSee('id="release-notes"', false);
});

test('Markdown rendering strips unsafe HTML and links and handles absent or empty content', function (): void {
    $path = base_path() . '/CHANGELOG.md';
    File::shouldReceive('isFile')->with($path)->andReturn(false, true, true);
    File::shouldReceive('isReadable')->with($path)->andReturnTrue();
    File::shouldReceive('get')->with($path)->andReturn("# Changelog\n", "## Changes\n\n**Fixed** [bad](javascript:alert(1))\n\n<script>alert(1)</script>");

    $reader = new ProjectMarkdown;
    expect($reader->docsChanges())->toBeNull()
        ->and($reader->docsChanges())->toBeNull()
        ->and($reader->docsChanges()->toHtml())->toContain('<strong>Fixed</strong>')->not->toContain('<script', 'javascript:');
});
