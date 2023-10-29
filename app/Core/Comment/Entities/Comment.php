<?php

namespace App\Core\Comment\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Utilities\DateTime;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\Comment\Database\Factories\CommentFactory;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'core_comments';
    protected $perPage = 20;
    protected $guarded = [];
    protected $fillable = [
        'entity_id',
        'entity_type',
        'author_id',
        'author_id',
        'author_email',
        'author_name',
        'content',
        'meta',
        'status',
        'parent_id',
        'ip'
    ];

    protected $casts = [
        'meta' => 'array'
    ];

    protected static function newFactory()
    {
        return CommentFactory::new();
    }

    public function commentable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo('entity');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'id', 'author_email');
    }

    public function getRateAttribute()
    {
        return $this->meta['rate'] ?? null;
    }

    public function getProfileImageAttribute()
    {
        $hash = md5(strtolower($this->attributes['author_email']));
        return 'https://s.gravatar.com/avatar/' . $hash . '?d=mm';
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getCommentableDataAttribute(): Model|null
    {
        return $this->{Comment::class} ?? null;
    }

    public function setRateAttribute($value)
    {
        $meta = $this->meta;
        $meta['rate'] = $value;
        $this->meta = $meta;
    }

    // relation for comment children
    public function children()
    {
        return $this->hasMany(Comment::class, 'parent_id', 'id');
    }

    // relation for comment parent
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id', 'id');
    }
}
