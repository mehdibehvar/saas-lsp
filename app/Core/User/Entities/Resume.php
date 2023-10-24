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

    public function getUriAttribute()
    {
        return sprintf("%s/%s", $this->type->value, $this->user->slug);
    }

    public function getMobileAttribute()
    {
        return $this->contact_info['mobile'] ?? null;
    }

    public function getLandlineNumberAttribute()
    {
        return $this->contact_info['landlineNumber'] ?? null;
    }

    public function getEmailAttribute()
    {
        return $this->contact_info['email'] ?? null;
    }

    public function getAddressAttribute()
    {
        return $this->contact_info['address'] ?? null;
    }

    public function getWhatsappAttribute()
    {
        return $this->social_info['whatsapp'] ?? null;
    }

    public function getTelegramAttribute()
    {
        return $this->social_info['telegram'] ?? null;
    }

    public function getGithubAttribute()
    {
        return $this->social_info['github'] ?? null;
    }

    public function getDribbleAttribute()
    {
        return $this->social_info['dribble'] ?? null;
    }

    public function getGitlabAttribute()
    {
        return $this->social_info['gitlab'] ?? null;
    }

    public function getLinkedinAttribute()
    {
        return $this->social_info['linkedin'] ?? null;
    }

    public function getXAttribute()
    {
        return $this->social_info['x'] ?? null;
    }

    public function getInstagramAttribute()
    {
        return $this->social_info['instagram'] ?? null;
    }

    public function getWebsiteAttribute()
    {
        return $this->social_info['website'] ?? null;
    }
}
