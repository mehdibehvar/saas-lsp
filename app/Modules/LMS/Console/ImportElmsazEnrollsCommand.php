<?php

namespace App\Modules\LMS\Console;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\Console\Helper\ProgressBar;

class ImportElmsazEnrollsCommand extends Command
{
    protected $signature   = 'import:elmsaz-enrollments {file : Path to Excel file} {--brand_id=1 : Brand ID} {--created_by=1 : Creator User ID}';
    protected $description = 'Import enrollments from Excel file';

    private const ENTITY_TYPE      = 'lms_products';
    private const REQUIRED_COLUMNS = ['B', 'D'];
    private const COLUMN_MAPPING   = [
        'B' => 'student_identifier', // Mobile or Name
        'C' => 'email',
        'D' => 'course_original_id',
        'E' => 'course_title',
        'J' => 'enrollment_date',
        'I' => 'completion_date',
        'F' => 'lessons_viewed',
        'L' => 'last_item_original_id',
    ];

    private const IGNORE_COURSES = [
        30586,
        30791,
        30834,
        30945,
        31007,
        31095,
        31096,
        31097,
        31339,
        31342,
        31368,
        31765,
        31778,
        31857,
        31925,
        32266,
        32277,
        32368,
        33083,
        33112,
        33452,
        33679,
        33840,
        34921,
        35564,
        36159,
        36218,
        36219,
        36364,
        36715,
        37137,
        39836,
        39949,
        39984,
        40727,
        41863,
        43908,
        56605,
        56607,
        56720,
        59495,
        60782,
        62482,
        65099,
    ];

    private array $stats = [
        'total'   => 0,
        'success' => 0,
        'failed'  => 0,
        'ignored' => 0,
        'errors'  => [
            'user_not_found'   => 0,
            'course_not_found' => 0,
            'item_not_found'   => 0,
            'duplicate'        => 0,
            'invalid_data'     => 0,
            'other'            => 0,
        ],
    ];

    private ?ProgressBar $progressBar = null;
    private int $brandId;
    private int $createdBy;

    public function handle(): int
    {
        try {
            if (!$this->validateAndPrepare()) {
                return 1;
            }

            return $this->processImport();
        } catch (\Exception $e) {
            $this->error("Fatal error: {$e->getMessage()}");
            return 1;
        }
    }

    private function validateAndPrepare(): bool
    {
        $this->brandId   = (int) $this->option('brand_id');
        $this->createdBy = (int) $this->option('created_by');

        try {
            $worksheet            = $this->getWorksheet();
            $this->stats['total'] = $worksheet->getHighestRow() - 1; // Excluding header
            $this->validateColumns($worksheet);
            $this->initializeProgressBar();
            return true;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return false;
        }
    }

    private function processImport(): int
    {
        $worksheet  = $this->getWorksheet();
        $highestRow = $worksheet->getHighestRow();

        try {
            // Process each row
            for ($row = 2; $row <= $highestRow; $row++) {
                DB::beginTransaction();

                try {
                    $rowData = $this->getRowData($worksheet, $row);
                    if ($this->processEnrollmentRow($rowData)) {
                        $this->stats['success']++;
                        DB::commit();
                    } else {
                        DB::rollBack();
                        $this->stats['failed']++;
                    }
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->stats['failed']++;
                    $this->stats['errors']['other']++;
                    $this->warn("Row {$row} failed: {$e->getMessage()}");
                }

                $this->progressBar->advance();
            }

            $this->progressBar->finish();
            $this->displayReport();
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Import failed: {$e->getMessage()}");
            return 1;
        }
    }

