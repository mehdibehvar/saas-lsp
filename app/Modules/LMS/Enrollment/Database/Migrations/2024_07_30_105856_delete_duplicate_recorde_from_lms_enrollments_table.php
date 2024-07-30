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
        $enrollments = DB::table('lms_enrollments')
            ->select(['user_id', 'entity_type', 'entity_id', DB::raw('COUNT(id) as count')])
            ->groupBy('user_id', 'entity_type', 'entity_id')
            ->having('count', '>', 1)
            ->orderByDesc('count')
            ->orderByDesc('user_id');

        foreach ($enrollments->cursor() as $enrollment) {
            $enrolls = DB::table('lms_enrollments')
                ->where('user_id', $enrollment->user_id)
                ->where('entity_type', $enrollment->entity_type)
                ->where('entity_id', $enrollment->entity_id)
                ->get();

            if ($enrolls->whereNotNull('refunded_at')->count() > 0) {
                $ids = $enrolls
                    ->whereNotNull('refunded_at')
                    ->pluck('id')
                    ->toArray();
                foreach ($ids as $index => $id) {
                    DB::table('lms_enrollments')->where('id', $id)->update(['deleted_at' => now()->addMinutes($index)]);
                }
            }
            if ($enrolls->where('is_active', 0)->count() > 0) {
                $ids = $enrolls
                    ->where('is_active', 0)
                    ->pluck('id')
                    ->toArray();
                foreach ($ids as $index => $id) {
                    DB::table('lms_enrollments')->where('id', $id)->update(['deleted_at' => now()->addMinutes($index)]);
                }
            }

            if ($enrolls->whereNull('refunded_at')->where('is_active', 1)->count() > 1) {
                $enrols = $enrolls
                    ->whereNull('refunded_at')
                    ->where('is_active', 1)
                    ->sortByDesc('progress_percent');

                $enrols->shift();
                $ids = $enrols->pluck('id')->toArray();
                foreach ($ids as $index => $id) {
                    DB::table('lms_enrollments')->where('id', $id)->update(['deleted_at' => now()->addMinutes($index)]);
                }
            }
        }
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
