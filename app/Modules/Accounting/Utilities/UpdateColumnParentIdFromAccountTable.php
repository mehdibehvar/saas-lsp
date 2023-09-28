<?php

namespace App\Modules\Accounting\Utilities;


use Illuminate\Support\Facades\DB;

class UpdateColumnParentIdFromAccountTable
{
    public static function toNew()
    {
        $accounts = DB::table('accounting_accounts')->get();
        foreach ($accounts as $account) {
            if (!$account->parent_id) {
                continue;
            }
            $parent = DB::table('accounting_accounts')->where('code', '=', $account->parent_id)->first();
            DB::table('accounting_accounts')->where('id', '=', $account->id)
                ->update(['parent_id' => $parent->id ?? null]);
        }
    }

    public static function toOld()
    {
        $accounts = DB::table('accounting_accounts')->get();
        foreach ($accounts as $account) {
            if (!$account->parent_id) {
                continue;
            }
            $parent = DB::table('accounting_accounts')->where('id', '=', $account->parent_id)->first();
            DB::table('accounting_accounts')->where('id', '=', $account->id)
                ->update(['parent_id' => $parent->code ?? null]);
        }
    }
}
