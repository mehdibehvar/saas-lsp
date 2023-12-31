# How Use ?
---

### Command for make controller, repository, transformer for specific model

> php artisan make:v3 "App\Modules\Shop\Entities\Order"

---

### APIBaseController

All api controller must extend this `APIBaseController` class. Conventional crud methods are implemented in this class.

One of these methods is the `keyValList` method, which is used for select2 plugin js.




## PostTransformer Explanation

```php

<?php

namespace App\Modules\CMS\Http\Transformers\V3\Client;

use App\Core\Comment\Http\Transformers\V3\Client\CommentTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Transformers\DateTimeTransformer;
use App\Modules\CMS\Entities\Post;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class PostTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'views',
    ];

    protected array $blackListFields = [
         'created_at',
         'updated_at',
     ];

     protected array $fieldsTransformer = [
       'published_at'=> DateTimeTransformer::class,
     ];
     
    protected array $availableIncludes = [
        'comments',
        'approved_comments',
    ];

    protected array $defaultIncludes = [
        'user',
        'main_category',
        'categories',
        'tags'
    ];

    public function includeUser(Post $post): Item
    {
        $user = $post->user;
        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeCategories(Post $post): Collection
    {
        $categories = $post->categories;

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeMainCategory(Post $post)
    {
        $category = $post->mainCategory()->first();
        return is_null($category)
            ? $this->null() :
            $this->item($category, new TermTransformer($this->request), 'mainCategory');
    }

    public function includeTags(Post $post): Collection
    {
        $tags = $post->tags;

        return $this->collection($tags, new TermTransformer($this->request), 'tags');
    }

    public function includeComments(Post $post): Collection
    {
        $comments = $post->comments;
        return $this->collection($comments, new CommentTransformer($this->request), 'comments');
    }

    public function includeApprovedComments(Post $post): Collection
    {
        $comments = $post->approvedComments;
        return $this->collection($comments, new CommentTransformer($this->request), 'approvedComments');
    }

    public function addViews(Post $post)
    {
        return $post->views;
    }
}

```

The `PostTransformer` is a crucial component in the transformation process of `Post` entities for API responses in a Laravel application. It utilizes the `League\Fractal` package, providing a structured and customizable approach to formatting data. Let's break down the key components of this transformer:

## Basic Information
**Namespace**: `App\Modules\CMS\Http\Transformers\V3\Client`

**Extends**: `BaseTransformer`
### Properties
### `$additionalFields`
An array defining additional fields to be included in the API response, such as `'views'`.

### `$blackListFields`

The `blackListFields` property is an array that specifies fields to be excluded from the API response. These fields typically include metadata like `'created_at'` and `'updated_at'`, which are essential for database records but may not be relevant or desired in the API output.

### `$fieldsTransformer`

The `fieldsTransformer` property is an associative array that defines how specific fields should be transformed before being included in the API response. Each key-value pair represents a field and the transformer class responsible for formatting that field. This is particularly useful when you need to customize the representation of certain data types.

### `$availableIncludes`

An array specifying optional relationships that can be included in the response, like `'comments'` and `'approved_comments'`.


### `$defaultIncludes`
An array specifying relationships that are included by default in every response, such as `'user'`, `'main_category'`, `'categories'`, and `'tags'`.

### Methods
### `includeUser(Post $post): Item`

Includes the user relationship in the response using the `UserTransformer`. It transforms the associated `User` entity.

### `includeCategories(Post $post): Collection`

Includes the categories relationship in the response using the `TermTransformer`. It transforms a collection of associated `Term` entities.

### `includeMainCategory(Post $post): Item`
Includes the main category relationship in the response using the `TermTransformer`. It transforms the associated main category or returns `null` if not available.

### `includeTags(Post $post): Collection`
Includes the tags relationship in the response using the `TermTransformer`. It transforms a collection of associated `Term` entities.

### `includeComments(Post $post): Collection`

Includes the comments relationship in the response using the `CommentTransformer`. It transforms a collection of associated `Comment` entities.

### `includeApprovedComments(Post $post): Collection`
Includes the approved comments relationship in the response using the `CommentTransformer`. It transforms a collection of associated approved `Comment` entities.

### `addViews(Post $post)`
Adds the views field to the response, representing the number of `views` for the post.

### Summary
The `PostTransformer` encapsulates the logic for transforming a `Post` entity and its related data into a structured format suitable for API responses. It utilizes the `League\Fractal` package to handle relationships, default includes, and additional fields, providing a clean and organized way to represent `Post `entities in your Laravel application's API.

