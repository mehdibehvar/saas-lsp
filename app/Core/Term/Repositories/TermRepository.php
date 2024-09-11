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

namespace App\Core\Term\Repositories;

use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class TermRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'         => '=',
        'type'       => 'in',
        'slug'       => 'like',
        'name_en'    => 'like',
        'name_fa'    => 'like',
        'module'     => 'in',
        'created_at' => 'like',
        'updated_at' => 'like',
        'posts.type' => 'in',
    ];

    public function model()
    {
        return Term::class;
    }

    public function syncTerms(Model $targetModel, array $tags, array $categories, ?int $mainCategory = null)
    {
        $terms = [];

        $categories[] = $mainCategory;

        foreach ($categories as $categoryId) {
            $terms[] = [
                'term_id'   => (int) $categoryId,
                'term_type' => TermType::Category->value,
                'is_main'   => $mainCategory === $categoryId,
            ];
        }

        if (null !== $tags) {
            foreach ($tags as $tagId) {
                $terms[] = [
                    'term_id'   => (int) $tagId,
                    'term_type' => TermType::Tag->value,
                ];
            }
        }

        return $targetModel->terms()->sync($terms);
    }
}
