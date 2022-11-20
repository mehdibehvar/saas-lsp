<?php

namespace Modules\Core\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Core\Events\MentorAssigned;
use Modules\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Exceptions\MentorshipException;
use Modules\Core\Enums\Level;

/**
 * @property int id
 * @property int $user_id
 * @property int $product_id
 * @property Level $level
 * @property Carbon created_at
 * @property Carbon updated_at
 *
 * accessor
 * @property int replies_count
 *
 * relations
 * @property User $user
 * @property Product $product
 *
 * TODO: causes method.
 */
class Mentor extends Model
{
    protected $connection = 'default';

    protected $guarded = [];

    protected $fillable = [
        'user_id',
        'entity_type',
        'entity_id',
        'level',
        'is_assistant',
    ];

    protected $casts = [
        'level' => Level::class,
    ];

    /**
     * @throws MentorshipException
     */
    public static function new(User $user, Model $item, Level $level, $is_assistant): self
    {
        if (self::isUserMentoringProduct($user, $item)) {
            throw MentorshipException::userIsAlreadyMentoringProduct();
        }

        $mentor = new static;
        $mentor->user()->associate($user);
        $mentor->item()->associate($item);
        $mentor->level = $level;
        $mentor->is_assistant = $is_assistant;

        event(new MentorAssigned($mentor));
        //$mentor->causes('mentor.assigned', $mentor);

        return $mentor;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Replaced product relation with item
    public function item(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public static function isUserMentoringProduct(User $user, Model $item): bool
    {
        return Mentor::query()
            ->where('user_id', $user->getKey())
            ->where('model_type', get_class($item))
            ->where('model_id', $item->getKey())
            ->exists();
    }

    public static function productMentors(Model $item, $random_order = false)
    {
        $query = self::query()
            ->where('model_type', get_class($item))
            ->where('model_id', $item->getKey());

        if ($random_order) {
            $query->inRandomOrder();
        }

        return $query->get();
    }

    public static function productAssistants(Model $item)
    {
        return self::query()
            ->where('model_type', get_class($item))
            ->where('model_id', $item->getKey())
            ->where('is_assistant', 1)
            ->get();
    }

    public function changeLevel(Level $level): Mentor
    {
        $this->level = $level;

        return $this;
    }

    public function setAssistant($is_assistant): Mentor
    {
        $this->is_assistant = $is_assistant;

        return $this;
    }

    public function getRepliesCountAttribute(): int
    {
        return Reply::query()
            ->where('replier_id', $this->user_id)
            ->whereHas('topic', function (Builder $query) {
                $query->where('model_type', $this->model_type)
                    ->where('model_id', $this->model_id);
            })
            ->count();
    }

    public function getMobileAttribute(): string
    {
        return $this->user->mobile;
    }

    public function getUserEmailAttribute(): string
    {
        return $this->user->user_email;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->user->display_name;
    }

    public function getFirstnameAttribute(): string
    {
        return $this->user->firstname;
    }

    public function delete()
    {
        $result = parent::delete();
        // TODO: replace do_action with laravel events.
        //do_action('mentor.deleted', $this);

        return $result;
    }
}
