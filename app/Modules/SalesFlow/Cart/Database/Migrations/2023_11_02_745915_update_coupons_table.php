<?php

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        $coupons = Coupon::query()
            ->whereNotNull('source')
            ->select(['id', 'source'])
            ->pluck('source', 'id')
            ->toArray();
        foreach ($coupons as $id => $source) {
            [$sourceType, $sourceId] = explode(':', $source);
            Coupon::query()
                ->where('id', '=', $id)
                ->update([
                    'owner_type' => $sourceType == 'task' ? 'bpms_tasks' : $sourceType,
                    'owner_id' => $sourceId,
                ]);
        }

        Schema::table('salesflow_coupons', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }

    public function down()
    {
        Schema::table('salesflow_coupons', function (Blueprint $table) {
            $table->string('source')->nullable()->after('is_grouped');
        });

        $coupons = Coupon::query()
            ->whereNotNull('owner_type')
            ->whereNotNull('owner_id')
            ->select(['id', 'owner_type', 'owner_id'])
            ->get();

        foreach ($coupons as $coupon) {
            $sourceType = $coupon->owner_type == 'bpms_tasks' ? 'task' : $coupon->owner_type;
            Coupon::query()
                ->where('id', '=', $coupon->id)
                ->update([
                    'source' => "$sourceType:$coupon->owner_id"
                ]);
        }
    }
};
