<?php

namespace App\Modules\CMS\Http\Requests\Web;

use App\Http\Requests\BaseRequest;
use App\Modules\CMS\Entities\HookDownload;
use App\Rules\ColumnExistsInTable;

class ExportLogRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'columns' => ['nullable', 'string', new ColumnExistsInTable((new HookDownload())->getTable())]
        ];
    }
}
