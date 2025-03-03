<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Helper\ProgressBar;

class TrelloTaskLabelAnalytics extends Command
{
    protected $signature = 'trello:task-label-analytics
        {board_id : Trello board ID}
        {column_name : Name of the column to analyze}
        {--start_date= : Start date for analysis (YYYY-MM-DD)}
        {--end_date= : End date for analysis (YYYY-MM-DD)}';

    protected $description = 'Advanced Trello task label analytics for a specific column with date range';

    public function handle(): int
    {
        try {
            // Validate and parse input parameters
            $boardId        = $this->argument('board_id');
            $columnName     = $this->argument('column_name');
            $startDateInput = $this->option('start_date');
            $endDateInput   = $this->option('end_date');
            $verbose        = $this->option('verbose');

            // Parse and validate date range
            $startDate = $this->parseDate($startDateInput, Carbon::now()->subMonth());
            $endDate   = $this->parseDate($endDateInput, Carbon::now());

            if ($startDate->greaterThan($endDate)) {
                $this->error('Start date must be before end date');
                return self::FAILURE;
            }

            // Fetch board and its lists
            $columns = $this->fetchBoardColumns($boardId);
            $column  = $columns->filter(fn($list) => $list['name'] === $columnName)->first();

            if (is_null($column)) {
                $this->error("Column '{$columnName}' not found in the specified board.");
                return self::FAILURE;
            }

            // Initialize progress bar
            $progressBar = new ProgressBar($this->output);
            $progressBar->start();

            $finalAnalytics = [];

            // Process the specified column
            $cards = $this->fetchCardsFromColumn($column['id']);
            foreach ($cards as $card) {
                $cardMembers = $card['members'];

                foreach ($cardMembers as $member) {
                    $labelAnalytics = $this->processCardLabels($card);

                    $finalAnalytics[$member['username']] = $this->mergeAnalytics(
                        $finalAnalytics[$member['username']] ?? [],
                        $labelAnalytics
                    );
                }
                $progressBar->advance();
            }

            $progressBar->finish();
            $this->displayResults($finalAnalytics, $verbose, $startDate, $endDate);
            return self::SUCCESS;

        } catch (\Exception $e) {
            Log::error('Trello Task Label Analytics Error', [
                'message'  => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
                'board_id' => $boardId ?? 'Unknown',
            ]);

            $this->error('An unexpected error occurred during Trello analytics processing.');
            if ($this->option('verbose')) {
                $this->line("Error Details: {$e->getMessage()}");
            }

            return self::FAILURE;
        }
    }

    private function parseDate(?string $dateInput, Carbon $default): Carbon
    {
        return $dateInput ? Carbon::createFromFormat('Y-m-d', $dateInput) : $default;
    }

    private function fetchBoardColumns(string $boardId)
    {
        try {
            // بررسی وجود متغیرهای محیطی
            $apiKey   = env('TRELLO_API_KEY');
            $apiToken = env('TRELLO_API_TOKEN');

            if (empty($apiKey) || empty($apiToken)) {
                throw new \Exception('Trello API credentials are missing');
            }

            // تنظیم تایم‌اوت و حداکثر تلاش
            $response = Http::withOptions([
                'timeout' => 100, // تایم‌اوت 10 ثانیه‌ای
                'connect_timeout' => 50, // تایم‌اوت اتصال 5 ثانیه‌ای
            ])
                ->retry(3, 100) // 3 بار تلاش با فاصله 100 میلی‌ثانیه
                ->get("https://api.trello.com/1/boards/{$boardId}/lists", [
                    'key'   => $apiKey,
                    'token' => $apiToken,
                ]);

                dd($response->body());
            // بررسی وضعیت پاسخ
            if (!$response->successful()) {
                throw new \Exception('Failed to fetch Trello board columns: ' . $response->body());
            }

            $columns = $response->json();

            // بررسی خالی نبودن نتیجه
            if (empty($columns)) {
                throw new \Exception('No columns found in the specified board');
            }

            return $columns;

        } catch (ConnectionException $e) {
            // خطاهای مرتبط با شبکه
            Log::error('Network error in Trello API', [
                'message'  => $e->getMessage(),
                'board_id' => $boardId,
            ]);

            throw new \RuntimeException('Network error occurred while fetching Trello board columns');

        } catch (\Exception $e) {
            // ثبت و مدیریت سایر خطاها
            Log::error('Trello API error', [
                'message'  => $e->getMessage(),
                'board_id' => $boardId,
            ]);

            throw $e;
        }
    }

    private function fetchCardsFromColumn(string $columnId)
    {
        $apiKey   = env('TRELLO_API_KEY');
        $apiToken = env('TRELLO_API_TOKEN');
        $response = Http::get("https://api.trello.com/1/lists/{$columnId}/cards", [
            'key'   => $apiKey,
            'token' => $apiToken,
        ]);

        return $response->json();
    }

