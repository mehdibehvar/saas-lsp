<?php

use App\Modules\Accounting\Enums\AccountRelatedEntity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Modules\Accounting\Enums\AccountType;
use App\Modules\Accounting\Enums\AccountSide;

return new class extends Migration{
    public function up()
    {
        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
    }

    public function down()
    {
        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
};
