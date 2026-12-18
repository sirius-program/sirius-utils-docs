<?php

use App\Livewire\Documentation;
use App\Livewire\Welcome;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Welcome::class)->name('home');
Route::livewire('/dashboard', Documentation::class)->name('dashboard');
Route::permanentRedirect('/docs/pengantar', '/docs/introduction');
Route::permanentRedirect('/docs/instalasi', '/docs/installation');
Route::livewire('/docs/{slug}', Documentation::class)->name('docs');
