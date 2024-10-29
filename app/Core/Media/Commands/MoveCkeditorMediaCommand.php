<?php

namespace App\Core\Media\Commands;

use App\Core\BPMS\Entities\Task;
use App\Core\Brand\Entities\Brand;
use App\Core\Comment\Entities\Comment;
use App\Core\Media\Jobs\CkeditorEntityMoveFileJob;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\AnswerLog;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\User\Entities\Resume;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\HLMS\Entities\Section;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Shop\Entities\OrderLog;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class MoveCkeditorMediaCommand extends Command
{
    private int $progress = 1;
    private int $counts = 0;

    private array $testEntities = [];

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
    protected $signature = 'media:move-ckeditor {--entityType=} {--entityId=} {--column=} {--creatorColumn=} {--testMode}';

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
        $testMode = $this->option('testMode');

        if ($entityType) {
            $column = $this->option('column');
            $entityId = $this->option('entityId');
            $creatorColumn = $this->option('creatorColumn');
            $model = EntitiesMap::getNamespaceModel($entityType);

            CkeditorEntityMoveFileJob::dispatch($model, $column, $creatorColumn, $testMode, $entityId);

            $this->info('Finished.');
            return 1;
        }

        CkeditorEntityMoveFileJob::dispatch(Post::class, 'content', 'creator_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Hook::class, 'description', null, $testMode);

        CkeditorEntityMoveFileJob::dispatch(Brand::class, 'description', null, $testMode);

        CkeditorEntityMoveFileJob::dispatch(Answer::class, 'answer', 'user_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Answersheet::class, 'note', 'user_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Question::class, 'question', 'quiz_created_by', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Question::class, 'answer_description', 'quiz_created_by', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Resume::class, 'description', 'user_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Section::class, 'content', 'created_by', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Product::class, 'description', 'creator_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Task::class, 'description', 'created_by', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Comment::class, 'content', 'author_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Topic::class, 'content', 'creator_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(OKBTopic::class, 'content', 'creator_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(OKBReply::class, 'content', 'replier_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(Reply::class, 'content', 'replier_id', $testMode);

        CkeditorEntityMoveFileJob::dispatch(AnswerLog::class, 'user_id', 'answer', $testMode);

        CkeditorEntityMoveFileJob::dispatch(OrderLog::class, 'comment', 'creator_id', $testMode);

        // @TODO: Uncomment this after fixing the meta_value column in page_meta table
//        CkeditorEntityMoveFileJob::dispatch(PageMeta::class, 'meta_value->content', 'created_id', $testMode);
//
//        CkeditorEntityMoveFileJob::dispatch(Portfolio::class, 'description', null, $testMode);

        $this->info('Finished.');
    }
}
