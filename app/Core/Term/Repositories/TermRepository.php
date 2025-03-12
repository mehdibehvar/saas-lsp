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

use App\Core\Term\Criteria\FilterTypeAndModuleCriteria;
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

    protected array $customFilters = [
        'filter_type_and_module' => FilterTypeAndModuleCriteria::class,
    ];

    public function model()
    {
        return Term::class;
    }

    /**
     * Sync terms.
     *
     * Syncs terms for a given entity.
     *
     * @return mixed
     *
     * @throws \Exception
     *
     * @author Behnam Moradi
     */
    public function syncTerms(Model $targetModel, array $tags, array $categories, ?int $mainCategory = null)
    {
        $terms = [];

        // If mainCategory is set and not in categories list, add it
        if (null !== $mainCategory && !\in_array($mainCategory, $categories, true)) {
            $categories[] = $mainCategory;
        }

        foreach ($categories as $categoryId) {
            $terms[(int) $categoryId] = [
                'term_id'   => (int) $categoryId,
                'term_type' => TermType::Category->value,
                'is_main'   => (int) $mainCategory === (int) $categoryId,
            ];
        }

        if (null !== $tags) {
            foreach ($tags as $tagId) {
                $terms[(int) $tagId] = [
                    'term_id'   => (int) $tagId,
                    'term_type' => TermType::Tag->value,
                ];
            }
        }

        // Ensure only unique terms
        $uniqueTerms = array_unique($terms, SORT_REGULAR);

        // Ensure only one main category
        $mainCategories = array_filter($uniqueTerms, static function ($term) {
            return $term['is_main'] ?? false;
        });

        // Throw exception if more than one main category
        if (\count($mainCategories) > 1) {
            throw new \Exception('Only one main category is allowed per entity.');
        }

        return $targetModel->terms()->sync($uniqueTerms);
    }
}
