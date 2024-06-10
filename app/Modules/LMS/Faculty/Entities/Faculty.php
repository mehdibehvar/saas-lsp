<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Faculty\Entities;

use App\Core\Language\Enums\Status;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Enums\ProductItemFacultyType;
use App\Models\BaseModel;
use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\LMS\Faculty\Exceptions\Business\MentorApplicationException;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'lms_faculty';

    protected $guarded = [];

    public static function new(User $user, Product $product, Level $level, bool $isAssistant): self
    {
        $mentor = self::firstOrCreate([
            'user_id' => $user->id,
        ], [
            'level'  => $level,
            'type'   => $isAssistant ? Type::Assistant : Type::Mentor,
            'status' => Status::Active,
        ]);

        $product->addMentor($mentor->id);

        return $mentor;
    }

    public static function isUserMentoringProduct(self $faculty, Product $product): bool
    {
        if (!$faculty->isMentor()) {
            throw MentorApplicationException::userIsNotAMentor();
        }

        return \in_array($faculty->user->id, $product->mentors, true);
    }

    // Relations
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
                'items as published_items_count_without_chapters_and_headings' => static function ($query): void {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at')
                    ;
                },
            ])
            ->join('lms_faculty', function ($join): void {
                $join->on('lms_faculty.user_id', '=', self::raw($this->user_id))
                    ->whereJsonContains('lms_products.teachers', [
                        'id' => "{$this->user_id}",
                    ])
                    ->orWhereJsonContains('lms_products.mentors', [$this->user_id])
                ;
            })
            ->where('lms_products.is_on_sale', '=', 1)
            ->where('lms_faculty.user_id', $this->user_id)
            ->get()
        ;
    }

    public function mainTeacherOfProducts(array $with = [])
    {
        return Product::query()
            ->select('lms_products.*', 'lms_faculty.status as faculty_status')
            ->with($with)
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => static function ($query): void {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at')
                    ;
                },
            ])
            ->join('lms_faculty', function ($join): void {
                $join->on('lms_faculty.user_id', '=', self::raw($this->user_id))
                    ->whereRaw('JSON_EXTRACT(lms_products.teachers, "$[0].id") = ?', ["{$this->user_id}"])
                ;
            })
            ->where('lms_products.is_on_sale', '=', 1)
            ->where('lms_faculty.user_id', $this->user_id)
            ->get()
        ;
    }

    // Functions
    public function isMentor(): bool
    {
        return $this->type === Type::Mentor->value;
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

    // Accessors
    public function getProductsTitleAttribute()
    {
        return $this->products()->pluck('title')->toArray();
    }
}
