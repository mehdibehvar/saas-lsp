<?php

namespace App\Transformers;

class TestTransformer extends BaseTransformer
{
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
}
