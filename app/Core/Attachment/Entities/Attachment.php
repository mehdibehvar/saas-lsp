<?php

namespace Core\Attachment\Entities;

use Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Core\Attachment\Enums\AttachmentType;

/**
 * @property int id
 * @property AttachmentType type
 * @property string title
 * @property string item_spot_id
 * @property string item_kavimo_id
 * @property string url
 * @property int size
 * @property int duration
 * @property int created_by
 * @property Carbon created_at
 * @property Carbon deleted_at
 */
class Attachment extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'type' => AttachmentType::class,
    ];

    // Find App\Services\Attachment\Exceptions\UnableToUploadException class.
    public static function new(?UploadedFile $attachment, $title, $currentUserId, $type = AttachmentType::ATTACHMENT, $folder = null, $fileName = null)
    {
        if (! $attachment) {
            return;
        }
        $fileName = self::generateFileName($attachment, $fileName);
        $path = self::generateFilePath($fileName, $folder);

        // store attachment file.
        $uri = $attachment->store($path);

        $attachment = new self;
        $attachment->title = $title;
        $attachment->url = $uri;
        $attachment->size = $attachment->getSize();
        $attachment->duration = self::getVideoDuration($path);
        $attachment->type = $type;
        $attachment->created_by = $currentUserId;
        $attachment->save();

        return $attachment;
    }

    private static function generateFileName(UploadedFile $attachment, $fileName): string
    {
        if ($fileName) {
            return $fileName;
        }

        return time()."Entities".$attachment->getClientOriginalExtension();
    }

    private static function generateFilePath(string $fileName, $folder): string
    {
        $baseFolder = now()->format('Y/m/d');

        return $folder ? "$folder/$baseFolder/$fileName" : "$baseFolder/$fileName";
    }

    private static function getVideoDuration(string $path)
    {
        $file = Storage::path($path);
        $getID3 = new \getID3;
        $analyze = $getID3->analyze($file);

        return $analyze['playtime_seconds'] ?? null;
    }

    public function isMainVideo(): bool
    {
        return $this->type->is(AttachmentType::MAIN_VIDEO);
    }

    public function canBePlayed(): bool
    {
        return $this->isMP4() &&
            ($this->type->is(AttachmentType::MAIN_VIDEO)
                || $this->type->is(AttachmentType::ANSWER));
    }

    public function isMp4(): bool
    {
        if (! $this->attributes['local_file']) {
            return false;
        }

        return in_array($this->ext, ['mp4', 'm4v']);
    }

    public function getHumanReadableDurationAttribute()
    {
        return gmdate("H:i:s", $this->duration);
    }

    public function getExtAttribute(): string
    {
        $fileinfo = pathinfo($this->url);

        return strtolower($fileinfo['extension']);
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

        if (! $minutes) {
            return "$seconds ثانیه";
        }

        return "$minutes دقیقه";
    }
}
