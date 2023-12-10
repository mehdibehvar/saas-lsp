<?php

use App\Modules\Accounting\Entities\AccountingDocument;
use Illuminate\Support\Facades\DB;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    protected bool $async = false;
    protected string $queue = 'default';
    protected ?string $tag = null;

    public function process(): void
    {
        $documentTable = (new AccountingDocument)->getTable();
        DB::table($documentTable)
            ->whereColumn("$documentTable.created_at", '=', "$documentTable.updated_at")
            ->delete();
    }
};
