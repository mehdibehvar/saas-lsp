<?php

namespace App\Modules\LMS\Enrollment\Entities;



use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChapterEnrollment extends Model
{
    protected $table = 'lms_chapter_enrollments';

    protected $guarded = [];

    public $timestamps = false;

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
