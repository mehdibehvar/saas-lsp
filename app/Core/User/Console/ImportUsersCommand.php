<?php

namespace App\Core\User\Console;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Console\Helper\ProgressBar;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportUsersCommand extends Command
{
    protected $signature = 'import:users {file : Path to JSON or Excel file}';
    protected $description = 'Import users from JSON or Excel file';

    private array $stats = [
        'total'      => 0,
        'success'    => 0,
        'failed'     => 0,
        'sql_errors' => [
            'other' => 0
        ],
        'duplicates' => [
            'email'  => 0,
            'mobile' => 0,
            'other'  => 0,
        ],
    ];

    private ?ProgressBar $progressBar  = null;
    private ?Position $defaultPosition = null;

    public function handle(): int
    {
        ini_set('memory_limit', -1);
        ini_set('max_execution_time', 0);

        $this->defaultPosition = Position::query()
            ->where('name_en', '=', 'user') // TODO: hardcode position name!
            ->first();

        if (!$this->validateAndPrepare()) {
            return 1;
        }

        return $this->processImport();
    }

    private function validateAndPrepare(): bool
    {
        try {
            $content = $this->getValidatedContent();
            $this->stats['total'] = count($content);
            $this->initializeProgressBar();
            return true;
        } catch (\Exception $e) {
            dump($e);
            $this->error($e->getMessage());
            return false;
        }
    }

