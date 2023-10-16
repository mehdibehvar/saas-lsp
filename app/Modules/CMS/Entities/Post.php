<?php

namespace App\Modules\CMS\Entities;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Http\Resources\CommentResource;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\User\Entities\User;
use App\Modules\CMS\Enums\PostType;
use App\Core\General\Utilities\Lang;
use App\Modules\CMS\Enums\PostStatus;
use App\Core\Comment\Entities\Comment;
use App\Modules\HR\Shared\Entities\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\StringUtility;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\CMS\Database\factories\PostFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Post extends Model
{
    use HasFactory, SoftDeletes, HasAttachment;

    protected $table = 'cms_posts';
    protected $perPage = 20;
    protected $casts = [
        'seo' => 'array',
        'type' => PostType::class,
        'status' => PostStatus::class,
        'meta' => 'array',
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
        'creator_id',
        'published_at',
    ];

    protected static function newFactory()
    {
        return PostFactory::new();
    }

    /*Functions*/
    public function signal(string $type, int $value): self
    {
        $meta = $this->getMetaAsArray();

        match ($type) {
            'views' => isset($meta['views']) ? $meta['views'] += $value : $meta['views'] = $value,
            'rates' => isset($meta['rates']) ? $meta['rates'] += $value : $meta['rates'] = $value,
            'likes' => isset($meta['likes']) ? $meta['likes'] += $value : $meta['likes'] = $value,
            'dislikes' => isset($meta['dislikes']) ? $meta['dislikes'] += $value : $meta['dislikes'] = $value,
            'bookmarks' => isset($meta['bookmarks']) ? $meta['bookmarks'] += $value : $meta['bookmarks'] = $value,
        };

        $this->attributes['meta'] = json_encode($meta);

        return $this;
    }

    /*Relations*/
    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')
            ->withPivot(['is_main', 'term_type']);
    }

    public function categories(): MorphToMany
    {
        return $this->terms()->where('type', '=', TermType::Category);
    }

    public function mainCategories(): MorphToMany
    {
        return $this->categories()->wherePivot('is_main', '=', true);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'entity');
//            ->where('status', CommentStatus::Approved->value)
//            ->orderByDesc('created_at');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /*Accessor*/
    public function getViewsAttribute()
    {
        return $this->getMetaAsArray()['views'] ?? 0;
    }

    public function getRatesAttribute()
    {
        return $this->getMetaAsArray()['rates'] ?? 0;
    }

    public function setRatesAttribute($value)
    {
        $meta = $this->getMetaAsArray();

        $meta['rates'] = $value;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getLikesAttribute()
    {
        return $this->getMetaAsArray()['likes'] ?? 0;
    }

    public function getDislikesAttribute()
    {
        return $this->getMetaAsArray()['dislikes'] ?? 0;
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
        if (is_null($this->attributes['deadline'])) return '';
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

    public function getReadingTimeAttribute(): int
    {
        $wordPerMinute = 200;
        return ceil(StringUtility::wordCount($this->attributes['content'] ?? '') / $wordPerMinute);
    }

    public function getCommentsWithChildrenAttribute()
    {
        $parents = $this->comments()
            ->orderByDesc('created_at')
            ->where('status', CommentStatus::Approved->value)
            ->where('parent_id', null)
            ->get();
        return $this->findChildren($parents);
    }

    public function findChildren($comments)
    {
        $comments->each(function ($comment) {
            $user = User::findByEmail($comment->author_email);
            if (!is_null($user)) {
                $comment->avatar_url = $user->avatar_url;
            } else {
                $comment->avatar_url = asset('img/gravatar.jpeg');
            }

            $authorAsEmployee = Employee::where('user_id', $comment->author_id)->first();
            if (!is_null($authorAsEmployee) and $authorAsEmployee->name != 'user') {
                $comment->from_support = true;
            } else {
                $comment->from_support = false;
            }
            $children = $this->comments()
                ->orderBy('id')
                ->where('status', CommentStatus::Approved->value)
                ->where('parent_id', $comment->id)
                ->get();
            $children = $this->findChildren($children);
            $comment['children'] = $children;
        });
        return CommentResource::collection($comments);
    }

    public function getIsFeaturedAttribute(): bool
    {
        $postMeta = json_decode($this->attributes['meta'], true);
        if (isset($postMeta['is_featured']) and $postMeta['is_featured'] == 'true')
            return true;
        return false;
    }

    public function getPostAttachmentsAttribute()
    {
        $attachments = $this->attachments()->whereIn('type', [
            AttachmentType::AUDIO,
            AttachmentType::VIDEO,
            AttachmentType::IMAGE,
            AttachmentType::ATTACHMENT,
        ])->toBase()->get();
        return $attachments->groupBy('type');
    }

    public function getMetaAsArray(): array
    {
        return json_decode($this->attributes['meta'] ?? '', true) ?? [];
    }

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false): Builder
    {
        return $query->when($searchKey, function (Builder $query) use ($searchKey, $inClient) {
            $query
                ->when(!$inClient, function (Builder $query) use ($searchKey) {
                    $query->where('id', '=', $searchKey);
                })
                ->orWhere('title', 'LIKE', "%$searchKey%")
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('note', 'LIKE', "%$searchKey%")
                ->orWhere('content', 'LIKE', "%$searchKey%")
                ->orWhere('meta', 'LIKE', "%$searchKey%");
        });
    }
}
