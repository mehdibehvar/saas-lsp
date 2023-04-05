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

            $table->enum('type', [CodingNodeType::GROUP, CodingNodeType::KOL, CodingNodeType::MOEIN1, CodingNodeType::MOEIN2, CodingNodeType::MOEIN3]);
            $table->string('code', 32);
            $table->string('title', 256);
            $table->enum('bed_or_bes', [CodingNodeBesOrBed::FROM, CodingNodeBesOrBed::TO])->nullable();
            $table->boolean('editable');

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
