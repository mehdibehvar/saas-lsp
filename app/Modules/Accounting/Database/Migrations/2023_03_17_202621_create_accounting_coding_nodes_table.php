<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Modules\Accounting\Enums\CodingNodeType;
use App\Modules\Accounting\Enums\CodingNodeBesOrBed;

return new class extends Migration
{
    public function up()
    {
        Schema::create('accounting_coding_nodes', function (Blueprint $table) {
            $table->id();

            $table->enum('type', [CodingNodeType::GROUP->value, CodingNodeType::KOL->value,
                CodingNodeType::MOEIN1->value, CodingNodeType::MOEIN2->value, CodingNodeType::MOEIN3->value]);
            $table->string('code', 32);
            $table->string('title', 256);
            $table->enum('bed_or_bes', [CodingNodeBesOrBed::FROM->value, CodingNodeBesOrBed::TO->value])->nullable();
            $table->boolean('editable')->default(0);

            $table->unsignedBigInteger('created_by');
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
