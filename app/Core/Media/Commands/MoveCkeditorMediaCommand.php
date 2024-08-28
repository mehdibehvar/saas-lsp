<?php

namespace App\Core\Media\Commands;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Brand\Entities\Brand;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Media\DTOs\MoveAttachmentCommandCollectionDTO;
use App\Core\Media\DTOs\MoveAttachmentCommandDTO;
use App\Core\Media\DTOs\StoreCkeditorMultipleMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Core\Media\Jobs\CkeditorMoveFileJob;
use App\Core\Media\Jobs\MoveFileFromOldStorageJob;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaFile;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\User\Entities\Resume;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\HLMS\Entities\Section;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Shop\Entities\OrderLog;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MoveCkeditorMediaCommand extends Command
{
    private int $progress = 1;
    private int $counts = 0;

    public function __construct(
        private readonly MediaService $mediaService
    )
    {
        parent::__construct();
    }

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:move-ckeditor {--entityType=} {--entityId=} {--column=} {--creatorColumn=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move ckeditor files to media table.';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws ValidationException
     */
    public function handle()
    {
        $this->info('Moving ckeditor files to media table...');
        $entityType = $this->option('entityType');

        if ($entityType) {
            $column = $this->option('column');
            $entityId = $this->option('entityId');
            $creatorColumn = $this->option('creatorColumn');
            $model = EntitiesMap::getNamespaceModel($entityType);
            $records = $entityId ? $model::where('id', $entityId)->get() : $model::all();

            $this->addToJobsList($records, $column, $creatorColumn);

            $this->info('Finished.');
            return 1;
        }

        $posts = Post::all();
        $this->addToJobsList($posts, 'content', 'creator_id');

        $hooks = Hook::all();
        $this->addToJobsList($hooks, 'description', null);

        $brands = Brand::all();
        $this->addToJobsList($brands, 'description', null);

        $brands = Answer::all();
        $this->addToJobsList($brands, 'corrected_answer', 'user_id');

        $brands = Answersheet::all();
        $this->addToJobsList($brands, 'note', 'user_id');

        $questions = Question::all()->loadAggregate('quiz', 'created_by');
        $this->addToJobsList($questions, 'question', 'quiz_created_by');

        $questions = Question::all()->loadAggregate('quiz', 'created_by');
        $this->addToJobsList($questions, 'answer_description', 'quiz_created_by');

        $resumes = Resume::all();
        $this->addToJobsList($resumes, 'description', 'user_id');

        $sections = Section::all();
        $this->addToJobsList($sections, 'content', 'created_by');

        $lmsProducts = Product::all();
        $this->addToJobsList($lmsProducts, 'description', 'creator_id');

        // @TODO: Uncomment this after fixing the meta_value column in page_meta table
//        $pageMeta = PageMeta::all();
//        $this->addToJobsList($pageMeta, 'meta_value->content', 'created_id');

//        $portfolio = Portfolio::all();
//        $this->addToJobsList($portfolio, 'description', null);

        $orderLogs = OrderLog::all();
        $this->addToJobsList($orderLogs, 'comment', 'creator_id');
    }

    private function addToJobsList(Collection $records, string $column, ?string $userColumn = 'creator_by')
    {
        $pattern = '/http:\/\/up\.7learn\.com\/[^\s"]+|https:\/\/up\.7learn\.com\/[^\s"]+/';

        $records->each(function ($record) use ($pattern, $column, $userColumn){

            $ckeditorAttachments = $record->attachments()->where('type', 'ckeditor')->get();
            if (!$ckeditorAttachments->isEmpty() && $ckeditorAttachments->every(fn($attachment) => $attachment->transfer_status === 'transferred')) {
                return;
            }

            preg_match_all($pattern, $record->{$column}, $matches);
            $links = $matches[0];
            if (empty($links)) return;

            // Some userId is 0 and we can't use ?? operation here
            $userId = $userColumn && $record->{$userColumn} ? $record->{$userColumn} : 0;
            $attachments = collect($links)->map(function ($link) use ($record, $userColumn, $userId){
                return new MoveAttachmentCommandDTO(
                    url: trim($link),
                    userId: $userId,
                    collectionName: MediaCollectionEnum::CKEDITOR->value,
                );
            })?->filter()->toArray() ?? [];
            if (!empty($attachments)) {
                CkeditorMoveFileJob::dispatch(
                    new StoreCkeditorMultipleMediaFromUrlDTO(
                        entityId: $record->id,
                        entityType: $record->getMorphClass(),
                        column: $column,
                        attachments: new MoveAttachmentCommandCollectionDTO(...$attachments),
                        clearMedia: false
                    )
                );
            } else {
                $this->info("Skipping $this->progress of $this->counts / entity_type: " . $record->getMorphClass() . " & entity_id: " . $record->id . " because of empty attachments.");
                $this->progress++;
            }
        });
    }
}
