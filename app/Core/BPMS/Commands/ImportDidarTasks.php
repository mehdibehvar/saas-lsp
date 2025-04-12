<?php

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\DTOs\BulkDispatchDTO;
use App\Core\BPMS\DTOs\StateDTO;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\DTOs\VariableDTO;
use App\Core\BPMS\DTOs\WorkflowDTO;
use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\BPMS\Services\CreateState;
use App\Core\BPMS\Services\CreateTask;
use App\Core\BPMS\Services\CreateVariable;
use App\Core\BPMS\Services\CreateWorkflow;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\BPMS\Services\WorkflowOrdinationService;
use App\Core\Brand\Entities\Brand;
use App\Core\General\Utilities\StringUtility;
use App\Core\Term\Contracts\TermsCollection;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\User\Contracts\UsersCollection;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Services\CartService;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\Console\Helper\ProgressBar;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use App\Core\General\Utilities\DateTime;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartBuilder;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use NunoMaduro\Collision\Adapters\Phpunit\State;

class ImportDidarTasks extends Command
{
    protected $signature = 'didar:import-tasks 
                        {file : Path to Excel file} 
                        {--crm_admin_ids= : CRM operators user ids separated by comma} 
                        {--old_admin_mobiles= : CRM old operators mobiles separated by comma}
                        {--brand_name= : Name of the brand to associate with the tasks}
                        {--no-cache : Disable cache for grouping data by user code}';

    protected $description = 'Import tasks from Excel file';

    private const ENTITY_TYPE      = 'lms_products';
    private const REQUIRED_COLUMNS = ['B', 'D'];
    private const COLUMN_MAPPING   = [
        'B' => 'Didar_task_code',
        'C' => 'task_title',
        'D' => 'task_value',
        'E' => 'task_currency',
        'F' => 'task_description',
        'G' => 'task_status',
        'H' => 'task_date',
        'I' => 'creation_date',
        'J' => 'expected_task_date',
        'K' => 'task_responsible',
        'L' => 'task_recorder',
        'M' => 'task_success_prob',
        'N' => 'task_failure_reason',
        'O' => 'task_failure_note',
        'P' => 'task_view_permission',
        'Q' => 'task_acquaintance_method',
        'R' => 'referrer',
        'S' => 'custom_acquaintance_method',
        'T' => 'tags',
        'U' => 'task_workflow',
        'V' => 'task_workflow_stage',
        'W' => 'user_first_name',
        'X' => 'user_last_name',
        'Y' => 'user_Didar_task_code',
        'Z' => 'user_mobile',
        'AA' => 'company_name',
        'AB' => 'company_Didar_task_code',
        'AC' => 'company_phone',
        'AD' => 'product_title',
        'AE' => 'product_code',
        'AF' => 'product_category',
        'AG' => 'product_quantity',
        'AH' => 'price',
        'AI' => 'product_price_unit',
        'AJ' => 'product_discount',
        'AK' => 'final_amount',
        'AL' => 'product_group',
        'AM' => 'decimal_number',
        'AN' => 'bank_name',
        'AO' => 'payment_receipt_tracking',
        'AP' => 'activity_field',
        'AQ' => 'payment_receipt_tracking_2',
        'AR' => 'deposit_date_2',
        'AS' => 'request_type',
        'AT' => 'deposit_date_1',
        'AU' => 'amount_2',
        'AV' => 'payment_tracking_3',
        'AW' => 'amount_paid_3',
        'AX' => 'deposit_date_3',
        'AY' => 'test_score',
        'AZ' => 'terms_acceptance',
        'BA' => 'deposit_time',
        'BB' => 'bank_1',
        'BC' => 'team_training_status',
        'BD' => 'training_details',
        'BE' => 'input_source'
    ];

    private array $stats = [
        'total'   => 0,
        'success' => 0,
        'failed'  => 0,
        'ignored' => 0,
        'errors'  => [
            'user_not_found'   => 0,
            'product_not_found' => 0,
            'item_not_found'   => 0,
            'duplicate'        => 0,
            'invalid_data'     => 0,
            'other'            => 0,
        ],
    ];

    private array $entityStats = [
        'users' => ['success' => 0, 'failed' => 0],
        'products' => ['success' => 0, 'failed' => 0],
        'workflows' => ['success' => 0, 'failed' => 0],
        'tasks' => ['success' => 0, 'failed' => 0, 'success_dispatch' => 0],
        'enrollments' => ['success' => 0, 'failed' => 0],
    ];

    private array $workflowStats = [
        'workflows' => 0,
        'states' => 0,
        'variables' => 0,
        'failureReasons' => 0,
    ];

    private ?ProgressBar $progressBar = null;
    private ?ProgressBar $successProgressBar = null;
    private ?ProgressBar $failureProgressBar = null;
    private int $brandId;
    private int $createdBy;
    private User $owner;
    private array $crmOpertorsIDs = [];
    private UsersCollection $crmOpertors;
    private UsersCollection $crmOldOpertors;
    private UsersCollection $admins;
    private array $adminPositionIDs = [];
    private array $adminIDs = [];
    private ?int $defaultGatewayID = null;
    private array $datePerUserDate = [];
    private bool $interrupted = false;
    private array $errorMessages = []; // Array to store error messages
    private array $bulkDispatchData = [];

