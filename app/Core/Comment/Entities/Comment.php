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

namespace App\Core\Comment\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Comment\Database\Factories\CommentFactory;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\Utilities\DateTime;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends BaseModel implements HasCoreMedia
{
    use InteractsWithCoreMedia;
    use HasFactory;
    use SoftDeletes;
    use HasAttachment;

    public array $protectedFields = [
        'author_email',
        'author_name',
    ];

    protected $table = 'core_comments';

    protected $perPage = 20;

    protected $guarded = [];

    protected $fillable = [
        'entity_id',
        'entity_type',
        'author_id',
        'author_email',
        'author_name',
        'content',
        'meta',
        'status',
        'parent_id',
        'ip',
    ];

    protected $casts = [
        'status' => CommentStatus::class,
        'meta' => 'array',
    ];

    public function profileImage(): Attribute
    {
        return Attribute::make(
            get: function($value) {
                $hash = md5(strtolower($this->attributes['author_email']));

                return 'https://s.gravatar.com/avatar/' . $hash . '?d=mm';
            },
        );
    }

    protected function createdAtInPersian(): Attribute
    {
        return Attribute::make(
            get: function($value) {
                return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
            },
        );
    }

    protected function rate(): Attribute
    {
        return Attribute::make(
            get: function($value) {
                return $this->meta['rate'] ?? null;
            },
            set: function($value) {
                $meta         = $this->meta;
                $meta['rate'] = $value;
                $this->meta   = $meta;
            },
        );
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // relation for comment children
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    // relation for comment parent
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    protected static function newFactory()
    {
        return CommentFactory::new();
    }
}
