<?php

namespace App\Modules\CMS\Entities;

use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\CMS\Enums\PostType;
use App\Core\General\Utilities\Lang;
use App\Modules\CMS\Enums\PostStatus;
use App\Core\Comment\Entities\Comment;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\StringUtility;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\CMS\Database\factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class Post extends Model
{
    use HasFactory, SoftDeletes;
    use EntityHasMetadataTrait;

    protected $table = 'cms_posts';
    protected $perPage = 20;
    protected $guarded = [];
    protected $casts = [
        'seo' => 'array',
        'type' => PostType::class,
        'status' => PostStatus::class
    ];
    protected $fillable = [
        'slug',
        'type',
        'author_id',
        'title',
        'content',
        'thumbnail',
        'seo',
        'media',
        'meta',
        'properties',
        'status',
        'note',
        'deadline',
        'persona_ids',
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata
    {
        return new EntityMetadata('Post', 'پست');
    }

    protected static function newFactory()
    {
        return PostFactory::new();
    }

    public function terms()
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')->withPivot(['is_main', 'term_type']);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'entity');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getTotalCommentsAttribute(): string
    {
        return Lang::toPersian($this->comments->count());
    }

    public function getPostStatusInPersianAttribute(): string
    {
        $status = $this->attributes['status'];
        return PostStatus::list()[$status];
    }

    public function getPostTypeInPersianAttribute(): string
    {
        $type = $this->attributes['type'];
        return PostType::list()[$type];
    }

    public function getDeadlineInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['deadline']);
    }

    public function getMainCategoryAttribute()
    {
        return $this->terms->where('pivot.is_main', true)->first() ?? null;
    }

    public function getPostContentWordCountAttribute(): bool|int|string
    {
        return Lang::toPersian(StringUtility::wordCount($this->attributes['content'] ?? ''));
    }
}