    private function processCardLabels(array $card): array
    {
        $labelAnalytics = [
            'total_labels'       => 0,
            'label_distribution' => [],
            'label_complexity'   => 0,
        ];

        $labels = $card['labels'] ?? [];

        foreach ($labels as $label) {
            $labelName  = $label['name'];
            $labelColor = $label['color'];

            $labelAnalytics['total_labels']++;
            $labelAnalytics['label_distribution'][$labelName] =
                ($labelAnalytics['label_distribution'][$labelName] ?? 0) + 1;

            $labelAnalytics['label_complexity'] += $this->calculateLabelComplexity($labelName, $labelColor);
        }

        return $labelAnalytics;
    }

    private function mergeAnalytics(array $existingAnalytics, array $newAnalytics): array
    {
        return [
            'total_labels'       =>
            ($existingAnalytics['total_labels'] ?? 0) + $newAnalytics['total_labels'],
            'label_distribution' => $this->array_merge_with_sum(
                $existingAnalytics['label_distribution'] ?? [],
                $newAnalytics['label_distribution']
            ),
            'label_complexity'   =>
            ($existingAnalytics['label_complexity'] ?? 0) + $newAnalytics['label_complexity']
        ];
    }

    private function calculateLabelComplexity(string $labelName, ?string $labelColor): float
    {
        $complexity = 1.0; // Base complexity
        $complexity += strlen($labelName) * 0.1; // Longer label names are more complex

        $complexColorWeights = [
            'red'    => 0.3,
            'orange' => 0.2,
            'yellow' => 0.1,
            'green'  => 0.1,
            'blue'   => 0.2,
            'purple' => 0.3,
        ];

        $complexity += $complexColorWeights[strtolower($labelColor)] ?? 0;

        return $complexity;
    }

    private function displayResults(array $finalAnalytics, bool $verbose, Carbon $startDate, Carbon $endDate)
    {
        $this->info("\nTrello Task Label Analytics Report");
        $this->line("Period: {$startDate->toDateString()} to {$endDate->toDateString()}");

        foreach ($finalAnalytics as $username => $analytics) {
            $this->info("\nUser: {$username}");
            $this->line("Total Labels: " . ($analytics['total_labels'] ?? 0));

            $this->line("Label Distribution:");
            if (!empty($analytics['label_distribution'])) {
                $distributionTable = [];
                foreach ($analytics['label_distribution'] as $label => $count) {
                    $distributionTable[] = [
                        'Label'      => $label,
                        'Count'      => $count,
                        'Percentage' => round(($count / $analytics['total_labels']) * 100, 2) . '%',
                    ];
                }

                $this->table(['Label', 'Count', 'Percentage'], $distributionTable);
            }

            $averageComplexity = $analytics['label_complexity'] / max(1, $analytics['total_labels']);
            $complexityRating  = $this->assessLabelComplexity($averageComplexity);

            $this->line("Label Complexity: " .
                number_format($averageComplexity, 2) .
                " ({$complexityRating})"
            );

            if ($verbose) {
                $this->renderVerboseInsights($analytics);
            }
        }
    }

    private function array_merge_with_sum(array $array1, array $array2): array
    {
        $result = $array1;
        foreach ($array2 as $key => $value) {
            $result[$key] = ($result[$key] ?? 0) + $value;
        }
        return $result;
    }

    private function assessLabelComplexity(float $complexity): string
    {
        return match (true) {
            $complexity < 1.2 => 'Low',
            $complexity < 1.5 => 'Medium',
            $complexity < 2.0 => 'High',
            default => 'Very High'
        };
    }

    private function renderVerboseInsights(array $analytics)
    {
        $insights = [
            'Detailed Label Complexity Breakdown' => [
                'Total Complexity'     => number_format($analytics['label_complexity'], 2),
                'Complexity per Label' => number_format(
                    $analytics['label_complexity'] / max(1, $analytics['total_labels']),
                    2
                ),
            ],
            'Label Diversity'                     => [
                'Unique Label Types' => count($analytics['label_distribution']),
                'Most Common Label'  => $this->findMostCommonLabel($analytics['label_distribution']),
            ],
        ];

        foreach ($insights as $section => $data) {
            $this->comment("\n{$section}:");
            foreach ($data as $key => $value) {
                $this->line("  {$key}: {$value}");
            }
        }
    }

    private function findMostCommonLabel(array $labelDistribution): string
    {
        if (empty($labelDistribution)) {
            return 'N/A';
        }

        return array_keys($labelDistribution, max($labelDistribution))[0];
    }
}
