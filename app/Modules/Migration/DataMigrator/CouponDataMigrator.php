<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;


class CouponDataMigrator extends Command
{
    protected $signature = 'migrate:coupons';

    protected $description = 'Migrate all coupons\'s data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating coupons data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $attachmentsCount = DB::connection('migration_source_db')->table('coupons')->where('expires_at', '>', Carbon::now())->count();
        $progressBar->start($attachmentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Coupons data migrated successfully\n");
    }

    public function startMigration(&$progressBar)
    {
        DB::connection('migration_source_db')->table('coupons')->where('expires_at', '>', Carbon::now())->orderBy('id')->chunk(100, function ($coupons) use ($progressBar) {
            foreach ($coupons as $coupon) {
                $coupon = $this->mapOldCouponSchemaToNew($coupon);

                $this->persistCouponDataToNewSchema($coupon);

                $progressBar->advance();
            }
        });
    }

    public function mapOldCouponSchemaToNew($coupon): array
    {
        return [
            'creator_id' => $coupon->created_by,
            'label' => $coupon->label,
            'type' => CouponType::AMOUNT->value,
            'value' => $coupon->amount,
            'capacity' => $coupon->limit,
            'available_count' => max($coupon->available_count, 0),
            'min_cart_price' => $coupon->minimum_spend,
            'is_grouped' => $coupon->grouped,
            'source' => null,
            'apply_separately_to_all' => 0,
            'applicable_entities' => null,
            'applicable_users' => null,
            'must_have_entities' => null,
            'expires_at' => $coupon->expires_at,
            'deleted_at' => null,
            'created_at' => $coupon->created_at,
            'updated_at' => $coupon->updated_at,
        ];
    }

    public function persistCouponDataToNewSchema(array $coupon)
    {
        try {
            DB::table('salesflow_coupons')->insert($coupon);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }
}
