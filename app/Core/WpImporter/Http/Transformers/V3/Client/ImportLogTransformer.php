<?php

namespace App\Core\WpImporter\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\WpImporter\Entities\ImportLog;
use App\Core\WpImporter\Http\Transformers\V3\Client\ImportLogTransformer;
use App\Core\WpImporter\Http\Transformers\V3\Client\ImportSiteTransformer;

class ImportLogTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'site',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'site_id',
		'resource_id',
		'resource_type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'site_id',
		'resource_id',
		'resource_type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'site_id',
		'resource_id',
		'resource_type',
	];*/

    public function includeEntity(ImportLog $importLog): Item
    {
        $entity = $importLog->entity;

        return $this->item($entity, new ImportLogTransformer($this->request), 'entity');
    }
    public function includeSite(ImportLog $importLog): Item
    {
        $site = $importLog->site;

        return $this->item($site, new ImportSiteTransformer($this->request), 'site');
    }

}
