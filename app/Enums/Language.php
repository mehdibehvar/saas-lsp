<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Enum for commonly used languages with their ISO 639-1 codes
 */
enum Language: string
{
    case Persian = 'fa';
    case English = 'en';
    case Arabic = 'ar';
    case Turkish = 'tr';
    case French = 'fr';
    case German = 'de';
    case Spanish = 'es';
    case Italian = 'it';
    case Russian = 'ru';
    case Chinese = 'zh';
    case Japanese = 'ja';
    case Korean = 'ko';
    case Hindi = 'hi';
    case Urdu = 'ur';

    /**
     * Get the full name of the language
     */
    public function getName(): string
    {
        return match($this) {
            self::Persian => 'Persian',
            self::English => 'English',
            self::Arabic => 'Arabic',
            self::Turkish => 'Turkish',
            self::French => 'French',
            self::German => 'German',
            self::Spanish => 'Spanish',
            self::Italian => 'Italian',
            self::Russian => 'Russian',
            self::Chinese => 'Chinese',
            self::Japanese => 'Japanese',
            self::Korean => 'Korean',
            self::Hindi => 'Hindi',
            self::Urdu => 'Urdu',
        };
    }

    /**
     * Get the native name of the language
     */
    public function getNativeName(): string
    {
        return match($this) {
            self::Persian => 'فارسی',
            self::English => 'English',
            self::Arabic => 'العربية',
            self::Turkish => 'Türkçe',
            self::French => 'Français',
            self::German => 'Deutsch',
            self::Spanish => 'Español',
            self::Italian => 'Italiano',
            self::Russian => 'Русский',
            self::Chinese => '中文',
            self::Japanese => '日本語',
            self::Korean => '한국어',
            self::Hindi => 'हिन्दी',
            self::Urdu => 'اردو',
        };
    }

    /**
     * Get all available languages as an array
     *
     * @return array<string, string>
     */
    public static function getAll(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn ($case) => $case->getName(), self::cases())
        );
    }

    /**
     * Get all available languages with their native names
     *
     * @return array<string, string>
     */
    public static function getAllWithNativeNames(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn ($case) => $case->getNativeName(), self::cases())
        );
    }
}
