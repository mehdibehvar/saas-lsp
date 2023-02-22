<?php

namespace App\Core\Comment\Entities;

use App\Core\Comment\Database\Factories\CommentFactory;
use App\Core\General\Utilities\DateTime;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    protected static function newFactory()
    {
        return CommentFactory::new();
    }

    public function commentable()
    {
        return $this->morphTo(Comment::class, 'entity_type', 'entity_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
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
}
