<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Enum for commonly used locales (language + region combinations)
 * Following ISO 15897 standard (language_REGION format)
 */
enum Locale: string
{
    // Persian locales
    case Persian_Iran = 'fa_IR';
    case Persian_Afghanistan = 'fa_AF';
    
    // English locales
    case English_US = 'en_US';
    case English_UK = 'en_GB';
    case English_Australia = 'en_AU';
    case English_Canada = 'en_CA';
    
    // Arabic locales
    case Arabic_Saudi = 'ar_SA';
    case Arabic_UAE = 'ar_AE';
    case Arabic_Egypt = 'ar_EG';
    
    // Turkish locales
    case Turkish_Turkey = 'tr_TR';
    
    // French locales
    case French_France = 'fr_FR';
    case French_Canada = 'fr_CA';
    case French_Belgium = 'fr_BE';
    
    // German locales
    case German_Germany = 'de_DE';
    case German_Austria = 'de_AT';
    case German_Switzerland = 'de_CH';
    
    // Spanish locales
    case Spanish_Spain = 'es_ES';
    case Spanish_Mexico = 'es_MX';
    case Spanish_Argentina = 'es_AR';
    
    // Other locales
    case Italian_Italy = 'it_IT';
    case Russian_Russia = 'ru_RU';
    case Chinese_China = 'zh_CN';
    case Chinese_Taiwan = 'zh_TW';
    case Japanese_Japan = 'ja_JP';
    case Korean_Korea = 'ko_KR';
    case Hindi_India = 'hi_IN';
    case Urdu_Pakistan = 'ur_PK';

    /**
     * Get the language code (ISO 639-1) part of the locale
     */
    public function getLanguageCode(): string
    {
        return explode('_', $this->value)[0];
    }

    /**
     * Get the region/country code (ISO 3166-1) part of the locale
     */
    public function getRegionCode(): string
    {
        return explode('_', $this->value)[1];
    }

    /**
     * Get the Language enum instance for this locale
     */
    public function getLanguage(): Language
    {
        return Language::from($this->getLanguageCode());
    }

    /**
     * Get the display name of the locale
     */
    public function getName(): string
    {
        return match($this) {
            self::Persian_Iran => 'Persian (Iran)',
            self::Persian_Afghanistan => 'Persian (Afghanistan)',
            self::English_US => 'English (United States)',
            self::English_UK => 'English (United Kingdom)',
            self::English_Australia => 'English (Australia)',
            self::English_Canada => 'English (Canada)',
            self::Arabic_Saudi => 'Arabic (Saudi Arabia)',
            self::Arabic_UAE => 'Arabic (UAE)',
            self::Arabic_Egypt => 'Arabic (Egypt)',
            self::Turkish_Turkey => 'Turkish (Turkey)',
            self::French_France => 'French (France)',
            self::French_Canada => 'French (Canada)',
            self::French_Belgium => 'French (Belgium)',
            self::German_Germany => 'German (Germany)',
            self::German_Austria => 'German (Austria)',
            self::German_Switzerland => 'German (Switzerland)',
            self::Spanish_Spain => 'Spanish (Spain)',
            self::Spanish_Mexico => 'Spanish (Mexico)',
            self::Spanish_Argentina => 'Spanish (Argentina)',
            self::Italian_Italy => 'Italian (Italy)',
            self::Russian_Russia => 'Russian (Russia)',
            self::Chinese_China => 'Chinese (China)',
            self::Chinese_Taiwan => 'Chinese (Taiwan)',
            self::Japanese_Japan => 'Japanese (Japan)',
            self::Korean_Korea => 'Korean (Korea)',
            self::Hindi_India => 'Hindi (India)',
            self::Urdu_Pakistan => 'Urdu (Pakistan)',
        };
    }

    /**
     * Get the native name of the locale
     */
    public function getNativeName(): string
    {
        return match($this) {
            self::Persian_Iran => 'فارسی (ایران)',
            self::Persian_Afghanistan => 'فارسی (افغانستان)',
            self::English_US => 'English (United States)',
            self::English_UK => 'English (United Kingdom)',
            self::English_Australia => 'English (Australia)',
            self::English_Canada => 'English (Canada)',
            self::Arabic_Saudi => 'العربية (السعودية)',
            self::Arabic_UAE => 'العربية (الإمارات)',
            self::Arabic_Egypt => 'العربية (مصر)',
            self::Turkish_Turkey => 'Türkçe (Türkiye)',
            self::French_France => 'Français (France)',
            self::French_Canada => 'Français (Canada)',
            self::French_Belgium => 'Français (Belgique)',
            self::German_Germany => 'Deutsch (Deutschland)',
            self::German_Austria => 'Deutsch (Österreich)',
            self::German_Switzerland => 'Deutsch (Schweiz)',
            self::Spanish_Spain => 'Español (España)',
            self::Spanish_Mexico => 'Español (México)',
            self::Spanish_Argentina => 'Español (Argentina)',
            self::Italian_Italy => 'Italiano (Italia)',
            self::Russian_Russia => 'Русский (Россия)',
            self::Chinese_China => '中文 (中国)',
            self::Chinese_Taiwan => '中文 (台灣)',
            self::Japanese_Japan => '日本語 (日本)',
            self::Korean_Korea => '한국어 (대한민국)',
            self::Hindi_India => 'हिन्दी (भारत)',
            self::Urdu_Pakistan => 'اردو (پاکستان)',
        };
    }

    /**
     * Get all available locales as an array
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
     * Get all available locales with their native names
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

    /**
     * Get all locales for a specific language
     *
     * @param Language|string $language Language enum or ISO 639-1 language code
     * @return array<string, string>
     */
    public static function getAllForLanguage(Language|string $language): array
    {
        $languageCode = $language instanceof Language ? $language->value : $language;
        
        $filtered = array_filter(
            self::cases(),
            fn ($case) => str_starts_with($case->value, $languageCode . '_')
        );

        return array_combine(
            array_map(fn ($case) => $case->value, $filtered),
            array_map(fn ($case) => $case->getName(), $filtered)
        );
    }
}