    public function handle(): int
    {
        $this->crmOpertors =
            $this->crmOldOpertors =
            $this->admins =
            new UsersCollection([]);

        try {
            // Set the brand ID
            $this->setBrandId();

            // Register signal handler for Ctrl+C (SIGINT)
            $this->registerSignalHandler();
            // Load Excel data
            $worksheet = $this->getWorksheet();
            $excelData = $this->extractExcelData($worksheet);

            // Group data by Didar_user_code and find the oldest creation_date
            $this->info('Grouping data by user code...');
            $this->groupDataByUserCode($excelData);
            $this->info('Grouping completed successfully.');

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
            $this->error("Fatal error: {$e->getMessage()} \n");
            $this->error('Please check the input file and try again.');
            $this->error('Error details: ' . $e->getTraceAsString());
            $this->error('Error occurred at: ' . now()->toDateTimeString());
            return 1;
        } finally {
            // Ensure the report is displayed in all cases
            $this->displayReport();
        }
    }

    private function prepareUsersAndAdmins(): void
    {
        if (strlen($this->option('crm_admin_ids')) == 0) {
            $this->error('Specify CRM operators user ids.');
            throw new \InvalidArgumentException('CRM operators user ids are required.');
        }

        $this->crmOpertorsIDs = explode(',', (string) $this->option('crm_admin_ids'));
        if (!isset($this->crmOpertorsIDs)) {
            $this->error('Wrong CRM operator IDs, Specify CRM operators user ids.');
            throw new \InvalidArgumentException('Invalid CRM operator IDs.');
        }

        foreach ($this->crmOpertorsIDs as $id) {
            $user = User::query()->find((int) $id);
            if (!$user) {
                $this->error('Wrong CRM operator id=' . $id . ', Specify CRM operators user ids.');
                throw new \InvalidArgumentException('Invalid CRM operator ID: ' . $id);
            }

            $this->crmOpertors->put(trim($user->full_name), $user);
            $this->crmOpertors->put((int) $id, $user);
        }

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

        $positions = [
            'sales_manager',
            'platform_owner',
            'manager',
            'system_admin',
            'task_manager',
            'business_process_manager',
            'crm_manager',
        ];

        $this->admins = User::select(
            'users.*',
            'hr_positions.name_en AS position_name',
            'hr_positions.id AS position_id'
        )
            ->join('hr_employees', 'hr_employees.user_id', '=', 'users.id')
            ->join('hr_positions', 'hr_positions.id', '=', 'hr_employees.position_id')
            ->whereIn('hr_positions.name_en', $positions)
            ->get();

        $this->owner = $this->admins->where('position_name', 'platform_owner')->first();
        $this->createdBy = $this->owner->id;
        $this->adminPositionIDs = $this->admins->pluck('position_id')->unique()->toArray();
        $this->adminIDs = $this->admins->pluck('id')->unique()->toArray();

        $this->defaultGatewayID = Gateway::query()
            ->where('name_en', 'unknown')
            ->first()
            ->id;
    }

