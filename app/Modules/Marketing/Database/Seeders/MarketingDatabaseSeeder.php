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

namespace App\Modules\Marketing\Database\Seeders;

use App\Modules\Marketing\Banner\Database\Seeders\BannerSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class MarketingDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();

        $this->call(
            BannerSeeder::class,
        );
    }
}
