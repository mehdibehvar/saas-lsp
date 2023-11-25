<?php

namespace App\Transformers;

use League\Fractal\Resource\Collection;

class TestTransformer extends BaseTransformer
{
    protected array $blackListFields = [
        'id'
    ];

    protected array $additionalFields = [
        'views_count'
    ];

    /**
     * List of resources to automatically include
     *
     * @var array
     */
    protected array $defaultIncludes = [
        'author'
    ];

    /**
     * Include Author
     *
     * @param Book $book
     * @return \League\Fractal\Resource\Item
     */
    public function includeAuthor($d)
    {
        // dd($d);

        return $this->item(['ud' => 'hello'], new ImageTransformer($this->request));
    }

    public function addViewsCount($model): int
    {
        return 100;
    }
}
