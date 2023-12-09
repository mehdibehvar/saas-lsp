<?php

namespace App\Modules\LMS\Faculty\Entities;

use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Database\Factories\FacultyFactory;
use App\Modules\LMS\Faculty\Enums\Type;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\Support\Entities\Reply;
use Illuminate\Database\Eloquent\Model;
use App\Modules\LMS\Faculty\Enums\Level;
use App\Modules\LMS\Faculty\Enums\Status;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\LMS\Faculty\Exceptions\Business\MentorApplicationException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'lms_faculty';

    protected $guarded = [];

    protected $casts = [
        'level' => Level::class,
        'type' => Type::class,
        'status' => Status::class,
    ];

    protected static function newFactory()
    {
        return FacultyFactory::new();
    }

    public static function new(User $user, Product $product, Level $level, bool $isAssistant): self
    {
        $mentor = self::firstOrCreate(['user_id' => $user->id], [
            'level' => $level,
            'type' => $isAssistant ? Type::Assistant : Type::Mentor,
            'status' => Status::Active,
        ]);

        $product->addMentor($mentor->id);

        return $mentor;
    }

    public static function isUserMentoringProduct(Faculty $faculty, Product $product): bool
    {
        if (!$faculty->isMentor()) {
            throw MentorApplicationException::userIsNotAMentor();
        }

        return in_array($faculty->user->id, $product->mentors);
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

    /*Relations*/
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(array $with = [])
    {
        return Product::query()
            ->select('lms_products.*', 'lms_faculty.status as faculty_status')
            ->with($with)
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                }
            ])
            ->join('lms_faculty', function ($join) {
                $join->on('lms_faculty.user_id', '=', Faculty::raw($this->user_id))
                    ->whereJsonContains('lms_products.teachers', ['id' => "$this->user_id"])
                    ->orWhereJsonContains('lms_products.mentors', [$this->user_id]);
            })
            ->where('lms_products.is_on_sale', '=',1)
            ->where('lms_faculty.user_id', $this->user_id)
            ->get();
    }

    public function mainTeacherOfProducts(array $with = [])
    {
        return Product::query()
            ->select('lms_products.*', 'lms_faculty.status as faculty_status')
            ->with($with)
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                }
            ])
            ->join('lms_faculty', function ($join) {
                $join->on('lms_faculty.user_id', '=', Faculty::raw($this->user_id))
                    ->whereRaw('JSON_EXTRACT(lms_products.teachers, "$[0].id") = ?', ["$this->user_id"]);
            })
            ->where('lms_products.is_on_sale', '=',1)
            ->where('lms_faculty.user_id', $this->user_id)
            ->get();
    }

    /*Functions*/
    public function isMentor(): bool
    {
        return $this->type == Type::Mentor->value;
    }

    public function changeLevel(Level $level): self
    {
        $this->level = $level;

        return $this;
    }

    public function setAssistant(bool $isAssistant): self
    {
        $this->type = ($isAssistant ? Type::Assistant : Type::Mentor);

        return $this;
    }

    /*Accessors*/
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

    public function getProductsTitleAttribute()
    {
        return $this->products()->pluck('title')->toArray();
    }
}
