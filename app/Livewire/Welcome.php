<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Welcome extends Component
{
    public function render(): View
    {
        return view('welcome', ['helpers' => config()->array('docs.helpers')]);
    }
}
