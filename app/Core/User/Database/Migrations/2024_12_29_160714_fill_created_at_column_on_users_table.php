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
        $nullCreatedAtUsers = DB::table('users')
            ->whereNull('created_at')
            ->get(['id']);

        foreach ($nullCreatedAtUsers as $user) {
            $closestUser = DB::table('users')
                ->where('id', '<', $user->id)
                ->whereNotNull('created_at')
                ->orderByDesc('id')
                ->first(['id', 'created_at']);
            if (! $closestUser) {
                $closestUser = DB::table('users')
                    ->where('id', '>', $user->id)
                    ->whereNotNull('created_at')
                    ->orderBy('id')
                    ->first(['id', 'created_at']);
            }

            $createdAt = now();
            if ($closestUser) {
                $createdAt = $closestUser->created_at;
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update(['created_at' => $createdAt]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
