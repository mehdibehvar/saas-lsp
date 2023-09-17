<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\Status;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductStreamService;
use App\Modules\LMS\Product\Enums\ProductSupportType;
use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ProductsDataMigrator extends Command
{
    protected $signature = 'migrate:products';

    protected $description = 'Migrate all products\' data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating products data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $productsCount = DB::connection('migration_source_db')->table('products')->count();
        $productItemsCount = DB::connection('migration_source_db')->table('product_items')->count();
        $progressBar->start(($productsCount + $productItemsCount));
        $this->info("\n");

        $this->initSuperTypes();
        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Products data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('products')->orderBy('id')->chunk(100, function ($products) use ($progressBar) {
            foreach ($products as $product) {
                $product = $this->mapOldProductSchemaToNew($product);

                $this->persistProductDataToNewSchema($product);

                $progressBar->advance();
            }
        });

        DB::connection('migration_source_db')->table('product_items')->orderBy('id')->chunk(100, function ($productItems) use ($progressBar) {
            foreach ($productItems as $productItem) {
                $productItem = $this->mapOldProductItemSchemaToNew($productItem);

                $this->persistProductItemDataToNewSchema($productItem);

                $progressBar->advance();
            }
        });

        DB::connection('migration_source_db')->table('mentors')->orderBy('id')->chunk(100, function ($mentors) use ($progressBar) {
            foreach ($mentors as $mentor) {
                $mentor = $this->mapOldMentorSchemaToNew($mentor);

                $this->persistMentorToFaculty($mentor);

                $progressBar->advance();
            }
        });
    }

    public function mapOldProductSchemaToNew($product): array
    {
        $teachers = [
            ['id' => $product->teacher_id, 'share' => $product->teacher_share],
            ['id' => $product->teacher2_id, 'share' => $product->teacher2_share],
            ['id' => $product->teacher3_id, 'share' => $product->teacher3_share],
        ];

        $this->persistTeachersToFaculty($teachers, $product->id);

        $mentors = $this->getMentorsOfProduct($product->id);

        return [
            'id' => $product->id,
            'type' => $this->convertOldProductTypeToNewOne($product->type),
            'supertype' => $this->getSupperTypeIdForProduct($product->slug),
            'support_type' => ProductSupportType::Ticketing->value,
            'slug' => $product->slug,
            'title' => $product->title,
            'stream_service' => (!is_null($product->product_kavimo_id) ? ProductStreamService::Kavimo->value : ''),
            'stream_id' => ($product->product_kavimo_id ?? $product->product_spot_id),
            'starts_at' => $product->starts_at,
            'category_id' => $product->category_id,
            'pre_reqs' => $product->pre_reqs,
            'tags' => $product->tags,
            'gift_products' => $product->gift_products,
            'estimated_time' => $product->estimated_time,
            'teachers' => json_encode($teachers),
            'mentors' => json_encode($mentors),
            'price' => $product->price,
            'max_discount_percent' => $product->max_discount_percent,
            'status' => $this->convertWordpressProductStatus($product->status),
            'meta' => json_encode([
                'banner_url' => $product->banner_url,
                'catalogue_url' => $product->catalogue_url
            ]),
            'is_on_sale' => $product->is_on_sale,
            'interviewer_ids' => $product->interviewer_ids,
            'creator_id' => $product->created_by,
            'created_at' => $product->created_at,
            'updated_at' => $product->updated_at,
        ];
    }

    public function mapOldProductItemSchemaToNew($productItem): array
    {
        return [
            'id' => $productItem->id,
            'root_item' => $productItem->root_item,
            'parent_id' => $productItem->parent_id,
            'product_id' => $productItem->product_id,
            'type' => $productItem->type,
            'title' => $productItem->title,
            'description' => $productItem->description,
            'is_demo' => $productItem->is_demo,
            'is_wrapper' => $productItem->is_wrapper,
            'payload' => $productItem->payload,
            'order' => $productItem->order,
            'creator_id' => $productItem->created_by,
            'published_at' => $productItem->published_at,
            'scheduled_for' => $productItem->scheduled_for,
            'created_at' => $productItem->created_at,
        ];
    }

    public function mapOldMentorSchemaToNew($mentor): array
    {
        return [
            'id' => $mentor->id,
            'user_id' => $mentor->user_id,
            'type' => $mentor->is_assistant == 1 ? 'assistant' : 'mentor',
            'level' => $this->convertOldMentorLevelToNewOne($mentor->level),
            'status' => Status::Active->value,
            'created_at' => $mentor->created_at,
            'updated_at' => $mentor->updated_at,
        ];
    }

    public function persistProductDataToNewSchema($product): void
    {
        try {
            DB::table('lms_products')->insertOrIgnore($product);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function persistProductItemDataToNewSchema($productItem): void
    {
        try {
            DB::table('lms_product_items')->insertOrIgnore($productItem);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function persistMentorToFaculty($mentor)
    {
        $userId = $mentor['user_id'];
        $mentorId = $mentor['id'];
        unset($mentor['user_id']);
        unset($mentor['id']);
        try {
            Faculty::query()->firstOrCreate([
                'user_id' => $userId
            ], $mentor);

            $mentorAsUser = User::find($userId);
            if (!$mentorAsUser) {
                return;
            }
            Employee::query()->updateOrCreate([
                'user_id' => $mentorAsUser->id
            ], [
                'full_name' => $mentorAsUser->real_name,
                'infos' => [
                    'mobile' => $mentorAsUser->mobile,
                    'gender' => $mentorAsUser->gender == 'male' ? 'm' : 'f',
                ],
                'position_id' => 11, // lms support
                'status' => 'hired',
                'contract_type' => 'part_time',
                'salary' => 1000,
            ]);

        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function persistTeachersToFaculty($teachers)
    {
        foreach ($teachers as $teacher) {
            if (!is_null($teacher['id'])) {
                Faculty::query()->firstOrCreate([
                    'user_id' => $teacher['id']
                ], [
                    'type' => 'teacher',
                    'level' => 'senior',
                    'status' => Status::Active->value,
                ]);

                $teacherAsUser = User::find($teacher['id']);
                if (!$teacherAsUser) {
                    continue;
                }

                Employee::query()->updateOrCreate([
                    'user_id' => $teacherAsUser->id,
                ], [
                    'full_name' => $teacherAsUser->real_name,
                    'infos' => [
                        'mobile' => $teacherAsUser->mobile,
                        'gender' => $teacherAsUser->gender == 'male' ? 'm' : 'f',
                    ],
                    'position_id' => 9, // teacher
                    'status' => 'hired',
                    'contract_type' => 'part_time',
                    'salary' => 1000,
                ]);
            }
        }
    }

    private function convertWordpressProductStatus($status): string
    {
        return match ($status) {
            1, 2 => ProductStatus::Holding->value,
            3 => ProductStatus::InProgress->value,
            4 => ProductStatus::Completed->value,
            6 => ProductStatus::Archived->value
        };
    }

    private function convertOldProductTypeToNewOne($type)
    {

        return match ($type) {
            1, 6 => ProductType::OnlineCourse->value,
            2, 3 => ProductType::OnlineWebinar->value,
            4 => ProductType::OnlineAssessment->value,
            5 => ProductType::OnlineContest->value,
            7 => ProductType::SubscriptionChannel->value
        };
    }

    private function convertOldMentorLevelToNewOne($level)
    {
        return match ($level) {
            1 => 'junior',
            2 => 'medior',
            3 => 'senior',
        };
    }

    private function getSupperTypeIdForProduct($productSlug)
    {
        $productEntityType = (new Product())->getMorphClass();
        return match ($productSlug) {
            'js-expert',
            'typescript-expert',
            'advanced-filtering-for-financial-market',
            'angular-expert',
            'js-shop-project',
            'js-messenger-project',
            'electron-js',
            'react-native',
            'vanilla-javascript',
            'kids-game-developement-scratch-and-unity',
            'kids-webmastery',
            'kids-flutter-mobile-programming',
            'scratch-junior-for-kids',
            'scratch-programming-for-kids',
            'machine-learning-and-data-mining-for-teenagers',
            'data-science-expert',
            'machine-learning-roadmap',
            'Interpretability-of-machine-learning-models',
            'machine-learning',
            'statistics-pre-ai',
            'big-data-engineer-expert',
            'data-science-expert-old',
            'kubernetes-roadmap',
            'kubernetes-structure',
            'kubernetes',
            'SSH-Certificates',
            'agile-devops-webinar',
            'docker-for-development',
            'devops-expert',
            'linux-expert',
            'ui-expert-1403',
            'ui-expert',
            'web-design-expert',
            'nodejs-expert-2023',
            'nodejs-expert-1401',
            'nodejs-expert',
            'game-developer-expert',
            'game-developer-expert-old',
            'android-kotlin-expert',
            'php-plus',
            'build-composer-package',
            'php-expert',
            'flutter-expert',
            'react-expert',
            'web-master-expert',
            'wordpress-expert',
            'wordpress-expert-old',
            'Web-Scraping',
            'ASP.NET-learning-roadmap',
            'progressive-web-apps',
            'graphql',
            'state-machine-design-pattern',
            'refactoring',
            'the-art-of-oop',
            'test-with-taste-of-software-architucture-expert',
            'design-patterns-pro-in-typescript',
            'design-patterns-pro-in-php',
            'practical-laravel',
            'laravel-expert',
            'python-beginner',
            'python-web-expert',
            'golang-expert',
            'java-roadmap-webinar',
            'android-expert',
            'vuejs-expert',
            'java-expert',
            'programming-alphabet',
            'product-design-expert',
            'seo-expert',
            => SuperType::where('entity_type', $productEntityType)->where('name_en', 'technical skills')->first()->id,

            'effective-feedback',
            'essential-soft-skills',
            'Soft-skills',
            'tech-leadership',
            'learning-skills',
            => SuperType::where('entity_type', $productEntityType)->where('name_en', 'soft skills')->first()->id,

            'video-content-for-programmers',
            'Intermediate-level',
            'golden-experience-rop',
            'journey-from-academia-to-industry',
            'airflow introductory',
            'Career-path-of-product-management',
            'writing-winning-resume',
            'scrum-expert',
            'asp-net-expert',
            'experts-channel',
            'business-plan',
            'partnership-in-business',
            'market-research-webinar',
            'tax-for-online-business',
            'eop-elementary',
            'content-marketing-webinar-intro',
            => SuperType::where('entity_type', $productEntityType)->where('name_en', 'functional skills')->first()->id,

            default => null,
        };
    }

    private function initSuperTypes()
    {
        $entityType = (new Product())->getMorphClass();
        SuperType::query()->firstOrCreate([
            'entity_type' => $entityType,
            'name_en' => 'technical skills',
        ], [
            'creator_id' => User::findByEmail('god@loghman.solutions')?->id ?? 5510,
            'name_fa' => 'مهارت های تخصصی',
            'description' => 'مهارت های تخصصی',
            'payload' => '{"icon": null,"color": "#000000"}'
        ]);

        SuperType::query()->firstOrCreate([
            'entity_type' => $entityType,
            'name_en' => 'soft skills',
        ], [
            'creator_id' => User::findByEmail('god@loghman.solutions')?->id ?? 5510,
            'name_fa' => 'مهارت های نرم',
            'description' => 'مهارت های نرم',
            'payload' => '{"icon": null,"color": "#ee8af0"}'
        ]);

        SuperType::query()->firstOrCreate([
            'entity_type' => $entityType,
            'name_en' => 'functional skills',
        ], [
            'creator_id' => User::findByEmail('god@loghman.solutions')?->id ?? 5510,
            'name_fa' => 'مهارت های کاربردی',
            'description' => 'مهارت های کاربردی',
            'payload' => '{"icon": null,"color": "#000000"}'
        ]);
    }

    private function getMentorsOfProduct($productId): ?array
    {
        return DB::connection('migration_source_db')->table('mentors')->where('product_id', $productId)->pluck('user_id')->toArray();
    }
}