    private function getValidatedContent(): array
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            throw new \RuntimeException("File not found: {$filePath}");
        }

        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        if ($extension === 'json') {
            return $this->getValidatedJsonContent($filePath);
        } elseif (in_array($extension, ['xls', 'xlsx', 'csv'])) {
            return $this->getValidatedExcelContent($filePath);
        } else {
            throw new \RuntimeException("Unsupported file format: {$extension}");
        }
    }

    private function getValidatedJsonContent(string $filePath): array
    {
        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new \RuntimeException("Could not read file: {$filePath}");
        }

        $decoded = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException("Invalid JSON format: " . json_last_error_msg());
        }

        return $decoded;
    }

    private function getValidatedExcelContent(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];

        $allData = $sheet->toArray(null, true, true, true);
        $headers = array_shift($allData); // حذف و گرفتن اولین ردیف به عنوان هدرها

        foreach ($allData as $rowData) {
            $mappedData = $this->mapExcelData($headers, $rowData);
            if ($mappedData) {
                $data[] = $mappedData;
            }
        }

        return $data;
    }

    protected function mapExcelData(array $headers, array $rowData): array
    {
        $mappedData = [];
        foreach ($headers as $index => $header) {
            $mappedData[trim($header)] = $rowData[$index] ?? null;
        }
        return $mappedData;
    }

    private function initializeProgressBar(): ProgressBar
    {
        $this->newLine();
        $this->info('Starting users import process...');
        $this->newLine();

        $this->progressBar = $this->output->createProgressBar($this->stats['total']);
        $this->progressBar->setFormat("%message%\n%current%/%max% [%bar%] %percent:3s%%");
        $this->progressBar->setMessage('Processing users...');

        return $this->progressBar;
    }

    private function processImport(): int
    {
        try {
            $users = $this->getValidatedContent();
            foreach ($users as $userData) {
                DB::beginTransaction();
                $this->processUserData($userData);
                $this->progressBar->advance();
                DB::commit();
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

    private function processUserData(array $userData): bool
    {
        if (
            $userData['mobile'] == null
            &&
            $userData['email'] != null
        ) {
            $ep = explode('@', $userData['email']);
            if (is_valid_mobile($ep[0])) {
                $userData['mobile'] = trim($ep[0]);
            }
        }

        if (!$this->isValidUserData($userData)) {
            $this->stats['failed']++;
            return false;
        }

        try {
            $this->createUser($userData);
            $this->stats['success']++;
            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            $this->handleDuplicateError($e, $userData);
            return false;
        } catch (\Exception $e) {
            $this->stats['failed']++;
            $this->warn("User import failed: {$e->getMessage()}");
            return false;
        }
    }

    private function isValidUserData(array $data): bool
    {
        return (
            !empty($data['mobile'])
            && is_valid_mobile($data['mobile'])
        )
            ||
            (
                !empty($data['email'])
                && is_valid_email($data['email'])
            );
    }

    private function createUser(array $userData): User
    {
        $slug      = $this->generateUniqueSlug(
            $userData['slug']
                ?? $userData['real_name']
                ?? $userData['display_name']
                ?? $userData['email']
                ?? $userData['username']
                ?? 'user'
        );
        $createdAt = Carbon::parse($userData['created_at'] ?? Carbon::now());

        $checker = [];
        $pass = $userData['password'] ?? $slug;
        $uniqeFields = [
            'mobile',
            'email',
            'national_code',
            'username',
            'slug'
        ];

        foreach ($uniqeFields as $f) {
            if (isset($userData[$f])) {
                $user = User::query()
                    ->where($f, trim($userData[$f]))
                    ->orderBy('id', 'ASC')
                    ->first();

                if (!isset($userData['password'])) {
                    $pass = trim($userData['mobile']);
                    $userData['password'] = $pass;
                }

                if($user) {
                    return $user;
                }
            }
        }
        unset($userData['password']);

        // if(isset($userData['gender'])) {
        //     dd($userData);
        // }

        $user = User::query()
            ->create(
                [
                    'slug'           => $slug,
                    'email'          => $this->sanitizeString($userData['email']),
                    'mobile'         => $this->sanitizeString($userData['mobile']),
                    'username'       => $userData['username'] ?? null,
                    'national_code'  => $userData['national_code'] ?? null,
                    'gender'         => $userData['gender'] ?? null,
                    'real_name'      => $this->sanitizeString($userData['real_name'] ?? $userData['display_name']),
                    'display_name'   => $this->sanitizeString($userData['display_name']),
                    'is_blocked'     => $userData['is_blocked'] ?? $userData['spam'] ?? false,
                    'funnel_status'  => 'awarded',
                    'wallet_balance' => 0,
                    'payment_count'  => 0,
                    'payment_sum'    => 0,
                    'payment_avg'    => 0,
                    'password'       => $pass,
                    'meta'           => [
                        'original_id' => $userData['original_id'] ?? $userData['id'],
                        'imported_at' => now()->toDateTimeString(),
                        'source_name' => $userData['source_name'] ?? 'CLI',
                        'row_data' => $userData['meta'] ?? $userData
                    ],
                    'birth_date'     => isset($userData['birth_date']) ? Carbon::parse($userData['birth_date']) : null,
                    'created_at'     => $createdAt,
                    'updated_at'     => Carbon::now(),
                    'deleted_at'     => isset($userData['deleted']) ? Carbon::parse($userData['deleted']) : null,
                ]
            );

        Employee::query()
            ->firstOrCreate(
                [
                    'user_id' => $user->id,
                ],
                [
                    'full_name'     => $user->real_name ?? 'نامشخص',
                    'user_id'       => $user->id,
                    'salary'        => 0,
                    'contract_type' => EmployeeContractType::FullTime->value,
                    'status'        => EmployeeStatus::Hired->value,
                    'position_id'   => $this->defaultPosition->id,
                ]
            )
        ;

        (new EmployeeService($user))->assignPermissions($this->defaultPosition->id);

        return $user;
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

    private function handleDuplicateError(\Illuminate\Database\QueryException $e, array $userData): bool
    {
        $this->error($e->getMessage());
        if (str_contains($e->getMessage(), 'unique') !== false) {
            if (str_contains($e->getMessage(), 'users_email_unique')) {
                $this->stats['duplicates']['email']++;
            } elseif (str_contains($e->getMessage(), 'users_mobile_unique')) {
                $this->stats['duplicates']['mobile']++;
            }
        } else {
            $this->stats['sql_errors']['other']++;
        }

        $this->stats['failed']++;
        return true;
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
            "Total Processed: %d\n- Successful: %d (%s%%)\n- Failed: %d\n",
            $this->stats['total'],
            $this->stats['success'],
            $this->stats['total'] > 0 ? round(($this->stats['success'] / $this->stats['total']) * 100, 2) : 0,
            $this->stats['failed']
        ));

        if (array_sum($this->stats['duplicates']) > 0) {
            $this->info("\nDuplicate Entries:");
            $this->info("- Email duplicates: " . $this->stats['duplicates']['email']);
            $this->info("- Mobile duplicates: " . $this->stats['duplicates']['mobile']);
            $this->info("- Other duplicates: " . $this->stats['duplicates']['other']);
        }

        return true;
    }
}
