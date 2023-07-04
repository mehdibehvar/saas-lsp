<?php

namespace App\Core\RelatedEntity\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Core\RelatedEntity\Validators\API\CreateRelatedEntityValidator;
use Illuminate\Http\Request;

class RelatedEntityController
{
    public function store(Request $request)
    {
        $createRelatedEntityValidator = CreateRelatedEntityValidator::fromRequest($request->all());
        if ($createRelatedEntityValidator->hasErrors() or $createRelatedEntityValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($createRelatedEntityValidator->errorsForApi()[0]);
        }

        try {
            RelatedEntity::new(
                $createRelatedEntityValidator->get('entity_type'),
                $createRelatedEntityValidator->get('entity_id'),
                $createRelatedEntityValidator->get('related_entity'),
                $createRelatedEntityValidator->get('related_entity_ids'),
            )->save();
        } catch (\Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
        }


        return JsonResponse::success('ذخیره شد');
    }

    public function find(Request $request)
    {
        if (!$request->has('entity_type')) {
            return JsonResponse::unprocessableEntity('entity_type is required');
        }

        if (!$request->has('entity_id')) {
            return JsonResponse::unprocessableEntity('entity_id is required');
        }

        $entity = modules($request->get('entity_type'));
        if (!$entity) {
            return JsonResponse::unprocessableEntity('entity does not exists');
        }

        $relatedEntity = RelatedEntity::findByEntityTypeAndEntityId($entity->namespace, $request->get('entity_id'));

        return JsonResponse::success('', $relatedEntity->related_entities_objects);
    }
}
