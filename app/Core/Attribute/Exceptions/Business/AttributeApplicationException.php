<?php

declare(strict_types=1);

namespace App\Core\Attribute\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class AttributeApplicationException extends BusinessException
{
    private const EFFECTIVE_AT_PRICE_OF_CATEGORY_EXISTS = 'امکان افزودن بیشتر از یک ویژگی موثر در قیمت برای دسته بندی %S وجود ندارد!';

    private const ATTRIBUTE_DOES_NOT_EXIST = 'ویژگی وجود ندارد';

    public static function effectiveAtPriceOfCategoryExists(string $categoryName): self
    {
        return new self(sprintf(self::EFFECTIVE_AT_PRICE_OF_CATEGORY_EXISTS, $categoryName));
    }

    public static function attributeDoesNotExist(): self
    {
        return new self(self::ATTRIBUTE_DOES_NOT_EXIST);
    }
}
