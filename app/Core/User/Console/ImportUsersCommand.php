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

class ImportUsersCommand extends Command
{
    protected $signature   = 'import:users {file : Path to JSON file}';
    protected $description = 'Import users from JSON file';

    private array $stats = [
        'total'      => 0,
        'success'    => 0,
        'failed'     => 0,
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

        // TODO: this module must not lock to Employee! AND HR
        $this->defaultPosition = Position::query()
            ->where('name_en', '=', 'user') // TODO: hardcode position name!
            ->first()
        ;

        if (!$this->validateAndPrepare()) {
            return 1;
        }

        return $this->processImport();
    }

    private function validateAndPrepare(): bool
    {
        try {
            $content              = $this->getValidatedJsonContent();
            $this->stats['total'] = count($content);
            $this->initializeProgressBar();
            return true;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return false;
        }
    }

    private function getValidatedJsonContent(): array
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            throw new \RuntimeException("File not found: {$filePath}");
        }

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

            $users = $this->getValidatedJsonContent();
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
        $slug      = $this->generateUniqueSlug($userData['display_name'] ?? $userData['email']);
        $createdAt = Carbon::parse($userData['created_at'] ?? Carbon::now());

        $checker = [];
        $pass = $slug;
        if (isset($userData['mobile'])) {
            $checker['mobile'] = $userData['mobile'];
            $pass = trim($userData['mobile']);
        } else {
            $checker['email'] = $userData['email'];
            $pass = trim($userData['email']);
        }

        $user = User::query()
            ->updateOrCreate(
                $checker,
                [
                    'email'          => $this->sanitizeString($userData['email']),
                    'mobile'         => $this->sanitizeString($userData['mobile']),
                    'slug'           => $slug,
                    'real_name'      => $this->sanitizeString($userData['display_name']),
                    'display_name'   => $this->sanitizeString($userData['display_name']),
                    'is_blocked'     => $userData['spam'] ?? false,
                    'funnel_status'  => 'awarded',
                    'wallet_balance' => 0,
                    'payment_count'  => 0,
                    'payment_sum'    => 0,
                    'payment_avg'    => 0,
                    'password'       => $pass,
                    'meta'           => [
                        'original_id' => $userData['id'],
                        'imported_at' => now()->toDateTimeString(),
                        'spam'        => $userData['spam'] ?? false,
                        'user_status' => $userData['user_status'] ?? false,
                    ],
                    'created_at'     => $createdAt,
                    'updated_at'     => Carbon::now(),
                    'deleted_at'     => $userData['deleted'] ? $createdAt : null,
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
