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
        $dashboard = \App\Core\BI\Entities\Dashboard::query()->where('slug', 'crm_monitoring')->first();
        if($dashboard) {
            $dashboard->widgets()->detach();
            $dashboard->delete();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