    private function registerSignalHandler(): void
    {
        if (function_exists('pcntl_signal')) {
            $signals = [SIGINT, SIGTERM, SIGHUP, SIGQUIT];

            foreach ($signals as $signal) {
                pcntl_signal($signal, function ($signal) {
                    $this->dispatchTasks();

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
                if (function_exists('pcntl_signal_dispatch')) {
                    pcntl_signal_dispatch(); // Handle pending signals
                }

                if ($this->interrupted) {
                    break;
                }

                DB::beginTransaction();

                try {
                    $rowData = $this->getRowData($worksheet, $row);
                    $success = $this->processTask($rowData);
                    if ($success) {
                        $this->stats['success']++;
                        DB::commit();
                    } else {
                        $this->stats['failed']++;
                        DB::rollBack();
                    }

                    // Update progress bars
                    $this->updateProgressBars($success);
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->stats['failed']++;
                    $this->stats['errors']['other']++;
                    $this->handleException($e, "Row {$row} failed");
                    $this->updateProgressBars(false);
                }
            }

            $this->dispatchTasks();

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

    private function processTask(array $rowData): bool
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
            $this->entityStats['users']['failed']++;
            return false;
        }
        $this->entityStats['users']['success']++;

        // Find product
        $product = $this->findORCreateProduct($rowData);
        if (!$product) {
            $this->warn('product not found');
            $this->stats['errors']['product_not_found']++;
            $this->entityStats['products']['failed']++;
            return false;
        }
        $this->entityStats['products']['success']++;

        $workflow = $this->findOrCreateWorkflow($rowData);

        $state = $this->findOrCreateState($workflow, $rowData);
        $task = $this->createTask(
            $workflow,
            $state,
            $user,
            $rowData,
            $product
        );

        if (str_contains($rowData['task_status'], 'موفق') !== false) {
            // Create enrollment
            $this->createEnrollment($user, $product, $rowData);
        }

        if(
            $task->state->position == StatePosition::Start
            ||
            $task->state->position == StatePosition::Middle
        ) {
            if (!isset($this->bulkDispatchData[$workflow->id])) {
                $this->bulkDispatchData[$workflow->id] =  new BulkDispatchDTO(
                    workflow: $workflow,
                    taskIds: [
                        $task->id
                    ],
                    owners: $this->adminIDs,
                    dispatcher: $this->owner,
                    ownerSelector: OwnerSelectorMap::Balance,
                    datetimeSelector: DatetimeSelectorMap::MostIdle,
                    nextFollowupDate: null,
                    pinned: false,
                    dispatchAll: true,
                    ignoreFixCallConflict: true
                );
            } else {
                $this->bulkDispatchData[$workflow->id]->taskIds[] = $task->id;
            }
        }

        if (
            isset($this->bulkDispatchData[$workflow->id])
            && 
            count($this->bulkDispatchData[$workflow->id]->taskIds) >= 3 * count($this->adminIDs)
        ) {
            resolve(ManualDispatcher::class)
                ->bulkDispatch($this->bulkDispatchData[$workflow->id]);
            $this->entityStats['tasks']['success_dispatch'] += count($this->bulkDispatchData[$workflow->id]->taskIds);
            unset($this->bulkDispatchData[$workflow->id]);
        }

        return true;
    }

    private function validateRowData(array $data): bool
    {
        return isset($data['task_title']);
    }

    private function findUser(array $rowData): ?User
    {
        $identifier = $rowData['Didar_user_code'] ?? null;

        $mobile = null;
        if (strlen((string) $rowData['user_mobile']) > 7) {
            $mobile = StringUtility::transformMobile((string) $rowData['user_mobile']);
        } else {
            $mobile = StringUtility::fetchNumbers((string) $rowData['company_phone']);
            $mobile = StringUtility::transformMobile((string) $rowData['company_phone']);

            if (!is_valid_mobile($mobile)) {
                $mobile = StringUtility::fetchNumbers((string) $rowData['user_first_name']);
                $mobile = StringUtility::transformMobile((string) $rowData['user_first_name']);
            }

            if (!is_valid_mobile($mobile)) {
                $mobile = StringUtility::fetchNumbers((string) $rowData['user_last_name']);
                $mobile = StringUtility::transformMobile((string) $rowData['user_last_name']);
            }
        }

        $fName = $rowData['user_first_name'] . ' ' . $rowData['user_last_name'];
        $newUser = [
            'slug' => $this->generateUniqueSlug($fName),
            'display_name' => $fName,
            'real_name' => $fName,
            'password' => $identifier,
            'funnel_status'  => 'awarded',
            'wallet_balance' => 0,
            'payment_count'  => 0,
            'payment_sum'    => 0,
            'payment_avg'    => 0,
            'meta'           => [
                'original_id' => $identifier,
                'imported_at' => now()->toDateTimeString(),
                'source_name' => 'Didar_excel',
            ],
            'created_at' => $this->parseDate($this->datePerUserDate[$identifier]['creation_date']),
            'updated_at' => now()
        ];

        $userQ   = User::query()
            ->orWhereRaw("JSON_EXTRACT(meta, '$.original_id') = ?", [(int) $identifier]);

        if (is_valid_mobile($mobile)) {
            $userQ->orWhere('mobile', $mobile);
            $newUser['mobile'] = $mobile;
            $newUser['password'] = $mobile;
        }

        $user = $userQ->first();
        if (!$user) {
            $user = User::query()->create($newUser);
        } else if ((is_null($user->mobile) && isset($newUser['mobile'])) || is_null($user->meta)) {
            $user = User::query()->updateOrCreate(
                ['id' => $user->id],
                $newUser
            );
        }

        return $user;
    }

    private function findORCreateProduct(array $rowData): ?Product
    {
        $product = Product::whereRaw("JSON_EXTRACT(meta, '$.original_id') = ?", [(int) $rowData['product_code']])
            ->first();

        if ($product) {
            return $product;
        }

        $title = trim($rowData['product_title']);
        $lTitle = strtolower(trim($rowData['product_title']));
        $type = $this->specifyType($lTitle);
        $categories = $this->createCategory($lTitle, $rowData['product_category']);

        $created = $this->oldestDate ?? Carbon::now();

        $slug = Str::slug($lTitle);

        $mainData = [
            'type'           => $type,
            'age_range'      => 'all',
            'support_type'   => 'forum',
            'slug'           => $slug,
            'title'          => $title,
            'description'    => '',
            'category_id'    => $categories->get('main')->id,
            'pre_reqs'       => '',
            'tags'           => '',
            'estimated_time' => 0,
            'price'          => (int) $rowData['task_value'],
            'status'         => ProductStatus::Completed,
            'creator_id'     => 1,
            'meta'           => [
                'original_id'   => $rowData['product_code'],
                'imported_at' => now()->toDateTimeString(),
                'source_name' => 'Didar_excel',
            ],
            'starts_at'      => $created,
            'created_at'     => $created,
        ];

        $product = Product::query()
            ->updateOrCreate(
                [
                    'slug' => $mainData['slug'],
                ],
                $mainData
            );

        $cats = [
            $categories->get('main')->id => [
                'term_type' => TermType::Category->value,
                'is_main' => 1
            ]
        ];

        if ($categories->contains('second')) {
            $cats[$categories->get('second')->id] = [
                'term_type' => TermType::Category->value,
                'is_main' => 0
            ];
        }

        $product->terms()->sync($cats);

        return $product;
    }

    private function createEnrollment(User $user, Product $product, array $rowData): Enrollment
    {
        $enrollmentDate = $this->parseDate($rowData['task_date'] ?? now());

        $enrollment = Enrollment::firstOrCreate(
            [
                'user_id'     => $user->id,
                'entity_type' => self::ENTITY_TYPE,
                'entity_id'   => $product->id,
            ],
            [
                'hash'             => EnrollmentHashGenerator::generate(),
                'user_id'          => $user->id,
                'brand_id'         => $this->brandId,
                'created_by'       => $this->createdBy,
                'entity_type'      => self::ENTITY_TYPE,
                'entity_id'        => $product->id,
                'description'      => 'انتقال یافته از سیستم قبلی',
                'access_percent'   => 100,
                'progress_percent' => 0,
                'payload'          => [
                    'imported_at'   => now()->toDateTimeString(),
                    'related_task_orginal_code' => $rowData['Didar_task_code'],
                    'source_name' => 'Didar_excel'
                ],
                'is_active'        => true,
                'created_at'       => $enrollmentDate,
                'updated_at'       => now(),
            ]
        );

        $this->entityStats['enrollments']['success']++; // Increment enrollments success counter
        return $enrollment;
    }

    private function findOrCreateWorkflow(array $rowData): Workflow
    {
        $data = new WorkflowDTO(
            creator: $this->owner,
            type: WorkflowType::SALES,
            nameEn: Str::slug($rowData['task_workflow']),
            nameFa: trim($rowData['task_workflow']),
            allowedInitiators: $this->adminPositionIDs
        );

        // Check if the workflow already exists
        $workflow = Workflow::query()
            ->where('name_en', $data->nameEn)
            ->where('type', $data->type)
            ->first();

        if (!$workflow) {
            // Create a new workflow if it doesn't exist
            $workflow = resolve(CreateWorkflow::class)->execute($data);
            $this->workflowStats['workflows']++;
            $this->createDefaultStates($workflow);
        }

        $assign = resolve(WorkflowOrdinationService::class);
        // Check and assign allowed initiators
        if ($workflow->allowedInitiators()->count() === 0) {
            $assign->assignAllowedInitiators($workflow, $this->adminPositionIDs);
        }

        // Check and assign owner candidates
        if ($workflow->ownerCandidates()->count() === 0) {
            $assign->assignOwnerCandidates($workflow, $this->adminIDs);
        }

        // Check and assign distribution managers
        if ($workflow->distributionManagers()->count() === 0) {
            $assign->assignDistributionManagers($workflow, $this->adminIDs);
        }

        // Check and assign authorized importers
        if ($workflow->authorizedImporters()->count() === 0) {
            $assign->assignAuthorizedImporters($workflow, $this->adminIDs);
        }

        if(!isset($workflow->distribution_plan)) {
            $workflow->distribution_plan = [
                "hours" => [
                    "friday" => [
                        "end" => null,
                        "start" => null,
                    ],
                    "monday" => [
                        "end" => "17",
                        "start" => "9",
                        "status" => "1",
                    ],
                    "sunday" => [
                        "end" => "17",
                        "start" => "9",
                        "status" => "1",
                    ],
                    "tuesday" => [
                        "end" => "17",
                        "start" => "9",
                        "status" => "1",
                    ],
                    "saturday" => [
                        "end" => "17",
                        "start" => "9",
                        "status" => "1",
                    ],
                    "thursday" => [
                        "end" => "14",
                        "start" => "9",
                        "status" => "1",
                    ],
                    "wednesday" => [
                        "end" => "17",
                        "start" => "9",
                        "status" => "1",
                    ],
                ],
                "owner_selector" => "manual",
                "max_hourly_task" => "0",
                "datetime_selector" => "in_the_moment",
                "propagation_delay" => "0",
                "redistribution_per_hour" => "0",
            ];

            $workflow->update();
        }

        $this->createWorkflowVariables($workflow);

        return $workflow;
    }

    private function createWorkflowVariables(Workflow $workflow): void
    {
        $existingVariables = $workflow->variables->keyBy('name_en');

        $vars = [
            self::COLUMN_MAPPING['E'] => [
                'name_fa' => 'واحد پولی',
                'type' => WorkflowVariablesType::Select,
                'validation' => ''
            ],
            self::COLUMN_MAPPING['R'] => [
                'name_fa' => 'معرف',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|string|min:3'
            ],
            self::COLUMN_MAPPING['Q'] => [
                'name_fa' => '۱نحوه آشنایی',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|string|min:3'
            ],
            self::COLUMN_MAPPING['S'] => [
                'name_fa' => '۲نحوه آشنایی',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|string|min:3'
            ],
            self::COLUMN_MAPPING['T'] => [
                'name_fa' => 'برچسب‌ها',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|string|min:3'
            ],
            self::COLUMN_MAPPING['AA'] => [
                'name_fa' => 'شرکت',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|string|min:3'
            ],
            self::COLUMN_MAPPING['AC'] => [
                'name_fa' => 'شماره تلفن شرکت',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|string|min:10'
            ],
            self::COLUMN_MAPPING['AG'] => [
                'name_fa' => 'تعداد محصول درخواستی',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|integer|min:1'
            ],
            self::COLUMN_MAPPING['AK'] => [
                'name_fa' => 'مبلغ نهایی',
                'type' => WorkflowVariablesType::String,
                'validation' => 'nullable|integer'
            ],
        ];

        $varCreator = resolve(CreateVariable::class);

        foreach ($vars as $nameEn => $data) {
            // Check if the variable already exists
            if ($existingVariables->has($nameEn)) {
                $existingVariable = $existingVariables->get($nameEn);

                // Compare existing variable data
                if (
                    $existingVariable->name_fa === $data['name_fa'] &&
                    $existingVariable->type->value === $data['type']->value &&
                    $existingVariable->validation === $data['validation']
                ) {
                    continue; // Skip creation if the variable matches
                }
            }

            // Create the variable if it doesn't exist or doesn't match
            $vData = new VariableDTO(
                workflow: $workflow,
                type: $data['type'],
                nameFa: $data['name_fa'],
                nameEn: $nameEn
            );
            $vData->validation = $data['validation'];
            $varCreator->execute($vData);
            $this->workflowStats['variables']++;
        }
    }

    private function createDefaultStates(Workflow $workflow) {
        $states = [
            [
            'nameFa' => 'سرنخ',
            'nameEn' => 'lead',
            'position' => StatePosition::Start,
            'maxDuration' => 100,
            'payload' => ['color' => 'rgb(205,224,238)'],
            'order' => 1,
            ],
            [
            'nameFa' => 'در حال مذاکره',
            'nameEn' => 'negotiation',
            'position' => StatePosition::Middle,
            'maxDuration' => 10000,
            'payload' => ['color' => 'rgb(238, 232, 205)'],
            'order' => 2,
            ],
            [
            'nameFa' => 'موفق',
            'nameEn' => 'success',
            'position' => StatePosition::FinalSuccess,
            'maxDuration' => 1000,
            'payload' => ['color' => 'rgb(188, 192, 190)'],
            'order' => 3,
            ],
            [
            'nameFa' => 'ناموفق',
            'nameEn' => 'failed',
            'position' => StatePosition::FinalFailed,
            'maxDuration' => 1000,
            'payload' => ['color' => 'rgb(241, 227, 219)'],
            'order' => 3,
            ],
        ];

        foreach ($states as $state) {
            $stateData = new StateDTO(
                workflow: $workflow,
                nameFa: $state['nameFa'],
                nameEn: $state['nameEn'],
                position: $state['position'],
                maxDuration: $state['maxDuration'],
                allowedOwners: $this->adminPositionIDs,
                order: $state['order']
            );

            $stateData->isActive = true;
            $stateData->payload = $state['payload'];

            $this->workflowStats['states']++;
            resolve(CreateState::class)->execute($stateData);
        }
    }

    private function findOrCreateState(Workflow $workflow, array $rowData): WorkflowState
    {
        $nameFa = trim($rowData['task_workflow_stage']);


        $state = WorkflowState::query()
            ->where('name_fa', 'like', "%{$nameFa}%")
            ->where('workflow_id', $workflow->id)
            ->first();

        if ($state) {
            return $state;
        }

        $payload = [
            'color' => 'rgb(205,224,238)'
        ];
        $position = StatePosition::Middle;
        if (
            (isset($rowData['task_failure_reason']) && strlen($rowData['task_failure_reason']) > 5)
            ||
            str_contains($nameFa, 'رد') !== false
            ||
            str_contains($nameFa, 'ناموفق') !== false
            ||
            str_contains($nameFa, 'لغو') !== false
        ) {
            $position = StatePosition::FinalFailed;
            $payload = [
                'color' => 'rgb(241, 227, 219)'
            ];
        } else if (
            str_contains($nameFa, 'مذاکره') === false
            &&
            str_contains($nameFa, 'اول') !== false
        ) {
            $position = StatePosition::Start;
            $payload = [
                'color' => 'rgb(233,233,233)'
            ];
        } else if (
            str_contains($nameFa, 'پایان') !== false
            ||
            str_contains($nameFa, 'اتمام') !== false
            ||
            str_contains($nameFa, 'نها') !== false
            ||
            str_contains($nameFa, 'موفق') !== false
        ) {
            $position = StatePosition::FinalSuccess;
            $payload = [
                'color' => 'rgb(188, 192, 190)'
            ];
        } else if (str_contains($nameFa, 'سرنخ')) {
            $position = StatePosition::Start;
            $payload = [
                'color' => 'rgb(188,192,190)'
            ];
        }

        $stateData = new StateDTO(
            workflow: $workflow,
            nameFa: $nameFa,
            nameEn: Str::slug($nameFa),
            position: $position,
            maxDuration: 10000,
            allowedOwners: $this->adminPositionIDs,
            order: 1
        );
        $stateData->isActive = true;
        $stateData->payload = $payload;

        $this->workflowStats['states']++;
        return resolve(CreateState::class)->execute($stateData);
    }

    private function createTask(Workflow $workflow, WorkflowState $state, User $user, array $rowData, ?Product $product = null): Task
    {
        $failureID = null;
        if (isset($rowData['task_failure_reason'])) {
            $failureID = $this->getFailureReason($workflow, $rowData['task_failure_reason']);
        } else if (isset($rowData['task_failure_note'])) {
            $failureID = $this->getFailureReason($workflow, $rowData['task_failure_note']);
        }

        // Attempt to find an existing task with critical data
        // \DB::enableQueryLog();
        $task = Task::query()
            ->where('workflow_id', $workflow->id)
            ->where(function ($q) use ($user) {
                return $q->where('user_id', $user->id)
                    ->orWhere('mobile', $user->mobile);
            })
            ->where('state_id', $state->id)
            ->where('entity_type', $product?->getTable() ?? null)
            ->where('entity_id', $product?->id ?? null)
            ->where('failure_reason_id', $failureID)
            ->first();
            // dd(\DB::getQueryLog());
        if (!$task) {
            // Create a new task if it doesn't exist
            $tData = new TaskDTO(
                workflow: $workflow,
                mobile: $user->mobile ?? '',
                fullName: $user->full_name
            );

            $tData->userId = $user->id;
            $tData->entityType = $product?->getTable() ?? null;
            $tData->entityId = $product?->id ?? null;

            $ownerID = $this->crmOldOpertors->get($rowData['task_responsible'])?->id ?? $this->crmOpertors->get($rowData['task_responsible'])?->id;
            if($ownerID == null) {
                $newOldAdmin = User::query()
                    ->create([
                            'slug' => $this->generateUniqueSlug($rowData['task_responsible']),
                            'username' => 'old_opr_'.$this->generateUniqueSlug($rowData['task_responsible']),
                            'display_name' => $rowData['task_responsible'],
                            'real_name' => $rowData['task_responsible'],
                            'funnel_status'  => 'awarded',
                            'wallet_balance' => 0,
                            'payment_count'  => 0,
                            'payment_sum'    => 0,
                            'payment_avg'    => 0,
                            'meta'           => [
                                'imported_at' => now()->toDateTimeString(),
                                'source_name' => 'Didar_excel',
                            ],
                            'created_at' => now(),
                            'updated_at' => now()
                        ]
                    );
                $this->crmOldOpertors->put($rowData['task_responsible'], $newOldAdmin);
                $ownerID = $newOldAdmin->id;
            }

            $tData->ownerId = $ownerID;
            $tData->creator = $this->crmOldOpertors->get($rowData['task_recorder']) ?? $this->crmOpertors->get($rowData['task_recorder']) ?? $this->crmOldOpertors->get($rowData['task_responsible']);

            if ($failureID != null) {
                $tData->failureReasonId = $failureID;
                if ($state->position->value != StatePosition::FinalFailed->value) {
                    $state = WorkflowState::query()
                        ->firstOrCreate(
                            [
                                'workflow_id' => $workflow->id,
                                'position' => StatePosition::FinalFailed->value,
                            ],
                            [
                                'name_fa' => 'ناموفق',
                                'name_en' => 'failed',
                                'max_duration' => 10000,
                                'allowed_owners' => $this->adminPositionIDs,
                                'is_active' => true,
                                'payload' => [
                                    'color' => 'rgb(241, 227, 219)'
                                ],
                                'order' => 1,
                            ]
                        );
                }
            }

            $tData->description = $rowData['task_description'] ?? null;
            $tData->income = (int) $rowData['task_value'];
            $tData->secondsToDone = 0;
            $rate = round(((int) $rowData['task_success_prob']) / 20);
            $tData->currentSuccessProbability = $rate > 0 && $rate <= 5 ? $rate : 3;
            $tData->finalizedAt = $this->parseDate($rowData['task_date']);

            if (isset($rowData['bank_name']) || isset($rowData['payment_receipt_tracking']) || isset($rowData['deposit_date_1'])) {
                $tData->paymentId = $this->getPaymentId($user, $product, $rowData);
                if ($tData->finalizedAt == null) {
                    $tData->finalizedAt = $this->parseDate($rowData['deposit_date_1'] ?? now());
                }
            }
            if ($tData->failureReasonId == null && $tData->finalizedAt != null) {
                $tData->lastFollowupDate = $tData->finalizedAt;
                if ($state->position->value != StatePosition::FinalSuccess->value) {
                    $state = WorkflowState::query()
                        ->firstOrCreate(
                            [
                                'workflow_id' => $workflow->id,
                                'position' => StatePosition::FinalSuccess->value,
                            ],
                            [
                                'name_fa' => 'موفق',
                                'name_en' => 'success',
                                'max_duration' => 10000,
                                'allowed_owners' => $this->adminPositionIDs,
                                'is_active' => true,
                                'payload' => [
                                    'color' => 'rgb(137, 237, 187)'
                                ],
                                'order' => 1,
                            ]
                        );
                }
            }
            $tData->stateId = $state->id;

            if (
                isset($rowData['task_acquaintance_method'])
                && (
                    $rowData['task_acquaintance_method'] != 'سایر'
                    ||
                    !isset($rowData['custom_acquaintance_method'])
                )
            ) {
                $tData->sourceTitle = $rowData['task_acquaintance_method'];
            } else if (isset($rowData['custom_acquaintance_method']) && strlen($rowData['custom_acquaintance_method']) >= 2) {
                $tData->sourceTitle = $rowData['custom_acquaintance_method'];
            } else if (isset($rowData['input_source']) && $rowData['input_source']) {
                $tData->sourceTitle = $rowData['input_source'];
            } else if (isset($rowData['referrer']) && $rowData['referrer']) {
                $tData->sourceTitle = $rowData['referrer'];
            }

            $tData->variableValues = [
                self::COLUMN_MAPPING['Q'] => $rowData['task_acquaintance_method'],
                self::COLUMN_MAPPING['R'] => $rowData['referrer'],
                self::COLUMN_MAPPING['S'] => $rowData['custom_acquaintance_method'],
                self::COLUMN_MAPPING['T'] => $rowData['tags'],
                self::COLUMN_MAPPING['AA'] => $rowData['company_name'],
                self::COLUMN_MAPPING['AC'] => $rowData['company_phone'],
                self::COLUMN_MAPPING['AG'] => (int) $rowData['product_quantity'],
                self::COLUMN_MAPPING['AK'] => (int) $rowData['final_amount'],
            ];

            $tData->pinned = false;
            $tData->priority = TaskPriority::Medium;
            $tData->payload = (new TaskPayloadObject());
            $tData->payload->addItem('imported_at', now()->toDateTimeString())
                ->addItem('original_id', $rowData['Didar_task_code'])
                ->addItem('source_name', 'Didar_excel')
                ->addItem('product_original_id', $rowData['product_code'])
                ->addItem('product_title', $rowData['product_title']);

            if (isset($rowData['task_view_permission'])) {
                $tData->payload->addItem('view_permission', $rowData['task_view_permission']);
            }
            if (isset($rowData['task_failure_note'])) {
                $tData->payload->addItem('failure_note', $rowData['task_failure_note']);
            }

            if (isset($rowData['task_failure_reason']) || isset($rowData['task_failure_note']) || isset($rowData['task_date'])) {
                $tData->nextFollowupDate = $this->parseDate($rowData['task_date'] ?? now());
            }
            $tData->createdAt = $this->parseDate($rowData['creation_date'] ?? now());

            $task = resolve(CreateTask::class)->execute($tData, '');
            $this->entityStats['tasks']['success']++;
        }

        // Assign variable values if they are not already set
        $variableValues = $task->variable_values ?? [];
        foreach ($rowData as $key => $value) {
            if (!isset($variableValues[$key]) && isset(self::COLUMN_MAPPING[$key])) {
                $variableValues[$key] = $value;
            }
        }
        $task->update(['variable_values' => $variableValues]);

        return $task;
    }

    private function getPaymentId(User $user, Product $product, array $rowData): ?int
    {
        $amounts = [
            'amount_1' => (int) ($rowData['price'] ?? 0),
            'amount_2' => (int) ($rowData['amount_2'] ?? 0),
            'amount_3' => (int) ($rowData['amount_paid_3'] ?? 0),
        ];

        $dueDate = $this->parseDate($rowData['deposit_date_1'] ?? $rowData['task_date'] ?? $rowData['creation_date'] ?? now());
        $cart = Cart::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'total_price' => (int) ($rowData['price'] ?? 0),
                'final_price' => (int) ($rowData['final_amount'] ?? 0),
                'status' => CartStatus::PAID->value,
                'type' => CartType::CART->value,
                'hidden' => 0,
                'is_installment' => count(array_filter($amounts)) > 1 ? 1 : 0,
            ],
            [
                'user_id' => $user->id,
                'total_price' => (int) ($rowData['price'] ?? 0),
                'final_price' => (int) ($rowData['final_amount'] ?? 0),
                'status' => CartStatus::PAID->value,
                'is_installment' => count(array_filter($amounts)) > 1 ? 1 : 0,
                'type' => CartType::CART->value,
                'hidden' => 0,
                'created_at' => $dueDate,
                'updated_at' => now(),
            ]
        );

        CartItem::query()->firstOrCreate(
            [
                'cart_id' => $cart->id,
                'entity_type' => $product->getTable(),
                'entity_id' => $product->id,
                'price' => (int) ($rowData['price'] ?? 0),
                'final_price' => (int) ($rowData['final_amount'] ?? 0),
                'quantity' => (int) ($rowData['product_quantity'] ?? 1),
            ],
            [
                'cart_id' => $cart->id,
                'entity_type' => $product->getTable(),
                'entity_id' => $product->id,
                'price' => (int) ($rowData['price'] ?? 0),
                'final_price' => (int) ($rowData['final_amount'] ?? 0),
                'quantity' => (int) ($rowData['product_quantity'] ?? 1),
                'created_at' => $dueDate,
                'updated_at' => now(),
            ],
        );

        $gatewayId = $this->getGatewayId($rowData['bank_name'] ?? null);

        $firstPay = $this->createOrUpdatePayment(
            cart: $cart,
            gatewayId: $gatewayId,
            amount: $amounts['amount_1'],
            rowData: $rowData,
            trackingKey: 'payment_receipt_tracking',
            dateKey: 'deposit_date_1'
        );

        foreach (['amount_2' => 'deposit_date_2', 'amount_3' => 'deposit_date_3'] as $amountKey => $dateKey) {
            if ($amounts[$amountKey] > 0) {
                $this->createOrUpdatePayment(
                    cart: $cart,
                    gatewayId: $gatewayId,
                    amount: $amounts[$amountKey],
                    rowData: $rowData,
                    trackingKey: 'payment_receipt_tracking_2',
                    dateKey: $dateKey
                );
            }
        }

        return $firstPay->id;
    }

