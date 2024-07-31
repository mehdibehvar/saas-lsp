<?php

declare(strict_types=1);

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
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $duplicatePositions = DB::table('hr_positions')
            ->selectRaw('name_en, COUNT(id) as count')
            ->groupBy('name_en')
            ->having('count', '>', 1)
            ->get();

        $positions = DB::table('hr_positions')
            ->select(['id', 'name_en'])
            ->whereIn('name_en', $duplicatePositions->pluck('name_en'))
            ->get();

        $convertPositionIds = [];
        foreach ($positions->groupBy('name_en') as $groups) {
            $groups = $groups->pluck('id');
            $first = $groups->pull(0);
            $convertPositionIds[$first] = $groups->values()->map(static fn ($item) => (string) $item)->toArray();
        }

        foreach ($convertPositionIds as $id => $positionMap) {
            $employees = DB::table('hr_employees')
                ->where(fn ($query) => $query
                    ->whereIn('position_id', $positionMap)
                    ->orWhereJsonContains('other_positions', $positionMap)
                )
                ->get();

            foreach ($employees as $employee) {
                if (in_array($employee->position_id, $positionMap, true)) {
                    DB::table('hr_employees')
                        ->where('id', $employee->id)
                        ->update([
                            'position_id' => $id,
                        ]);
                }
                $otherPositionIds = json_decode($employee->other_positions, true) ?? [];
                if (! empty($otherPositionIds)) {
                    foreach ($otherPositionIds as $key => $otherPositionId) {
                        if (in_array($otherPositionId, $positionMap, true)) {
                            $otherPositionIds[$key] = (string) $id;
                        }
                    }

                    DB::table('hr_employees')
                        ->where('id', $employee->id)
                        ->update([
                            'other_positions' => $otherPositionIds,
                        ]);
                }
            }

            DB::table('hr_positions')->whereIn('id', $positionMap)->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
