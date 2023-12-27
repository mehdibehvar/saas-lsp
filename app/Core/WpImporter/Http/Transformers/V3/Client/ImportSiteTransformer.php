<?php

namespace App\Core\WpImporter\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\WpImporter\Entities\ImportSite;

class ImportSiteTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'site_url',
		'api_key',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'site_url',
		'api_key',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'site_url',
		'api_key',
	];*/


}
