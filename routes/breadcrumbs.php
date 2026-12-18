<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as Trail;

Breadcrumbs::for('dashboard', function (Trail $trail): void {
    $trail->push('Dashboard', route('dashboard'));
});

Breadcrumbs::for('home', function (Trail $trail): void {
    $trail->push('Sirius Utils', route('home'));
});

Breadcrumbs::for('docs', function (Trail $trail, string $slug): void {
    $pages = config()->array('docs.guides') + config()->array('docs.helpers');
    $trail->parent('dashboard');
    $trail->push($pages[$slug]['title'], route('docs', $slug));
});
