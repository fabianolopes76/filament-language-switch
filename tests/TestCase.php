<?php

namespace BezhanSalleh\FilamentLanguageSwitch\Tests;

use BezhanSalleh\FilamentLanguageSwitch\FilamentLanguageSwitchServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            FilamentLanguageSwitchServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app): void
    {
        config()->set('database.default', 'testing');
    }
}
