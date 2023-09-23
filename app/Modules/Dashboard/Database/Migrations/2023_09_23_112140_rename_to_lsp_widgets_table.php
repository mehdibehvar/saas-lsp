<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::rename('dashboard_widgets', 'lsp_widgets');
    }

    public function down()
    {
        Schema::rename('lsp_widgets', 'dashboard_widgets');
    }
};
