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

namespace App\Core\Attribute\Repositories;

use App\Core\Attribute\Entities\Attribute;
use App\Core\Term\Entities\Term;
use App\Core\Term\Repositories\TermRepository;
use App\Repositories\BaseRepository;

class AttributeRepository extends BaseRepository
{
    protected $termRepository;

    protected $fieldSearchable = [
        'id'                    => '=',
        'name_fa'               => 'like',
        'is_filterable'         => 'like',
        'is_active'             => 'like',
        'is_important'          => 'like',
        'is_effective_in_price' => 'like',
    ];

    public function __construct(TermRepository $termRepository)
    {
        $this->termRepository = $termRepository;

        parent::__construct(app());
    }

    public function model()
    {
        return Attribute::class;
    }

    public function getAllAttributesForCategory(Term $category, bool $isEffectiveInPrice = true, bool $isActive = true,$template = 'attribute')
    {
        $attributes = $category->attributes()
            ->with('values')
            ->where('is_effective_in_price', $isEffectiveInPrice)
            ->where('is_active', $isActive)
            ->where('template', $template)
            ->get()
        ;

        // Recursively get attributes from parent categories
        if ($category->parent_id) {
            $parentCategory   = $this->termRepository->find($category->parent_id);
            $parentAttributes = $this->getAllAttributesForCategory($parentCategory, $isEffectiveInPrice, $isActive,$template);
            $attributes       = $attributes->concat($parentAttributes);
        }

        return $attributes;
    }
}
