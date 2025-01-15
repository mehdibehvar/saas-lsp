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

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Entities\Post;
use App\Repositories\BaseRepository;

/**
 * Repository class for handling Post entity operations.
 *
 * This repository provides methods for interacting with Post entities in the CMS module.
 * It extends the BaseRepository and implements default ordering by created_at in descending order.
 *
 * @property array<string, string> $fieldSearchable Defines searchable fields and their search methods
 *
 * @method Post                                            create(array $attributes)
 * @method Post                                            update(array $attributes, $id)
 * @method Post                                            find($id, $columns = ['*'])
 * @method Post                                            findOrFail($id, $columns = ['*'])
 * @method \Illuminate\Database\Eloquent\Collection|Post[] all($columns = ['*'])
 *
 * @author Behnam Moradi
 */
class PostRepository extends BaseRepository
{
    /**
     * Searchable fields configuration.
     *
     * Defines which fields can be searched and their corresponding search methods:
     * - 'like' for partial matches
     * - '=' for exact matches
     * - 'in' for multiple value matches
     *
     * @var array<string, string>
     */
    protected $fieldSearchable = [
        'title'     => 'like',
        'content'   => 'like',
        'meta'      => 'like',
        'slug'      => 'like',
        'note'      => 'like',
        'author_id' => '=',
        'type'      => 'in',
        'status'    => 'in',
        'tags.slug' => 'like',
    ];

    /**
     * Specify Model class name.
     *
     * @return string The fully qualified class name of the model
     */
    public function model()
    {
        return Post::class;
    }

    /**
     * Apply default scope to the model query.
     *
     * Orders posts by created_at in descending order (newest first) by default.
     * This ensures consistent ordering across all repository queries.
     */
    protected function applyScope(): void
    {
        parent::applyScope();
        $this->model = $this->model->orderBy('created_at', 'desc');
    }
}
