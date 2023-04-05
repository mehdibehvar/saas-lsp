<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Modules\Accounting\Enums\CodingNodeType;
use App\Modules\Accounting\Enums\CodingNodeSide;

return new class extends Migration{
    public function up()
    {
        Schema::create('accounting_coding_nodes', function (Blueprint $table) {
            $table->string('code', 32)->primary();

            $table->enum('type', [
                CodingNodeType::GROUP->value, CodingNodeType::KOL->value,
                CodingNodeType::MOEIN1->value, CodingNodeType::MOEIN2->value,
            ]);
            $table->string('title', 256);
            $table->enum('side', array_column(CodingNodeSide::cases(), 'value'))->nullable();
            $table->boolean('editable')->default(0);
            $table->string('parent_code', 23)->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounting_coding_nodes');
    }
};
