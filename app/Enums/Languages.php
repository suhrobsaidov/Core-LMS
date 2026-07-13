<?php

declare(strict_types=1);

namespace App\Enums;

enum Languages: string
{
    case English = 'en';
    case Uzbek = 'uz';
    case Russian = 'ru';
    case Kazakh = 'kk';
    case Kyrgyz = 'ky';
    case Tajik = 'tg';
    case Turkmen = 'tk';
    case Other = 'other';

    public function label(): string
    {
        return match($this) {
            self::English => 'English',
            self::Uzbek => 'Uzbek',
            self::Russian => 'Russian',
            self::Kazakh => 'Kazakh',
            self::Kyrgyz => 'Kyrgyz',
            self::Tajik => 'Tajik',
            self::Turkmen => 'Turkmen',
            self::Other => 'Other',
        };
    }
}