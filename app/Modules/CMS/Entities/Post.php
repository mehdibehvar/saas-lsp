<?php

namespace Modules\CMS\Entities;

use App\Utilities\Lang;
use Core\Comment\Entities\Comment;
use Core\Term\Entities\Term;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\CMS\Enums\PostStatus;
use Modules\CMS\Enums\PostType;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $perPage = 20;
    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\CMS\Database\factories\PostFactory::new();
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
        $createdAtInPersian = verta($this->attributes['created_at']);
        $day = Lang::toPersian($createdAtInPersian->format('%d'));
        $month = $createdAtInPersian->format('%B');
        $year = Lang::toPersian($createdAtInPersian->format('%Y'));

        return sprintf("%s %s %s", $day, $month, $year);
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
        $deadlineInPersian = verta($this->attributes['deadline']);
        $day = Lang::toPersian($deadlineInPersian->format('%d'));
        $month = $deadlineInPersian->format('%B');
        $year = Lang::toPersian($deadlineInPersian->format('%Y'));

        return sprintf("%s %s %s", $day, $month, $year);

    }

    public function getMainCategoryAttribute()
    {
        return $this->terms->where('pivot.is_main', true)->first() ?? null;
    }
}
