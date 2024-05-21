<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*
         * OnlineCourse (10) => Offline (2)
         * OnlineWebinar (20) => Webinar (3)
         * InPersonCourse (40), InPersonWorkshop (50), InPersonConference (60) => Offline (4)
         * DigitalProduct (80) => DigitalProduct (6)
         * SubscriptionChannel (30) => Channel (8)
         */
        DB::table('lms_products')->where('type', 10)->update(['type' => 2]);
        DB::table('lms_products')->where('type', 20)->update(['type' => 3]);
        DB::table('lms_products')->where('type', 30)->update(['type' => 8]);
        DB::table('lms_products')->whereIn('type', [40, 50, 60])->update(['type' => 4]);
        DB::table('lms_products')->where('type', 80)->update(['type' => 6]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
};
