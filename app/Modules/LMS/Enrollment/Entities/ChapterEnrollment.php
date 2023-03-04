<?php

namespace App\Modules\LMS\Enrollment\Entities;



use Illuminate\Database\Eloquent\Model;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class ChapterEnrollment extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'lms_chapter_enrollments';

    protected $guarded = [];

    public $timestamps = false;

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Chapter enrollment', 'ثبت نام سرفصلی');
	}

    public static function free(int $userId, int $chapterId, $forceTree = false): ChapterEnrollment
    {
        $chapter = ProductItem::find($chapterId);
        $chapterEnrollment = new self();
        $chapterEnrollment->user_id = $userId;
        $chapterEnrollment->chapter_id = $chapterId;
        $chapterEnrollment->category_id = $chapter->product->category_id;

        return $chapterEnrollment;
    }

    public static function exists($userId, $chapterId)
    {
        return self::where('user_id', $userId)->where('chapter_id', $chapterId)->count();
    }

    public static function findByUserAndChapter($userId, $chapterId)
    {
        return self::where('user_id', $userId)->where('chapter_id', $chapterId)->first();
    }

    public function item(): BelongsTo
    {
        return $this->BelongsTo(ProductItem::class, 'chapter_id');
    }
}
