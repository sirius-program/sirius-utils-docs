<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class Documentation extends Component
{
    #[Locked]
    public ?string $slug = null;

    public function render(): View
    {
        $guides = config()->array('docs.guides');
        $helpers = config()->array('docs.helpers');
        $pages = $guides + $helpers;
        abort_if($this->slug !== null && !isset($pages[$this->slug]), 404);

        $page = $pages[$this->slug] ?? null;
        $sections = match (true) {
            $page === null         => ['intro' => 'About Sirius Utils'],
            isset($page['topics']) => array_map(fn (array $topic) => $topic['title'], $page['topics']),
            isset($page['result']) => ['example' => 'PHP / Laravel example', 'result' => 'Result'],
            isset($page['code'])   => ['example' => 'Terminal'],
            default                => ['status' => 'Development status'],
        };

        $keys = array_keys($pages);
        $index = array_search($this->slug, $keys, true);

        return view('livewire.documentation', [
            'guides'   => $guides,
            'helpers'  => $helpers,
            'pages'    => $pages,
            'page'     => $page,
            'sections' => $sections,
            'previous' => $index === false ? null : $keys[$index - 1] ?? null,
            'next'     => $index === false ? null : $keys[$index + 1] ?? null,
        ]);
    }
}
