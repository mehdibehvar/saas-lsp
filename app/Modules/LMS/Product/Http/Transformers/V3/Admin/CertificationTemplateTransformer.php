<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Product\Http\Transformers\V3\Admin;

use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Modules\LMS\Product\Entities\CertificationTemplate;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class CertificationTemplateTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'creator',
        'media',
    ];

    public function includeCreator(CertificationTemplate $certificationTemplate): Item
    {
        $creator = $certificationTemplate->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }

    public function includeMedia(CertificationTemplate $certificationTemplate): Item
    {
        $media = $certificationTemplate->media->first();

        return $this->item($media, new MediaTransformer($this->request), 'media');
    }
}
