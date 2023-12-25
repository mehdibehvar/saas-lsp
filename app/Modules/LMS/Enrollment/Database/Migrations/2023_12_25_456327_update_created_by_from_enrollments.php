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
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    private array $creatorsMap = [
        1 => 'خدای پلتفرم',
        21 => 'زهرا قرائت',
        85686 => 'سیمین فیاض بخش',
        66212 => 'حمیدرضا مالمیر',
        71370 => 'محسن موحد',
        81863 => 'محمد گازری',
        5510 => 'لقمان آوند',
        2710 => 'کیوان علی محمدی',
        76535 => 'فائقه نامور',
    ];

    public function up(): void
    {
        // Just for 7learn or in development
        if (App::isProduction() && ! str_contains(config('app.url'), '7learn')) {
            return;
        }

        DB::table('lms_enrollments')
            ->select(['id', 'description'])
            ->whereNull('created_by')
            ->whereNotNull('description')
            ->chunkById(
                100,
                function ($results) {
                    foreach ($results as $result) {
                        $creatorId = $this->findCreator($result->description);
                        if ($creatorId === null) {
                            continue;
                        }
                        DB::table('lms_enrollments')
                            ->where('id', '=', $result->id)
                            ->update([
                                'created_by' => $creatorId,
                            ]);
                    }
                }
            );
    }

    public function down(): void
    {
    }

    private function findCreator(string $description): ?int
    {
        foreach ($this->creatorsMap as $creatorId => $fullName) {
            if (str_contains($description, $fullName)) {
                return $creatorId;
            }
        }

        return null;
    }
};
