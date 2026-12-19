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
    public string $name;

    public function mount(): void
    {
        $this->name = request()->route()->getName();
    }

    public function render(): View
    {
        $groups = config()->array('docs.groups');
        $pages = [];
        foreach ($groups as $section => $group) {
            foreach (config()->array("docs.$section") as $slug => $item) {
                $pages["$section.$slug"] = ['category' => $group['label']] + $item;
            }
        }

        $page = $pages[$this->name];
        $sections = match (true) {
            isset($page['sections']) => $page['sections'],
            isset($page['topics'])   => array_map(fn (array $topic) => $topic['title'], $page['topics']),
            isset($page['code'])     => ['example' => 'Terminal'],
            default                  => ['helpers' => 'Explore the helpers', 'status' => 'Using the guides'],
        };

        $keys = array_keys($pages);
        $index = array_search($this->name, $keys, true);

        return view('livewire.documentation', [
            'groups'   => $groups,
            'pages'    => $pages,
            'page'     => $page,
            'sections' => $sections,
            'previous' => $keys[$index - 1] ?? null,
            'next'     => $keys[$index + 1] ?? null,
        ]);
    }
}
