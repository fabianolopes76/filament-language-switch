<?php

namespace BezhanSalleh\FilamentLanguageSwitch\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LocaleChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public string $locale,
        public ?string $previousLocale = null
    ) {
    }
}
