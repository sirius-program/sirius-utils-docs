<?php

use App\Livewire\Documentation;
use App\Livewire\Welcome;

test('the grouped menu links every Livewire page', function (): void {
    $menu = $this->get('/getting-started/introduction')->assertOk()
        ->assertSee('wire:navigate', false)
        ->assertSeeInOrder(['Getting Started', 'Installation', 'AI Agent Skill', 'Immutable wrappers', 'License', 'Changelog', 'Helpers', 'String'])
        ->assertDontSee('Dashboard')->assertDontSee('File and URL');

    foreach (config('docs.groups') as $section => $group) {
        foreach (config("docs.$section") as $slug => $page) {
            $url = route("$section.$slug");
            expect($url)->toBe(url($group['prefix'] . '/' . $slug));
            $menu->assertSee($url);
            $this->get($url)->assertOk()->assertSeeLivewire(Documentation::class)
                ->assertSeeInOrder(['<article', '>' . e($group['label']) . '</p>', '<h1', e($page['title']) . '</h1>'], false)
                ->assertSee($page['description']);
            $this->get("/docs/$slug")->assertStatus(301)->assertRedirect($url);
        }
    }
    $this->get('/docs')->assertRedirectToRoute('started.introduction');
    $this->get('/docs/file')->assertNotFound();
    $this->get('/docs/url')->assertNotFound();
});

test('the introduction previews the helpers in reading order and demonstrates immutability', function (): void {
    $slugs = ['string', 'number', 'date-time', 'array', 'utilities'];
    expect(array_keys(config('docs.helpers')))->toBe($slugs);

    $this->get(route('started.introduction'))->assertOk()
        ->assertSee('href="#helpers"', false)
        ->assertSeeInOrder(array_column(config('docs.helpers'), 'description'))
        ->assertSee(config('docs.started.introduction.example'));

    $name = sString('Ada Lovelace');
    expect($name->toInitials()->toString())->toBe('AL')
        ->and($name->toString())->toBe('Ada Lovelace');
});

test('installation walks Laravel consumers through Composer and optional setup', function (): void {
    $this->get(route('started.installation'))->assertOk()
        ->assertDontSee('sibling directories')
        ->assertDontSeeText('sirius-utils-docs')
        ->assertSeeInOrder([
            'composer config repositories.sirius-utils vcs https://github.com/sirius-program/sirius-utils.git',
            'composer require "sirius/utils:dev-master"',
            'composer show sirius/utils',
            'php artisan tinker --execute',
            'php artisan vendor:publish --tag=sirius-utils-config',
            'php artisan vendor:publish --tag=sirius-utils-lang',
            'composer require giggsey/libphonenumber-for-php',
            'REST_COUNTRIES_API_KEY',
        ]);
});

test('unknown documentation pages return 404', function (): void {
    $this->get('/docs/unknown')->assertNotFound();
});

test('documentation uses Sirius controls and route breadcrumbs', function (): void {
    $this->get('/helpers/string')
        ->assertOk()
        ->assertSee('data-sir-menu', false)
        ->assertSee('data-sir-dialog-open="docs-menu"', false)
        ->assertSee('class="sir-card', false)
        ->assertSeeInOrder(['data-sir-breadcrumb', 'href="' . route('home') . '"', 'wire:navigate', 'Home', 'Helpers', 'aria-current="page"', 'String', '</ol>'], false);
});

test('section links target the current article and the footer returns to the top', function (): void {
    $this->get('/helpers/string')
        ->assertSee('On this page')
        ->assertSee('href="#example"', false)
        ->assertSee('id="example"', false)
        ->assertSee('href="#result"', false)
        ->assertSee('id="result"', false)
        ->assertSee('rel="prev"', false)
        ->assertSee('rel="next"', false)
        ->assertSee('href="#docs-top"', false)
        ->assertSee('id="docs-top"', false);

    $this->get('/getting-started/introduction')
        ->assertSee('href="#status"', false)
        ->assertDontSee('href="#result"', false);
});

test('welcome page links to the guide and examples', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeLivewire(Welcome::class)
        ->assertSee(route('started.introduction'))
        ->assertSee('id="example"', false)
        ->assertSee('php artisan tinker')
        ->assertDontSee('data-sir-menu', false)
        ->assertDontSee('type="search"', false);
});
