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

namespace App\Modules\CMS\Entities;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\CMS\Database\Factories\SeriesFactory;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use App\Traits\CacheableModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Series Model.
 *
 * Represents a content series in the CMS module. A series can contain multiple posts
 * in a specific order and includes metadata like titles, descriptions, and status.
 *
 * @property int                       $id
 * @property string                    $slug        Unique URL-friendly identifier
 * @property string                    $title_fa    Persian/Farsi title
 * @property string                    $title_en    English title
 * @property SeriesType                $type        Type of the series
 * @property null|string               $description Optional description of the series
 * @property null|string               $thumbnail   Path or identifier for series thumbnail
 * @property SeriesStatus              $status      Current status of the series
 * @property null|array                $cache       Cached data for the series
 * @property int                       $created_by  User ID who created the series
 * @property Carbon                    $created_at
 * @property Carbon                    $updated_at
 * @property null|Carbon               $deleted_at
 * @property User                      $user        Creator of the series
 * @property Collection|PostsSeries[]  $postsSeries
 * @property Collection|Post[]         $posts
 * @property int                       $posts_count Number of posts in this series
 * @property Collection|MediaLibrary[] $media       Media files associated with this series
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Series whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Series whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Series whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Series whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Series withPostsCount()
 */
class Series extends BaseModel implements HasCoreMedia
{
    use CacheableModel;
    use HasFactory;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    // Cache key for model
    public static array $cacheKey = [
        'thumbnail' => [
            'relatedEntity' => MediaLibrary::class,
            'cast'          => 'array',
        ],
    ];

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'cms_series';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'slug',
        'title_fa',
        'title_en',
        'type',
        'description',
        'thumbnail',
        'status',
        'cache',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type'   => SeriesType::class,
        'status' => SeriesStatus::class,
    ];

    /**
     * Get the user who created this series.
     *
     * @return BelongsTo<User>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all posts series relationships.
     *
     * Returns the pivot records that connect posts to this series,
     * ordered by their position in the series.
     *
     * @return HasMany<PostsSeries>
     */
    public function postsSeries(): HasMany
    {
        return $this->hasMany(PostsSeries::class, 'series_id')->orderBy('order');
    }

    /**
     * Get all posts that belong to this series.
     *
     * Returns posts ordered by their position in the series,
     * including the 'order' value from the pivot table.
     *
     * @return BelongsToMany<Post>
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'cms_posts_series', 'series_id', 'post_id')
            ->withPivot('order')
            ->orderBy('cms_posts_series.order')
        ;
    }

    /**
     * Validates the cache data before saving.
     *
     * @param null|array<string, mixed> $data The cache data to validate
     *
     * @return array<string, mixed> The validated cache data
     */
    public function validateCacheData(?array $data): array
    {
        return $data ?? [];
    }

    /**
     * Get the module name for media handling.
     */
    public function getModuleName(): string
    {
        return 'cms';
    }

    /**
     * Scope to include the count of posts for each series.
     * This is more efficient than loading all posts just to count them.
     *
     * @param Builder $query
     *
     * @return Builder
     */
    public function scopeWithPostsCount($query)
    {
        return $query->withCount('posts');
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory<static>
     */
    protected static function newFactory()
    {
        return SeriesFactory::new();
    }
}
