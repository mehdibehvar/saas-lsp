<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        DB::table('bpms_workflow_state_assignments')
            ->whereNotNull('workflow_id')
            ->chunkById(100, static function ($results): void {
                foreach ($results as $result) {
                    DB::table('bpms_workflow_ordinations')
                        ->insert(
                            [
                                'workflow_id'     => $result->workflow_id,
                                'user_id'         => $result->user_id,
                                'position_id'     => $result->position_id,
                                'ordination_type' => $result->type,
                                'created_at'      => now(),
                                'updated_at'      => now(),
                            ]
                        )
                    ;
                    DB::table('bpms_workflow_state_assignments')
                        ->where('id', '=', $result->id)
                        ->delete()
                    ;
                }
            })
        ;
    }

    public function down(): void
    {
        DB::table('bpms_workflow_ordinations')
            ->where('ordination_type', '!=', 6)
            ->chunkById(100, static function ($results): void {
                foreach ($results as $result) {
                    DB::table('bpms_workflow_state_assignments')
                        ->insert(
                            [
                                'workflow_id' => $result->workflow_id,
                                'user_id'     => $result->user_id,
                                'position_id' => $result->position_id,
                                'type'        => $result->ordination_type,
                            ]
                        )
                    ;
                    DB::table('bpms_workflow_ordinations')
                        ->where('id', '=', $result->id)
                        ->delete()
                    ;
                }
            });
    }
};
