<?php

use App\Livewire\Documentation;
use App\Livewire\Welcome;

test('dashboard uses Livewire navigation', function (): void {
    $this->get('/dashboard')
        ->assertOk()
        ->assertSeeLivewire(Documentation::class)
        ->assertSee('wire:navigate', false)
        ->assertSee('Helper categories');
});

test('every documentation page is linked and accessible', function (): void {
    $dashboard = $this->get('/dashboard');

    foreach (config('docs.guides') + config('docs.helpers') as $slug => $page) {
        $url = route('docs', $slug);
        $dashboard->assertSee($url);
        $this->get($url)->assertOk()->assertSee($page['description']);
    }
});

test('unknown documentation pages return 404', function (): void {
    $this->get('/docs/unknown')->assertNotFound();
});

test('documentation uses Sirius controls and route breadcrumbs without global search', function (): void {
    $this->get('/docs/string')
        ->assertOk()
        ->assertSee('data-sir-menu', false)
        ->assertSee('data-sir-dialog-open="docs-menu"', false)
        ->assertSee('class="sir-card', false)
        ->assertSeeInOrder(['data-sir-breadcrumb', 'href="' . route('dashboard') . '"', 'wire:navigate', 'Dashboard', 'aria-current="page"', 'String', '</ol>'], false)
        ->assertDontSee('type="search"', false)
        ->assertDontSee('Search documentation');
});

test('section links target the current article and the footer returns to the top', function (): void {
    $this->get('/docs/string')
        ->assertSee('On this page')
        ->assertSee('href="#example"', false)
        ->assertSee('id="example"', false)
        ->assertSee('href="#result"', false)
        ->assertSee('id="result"', false)
        ->assertSee('rel="prev"', false)
        ->assertSee('rel="next"', false)
        ->assertSee('href="#docs-top"', false)
        ->assertSee('id="docs-top"', false);

    $this->get('/docs/introduction')
        ->assertSee('href="#status"', false)
        ->assertDontSee('href="#result"', false);
});

test('welcome page links to the separate Livewire dashboard and examples', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeLivewire(Welcome::class)
        ->assertSee(route('dashboard'))
        ->assertSee(route('docs', 'introduction'))
        ->assertSee('id="example"', false)
        ->assertSee('php artisan tinker')
        ->assertDontSee('data-sir-menu', false)
        ->assertDontSee('type="search"', false);
});

test('English guide URLs preserve links to the previous guides', function (): void {
    $this->get('/docs/pengantar')->assertRedirectToRoute('docs', 'introduction');
    $this->get('/docs/instalasi')->assertRedirectToRoute('docs', 'installation');

    $this->get('/docs/introduction')
        ->assertSee('lang="en"', false)
        ->assertSee('Getting started')
        ->assertSee('Development status')
        ->assertSee('Installation');
});
