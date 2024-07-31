<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Enums\FollowupType;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up()
    {
        Followup::query()
            ->where('result', 'LIKE', '% این تسک را از طریق بارگزاری فایل اکسل در % ایجاد کرد و به % ارجاع داد.')
            ->update(['type' => FollowupType::Dispatch->value])
        ;
    }

    public function down()
    {
        Followup::query()
            ->where('result', 'LIKE', '% این تسک را از طریق بارگزاری فایل اکسل در % ایجاد کرد و به % ارجاع داد.')
            ->update(['type' => FollowupType::Followup->value])
        ;
    }
};
