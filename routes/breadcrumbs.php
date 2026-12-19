<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as Trail;

Breadcrumbs::for('home', function (Trail $trail): void {
    $trail->push('Home', route('home'));
});

foreach (config()->array('docs.groups') as $section => $group) {
    $pages = config()->array("docs.$section");
    $first = $section . '.' . array_key_first($pages);

    foreach ($pages as $slug => $page) {
        $name = "$section.$slug";
        Breadcrumbs::for($name, function (Trail $trail) use ($group, $first, $page, $name): void {
            $trail->parent('home');
            $trail->push($group['label'], route($first));
            $trail->push($page['title'], route($name));
        });
    }
}
