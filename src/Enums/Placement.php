<?php

namespace BezhanSalleh\FilamentLanguageSwitch\Enums;

enum Placement: string
{
    case TopLeft = 'top-left';
    case TopCenter = 'top-center';
    case TopRight = 'top-right';
    case BottomLeft = 'bottom-left';
    case BottomCenter = 'bottom-center';
    case BottomRight = 'bottom-right';

    public function getClasses(): string
    {
        return match ($this) {
            self::TopLeft => 'top-4 left-4',
            self::TopCenter => 'top-4 left-1/2 -translate-x-1/2',
            self::TopRight => 'top-4 right-4',
            self::BottomLeft => 'bottom-4 left-4',
            self::BottomCenter => 'bottom-4 left-1/2 -translate-x-1/2',
            self::BottomRight => 'bottom-4 right-4',
        };
    }
}
