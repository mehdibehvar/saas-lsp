<?php

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\ValueObjects\FollowupPayloadObject;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Contracts\UsersCollection;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\Console\Helper\ProgressBar;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use App\Core\General\Utilities\DateTime;

class ImportDidarFollowups extends Command
{
    protected $signature = 'didar:import-followups 
                        {file : Path to Excel file} 
                        {--old_admin_mobiles= : CRM old operators mobiles separated by comma}';

    protected $description = 'Import tasks followups(logs) from Excel file';

    private const ENTITY_TYPE      = 'lms_products';
    private const REQUIRED_COLUMNS = ['B', 'F'];
    private const COLUMN_MAPPING   = [
        'B' => "Activity_Type",
        'C' => "Activity_Title",
        'D' => "Activity_Text",
        'E' => "Activity_Result",
        'F' => "Activity_Responsible",
        'G' => "Activity_Recorder",
        'H' => "Activity_Scheduled_Date",
        'I' => "Activity_Scheduled_Time",
        'J' => "Activity_Execution_Status",
        'K' => "Activity_due_date",
        'L' => "Didar_task_code",
        'M' => "Activity_Didar_Code",
        'N' => "Activity_Completion_Time",
        'O' => "Activity_People",
        'P' => "Activity_People_Code",
        'Q' => "Activity_People_Mobile",
        'R' => "Activity_Companies",
        'S' => "Activity_Companies_Code",
        'T' => "Activity_Transaction_1",
        'U' => "Activity_task_1",
        'V' => "Hashtag",
    ];

    private array $stats = [
        'total'   => 0,
        'success' => 0,
        'failed'  => 0,
        'ignored' => 0,
        'errors'  => [
            'user_not_found'   => 0,
            'product_not_found' => 0,
            'task_not_found'   => 0,
            'duplicate'        => 0,
            'invalid_data'     => 0,
            'Didar_task_code_is_missing' => 0,
            'other'            => 0,
        ],
    ];

    private array $entityStats = [
        'users' => ['success' => 0, 'failed' => 0],
        'products' => ['success' => 0, 'failed' => 0],
        'workflows' => ['success' => 0, 'failed' => 0],
        'tasks' => ['success' => 0, 'failed' => 0],
        'enrollments' => ['success' => 0, 'failed' => 0],
    ];

    private array $workflowStats = [
        'workflows' => 0,
        'states' => 0,
        'variables' => 0,
        'failureReasons' => 0,
    ];

    private array $counters = [
        'rows_processed' => 0,
        'followups_created' => 0,
        'followups_checked' => 0,
        'users_created' => 0,
        'users_checked' => 0,
        'errors' => 0,
        'invalid_rows' => 0,
        'successful_rows' => 0,
    ];

    private ?ProgressBar $progressBar = null;
    private ?ProgressBar $successProgressBar = null;
    private ?ProgressBar $failureProgressBar = null;
    private UsersCollection $crmOldOpertors;
    private array $datePerUserDate = [];
    private bool $interrupted = false;
    private array $errorMessages = []; // Array to store error messages

    public function handle(): int
    {
        $this->crmOldOpertors = new UsersCollection([]);
        $this->resetCounters();

        try {
            // Register signal handler for Ctrl+C (SIGINT)
            $this->registerSignalHandler();
            // Load Excel data
            $worksheet = $this->getWorksheet();
            $excelData = $this->extractExcelData($worksheet);

            // Initialize progress bars with total rows
            $this->initializeProgressBars($this->stats['total']);

            // Validate and prepare CRM operators and admins
            $this->prepareUsersAndAdmins();

            if (!$this->validateAndPrepare()) {
                return 1;
            }

            // Display status message before starting task processing
            $this->info('Starting task processing...');

            return $this->processImport();
        } catch (\Exception $e) {
            $this->error("Fatal error: {$e->getMessage()}");
            return 1;
        } finally {
            // Ensure the report is displayed in all cases
            $this->displayReport();
        }
    }

