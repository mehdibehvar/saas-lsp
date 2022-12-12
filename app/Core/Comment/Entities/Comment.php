<?php

namespace Core\Comment\Entities;

use App\Utilities\Lang;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $perPage = 20;
    protected $guarded = [];

    protected static function newFactory()
    {
        return \Core\Database\factories\CommentFactory::new();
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
        $createdAtInPersian = verta($this->attributes['created_at']);
        $day = Lang::toPersian($createdAtInPersian->format('%d'));
        $month = $createdAtInPersian->format('%B');
        $year = Lang::toPersian($createdAtInPersian->format('%Y'));

        return sprintf("%s %s %s", $day, $month, $year);
    }
}
