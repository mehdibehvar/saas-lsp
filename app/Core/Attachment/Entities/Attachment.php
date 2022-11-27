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
    public static function new(
        ?UploadedFile $attachment,
        $title,
        $currentUserId,
        $type = AttachmentType::ATTACHMENT,
        $folder = null,
        $fileName = null
    )
    {
        if (! $attachment) {
            return;
        }
        $fileName = self::generateFileName($attachment, $fileName);
        $path = self::generateFilePath($fileName, $folder);

        // store attachment file.
        $uri = $attachment->store($path);

        return new Attachment([
                                  'title' => $title,
                                  'url' => $uri,
                                  'size' => $attachment->getSize(),
                                  'duration' => self::getVideoDuration($path),
                                  'type' => $type,
                                  'created_by' => $currentUserId,
                              ]);
    }

    private static function generateFileName(UploadedFile $attachment, $fileName): string
    {
        if ($fileName) {
            return $fileName;
        }

        return time() . "Entities" .$attachment->getClientOriginalExtension();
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

    /*public function product_items(): MorphToMany
    {
        return $this->morphedByMany(ProductItem::class, 'entity', 'entity_has_attachment');
    }*/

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

    public function getIconClassAttribute(): string
    {
        if (in_array($this->ext, ['html', 'css', 'js', 'php', 'py'])) {
            return 'fas fa-file-code';
        }

        if (in_array($this->ext, ['png', 'gif', 'jpg', 'svg'])) {
            return 'fas fa-file-image';
        }

        if (in_array($this->ext, ['zip', 'rar'])) {
            return 'fas fa-file-archive';
        }

        $icon = [
            'pdf' => 'fas fa-file-pdf',
            'doc' => 'fas fa-file-word',
            'docx' => 'fas fa-file-word',
            'ppts' => 'fas fa-file-powerpoint',
            'ppt' => 'fas fa-file-powerpoint',
            'pptx' => 'fas fa-file-powerpoint',
        ][$this->ext];

        return $icon ?? "fas fa-paperclip";
    }

    public function getFormattedSizeAttribute(): string
    {
        if ($this->size < 1024) {
            return "۱ کیلوبایت";
        } elseif ($this->size < 1024 * 1024) {
            $size = round($this->size / 1024);

            return to_persian("$size کیلوبایت");
        } elseif ($this->size < 1024 * 1024 * 1024) {
            $size = round($this->size / (1024 * 1024), 1);

            return to_persian("$size مگابایت");
        } else {
            $size = round($this->size / (1024 * 1024 * 1024), 2);

            return to_persian("$size گیگابایت");
        }
    }

    public function getFormattedDurationAttribute(): string
    {
        $duration = $this->duration;
        $seconds = $duration % 60;
        $minutes = ceil($duration / 60);

        if (! $minutes) {
            return to_persian("$seconds ثانیه");
        }

        return to_persian("$minutes دقیقه");
    }

    public function getFormattedDuration2Attribute(): string
    {
        $duration = $this->duration;
        $seconds = $duration % 60;
        $minutes = ceil($duration / 60);

        return to_persian("$minutes:$seconds");
    }

    public function getVideoUrlAttribute(): string
    {
        return Attachment . phpenv('HOST_DL_UPLOAD_URL');
    }

    public function getUriAttribute(): string
    {
        return Attachment . phpenv('HOST_DL_UPLOAD_URL');
    }
}
