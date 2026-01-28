<?php

use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;

it('can set and get locales', function () {
    $switch = new LanguageSwitch();
    $switch->locales(['en', 'fr', 'de']);

    expect($switch->getLocales())->toBe(['en', 'fr', 'de']);
});

it('can set and get labels', function () {
    $switch = new LanguageSwitch();
    $switch->labels([
        'en' => 'English',
        'fr' => 'Français',
    ]);

    expect($switch->getLabels())->toBe([
        'en' => 'English',
        'fr' => 'Français',
    ]);
});

it('can set circular mode', function () {
    $switch = new LanguageSwitch();

    expect($switch->isCircular())->toBeFalse();

    $switch->circular();

    expect($switch->isCircular())->toBeTrue();
});

it('can set flags only mode', function () {
    $switch = new LanguageSwitch();

    expect($switch->isFlagsOnly())->toBeFalse();

    $switch->flagsOnly();

    expect($switch->isFlagsOnly())->toBeTrue();
});

it('can generate language badge', function () {
    $switch = new LanguageSwitch();
    $switch->labels(['en' => 'English']);

    expect($switch->getLanguageBadge('en'))->toBe('EN');
});
