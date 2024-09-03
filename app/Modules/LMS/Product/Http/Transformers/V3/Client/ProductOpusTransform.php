<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\LMS\Product\Entities\ProductOpus;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class ProductOpusTransform extends BaseTransformer
{
    protected array $defaultIncludes = [
        'product',
        'user',
        'mediaFile',
        'sourceFile',
    ];

    public function includeProduct(ProductOpus $productOpus): Item
    {
        $product = $productOpus->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }

    public function includeMediaFile(ProductOpus $productOpus): Item
    {
        $mediaFile = $productOpus->mediaFile;

        return $this->item($mediaFile, new AttachmentTransformer($this->request));
    }

    public function includeSourceFile(ProductOpus $productOpus): Item
    {
        $sourceFile = $productOpus->sourceFile;

        return $this->item($sourceFile, new AttachmentTransformer($this->request));
    }

    public function includeUser(ProductOpus $productOpus): Item
    {
        $user = $productOpus->user;

        return $this->item($user, new SafeUserTransformer($this->request));
    }
}
