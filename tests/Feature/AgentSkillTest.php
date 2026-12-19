<?php

use Illuminate\Support\Facades\Http;
use Laravel\Boost\Install\SkillComposer;
use Laravel\Boost\Install\ThirdPartyPackage;
use Laravel\Roster\ProjectManager;
use Sirius\Utils\Support\SkillInstaller;

test('Boost discovers the linked package guidelines and consumer skill', function (): void {
    $package = ThirdPartyPackage::discover(app(ProjectManager::class))->get('sirius/utils');
    expect($package)->toBeInstanceOf(ThirdPartyPackage::class)
        ->and($package->hasSkills)->toBeTrue()
        ->and($package->hasGuidelines)->toBeTrue()
        ->and(app(SkillComposer::class)->skills()->has('sirius-utils-development'))->toBeTrue();
});

test('the AI Agent Skill guide renders locally between installation and wrappers', function (): void {
    Http::fake();

    app()->bind(SkillInstaller::class, function (): never {
        throw new RuntimeException('Rendering a guide must not resolve the installer.');
    });

    $guide = $this->get('/getting-started/ai-agent-skill')->assertOk()->assertSee('AI Agent Skill')
        ->assertSee('rel="prev"', false)->assertSee('rel="next"', false)
        ->assertSee('wire:navigate', false)->assertSee('data-copy-code', false);

    $topics = config('docs.started.ai-agent-skill.topics');
    expect($topics)->toHaveCount(11);
    foreach ($topics as $id => $topic) {
        $guide->assertSee('href="#' . $id . '"', false)->assertSee('id="' . $id . '"', false)->assertSee($topic['title']);
        if (isset($topic['code'])) {
            $guide->assertSee($topic['code']);
        }
    }

    $keys = array_keys(config('docs.started'));
    expect(array_slice($keys, 1, 3))->toBe(['installation', 'ai-agent-skill', 'wrappers']);
    Http::assertNothingSent();
});
