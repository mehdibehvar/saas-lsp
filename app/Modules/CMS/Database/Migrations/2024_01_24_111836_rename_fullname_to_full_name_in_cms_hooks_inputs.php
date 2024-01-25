<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_hooks', function (Blueprint $table) {
            \App\Modules\CMS\Entities\Hook::query()->each(function ($hook){
                $inputsData = $hook->fields;
                $fullNameData = $inputsData['inputs']['fullname'];
                unset($inputsData['inputs']['fullname']);
                $inputsData['inputs']['full_name'] = $fullNameData;
                $inputsData['inputs']['full_name']['name'] = 'full_name';

                $hook->fields = $inputsData;
                $hook->save();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_hooks', function (Blueprint $table) {
            \App\Modules\CMS\Entities\Hook::query()->each(function ($hook){
                $inputsData = $hook->fields;
                $fullNameData = $inputsData['inputs']['full_name'];
                unset($inputsData['inputs']['full_name']);
                $inputsData['inputs']['fullname'] = $fullNameData;
                $inputsData['inputs']['fullname']['name'] = 'fullname';

                $hook->fields = $inputsData;
                $hook->save();
            });
        });
    }
};