    private function prepareUsersAndAdmins(): void
    {
        $oldOpertorMobiles = array_filter(explode(',', (string) $this->option('old_admin_mobiles')));
        foreach ($oldOpertorMobiles as $mobile) {
            $user = User::query()
                ->where('mobile', $mobile)
                ->first();
            if (!$user) {
                $this->error('Wrong CRM operator mobile=' . $mobile . ', Specify CRM operators user mobiles.');
                throw new \InvalidArgumentException('Invalid CRM operator mobile: ' . $mobile);
            }

            $this->crmOldOpertors->put(trim($user->full_name), $user);
            $this->crmOldOpertors->put($mobile, $user);
        }
    }

    private function registerSignalHandler(): void
    {
        if (function_exists('pcntl_signal')) {
            $signals = [SIGINT, SIGTERM, SIGHUP, SIGQUIT];

            foreach ($signals as $signal) {
                pcntl_signal($signal, function ($signal) {
                    $this->interrupted = true;
                    $this->warn("\nProcess interrupted by signal ({$signal}).");
                    $this->displayReport();
                    exit(1);
                });
            }
        }
    }

    private function validateAndPrepare(): bool
    {
        try {
            $worksheet            = $this->getWorksheet();
            $this->stats['total'] = $worksheet->getHighestRow() - 1; // Excluding header
            $this->validateColumns($worksheet);
            $this->initializeProgressBar();
            return true;
        } catch (\Exception $e) {
            $this->handleException($e, "Validation error");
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
                $this->counters['rows_processed']++;

                if (function_exists('pcntl_signal_dispatch')) {
                    pcntl_signal_dispatch(); // Handle pending signals
                }

                if ($this->interrupted) {
                    break;
                }

                DB::beginTransaction();

                try {
                    $rowData = $this->getRowData($worksheet, $row);
                    $success = $this->processFollowup($rowData);
                    if ($success) {
                        $this->counters['successful_rows']++;
                        DB::commit();
                    } else {
                        $this->counters['invalid_rows']++;
                        DB::rollBack();
                    }

                    // Update progress bars
                    $this->updateProgressBars($success);
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->counters['errors']++;
                    $this->handleException($e, "Row {$row} failed");
                    $this->updateProgressBars(false);
                }
            }

            $this->successProgressBar->finish();
            $this->failureProgressBar->finish();
            $this->newLine(2);

            return 0;
        } catch (\Exception $e) {
            $this->handleException($e, "Import failed");
            return 1;
        }
    }

    private function storeError(string $message): void
    {
        $this->errorMessages[] = $message; // Store error message in the array
    }

    private function displayErrors(): void
    {
        if (!empty($this->errorMessages)) {
            $this->newLine(3);
            $this->error('=== Errors Encountered During Processing ===');
            foreach ($this->errorMessages as $errorMessage) {
                $this->error($errorMessage);
            }
            $this->newLine();
        }
    }

    private function getWorksheet(): \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet
    {
        try {
            $filePath = $this->argument('file');

            if (!file_exists($filePath)) {
                throw new \RuntimeException("File not found: {$filePath}");
            }

            $spreadsheet = IOFactory::load($filePath);
            return $spreadsheet->getActiveSheet();
        } catch (\Exception $e) {
            $this->handleException($e, "Failed to load worksheet");
            throw $e;
        }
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
        $this->info('Starting tasks import process...');
        $this->newLine();

        $this->progressBar = $this->output->createProgressBar($this->stats['total']);
        $this->progressBar->setFormat("%message%\n%current%/%max% [%bar%] %percent:3s%%");
        $this->progressBar->setMessage('Processing enrollments...');

        return $this->progressBar;
    }

    private function initializeProgressBars(int $total): void
    {
        $this->newLine();
        $this->info('Starting tasks import process...');
        $this->newLine();

        $this->successProgressBar = $this->output->createProgressBar($total);
        $this->successProgressBar->setFormat("Successful: %current%/%max% [%bar%] %percent:3s%%");
        $this->successProgressBar->setMessage('Processing successful tasks...');
        $this->successProgressBar->start();

        $this->failureProgressBar = $this->output->createProgressBar($total);
        $this->failureProgressBar->setFormat("Failed: %current%/%max% [%bar%] %percent:3s%%");
        $this->failureProgressBar->setMessage('Processing failed tasks...');
        $this->failureProgressBar->start();
    }

    private function updateProgressBars(bool $success): void
    {
        if ($success) {
            $this->successProgressBar->advance();
        } else {
            $this->failureProgressBar->advance();
        }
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

    private function processFollowup(array $rowData): bool
    {
        // Validate required data
        if (!$this->validateRowData($rowData)) {
            $this->counters['invalid_rows']++;
            return false;
        }

        // Find the task associated with the follow-up
        if (!isset($rowData['Didar_task_code'])) {
            $this->stats['errors']['Didar_task_code_is_missing']++;
            return false;
        }

        $task = Task::query()
            ->whereRaw("JSON_EXTRACT(payload, '$.original_id') = ?", [$rowData['Didar_task_code']])
            ->first();

        if (!$task) {
            $this->stats['errors']['task_not_found']++;
            return false;
        }

        // Determine the refer-to user if applicable
        $referToUser = null;
        if ($rowData['Activity_Type'] === 'refer') {
            $referToUser = User::query()
                ->whereRaw("JSON_EXTRACT(meta, '$.original_id') = ?", [$rowData['Activity_People_Code']])
                ->first();
        }

        // Prepare follow-up data
        $followupPayload = new FollowupPayloadObject();
        $followupPayload->setOtherData([
            'original_id' => $rowData['Activity_Didar_Code'],
            'imported_at' => now()->toDateTimeString(),
            'source_name' => 'Didar_excel',
            ...$rowData
        ]);

        $nextState = $currentState = $task->state;
        $followupData = [
            'created_by' => $this->crmOldOpertors->get($rowData['Activity_Recorder'])?->id,
            'task_id' => $task->id,
            'current_state_id' => $currentState?->id,
            'next_state_id' => $currentState?->id,
            'refer_to_id' => $referToUser?->id,
            'type' => $this->mapFollowupType($rowData['Activity_Type']),
            'channel' => $this->mapFollowupChannel($rowData['Activity_Title']),
            'payload' => $followupPayload,
            'success_probability' => $this->mapSuccessProbability($rowData['Activity_Result']),
            'result' => $rowData['Activity_Text'] ?? $rowData['Activity_Title'] ?? null,
            'next_followup_date' => $this->parseDate($rowData['Activity_Scheduled_Date'] ?? null),
            'created_at' => $this->parseDate($rowData['Activity_due_date'] ?? now()),
            'updated_at' => now(),
        ];

        // Insert follow-up record
        $followup = Followup::query()->firstOrCreate(
            [
                'task_id' => $followupData['task_id'],
                'created_by' => $followupData['created_by'],
                'type' => $followupData['type'],
                'current_state_id' => $currentState?->id,
                'next_state_id' => $nextState?->id ?? $currentState?->id,
            ],
            $followupData
        );

        if ($followup->wasRecentlyCreated) {
            $this->counters['followups_created']++;
        } else {
            $this->counters['followups_checked']++;
        }

        $this->stats['success']++;
        return true;
    }

    private function mapFollowupType(string $type): FollowupType
    {
        foreach (FollowupType::cases() as $case) {
            if (str_contains($case->value, $type) || str_contains($case->toPersian(), $type)) {
                return $case;
            }
        }

        return FollowupType::Followup; // Default type
    }

    private function mapFollowupChannel(?string $title): FollowupChannel
    {
        if($title == null) {
            return FollowupChannel::Call; // Default channel
        }
        
        $title = strtolower(trim($title));

        return match (true) {
            str_contains($title, 'پیامک'),
            str_contains($title, 'پیام'),
            str_contains($title, 'sms') => FollowupChannel::Sms,

            str_contains($title, 'حضوری'),
            str_contains($title, 'visit'),
            str_contains($title, 'ملاقات') => FollowupChannel::Face2Face,

            str_contains($title, 'چت'),
            str_contains($title, 'chat'),
            str_contains($title, 'گفتگو') => FollowupChannel::Sms,

            str_contains($title, 'اینستاگرام'),
            str_contains($title, 'instagram'),
            str_contains($title, 'دایرکت') => FollowupChannel::Instagram,

            str_contains($title, 'لینکدین'),
            str_contains($title, 'linkedin') => FollowupChannel::Telegram,

            str_contains($title, 'فیسبوک'),
            str_contains($title, 'facebook') => FollowupChannel::Telegram,

            str_contains($title, 'توییتر'),
            str_contains($title, 'twitter') => FollowupChannel::Telegram,

            str_contains($title, 'اسکایپ'),
            str_contains($title, 'skype') => FollowupChannel::Telegram,

            str_contains($title, 'زوم'),
            str_contains($title, 'zoom') => FollowupChannel::Telegram,

            str_contains($title, 'گوگل میت'),
            str_contains($title, 'google meet'),
            str_contains($title, 'میت') => FollowupChannel::Face2Face,

            str_contains($title, 'وبینار'),
            str_contains($title, 'webinar') => FollowupChannel::Call,

            str_contains($title, 'یوتیوب'),
            str_contains($title, 'youtube') => FollowupChannel::Instagram,

            str_contains($title, 'ایمیل'),
            str_contains($title, 'mail') => FollowupChannel::Email,

            str_contains($title, 'تلفن'),
            str_contains($title, 'call'),
            str_contains($title, 'tele'),
            str_contains($title, 'تماس') => FollowupChannel::Call,

            str_contains($title, 'واتساپ'),
            str_contains($title, 'whatsapp') => FollowupChannel::Whatsapp,

            str_contains($title, 'تلگرام'),
            str_contains($title, 'telegram') => FollowupChannel::Telegram,

            default => FollowupChannel::Call, // Default channel
        };
    }

    private function mapSuccessProbability(?string $result): ?SuccessProbability
    {
        if (!$result) {
            return null;
        }

        return match (true) {
            str_contains($result, 'نمی'),
            str_contains($result, 'لغو'),
            str_contains($result, 'نا ') => SuccessProbability::VeryLow,

            str_contains($result, 'پرداخت ناقص'),
            str_contains($result, 'تماس ناموفق'),
            str_contains($result, 'ناموفق'),
            str_contains($result, 'عدم'),
            str_contains($result, 'جواب نداد'),
            str_contains($result, 'مشتری ناراضی') => SuccessProbability::Low,

            str_contains($result, 'فرستاده'),
            str_contains($result, 'انتظار'),
            str_contains($result, 'در حال'),
            str_contains($result, 'نیاز به'),
            str_contains($result, 'درخواست'),
            str_contains($result, 'قدیمی') => SuccessProbability::Middle,

            str_contains($result, 'پیگیری شد'),
            str_contains($result, 'تغییر انجام شد'),
            str_contains($result, 'پشتیبانی انجام شد'),
            str_contains($result, 'ارسال'),
            str_contains($result, 'نیاز به تایید') => SuccessProbability::High,

            str_contains($result, 'واریز'),
            str_contains($result, 'تماس موفق'),
            str_contains($result, 'مشتری جدید'),
            str_contains($result, 'تایید نهایی'),
            str_contains($result, 'موفقیت آمیز'),
            str_contains($result, 'پرداخت کامل'),
            str_contains($result, 'توافق شد'),
            str_contains($result, 'مشتری راضی') => SuccessProbability::VeryHigh,

            default => SuccessProbability::Low,
        };
    }

    private function validateRowData(array $data): bool
    {
        // Check if required fields are present
        foreach (self::REQUIRED_COLUMNS as $column) {
            if (!isset($data[self::COLUMN_MAPPING[$column]])) {
                $this->storeError("Missing required data in column {$column} named {self::COLUMN_MAPPING[$column]}");
                return false;
            }
        }

        return true;
    }

    private function parseDate(string|Carbon|null $date): ?Carbon
    {
        if (empty($date)) {
            return null;
        }

        if ($date instanceof Carbon) {
            return $date;
        }

        try {
            // Check if the date is in Jalali format
            if (preg_match('/^\d{4}\/\d{2}\/\d{2}$/', $date)) {
                $date = DateTime::jalaliToGregorian($date);
            }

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
        // Display all stored error messages
        $this->displayErrors();

        $this->newLine(3);
        $this->info('=== Import Summary ===');
        $this->newLine();

        $this->info(sprintf(
            "Total Rows Processed: %d\n- Successful Rows: %d\n- Invalid Rows: %d\n- Errors: %d",
            $this->counters['rows_processed'],
            $this->counters['successful_rows'],
            $this->counters['invalid_rows'],
            $this->counters['errors']
        ));

        $this->newLine();
        $this->info('Entity Creation Summary:');
        $this->info(sprintf(
            "- Followups Created: %d, Checked: %d\n- Users Created: %d, Checked: %d",
            $this->counters['followups_created'],
            $this->counters['followups_checked'],
            $this->counters['users_created'],
            $this->counters['users_checked']
        ));

        $this->newLine();
        $this->info('Entity Breakdown:');
        foreach ($this->entityStats as $entity => $counts) {
            $this->info(sprintf(
                "- %s: Successful: %d, Failed: %d",
                ucfirst($entity),
                $counts['success'],
                $counts['failed']
            ));
        }

        $this->newLine();
        $this->info('Error Breakdown:');
        foreach ($this->stats['errors'] as $type => $count) {
            if ($count > 0) {
                $this->info(sprintf("- %s: %d", str_replace('_', ' ', ucfirst($type)), $count));
            }
        }

        $this->info(sprintf(
            "- Didar Task Code Missing: %d",
            $this->stats['errors']['Didar_task_code_is_missing']
        ));

        $this->newLine();
        $this->info('Workflow Breakdown:');
        $this->info(sprintf(
            "- Workflows Created: %d\n- States Created: %d\n- Variables Created: %d\n- Failure Reasons Created: %d",
            $this->workflowStats['workflows'],
            $this->workflowStats['states'],
            $this->workflowStats['variables'],
            $this->workflowStats['failureReasons'] // Added failureReason count to the report
        ));

        return true;
    }

    private function generateUniqueSlug(string $displayName): string
    {
        $baseSlug = Str::slug($displayName);
        $slug     = $baseSlug;
        $counter  = 1;

        while (User::whereSlug($slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    private function extractExcelData(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $worksheet): array
    {
        $highestRow = $worksheet->getHighestRow();
        $data = [];

        for ($row = 2; $row <= $highestRow; $row++) {
            $rowData = [];
            foreach (self::COLUMN_MAPPING as $column => $key) {
                $rowData[$key] = $this->sanitizeString(
                    $worksheet->getCell($column . $row)->getValue()
                );
            }
            $data[] = $rowData;
        }

        return $data;
    }

    private function handleException(\Exception $e, string $context): void
    {
        $message = "{$context}: {$e->getMessage()} {$e->getFile()}:{$e->getLine()}";
        $this->storeError($message);
        \Log::error($message, ['exception' => $e]);
    }

    private function resetCounters(): void
    {
        $this->counters = [
            'rows_processed' => 0,
            'followups_created' => 0,
            'followups_checked' => 0,
            'users_created' => 0,
            'users_checked' => 0,
            'errors' => 0,
            'invalid_rows' => 0,
            'successful_rows' => 0,
        ];
    }
}
