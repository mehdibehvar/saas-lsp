<?php

namespace App\Core\User\Entities;

use App\Core\User\DTOs\ResumeDTO;
use App\Core\User\Enums\ResumeStatus;
use App\Core\User\Enums\ResumeType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resume extends Model
{
    public $table = 'user_resumes';

    public $guarded = [];

    protected $casts = [
        'type' => ResumeType::class,
        'status' => ResumeStatus::class,
        'experiences' => 'array',
        'languages' => 'array',
        'education' => 'array',
        'skills' => 'array',
        'courses' => 'array',
        'certifications' => 'array',
        'portfolio' => 'array',
        'contact_info' => 'array',
        'social_info' => 'array',
    ];

    public static function findByUserId(int $id): ?self
    {
        return self::query()->where('user_id', $id)->first();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
