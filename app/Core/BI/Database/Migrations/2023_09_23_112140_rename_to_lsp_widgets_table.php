<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::rename('dashboard_widgets', 'bi_widgets');
    }

    public function down()
    {
        Schema::rename('bi_widgets', 'dashboard_widgets');
    }
};