    private function getGatewayId(?string $bankName): int
    {
        if ($bankName && strlen($bankName) > 2) {
            $gateway = Gateway::query()
                ->where('name_en', 'like', '%' . $bankName . '%')
                ->first();

            if ($gateway) {
                return $gateway->id;
            }
        }

        return $this->defaultGatewayID;
    }

    private function createOrUpdatePayment(Cart $cart, int $gatewayId, int $amount, array $rowData, string $trackingKey, string $dateKey): Payment
    {
        return Payment::query()->updateOrCreate(
            [
                'cart_id' => $cart->id,
                'gateway_id' => $gatewayId,
                'amount' => $amount,
            ],
            [
                'status' => PaymentStatus::PAID,
                'transaction_id' => $rowData[$trackingKey] ?? null,
                'params' => [
                    'tracking_code' => $rowData[$trackingKey] ?? null,
                    'bank_name' => $rowData['bank_name'] ?? null,
                    'deposit_date' => $rowData[$dateKey] ?? null,
                    'imported_at' => now()->toDateTimeString(),
                    'source_name' => 'Didar_excel',
                ],
                'description' => 'Payment created or updated during task import',
                'created_at' => $this->parseDate($rowData[$dateKey] ?? $cart->due_date),
                'updated_at' => now(),
            ]
        );
    }