    private function processEnrollmentRow(array $rowData): bool
    {
        // Validate required data
        if (!$this->validateRowData($rowData)) {
            $this->stats['errors']['invalid_data']++;
            return false;
        }

        // Find or create user
        $user = $this->findUser($rowData);
        if (!$user) {
            $this->stats['errors']['user_not_found']++;
            return false;
        }

        // Find course
        $course = $this->findCourse($rowData);
        if (!$course) {
            $this->warn('course not found');
            $this->stats['errors']['course_not_found']++;
            return false;
        }

        // Check for existing enrollment
        // if ($this->enrollmentExists($user->id, $course->id)) {
        //     echo 'ex-';
        //     $this->stats['errors']['duplicate']++;
        //     return false;
        // }

        // Create enrollment
        $enrollment = $this->createEnrollment($user, $course, $rowData);

        // Create enrollment log if last item exists
        if (!empty($rowData['last_item_original_id'])) {
            $lastItem = $this->findLastItem($rowData['last_item_original_id']);
            if ($lastItem) {
                $this->createEnrollmentLog($enrollment, $user, $lastItem, $rowData);
            } else {
                $this->stats['errors']['item_not_found']++;
            }
        }

        return true;
    }

    private function getWorksheet(): \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            throw new \RuntimeException("File not found: {$filePath}");
        }

        $spreadsheet = IOFactory::load($filePath);
        return $spreadsheet->getActiveSheet();
    }

    private function validateColumns(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $worksheet): bool
    {
        foreach (self::REQUIRED_COLUMNS as $column) {
            if (!$worksheet->getCell($column . '1')->getValue()) {
                throw new \RuntimeException("Required column {$column} not found in the Excel file");
            }
        }
        return true;
    }

    private function initializeProgressBar(): ProgressBar
    {
        $this->newLine();
        $this->info('Starting enrollments import process...');
        $this->newLine();

        $this->progressBar = $this->output->createProgressBar($this->stats['total']);
        $this->progressBar->setFormat("%message%\n%current%/%max% [%bar%] %percent:3s%%");
        $this->progressBar->setMessage('Processing enrollments...');

        return $this->progressBar;
    }

    private function getRowData(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $worksheet, int $row): array
    {
        $data = [];
        foreach (self::COLUMN_MAPPING as $column => $key) {
            $data[$key] = $this->sanitizeString(
                $worksheet->getCell($column . $row)->getValue()
            );
        }
        return $data;
    }

    private function validateRowData(array $data): bool
    {
        return !empty($data['student_identifier']) && !empty($data['course_original_id']);
    }

    private function findUser(array $rowData): ?User
    {
        $identifier = $rowData['student_identifier'];
        
        $userQ   = User::query();
        $newUser = [
            'display_name' => $identifier
        ];

        $pass = uniqid();
        if (is_valid_mobile($identifier)) {
            $userQ->orWhere('mobile', $identifier);
            $newUser['mobile'] = $identifier;
            $pass = $identifier;
        }

        if (!empty($rowData['email'])) {
            $userQ->orWhere('email', $rowData['email']);
            $newUser['email'] = $rowData['email'];
            $pass = $newUser['email'];
        }

        $userQ->orWhere('national_code', $identifier);
        $userQ->orWhere('username', $identifier);
        $userQ->orWhere('display_name', $identifier);

        $user = $userQ->first();
        if (!$user || (is_null($user->mobile) && isset($newUser['mobile'])) || is_null($user->meta)) {
            $newUser['meta'] = $rowData;
            $newUser['password'] = $pass;
            if(!$user) {
                $user = User::query()->create($newUser);
            } else {
                $user = User::query()->updateOrCreate(
                    ['id' => $user->id]
                    ,$newUser
                );
            }
        }
        
        return $user;
    }

    private function findCourse(array $rowData): ?Product
    {
        return Product::whereRaw("JSON_EXTRACT(meta, '$.original_id') = ?", [(int) $rowData['course_original_id']])
        // ->orWhere('title', 'LIKE', trim($rowData['course_title']))
            ->first();
    }

    private function findLastItem(string $originalId): ?ProductItem
    {
        return ProductItem::whereRaw("JSON_EXTRACT(payload, '$.id') = ?", [(int) $originalId])
            ->first();
    }

    private function enrollmentExists(int $userId, int $courseId): bool
    {
        return Enrollment::where('user_id', $userId)
            ->where('entity_type', self::ENTITY_TYPE)
            ->where('entity_id', $courseId)
            ->exists();
    }

    private function createEnrollment(User $user, Product $course, array $rowData): Enrollment
    {
        $enrollmentDate = Carbon::now();
        $completionDate = null;
        
        if(!isset($rowData['enrollment_date']) || strlen($rowData['enrollment_date']) < 8) {
            $enrollmentDate = $this->parseDate($rowData['enrollment_date']);
        }

        if(isset($rowData['completion_date']) && strlen($rowData['completion_date']) > 6) {
            $completionDate = $this->parseDate($rowData['completion_date']);
        }

        return Enrollment::firstOrCreate(
            [
                'user_id'     => $user->id,
                'entity_type' => self::ENTITY_TYPE,
                'entity_id'   => $course->id,
            ],
            [
                'hash'             => EnrollmentHashGenerator::generate(),
                'user_id'          => $user->id,
                'brand_id'         => $this->brandId,
                'created_by'       => $this->createdBy,
                'entity_type'      => self::ENTITY_TYPE,
                'entity_id'        => $course->id,
                'description'      => 'انتقال یافته از سیستم قبلی',
                'access_percent'   => 100,
                'progress_percent' => $this->calculateProgressPercent($course, $rowData),
                'payload'          => [
                    'imported_at'   => now()->toDateTimeString(),
                    'original_data' => $rowData,
                ],
                'is_active'        => true,
                'last_log_date'    => $completionDate,
                'created_at'       => $enrollmentDate,
                'updated_at'       => $completionDate ?? Carbon::now(),
            ]);
    }

    private function createEnrollmentLog(Enrollment $enrollment, User $user, ProductItem $lastItem, array $rowData): EnrollmentLog
    {
        $completionDate = $this->parseDate($rowData['completion_date']);
        $enrollmentDate = $this->parseDate($rowData['enrollment_date']);

        return EnrollmentLog::updateOrCreate(
            [
                'product_item_id' => $lastItem->id,
                'enrollment_id'   => $enrollment->id,
            ],
            [
                'product_item_id'  => $lastItem->id,
                'enrollment_id'    => $enrollment->id,
                'user_id'          => $user->id,
                'visit_count'      => max(1, (int) $rowData['lessons_viewed']),
                'first_visited_at' => $enrollmentDate,
                'last_visited_at'  => $completionDate ?? $enrollmentDate,
                'completed_at'     => $completionDate,
                'progress_percent' => $enrollment->progress_percent,
            ]);
    }

    private function calculateProgressPercent(Product $course, array $rowData): int
    {
        $totalItems = ProductItem::where('product_id', $course->id)->count();
        if ($totalItems === 0) {
            return 0;
        }

        $viewedItems = (int) $rowData['lessons_viewed'];
        return min(100, round(($viewedItems / $totalItems) * 100));
    }

    private function parseDate(?string $date): ?Carbon
    {
        if (empty($date)) {
            return null;
        }

        try {
            return Carbon::parse($date, DateTimeZone::UTC);
        } catch (\Exception $e) {
            return null;
        }
    }

    private function sanitizeString(?string $value): ?string
    {
        if ($value == null || strlen($value) < 2) {
            return null;
        }

        return trim($value);
    }

    private function displayReport(): bool
    {
        $this->newLine(2);
        $this->info('=== Import Summary ===');
        $this->newLine();

        $this->info(sprintf(
            "Total Processed: %d\n- Successful: %d (%s%%)\n- Failed: %d\n- ignored: %d",
            $this->stats['total'],
            $this->stats['success'],
            $this->stats['total'] > 0 ? round(($this->stats['success'] / $this->stats['total']) * 100, 2) : 0,
            $this->stats['failed'],
            $this->stats['ignored']
        ));

        $this->newLine();
        $this->info('Error Breakdown:');
        foreach ($this->stats['errors'] as $type => $count) {
            if ($count > 0) {
                $this->info(sprintf("- %s: %d", str_replace('_', ' ', ucfirst($type)), $count));
            }
        }

        return true;
    }
}
