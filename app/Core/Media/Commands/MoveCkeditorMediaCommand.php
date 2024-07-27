<?php

namespace App\Core\Media\Commands;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Media\DTOs\MoveAttachmentCommandCollectionDTO;
use App\Core\Media\DTOs\MoveAttachmentCommandDTO;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Core\Media\Jobs\MoveFileFromOldStorageJob;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaFile;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\CMS\Entities\Post;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Console\Command;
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
    protected $signature = 'media:move-ckeditor {--clearMedia=} {--entityType=}';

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
        $clearMedia = $this->option('clearMedia');
        $pattern = '/http:\/\/up\.7learn\.com\/[^\s"]+|https:\/\/up\.7learn\.com\/[^\s"]+/';

        $posts = Post::all();

        $posts->each(function ($post) use ($pattern){
            preg_match_all($pattern, $post->content, $matches);
            $links = $matches[0];
            if (empty($links)) return;
        });
    }
}
