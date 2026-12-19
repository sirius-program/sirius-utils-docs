<?php

use App\Livewire\Documentation;
use App\Livewire\Welcome;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Welcome::class)->name('home');
Route::redirect('/docs', '/getting-started/introduction')->name('docs');

foreach (config()->array('docs.groups') as $section => $group) {
    foreach (config()->array("docs.$section") as $slug => $page) {
        $path = '/' . $group['prefix'] . '/' . $slug;
        Route::livewire($path, Documentation::class)->name("$section.$slug");
        Route::permanentRedirect("/docs/$slug", $path);
    }
}
