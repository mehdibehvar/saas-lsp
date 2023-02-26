<?php

namespace App\Modules\CMS\Entities;

use App\Modules\CMS\Database\factories\PostFactory;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Core\General\Utilities\StringUtility;
use App\Core\Comment\Entities\Comment;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cms_posts';
    protected $perPage = 20;
    protected $guarded = [];
    protected $casts = [
        'seo' => 'array'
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
