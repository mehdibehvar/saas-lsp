<?php

namespace App\Core\Attachment\Entities;

use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use App\Models\BaseModel;
use App\Core\Attachment\Enums\AttachmentType;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\Attachment\Database\Factories\AttachmentFactory;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $id
 * @property AttachmentType $type
 * @property string $title
 * @property string $stream_service
 * @property string $stream_id
 * @property string $url
 * @property string $payload
 * @property int $size
 * @property int $duration
 * @property int $created_by
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * @property Collection|HasAttachment[] $entities
 */
class Attachment extends BaseModel
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_attachments';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => AttachmentType::class,
    ];

    protected $appends = [
        'full_url'
    ];

    protected static function newFactory(): AttachmentFactory
    {
        return AttachmentFactory::new();
    }

    public static function createOrUpdate(?array $data, $title = null, ?self $attachment = null)
    {
        if (!$data) {
            return;
        }

        $object = $attachment ?? new self;
        $object->title = $title;
        $object->url = $data['uri'];
        $object->size = $data['size'] ?? 0;
        $object->duration = $data['duration'];
        $object->stream_service = $data['stream_service'];
        $object->stream_id = $data['stream_id'];
        $object->type = AttachmentType::getTypeByName(strtoupper($data['type']));
        $object->created_by = $data['user_id'] ?? Auth::id();
        $object->payload = json_encode($data['payload'] ?? []);
        $object->save();

        return $object;
    }

    private static function generateFilePath($folder): string
    {
        $baseFolder = now()->format('Y/m/d');

        return $folder ? "$folder/$baseFolder" : "$baseFolder";
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entities(): HasMany
    {
        return $this->hasMany(HasAttachment::class, 'attachment_id');
    }

    public function isMainVideo(): bool
    {
        return $this->type->is(AttachmentType::MAIN_VIDEO);
    }

    public function canBePlayed(): bool
    {
        return $this->isMP4() &&
            ($this->type->is(AttachmentType::MAIN_VIDEO)
                || $this->type->is(AttachmentType::ANSWER)
                || $this->type->is(AttachmentType::VIDEO));
    }

    public function isMp4(): bool
    {
        if (!$this->attributes['local_file']) {
            return false;
        }

        return in_array($this->ext, ['mp4', 'm4v']);
    }

    public function fileIs($ext): bool
    {
        if (is_array($ext)) {
            return in_array($this->ext, $ext);
        }

        return File::extension($this->url) == $ext;
    }

    public function url(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => implode(
                "/",
                array_map("rawurlencode", explode("/", $value))
            )
        );
    }

    // Accessors
    public function getHumanReadableDurationAttribute()
    {
        return gmdate("H:i:s", $this->duration);
    }

    public function getExtAttribute(): string
    {
        return File::extension($this->url);
    }

    public function getBaseNameAttribute(): string
    {
        return basename($this->url);
    }

    public function getFormattedSizeAttribute(): string
    {
        if ($this->size < 1024) {
            return "۱ کیلوبایت";
        }
        if ($this->size < 1024 * 1024) {
            $size = round($this->size / 1024);

            return "$size کیلوبایت";
        }
        if ($this->size < 1024 * 1024 * 1024) {
            $size = round($this->size / (1024 * 1024), 1);

            return "$size مگابایت";
        }
        $size = round($this->size / (1024 * 1024 * 1024), 2);

        return "$size گیگابایت";
    }

    public function getFormattedDurationAttribute(): string
    {
        $duration = $this->duration;
        $seconds = $duration % 60;
        $minutes = ceil($duration / 60);

        if (!$minutes) {
            return "$seconds ثانیه";
        }

        return "$minutes دقیقه";
    }

    public function getFullUrlAttribute(): string
    {
        return rtrim(config('filesystems.disks.uploader.url'), '/') . '/' . ltrim($this->attributes['url'], '/');
    }

    public function getStreamEmbedScriptAttribute(): ?string
    {
        return (new VideoStream())->getVideoPlayerScript($this->attributes['stream_id']);
    }

    public function media(): HasOneThrough
    {
        return $this->hasOneThrough(MediaLibrary::class, HasAttachment::class, 'attachment_id', 'id', 'id', 'media_id');
    }
}
