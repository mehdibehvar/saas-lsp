<?php

namespace App\Modules\LMS\Console;

use App\Core\General\Utilities\DateTime;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;

class ImportElmsazCourses extends Command
{
    protected $signature   = 'import:elmsaz-courses {file : Path to JSON file}';
    protected $description = 'Import courses and their content from JSON file';

    private const STATUS_MAP = [
        'publish' => 1,
        'draft'   => 0,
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

    private array $stats;
    private array $progressBars;

    public function __construct()
    {
        ini_set('memory_limit', -1);
        ini_set('max_execution_time', 0);

        parent::__construct();
        $this->initializeStats();
    }

    public function handle(): int
    {
        if (!$this->validateAndPrepare()) {
            return 1;
        }

        return $this->processImport();
    }

    private function initializeStats(): array
    {
        $baseStrc = [
            'total' => 0,
            'success' => 0,
            'failed' => 0,
            'ignored' => 0
        ];

        return $this->stats = [
            'courses' => $baseStrc,
            'headers' => $baseStrc,
            'texts'   => $baseStrc,
        ];
    }

    private function validateAndPrepare(): bool
    {
        try {
            $content = $this->getValidatedJsonContent();
            $this->calculateTotals($content);
            $this->initializeProgressBars();
            return true;
        } catch (\Exception $e) {
            $this->error($e);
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

    private function calculateTotals(array $content): array
    {
        $totals = ['courses' => 0, 'headers' => 0, 'texts' => 0];

        $totals['courses'] = count($content);

        foreach ($content as $courseData) {
            $totals['headers'] += count($courseData['lessons'] ?? []);
            foreach ($courseData['lessons'] ?? [] as $lesson) {
                $totals['texts'] += count($lesson['topics'] ?? []);
            }
        }

        foreach ($totals as $key => $total) {
            $this->stats[$key]['total'] = $total;
        }

        return $totals;
    }

    private function initializeProgressBars(): array
    {
        $this->newLine();
        $this->info('Starting import process...');
        $this->newLine(1);

        return $this->progressBars = [
            'courses' => $this->createProgressBar('Courses', $this->stats['courses']['total'], 0),
            'headers' => $this->createProgressBar('Headers', $this->stats['headers']['total'], 1),
            'texts'   => $this->createProgressBar('Texts', $this->stats['texts']['total'], 3),
        ];
    }

    private function createProgressBar(string $name, int $total, int $lines): ProgressBar
    {
        $format = "%message%\n%current%/%max% [%bar%] %percent:3s%%";

        $bar = $this->output->createProgressBar($total);
        $bar->setFormat($format);
        $bar->setMessage($name);

        // Move cursor to specific line
        $this->output->write(str_repeat("\n", $lines));

        return $bar;
    }

    private function processImport(): int
    {
        try {

            $content = $this->getValidatedJsonContent();
            foreach ($content as $courseData) {
                DB::beginTransaction();
                $this->processCourseData($courseData);
                $this->progressBars['courses']->advance();
                DB::commit();
            }

            $this->finishProgressBars();

            $report = $this->generateReport();
            $this->displayReport($report);

            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Import failed: {$e}");
            return 1;
        }
    }

    private function processCourseData(array $courseData): bool
    {
        if (in_array($courseData['course']['id'], self::IGNORE_COURSES)) {
            $this->stats['courses']['ignored']++;
            $this->stats['headers']['ignored'] += count($courseData['lessons']);

            foreach ($courseData['lessons'] as $chapter) {
                $this->stats['texts']['ignored'] += count($chapter['topics']);
            }

            return false;
        }

        if (!$this->isValidCourseData($courseData)) {
            $this->stats['courses']['failed']++;
            return false;
        }

        try {
            $course = $this->createCourse($courseData['course'], count($courseData['lessons'] ?? []));
            $this->stats['courses']['success']++;

            $this->processHeaders($course, $courseData['lessons'] ?? []);
            return true;
        } catch (\Exception $e) {
            $this->stats['courses']['failed']++;
            $this->warn("Course import failed: {$e}");
            return false;
        }
    }

    private function isValidCourseData(array $data): bool
    {
        return !empty($data['course']['id'])
        && !empty($data['course']['title'])
        && !empty($data['course']['link']);
    }

    private function createCourse(array $courseData, int $lessonCounts = 0): Product
    {
        $slug  = $this->extractSlugFromUrl($courseData['link']);
        $title = $this->sanitizeString($courseData['title']);

        $type = ProductType::Online->value;
        if ($lessonCounts == 0) {
            if (str_contains($title, 'وبینار') !== false) {
                $type = ProductType::Webinar->value;
            } else {
                $type = ProductType::Offline->value;
            }
        }

        $category = $this->createCategory($title);

        $created = isset($courseData['created_at']) ? DateTime::jalaliToGregorian($courseData['created_at']) : Carbon::now();

        $mainData = [
            'type'           => $type,
            'age_range'      => 'all',
            'support_type'   => 'forum',
            'slug'           => $slug,
            'title'          => $title,
            'description'    => '',
            'category_id'    => $category->id,
            'pre_reqs'       => '',
            'tags'           => '',
            'estimated_time' => 0,
            'price'          => 0,
            'status'         => isset($courseData['status']) && $courseData['status'] == 'published' ? ProductStatus::Completed : ProductStatus::InProgress,
            'creator_id'     => 1,
            'meta'           => [
                'original_id'   => $courseData['id'],
                'original_link' => $this->sanitizeString($courseData['link']),
                'instructor'    => $courseData['instructor'] ?? [],
            ],
            'starts_at'      => $created,
            'created_at'     => $created,
        ];

        $product = Product::query()
            ->updateOrCreate(
                [
                    'title' => $mainData['title'],
                ],
                $mainData
            );

        if (!$product) {
            $product = Product::query()
                ->updateOrCreate(
                    [
                        'slug' => $slug,
                    ],
                    $mainData
                );
        }

        $product->terms()->sync($category);
        if (isset($courseData['instructor'])) {
            $teacher = $this->createTeacher($courseData['instructor']);
            $product->userFaculty()->sync([
                $teacher->id => [
                    'type'    => FacultyType::Teacher->value,
                    'level'   => FacultyLevel::Senior->value,
                    'share'   => 0,
                    'is_main' => 1,
                ],
            ]);
        }

        return $product;
    }

    private function createCategory(string $title): Term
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

        return Term::query()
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
    }

    private function createTeacher(array $data): User
    {
        if (
            str_contains($data['email'], $data['username']) !== false
            ||
            str_contains($data['email'], '@fhakim') !== false
            ||
            !is_valid_email($data['email'])
        ) {
            $data['email'] = null;
        } else {
            $data['email'] = trim($data['email']);

            $user = User::query()
                ->where('email', 'LIKE', $data['email'])
                ->first();

            if ($user) {
                return $user;
            }
        }
        
        if(!isset($data['mobile'])) {
            $data['mobile'] = null;
        }

        if (!is_valid_mobile($data['mobile']) && is_valid_mobile($data['username'])) {
            $data['mobile'] = $data['username'];
        }

        if(is_valid_mobile($data['mobile'])) {
            $user = User::query()
                ->where('mobile', $data['mobile'])
                ->first();

            if ($user) {
                return $user;
            }
        }
        
        return User::query()
            ->updateOrCreate(
                [
                    'username' => trim($data['username']),
                ],
                [
                    'email'        => $data['email'],
                    'username'     => trim($data['username']),
                    'real_name'    => $this->sanitizeString($data['name']),
                    'display_name' => $this->sanitizeString($data['name']),
                    'password'     => $data['username'],
                    'mobile'       => $data['mobile'],
                    'meta'         => $data,
                ],
            );
    }

    private function processHeaders(Product $course, array $headers): array
    {
        if(empty($headers)) {
            return [];
        }

        $headers = collect($headers)->sortBy('order')->toArray();
        $results = [];
        foreach ($headers as $index => $headerData) {
            // dump($cnt, $course->id);
            $result = $this->processSingleHeader($course, $headerData, $index);
            $this->progressBars['headers']->advance();
            $results[] = $result;
        }
        return $results;
    }

    private function processSingleHeader(Product $course, array $headerData, int $index): bool
    {
        if (!$this->isValidHeaderData($headerData)) {
            $this->stats['headers']['failed']++;
            return false;
        }

        try {
            // dd($headerData);
            if(empty($headerData['topics']) && strlen($headerData['content']) > 0) {
                $aparatId = $this->extractAparatId($headerData['content'] ?? '');
                if($aparatId !== null) {
                    $fakeHeader = new ProductItem([
                        'id' => null,
                        'product_id' => $course->id
                    ]);

                    $this->processTexts($fakeHeader, [$headerData]);
                    return true;
                }
            }

            $header = $this->createHeader($course, $headerData, $index);
            $this->stats['headers']['success']++;

            $this->processTexts($header, $headerData['topics'] ?? []);
            return true;
        } catch (\Exception $e) {
            $this->stats['headers']['failed']++;
            $this->warn("Header import failed: {$e}");
            return false;
        }
    }

    private function isValidHeaderData(array $data): bool
    {
        return !empty($data['id'])
        && !empty($data['title'])
        && !empty($data['link']);
    }

    private function createHeader(Product $course, array $headerData, int $index): ProductItem
    {
        // $slug = $this->extractSlugFromUrl($headerData['link']);
        $cnt = ProductItem::query()->where('product_id', $course->id)->count() ?? 0;
        return ProductItem::query()
            ->updateOrCreate(
                [
                    'product_id' => $course->id,
                    'title'      => $this->sanitizeString($headerData['title']),
                ],
                [
                    'product_id'   => $course->id,
                    'type'         => ProductItemType::Chapter->value,
                    'title'        => $this->sanitizeString($headerData['title']),
                    'description'  => $this->sanitizeString($headerData['content']),
                    'is_wrapper'   => 1,
                    'order'        => ++$cnt,
                    'creator_id'   => 1,
                    'published_at' => Carbon::now(),
                    'payload'      => $headerData,
                ]);
    }

    private function processTexts(ProductItem $header, array $texts): array
    {
        if(empty($texts)) {
            return [];
        }

        $texts = collect($texts)->sortBy('order')->toArray();
        $results = [];
        foreach ($texts as $index => $textData) {
            $result = $this->processSingleSession($header, $textData, $index);
            $this->progressBars['texts']->advance();
            $results[] = $result;
        }
        return $results;
    }

    private function processSingleSession(ProductItem $header, array $textData, int $index): bool
    {
        if (!$this->isValidTextData($textData)) {
            $this->stats['texts']['failed']++;
            return false;
        }

        try {
            $this->createText($header, $textData, $index);
            $this->stats['texts']['success']++;
            return true;
        } catch (\Exception $e) {
            $this->stats['texts']['failed']++;
            $this->warn("Text import failed: {$e}");
            return false;
        }
    }

    private function isValidTextData(array $data): bool
    {
        return !empty($data['id'])
        && !empty($data['title'])
        && !empty($data['link']);
    }

    private function createText(ProductItem $header, array $textData, int $index): ProductItem
    {
        $slug     = $this->extractSlugFromUrl($textData['link']);
        $aparatId = $this->extractAparatId($textData['content'] ?? '');
        $wrapedDesc = $this->wrapSpecificDiv($this->sanitizeString($textData['content']));

        $cnt = ProductItem::query()->where('product_id', $header->product_id)->count() ?? 0;

        return ProductItem::query()
            ->updateOrCreate(
                [
                    'product_id' => $header->product_id,
                    'parent_id'  => $header->id,
                    'title'      => $this->sanitizeString($textData['title']),
                ],
                [
                    'product_id'   => $header->product_id,
                    'parent_id'    => $header->id,
                    'type'         => ProductItemType::Text->value,
                    'title'        => $this->sanitizeString($textData['title']),
                    'description'  => $wrapedDesc,
                    'is_wrapper'   => 0,
                    'order'        => ++$cnt,
                    'creator_id'   => 1,
                    'published_at' => Carbon::now(),
                    'payload'      => [
                        'original_id'   => $textData['id'],
                        'original_link' => $this->sanitizeString($textData['link']),
                        'status'        => $this->mapStatus($textData['status'] ?? 'draft'),
                        'aparat_id'     => $aparatId,
                        'slug'          => $slug,
                    ],
                ]);
    }

    private function wrapSpecificDiv(string $input): string {
        // الگوی منظم برای شناسایی تگ <div> مورد نظر
        $divPattern = '/<div id="\d+"><script type="text\/JavaScript" src="https:\/\/www\.aparat\.com\/embed\/[^"]+"><\/script><\/div>/';
        
        // الگوی ساده برای شناسایی تگ <video> با هر نوع پارامتر
        $videoPattern = '/<video[^>]*>.*?<\/video>/s';
        
        // تابع جایگزینی که تگ <div> را با نسخه رپ‌شده جایگزین می‌کند
        $divReplacement = '<div class="raw-html-embed">$0</div>';
        
        // تابع جایگزینی که تگ <video> را با نسخه رپ‌شده جایگزین می‌کند
        $videoReplacement = '<div class="raw-html-embed video-embed">$0</div>';
        
        // استفاده از preg_replace برای جایگزینی تگ <div>
        $output = preg_replace($divPattern, $divReplacement, $input);
        
        // استفاده از preg_replace برای جایگزینی تگ <video>
        $output = preg_replace($videoPattern, $videoReplacement, $output);
        
        return $output;
    }

    private function extractSlugFromUrl(?string $url): string
    {
        if (empty($url)) {
            throw new \InvalidArgumentException("URL cannot be empty");
        }

        $url         = rtrim($url, '/');
        $segments    = explode('/', $url);
        $lastSegment = end($segments);
        $decoded     = urldecode($lastSegment);

        return $decoded;
        // return Str::slug($decoded);
    }

    private function extractAparatId(?string $content): ?string
    {
        if (empty($content)) {
            return null;
        }

        if (preg_match('/embed\/([\w\d]+)\?/', $content, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function sanitizeString(?string $value): string
    {
        return trim($value ?? '');
    }

    private function mapStatus(string $status): int
    {
        return self::STATUS_MAP[strtolower($status)] ?? 0;
    }

    private function finishProgressBars(): bool
    {
        foreach ($this->progressBars as $bar) {
            $bar->finish();
            $this->newLine();
        }
        return true;
    }

    private function generateReport(): array
    {
        $report = [];
        foreach (['courses', 'headers', 'texts'] as $type) {
            $total       = $this->stats[$type]['total'];
            $success     = $this->stats[$type]['success'];
            $failed      = $this->stats[$type]['failed'];
            $successRate = $total > 0 ? round(($success / $total) * 100, 2) : 0;

            $report[$type] = [
                ...$this->stats[$type],
                'rate'    => $successRate,
            ];
        }
        return $report;
    }

    private function displayReport(array $report): bool
    {
        $this->newLine(2);
        $this->info('=== Import Summary ===');
        $this->newLine();

        foreach ($report as $type => $stats) {
            $this->info(sprintf(
                "%s:\n- Total: %d\n- Successful: %d (%s%%)\n- Ignored: %d\n- Failed: %d\n",
                ucfirst($type),
                $stats['total'],
                $stats['success'],
                $stats['rate'],
                $stats['ignored'],
                $stats['failed']
            ));
        }

        return true;
    }
}
