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

namespace App\Modules\Portfolio\Services;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Repositories\AttributeRepository;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Http\Resources\Web\PortfolioAddOrEditResourceTransformer;
use Illuminate\Http\Request;

class PortfolioCrudDataService
{
    public function __construct(
        private readonly TermRepository      $termRepository,
        private readonly BrandRepository     $brandRepository,
        private readonly AttributeRepository $attributeRepository,
    )
    {
    }

    public function load(Request $request, Portfolio $portfolio)
    {

        $portfolio->load(['categories', 'tags', 'attributes', 'attachments' => function ($query) {
            $query->orderByDesc('id');
        }]);

        $category = $this->termRepository
            ->newQuery()
            ->where('id', $request->get('category_id', $portfolio?->mainCategory?->id))
            ->first();

        $categories = $this->termRepository
            ->newQuery()
            ->where('type', TermType::Category->value)
            ->where('module', TermModule::Portfolio->value)
            ->get();

        $tags = $this->termRepository
            ->newQuery()
            ->where('type', TermType::Tag->value)
            ->get();

        $brands = $this->brandRepository->all(['id', 'name_fa']);

        $attributes = $this->attributeRepository
            ->where('entity', AttributeEntity::Portfolio)
            ->get();

        $gallery = $portfolio->attachments->where('type', AttachmentType::GALLERY);

        return (new PortfolioAddOrEditResourceTransformer($request, $portfolio))
            ->setCategories($categories)
            ->setCategory($category)
            ->setTags($tags)
            ->setBrands($brands)
            ->setAttributes($attributes)
            ->setGallery($gallery)
            ->transform();
    }
}
