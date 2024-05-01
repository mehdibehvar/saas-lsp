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

use App\Core\Brand\Enums\BrandSupervisorType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('core_brand_supervisors', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('brand_id');
            $table->foreignId('user_id');
            $table->tinyInteger('type')->default(BrandSupervisorType::BrandManager->value);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('brand_id')
                ->on('core_brands')
                ->references('id')
                ->cascadeOnDelete()
            ;
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete()
            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('core_brand_supervisors');
    }
};
