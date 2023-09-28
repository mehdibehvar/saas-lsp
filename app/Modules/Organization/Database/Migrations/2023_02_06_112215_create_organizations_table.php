<?php

use App\Modules\Organization\Enums\OrganizationSize;
use App\Modules\Organization\Enums\OrganizationType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('org_organizations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('owner_id');
            $table->foreign('owner_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')
                ->on('org_organizations')
                ->references('id')
                ->nullOnDelete();
            $table->integer('max_discount_percent')->default(20);

            $table->string('slug', 64)->unique();
            $table->enum('size', array_column(OrganizationSize::cases(), 'value'));
            $table->enum('type', array_column(OrganizationType::cases(), 'value'));
            $table->string('name_fa', 256);
            $table->string('name_en', 128);
            $table->string('logo_url', 256)->nullable();
            $table->text('description');

            $table->json('supervisors_id')->nullable();
            $table->json('payload')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('org_organizations');
    }
};