    private function getFailureReason(Workflow $workflow, string $reason): int
    {
        $reason = trim($reason);

        $failureReason = FailureReason::query()
            ->where('reason', 'like', "%{$reason}%")
            ->where('workflow_id', $workflow->id)
            ->first();

        if (!$failureReason) {
            $failureReason = FailureReason::create([
                'reason' => $reason,
                'workflow_id' => $workflow->id,
            ]);
            $this->workflowStats['failureReasons']++; // Increment failureReason counter
        }

        return $failureReason->id;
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
            "Total Processed: %d\n- Successful: %d (%s%%)\n- Failed: %d\n- ignored: %d",
            $this->stats['total'],
            $this->stats['success'],
            $this->stats['total'] > 0 ? round(($this->stats['success'] / $this->stats['total']) * 100, 2) : 0,
            $this->stats['failed'],
            $this->stats['ignored']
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

    private function specifyType(string $title): ProductType
    {
        $type = ProductType::Online;

        $cases = ProductType::casesWithName();
        foreach ($cases as $typeInfo) {
            if (
                str_contains($title, $typeInfo['name_en']) !== false
                || str_contains($title, $typeInfo['name_fa']) !== false
            ) {
                // $typeName = Str::camel($typeInfo['name_en']);
                return ProductType::from($typeInfo['id']);
            }
        }

        if (str_contains($title, 'cd') !== false) {
            $type = ProductType::DigitalProduct;
        } else if (str_contains($title, 'حضوری') !== false) {
            $type = ProductType::Offline;
        } else if (
            str_contains($title, 'وبینار') !== false
            || str_contains($title, 'webinar') !== false
        ) {
            $type = ProductType::Webinar;
        } else if (
            str_contains($title, 'کنفرانس') !== false
            || str_contains($title, 'confrence') !== false
        ) {
            $type = ProductType::Conference;
        } else if (
            str_contains($title, 'کارگاه') !== false
            && str_contains($title, 'آنلاین') === false
        ) {
            $type = ProductType::Offline;
        }

        return $type;
    }

    private function createCategory(string $title, ?string $mainCategity = null): TermsCollection
    {
        $catName = 'سایر دوره‌ها';
        if (
            str_contains($title, 'مدیر') !== false
            ||
            str_contains($title, 'رهبر') !== false
            ||
            str_contains($title, 'تیم') !== false
        ) {
            $catName = 'مدیریت';
        }

        if (
            str_contains($title, 'حسابدار') !== false
            ||
            str_contains($title, 'مالی') !== false
        ) {
            $catName = 'حسابداری';
        }

        if (
            str_contains($title, 'حقوق') !== false
            ||
            str_contains($title, 'وکیل') !== false
            ||
            str_contains($title, 'قضاوت') !== false
            ||
            str_contains($title, 'قرارداد') !== false
            ||
            str_contains($title, 'قانون') !== false
            ||
            str_contains($title, 'بیمه') !== false
        ) {
            $catName = 'حقوق';
        }

        if (
            str_contains($title, 'روان') !== false
            ||
            str_contains($title, 'توسعه فردی') !== false
        ) {
            $catName = 'روانشناسی';
        }

        if (
            str_contains($title, 'روابط') !== false
            ||
            str_contains($title, 'تعامل') !== false
            ||
            str_contains($title, 'پشتیبان') !== false
        ) {
            $catName = 'روابط عمومی';
        }

        if (
            str_contains($title, 'فروش') !== false
            ||
            str_contains($title, 'مشتری') !== false
        ) {
            $catName = 'فروش';
        }

        if (
            str_contains($title, 'تبلیغ') !== false
            ||
            str_contains($title, 'مارکت') !== false
        ) {
            $catName = 'مارکتینگ';
        }

        $cats = new TermsCollection([]);
        if ($mainCategity != null) {
            $main = Term::query()
                ->firstOrCreate(
                    [
                        'type'    => 'category',
                        'name_fa' => $catName,
                        'module'  => 'lms',
                    ],
                    [
                        'type'    => 'category',
                        'slug'    => $catName,
                        'name_fa' => $catName,
                        'name_en' => $catName,
                        'module'  => 'lms',
                    ]
                );

            $cats->put('main', $main);
        }

        $second = Term::query()
            ->firstOrCreate(
                [
                    'type'    => 'category',
                    'name_fa' => $catName,
                    'module'  => 'lms',
                ],
                [
                    'type'    => 'category',
                    'slug'    => $catName,
                    'name_fa' => $catName,
                    'name_en' => $catName,
                    'module'  => 'lms',
                ]
            );

        if ($cats->contains('main')) {
            $cats->put('second', $second);
        } else {
            $cats->put('main', $second);
        }

        return $cats;
    }

    private function groupDataByUserCode(array $excelData): void
    {
        $cacheKey = 'grouped_data_by_user_code_' . md5(json_encode($excelData));
        $cacheDuration = 60; // Cache duration in minutes

        if ($this->option('no-cache')) {
            $this->info('Cache disabled. Regenerating grouped data...');
            $groupedData = $this->generateGroupedData($excelData);
        } else {
            $groupedData = Cache::remember($cacheKey, $cacheDuration, function () use ($excelData) {
                $this->info('Generating grouped data and caching it...');
                return $this->generateGroupedData($excelData);
            });
        }

        $this->datePerUserDate = $groupedData;
    }

    private function generateGroupedData(array $excelData): array
    {
        return collect($excelData)
            ->groupBy('Didar_user_code')
            ->map(function ($rows) {
                return [
                    'creation_date' => collect($rows)->min('creation_date'),
                ];
            })
            ->toArray();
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
        $message = "{$context}: {$e->getMessage()}";
        $this->storeError($message);
        \Log::error($message, ['exception' => $e]);
    }

    private function setBrandId(): void
    {
        $brandName = $this->option('brand_name');

        if (!$brandName) {
            throw new \InvalidArgumentException('The --brand_name option is required.');
        }

        $brand = Brand::query()->firstOrCreate(
            ['name_en' => $brandName],
            [
                'name_fa' => $brandName,
                'name_en' => $brandName,
                'slug' => Str::slug($brandName),
                'order' => 1
            ]
        );

        $this->brandId = $brand->id;
    }

    private function dispatchTasks()
    {
        foreach ($this->bulkDispatchData as $workflowId => $dispatchData) {
            if (count($dispatchData->taskIds) > 0) {
                resolve(ManualDispatcher::class)
                    ->bulkDispatch($dispatchData);
                $this->entityStats['tasks']['success_dispatch'] += count($dispatchData->taskIds);
                unset($this->bulkDispatchData[$workflowId]);
            }
        }
    }
}
