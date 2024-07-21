<?php

namespace App\Console\Commands;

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

class RollbackMoveFilesFromAttachmentToMediaCommand extends Command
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
    protected $signature = 'media:rollback-move-files-from-attachment {--clearMedia=} {--entityType=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move files from attachment to media table.';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws ValidationException
     */
    public function handle()
    {
        $this->info('Rollback moving files from attachment to media table with pending status...');
        $entityType = $this->option('entityType');

        HasAttachment::query()
            ->select('entity_type', 'entity_id')
            ->whereIn('transfer_status', ['pending'])
            ->when(!is_null($entityType), function ($query, $entityType) {
                return $query->where('entity_type', $entityType);
            })
            ->update(['transfer_status' => 'retrying']);

        if ($entityType && $entityType !== 'lms_products'){
            $this->info('Finished.');
            return 1;
        }

        $lmsProducts = Product::query()->whereIn('meta->transfer_status', ['pending'])->get();

        $lmsProducts->each(function ($lmsProduct) {
            $lmsProductMeta = $lmsProduct->meta;
            $lmsProductMeta['transfer_status'] = 'retrying';
            $lmsProduct->update(['meta' => $lmsProductMeta]);
        });
        $this->info('Finished.');
    }
}
