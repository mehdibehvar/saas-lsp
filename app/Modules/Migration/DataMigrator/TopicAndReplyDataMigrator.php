<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class TopicAndReplyDataMigrator extends Command
{
    protected $signature = 'migrate:topics-and-replies';

    protected $description = 'Migrate all topics and replies data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating topics and replies data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $topicsCount = DB::connection('migration_source_db')->table('topics')->count();
        $repliesCount = DB::connection('migration_source_db')->table('replies')->count();
        $progressBar->start($topicsCount + $repliesCount);
        $this->info("\n");

        $this->initCommunities();
        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Topics and replies data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('topics')->orderBy('id')->chunk(100, function ($topics) use ($progressBar) {
            foreach ($topics as $topic) {
                $topic = $this->mapOldTopicSchemaToNew($topic);

                $this->persistTopicDataToNewSchema($topic);

                $progressBar->advance();
            }
        });

        DB::connection('migration_source_db')->table('replies')->orderBy('id')->chunk(100, function ($replies) use ($progressBar) {
            foreach ($replies as $reply) {
                $reply = $this->mapOldRepliesSchemaToNew($reply);

                $this->persistRepliesDataToNewSchema($reply);

                $progressBar->advance();
            }
        });
    }

    public function mapOldTopicSchemaToNew($topic): array
    {
        //TODO: Are votes likes? - hide_in_community
        return [
            'id' => $topic->id,
            'creator_id' => $topic->creator_id,
            'community_id' => $this->getCommunityIdForProduct($topic->product_item_id),
            'section' => TopicSection::COMMUNITY->value,
            'title' => $topic->title,
            'slug' => $this->sluggableCustomSlugMethod($topic->title),
            'content' => $topic->content,
            'entity_type' => 'lms_product_items',
            'entity_id' => $topic->product_item_id,
            'status' => $this->convertTopicStatus($topic->status),
            'second' => $topic->second,
            'views' => $topic->views,
            'likes' => 0,
            'likes_log' => null,
            'reply_count' => $topic->reply_count,
            'is_anonymous' => $topic->is_anonymous,
            'closed_at' => $topic->closed_at,
            'closed_by' => $topic->closed_by,
            'resolved_at' => $topic->resolved_at,
            'resolved_by' => $topic->resolved_by,
            'first_replied_at' => $topic->first_replied_at,
            'first_replied_by' => $topic->first_replied_by,
            'last_replied_at' => $topic->last_replied_at,
            'last_replied_by' => $topic->last_replied_by,
            'creator_last_seen_at' => $topic->creator_last_seen_at,
            'deleted_by' => $topic->deleted_by,
            'deleted_at' => $topic->deleted_at,
            'created_at' => $topic->opened_at,
            'updated_at' => $topic->updated_at ?? $topic->opened_at ?? now(),
        ];
    }

    public function mapOldRepliesSchemaToNew($reply): array
    {
        return [
            'id' => $reply->id,
            'replier_id' => $reply->replier_id,
            'topic_id' => $reply->topic_id,
            'content' => $reply->content,
            'is_verified' => $reply->is_verified,
            'likes' => 0,
            'likes_log' => null,
            'deleted_at' => $reply->deleted_at,
            'created_at' => $reply->replied_at,
            'updated_at' => $reply->updated_at,
        ];
    }

    public function persistTopicDataToNewSchema($topic): void
    {
        try {
            DB::table('support_topics')->insertOrIgnore($topic);
//            Topic::query()->insert($topic);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function persistRepliesDataToNewSchema($reply): void
    {
        try {
            DB::table('support_replies')->insertOrIgnore($reply);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function initCommunities()
    {
        $webProgramming = Community::query()->firstOrCreate([
            'slug' => 'web-programming',
        ], [
            'name_en' => 'Web Programming',
            'name_fa' => 'برنامه نویسی وب',
            'description' => 'برنامه نویسی وب',
            'is_active' => 1,
        ]);

        $mobileProgramming = Community::query()->firstOrCreate([
            'slug' => 'mobile-programming',
        ], [
            'name_en' => 'Mobile Programming',
            'name_fa' => 'برنامه نویسی موبایل',
            'description' => 'برنامه نویسی موبایل',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'artificial-intelligence',
        ], [
            'name_en' => 'Artificial intelligence',
            'name_fa' => 'هوش مصنوعی',
            'description' => 'هوش مصنوعی',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'ui-ux',
        ], [
            'name_en' => 'UI/UX',
            'name_fa' => 'طراحی رابط و تجربه کاربری',
            'description' => 'طراحی رابط و تجربه کاربری',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'linux-devops',
        ], [
            'name_en' => 'Linux & Devops',
            'name_fa' => 'لینوکس و دواپس',
            'description' => 'لینوکس و دواپس',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'game-development',
        ], [
            'name_en' => 'Game Development',
            'name_fa' => 'توسعه بازی',
            'description' => 'توسعه بازی',
            'is_active' => 1,
        ]);

        $softwareEngineering = Community::query()->firstOrCreate([
            'slug' => 'software-engineering',
        ], [
            'name_en' => 'Software Engineering',
            'name_fa' => 'مهندسی نرم افزار',
            'description' => 'مهندسی نرم افزار',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'soft-skills',
        ], [
            'name_en' => 'Soft Skills',
            'name_fa' => 'مهارت های نرم',
            'description' => 'مهارت های نرم',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'digital-marketing',
        ], [
            'name_en' => 'Digital Marketing',
            'name_fa' => 'دیجیتال مارکتینگ',
            'description' => 'دیجیتال مارکتینگ',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'general-skills',
        ], [
            'name_en' => 'General Skills',
            'name_fa' => 'مهارت های عمومی',
            'description' => 'مهارت های عمومی',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'business',
        ], [
            'name_en' => 'Business',
            'name_fa' => 'کسب و کار و استارتاپ',
            'description' => 'کسب و کار و استارتاپ',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'flutter',
        ], [
            'parent_id' => $mobileProgramming->id,
            'name_en' => 'Flutter',
            'name_fa' => 'فلاتر',
            'description' => 'فلاتر',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'kotlin',
        ], [
            'parent_id' => $mobileProgramming->id,
            'name_en' => 'Kotlin',
            'name_fa' => 'کاتلین',
            'description' => 'کاتلین',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'java-android',
        ], [
            'parent_id' => $mobileProgramming->id,
            'name_en' => 'Java (Android)',
            'name_fa' => 'جاوا (اندروید)',
            'description' => 'جاوا (اندروید)',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'design-patterns',
        ], [
            'parent_id' => $softwareEngineering->id,
            'name_en' => 'Design Patterns',
            'name_fa' => 'الگوهای طراحی',
            'description' => 'الگوهای طراحی',
            'is_active' => 1,
        ]);

        $php = Community::query()->firstOrCreate([
            'slug' => 'php',
        ], [
            'parent_id' => $webProgramming->id,
            'name_en' => 'PHP',
            'name_fa' => 'پی اچ پی',
            'description' => 'پی اچ پی',
            'is_active' => 1,
        ]);

        $javascript = Community::query()->firstOrCreate([
            'slug' => 'javascript',
        ], [
            'parent_id' => $webProgramming->id,
            'name_en' => 'Javascript',
            'name_fa' => 'جاوا اسکریپت',
            'description' => 'جاوا اسکریپت',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'nodejs',
        ], [
            'parent_id' => $javascript->id,
            'name_en' => 'Nodejs',
            'name_fa' => 'نود جی اس',
            'description' => 'نود جی اس',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'react',
        ], [
            'parent_id' => $javascript->id,
            'name_en' => 'React',
            'name_fa' => 'ری اکت',
            'description' => 'ری اکت',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'vue-js',
        ], [
            'parent_id' => $javascript->id,
            'name_en' => 'Vue JS',
            'name_fa' => 'ویو جی اس',
            'description' => 'ویو جی اس',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'html-css',
        ], [
            'parent_id' => $webProgramming->id,
            'name_en' => 'Html & CSS',
            'name_fa' => 'Html & CSS',
            'description' => 'Html & CSS',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'python-web',
        ], [
            'parent_id' => $webProgramming->id,
            'name_en' => 'Python (Web)',
            'name_fa' => 'پایتون (وب)',
            'description' => 'پایتون (وب)',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'laravel',
        ], [
            'parent_id' => $php->id,
            'name_en' => 'Laravel',
            'name_fa' => 'لاراول',
            'description' => 'لاراول',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'wordpress',
        ], [
            'parent_id' => $php->id,
            'name_en' => 'Wordpress',
            'name_fa' => 'وردپرس (برنامه نویسی)',
            'description' => 'وردپرس (برنامه نویسی)',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'java-web-desktop',
        ], [
            'parent_id' => $webProgramming->id,
            'name_en' => 'Java (Web & Desktop)',
            'name_fa' => 'جاوا (وب و دسکتاپ)',
            'description' => 'جاوا (وب و دسکتاپ)',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'kids',
        ], [
            'name_en' => 'Kids',
            'name_fa' => 'کودک و نوجوان',
            'description' => 'کودک و نوجوان',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'golang',
        ], [
            'parent_id' => $webProgramming->id,
            'name_en' => 'Golang',
            'name_fa' => 'گولنگ',
            'description' => 'گولنگ',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'asp-net',
        ], [
            'parent_id' => $webProgramming->id,
            'name_en' => 'ASP.NET',
            'name_fa' => 'ASP.NET',
            'description' => 'ASP.NET',
            'is_active' => 1,
        ]);

        Community::query()->firstOrCreate([
            'slug' => 'programming-basics',
        ], [
            'name_en' => 'Programming Basics',
            'name_fa' => 'مبانی و اصول برنامه نویسی',
            'description' => 'مبانی و اصول برنامه نویسی',
            'is_active' => 1,
        ]);
    }

    private function convertTopicStatus($status)
    {
        return match ($status) {
            1 => TopicStatus::OPENED->value,
            2 => TopicStatus::OWNER_REPLIED->value,
            3 => TopicStatus::OTHERS_REPLIED->value,
            4 => TopicStatus::CLOSED->value,
            5 => TopicStatus::RESOLVED->value,
        };
    }

    private function getCommunityIdForProduct(int $productItemId)
    {
        $productSlug = ProductItem::find($productItemId)?->product?->slug ?? null;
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
            => Community::findBySlug('javascript')->id,

            'kids-game-developement-scratch-and-unity',
            'kids-webmastery',
            'kids-flutter-mobile-programming',
            'scratch-junior-for-kids',
            'scratch-programming-for-kids',
            => Community::findBySlug('kids')->id,

            'video-content-for-programmers',
            'Intermediate-level',
            'golden-experience-rop',
            'journey-from-academia-to-industry',
            'airflow introductory',
            'Career-path-of-product-management',
            'writing-winning-resume',
            'experts-channel',
            'tax-for-online-business',
            'eop-elementary',
            => Community::findBySlug('general-skills')->id,

            'programming-alphabet'
            => Community::findBySlug('programming-basics')->id,

            'python-beginner',
            'machine-learning-and-data-mining-for-teenagers',
            'data-science-expert',
            'machine-learning-roadmap',
            'Interpretability-of-machine-learning-models',
            'machine-learning',
            'statistics-pre-ai',
            'big-data-engineer-expert',
            'data-science-expert-old',
            => Community::findBySlug('artificial-intelligence')->id,

            'kubernetes-roadmap',
            'kubernetes-structure',
            'kubernetes',
            'SSH-Certificates',
            'agile-devops-webinar',
            'docker-for-development',
            'devops-expert',
            'linux-expert',
            => Community::findBySlug('linux-devops')->id,

            'ui-expert-1403',
            'ui-expert',
            'product-design-expert',
            => Community::findBySlug('ui-ux')->id,

            'web-design-expert',
            => Community::findBySlug('html-css')->id,

            'business-plan',
            'partnership-in-business',
            'market-research-webinar',

            => Community::findBySlug('business')->id,

            'nodejs-expert-2023',
            'nodejs-expert-1401',
            'nodejs-expert',
            => Community::findBySlug('nodejs')->id,

            'seo-expert',
            'content-marketing-webinar-intro',
            => Community::findBySlug('digital-marketing')->id,

            'game-developer-expert',
            'game-developer-expert-old',
            => Community::findBySlug('game-development')->id,

            'android-kotlin-expert'
            => Community::findBySlug('kotlin')->id,

            'Web-Scraping',
            'progressive-web-apps',
            'graphql',
            => Community::findBySlug('web-programming')->id,

            'ASP.NET-learning-roadmap',
            'asp-net-expert',
            => Community::findBySlug('asp-net')->id,

            'effective-feedback',
            'essential-soft-skills',
            'Soft-skills',
            'tech-leadership',
            'learning-skills',
            => Community::findBySlug('soft-skills')->id,

            'php-plus',
            'build-composer-package',
            'php-expert',
            => Community::findBySlug('php')->id,

            'web-master-expert',
            'wordpress-expert',
            'wordpress-expert-old',
            => Community::findBySlug('wordpress')->id,

            'state-machine-design-pattern',
            'refactoring',
            'the-art-of-oop',
            'test-with-taste-of-software-architucture-expert',
            'design-patterns-pro-in-typescript',
            'design-patterns-pro-in-php',
            'scrum-expert',
            => Community::findBySlug('software-engineering')->id,

            'python-web-expert',
            => Community::findBySlug('python-web')->id,

            'golang-expert'
            => Community::findBySlug('golang')->id,

            'java-roadmap-webinar',
            'android-expert',
            => Community::findBySlug('java-android')->id,

            'vuejs-expert'
            => Community::findBySlug('vue-js')->id,

            'java-expert'
            => Community::findBySlug('java-web-desktop')->id,

            'practical-laravel',
            'laravel-expert',
            => Community::findBySlug('laravel')->id,

            'react-expert'
            => Community::findBySlug('react')->id,

            'flutter-expert'
            => Community::findBySlug('flutter')->id,

            default => null,
        };
    }

    public function sluggableCustomSlugMethod($string, $separator = '-')
    {
        $_transliteration = array(
            '/ä|æ|ǽ/' => 'ae',
            '/ö|œ/' => 'oe',
            '/ü/' => 'ue',
            '/Ä/' => 'Ae',
            '/Ü/' => 'Ue',
            '/Ö/' => 'Oe',
            '/À|Á|Â|Ã|Å|Ǻ|Ā|Ă|Ą|Ǎ/' => 'A',
            '/à|á|â|ã|å|ǻ|ā|ă|ą|ǎ|ª/' => 'a',
            '/Ç|Ć|Ĉ|Ċ|Č/' => 'C',
            '/ç|ć|ĉ|ċ|č/' => 'c',
            '/Ð|Ď|Đ/' => 'D',
            '/ð|ď|đ/' => 'd',
            '/È|É|Ê|Ë|Ē|Ĕ|Ė|Ę|Ě/' => 'E',
            '/è|é|ê|ë|ē|ĕ|ė|ę|ě/' => 'e',
            '/Ĝ|Ğ|Ġ|Ģ/' => 'G',
            '/ĝ|ğ|ġ|ģ/' => 'g',
            '/Ĥ|Ħ/' => 'H',
            '/ĥ|ħ/' => 'h',
            '/Ì|Í|Î|Ï|Ĩ|Ī|Ĭ|Ǐ|Į|İ/' => 'I',
            '/ì|í|î|ï|ĩ|ī|ĭ|ǐ|į|ı/' => 'i',
            '/Ĵ/' => 'J',
            '/ĵ/' => 'j',
            '/Ķ/' => 'K',
            '/ķ/' => 'k',
            '/Ĺ|Ļ|Ľ|Ŀ|Ł/' => 'L',
            '/ĺ|ļ|ľ|ŀ|ł/' => 'l',
            '/Ñ|Ń|Ņ|Ň/' => 'N',
            '/ñ|ń|ņ|ň|ŉ/' => 'n',
            '/Ò|Ó|Ô|Õ|Ō|Ŏ|Ǒ|Ő|Ơ|Ø|Ǿ/' => 'O',
            '/ò|ó|ô|õ|ō|ŏ|ǒ|ő|ơ|ø|ǿ|º/' => 'o',
            '/Ŕ|Ŗ|Ř/' => 'R',
            '/ŕ|ŗ|ř/' => 'r',
            '/Ś|Ŝ|Ş|Ș|Š/' => 'S',
            '/ś|ŝ|ş|ș|š|ſ/' => 's',
            '/Ţ|Ț|Ť|Ŧ/' => 'T',
            '/ţ|ț|ť|ŧ/' => 't',
            '/Ù|Ú|Û|Ũ|Ū|Ŭ|Ů|Ű|Ų|Ư|Ǔ|Ǖ|Ǘ|Ǚ|Ǜ/' => 'U',
            '/ù|ú|û|ũ|ū|ŭ|ů|ű|ų|ư|ǔ|ǖ|ǘ|ǚ|ǜ/' => 'u',
            '/Ý|Ÿ|Ŷ/' => 'Y',
            '/ý|ÿ|ŷ/' => 'y',
            '/Ŵ/' => 'W',
            '/ŵ/' => 'w',
            '/Ź|Ż|Ž/' => 'Z',
            '/ź|ż|ž/' => 'z',
            '/Æ|Ǽ/' => 'AE',
            '/ß/' => 'ss',
            '/Ĳ/' => 'IJ',
            '/ĳ/' => 'ij',
            '/Œ/' => 'OE',
            '/ƒ/' => 'f'
        );
        $quotedReplacement = preg_quote($separator, '/');
        $merge = array(
            '/[^\s\p{Zs}\p{Ll}\p{Lm}\p{Lo}\p{Lt}\p{Lu}\p{Nd}]/mu' => ' ',
            '/[\s\p{Zs}]+/mu' => $separator,
            sprintf('/^[%s]+|[%s]+$/', $quotedReplacement, $quotedReplacement) => '',
        );
        $map = $_transliteration + $merge;
        unset($_transliteration);
        return preg_replace(array_keys($map), array_values($map), $string);
    }
}
