<?php

namespace Modules\CMS\Entities;

use App\Utilities\Lang;
use Core\Comment\Entities\Comment;
use Core\Term\Entities\Term;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
        return $this->morphToMany(Term::class, 'entity', 'termmables');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'entity');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function createdAtInPersian(): Attribute
    {
        $createdAtInPersian = verta($this->attributes['created_at']);
        $day = Lang::toPersian($createdAtInPersian->format('%d'));
        $month = $createdAtInPersian->format('%B');
        $year = Lang::toPersian($createdAtInPersian->format('%Y'));

        return Attribute::make(
            get: fn() => sprintf("%s %s %s", $day, $month, $year)
        );
    }

    public function totalComments(): Attribute
    {
        return Attribute::make(
            get: fn() => Lang::toPersian($this->comments->count())
        );
    }

    public function postStatusInPersian(): Attribute
    {
        $status = $this->attributes['status'];
        return Attribute::make(
            get: fn() => PostStatus::list()[$status]
        );
    }

    public function postTypeInPersian(): Attribute
    {
        $type = $this->attributes['type'];
        return Attribute::make(
            get: fn() => PostType::list()[$type]
        );
    }
}
