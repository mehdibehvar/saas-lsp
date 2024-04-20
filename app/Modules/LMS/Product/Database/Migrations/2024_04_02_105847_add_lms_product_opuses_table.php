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

use App\Modules\LMS\Product\Enums\ProductOpus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lms_product_opuses', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lms_product_id');
            $table->foreignId('user_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('media_file_id')->nullable();
            $table->foreignId('source_file_id')->nullable();
            $table->tinyInteger('status')->default(ProductOpus::Pending->value);
            $table->tinyInteger('score')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('lms_product_id')->on('lms_products')->references('id')->cascadeOnDelete();
            $table->foreign('user_id')->on('users')->references('id')->cascadeOnDelete();
            $table->foreign('media_file_id')->on('core_attachments')->references('id')->nullOnDelete();
            $table->foreign('source_file_id')->on('core_attachments')->references('id')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lms_product_opuses');
    }
};
