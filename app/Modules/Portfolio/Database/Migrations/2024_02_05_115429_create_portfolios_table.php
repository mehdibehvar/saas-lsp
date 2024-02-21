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

use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('portfolio_projects', static function (Blueprint $table): void {
            $table->id();

            $table->unsignedTinyInteger('status')
                ->comment('وضعیت پروژه که شامل شروع نشده، در حال انجام، تکمیل شده و لغو شده')
                ->default(PortfolioStatus::NotStartedYet->value)
            ;
            $table->string('name');
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('url');
            $table->text('description');
            $table->string('thumbnail_uri')->nullable();
            $table->string('video_uri')->nullable();
            $table->unsignedTinyInteger('progress_percent');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_projects');
    }
};
