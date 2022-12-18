<?php


namespace App\Modules\Product\Models\Product;


use App\Core\Enum;
use App\Modules\Product\Casts\ProductItemTypeCast;

/**
 * @method static static CHAPTER()
 * @method static static VIDEO()
 * @method static static PODCAST()
 * @method static static TEXT()
 * @method static static QUIZ()
 * @method static static WEBINAR()
 * @method static static KATA()
 * @method static static HEADING()
 * @method static static FORM()
 * @method static static INTRO()
 * @method static static INTERVIEW()
 * @method static static CERTIFICATION()
 * @method static static CONTEST()
 * @method static static ASSESSMENT()
 */

class ProductItemType extends Enum
{
    private const CHAPTER = 1;
    private const VIDEO = 2;
    private const PODCAST =3;
    private const TEXT= 4;
    private const QUIZ = 5;
    private const WEBINAR = 6;
    private const KATA = 7;
    private const HEADING = 8;
    private const FORM = 9;
//    private const CERTIFICATION = 10;
    private const CONTEST = 10;
    private const ASSESSMENT = 11;
    private const INTRO = 12;
    private const INTERVIEW = 13;

    public static function castUsing(array $arguments): string
    {
        return ProductItemTypeCast::class;
    }
}