<?php

namespace App\Modules\Messenger\Report\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Messenger\Report\Entities\Report;
use App\Modules\Messenger\Report\Http\Transformers\V3\Client\ReportTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class ReportTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'reportable',
		'reportBy',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'reportable_type',
		'reportable_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'reportable_type',
		'reportable_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'reportable_type',
		'reportable_id',
	];*/

    public function includeReportable(Report $report): Item
    {
        $reportable = $report->reportable;

        return $this->item($reportable, new ReportTransformer($this->request), 'reportable');
    }
    public function includeReportBy(Report $report): Item
    {
        $reportBy = $report->reportBy;

        return $this->item($reportBy, new UserTransformer($this->request), 'reportBy');
    }

}
