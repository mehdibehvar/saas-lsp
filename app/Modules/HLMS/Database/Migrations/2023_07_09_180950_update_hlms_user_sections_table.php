<?php

use App\Modules\HLMS\Entities\UserSection;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::table('hlms_user_sections', function (Blueprint $table) {
            $table->unsignedBigInteger('enrollment_id')->after('user_id')->nullable();
            $table->foreign('enrollment_id')
                ->on('lms_enrollments')
                ->references('id')
                ->noActionOnDelete();
        });

        $all = DB::table('hlms_subscriptions')->get();
        foreach ($all as $subscription) {
            $enrollment = Enrollment::query()
                ->create([
                    'hash' => EnrollmentHashGenerator::generate(),
                    'type' => EnrollmentType::HlmsCourse->value,
                    'user_id' => $subscription->user_id,
                    'entity_type' => 'hlms_courses',
                    'entity_id' => $subscription->course_id,
                    'pay_amount' => $subscription->pay_amount,
                    'access_percent' => 100,
                    'is_active' => 1,
                    'expiration_date' => $subscription->expires_at,
                    'support_expiration_date' => now()->addYear(),
                    'created_at' => $subscription->created_at,
                    'updated_at' => $subscription->updated_at,
                ]);
            UserSection::query()
                ->where('subscription_id', '=', $subscription->id)
                ->update(['enrollment_id' => $enrollment->getKey()]);
        }

        Schema::table('hlms_user_sections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subscription_id');
        });
    }

    public function down()
    {
        Schema::table('hlms_user_sections', function (Blueprint $table) {
            $table->unsignedBigInteger('subscription_id')->after('user_id');
            $table->foreign('subscription_id')
                ->on('hlms_subscriptions')
                ->references('id')
                ->noActionOnDelete();

            $table->dropConstrainedForeignId('enrollment_id');
        });
    }
};
