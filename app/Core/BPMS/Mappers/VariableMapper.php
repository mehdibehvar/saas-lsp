<?php

namespace App\Core\BPMS\Mappers;

use App\Core\BPMS\DTOs\VariableDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\General\Services\KeyValueStandard\KeyValueHelper;
use App\Core\General\Utilities\OrNull;
use Illuminate\Http\Request;

class VariableMapper
{
    public static function requestMap(Request $request, Workflow $workflow): VariableDTO
    {
        $payload = $request->get('payload');
        $direction = $request->get('direction');
        $choices = self::getChoices($request);
        $type = WorkflowVariablesType::from($request->get('type'));

        $variableData = new VariableDTO(
            workflow: $workflow,
            type: $type,
            nameFa: $request->get('name_fa'),
            nameEn: $request->get('name_en')
        );
        $variableData->stateId = OrNull::intOrNull($request->get('state_id'));
        $variableData->payload = array_merge($payload, compact('direction', 'choices'));
        $variableData->description = $request->get('description');
        $variableData->validation = self::generateValidation($request, $type, $choices);
        $variableData->isKey = (bool) $request->get('is_key', false);
        $variableData->displayInClientForm = (bool) $request->get('display_in_client_form', false);

        return $variableData;
    }

    public static function entityMap(WorkflowVariable $variable, VariableDTO $variableData): WorkflowVariable
    {
        $variable->workflow_id = $variableData->workflow->id;
        $variable->state_id = $variableData->stateId;
        $variable->type = $variableData->type;
        $variable->name_fa = $variableData->nameFa;
        $variable->name_en = $variableData->nameEn;
        $variable->validation = $variableData->validation;
        $variable->description = $variableData->description;
        $variable->payload = $variableData->payload;
        $variable->display_in_client_form = $variableData->displayInClientForm;
        $variable->is_key = $variableData->isKey;

        return $variable;
    }

    private static function generateValidation(
        Request $request,
        WorkflowVariablesType $type,
        ?array $choices
    ): string {
        $isRequired = (bool) $request->get('is_required', false);
        $validation = $isRequired ? 'required|' : 'nullable|';
        if ($type->isSelect() && !empty($choices)) {
            return $validation . 'in:' . implode(',', array_keys($choices));
        }

        return $validation . $type->getValidationRules() . self::getFileValidations($request);
    }

    private static function getChoices(Request $request): ?array
    {
        $choices = null;
        $payload = $request->get('payload');
        if (isset($payload['choices'])) {
            $choices = KeyValueHelper::deserialize($payload['choices']);
            $choices = array_filter($choices);
        }

        return $choices;
    }

    private static function getFileValidations(Request $request): string
    {
        $validation = '';
        $payload = $request->get('payload');
        if (! empty($payload['max_file_size'])) {
            $validation .= '|max:' . ($payload['max_file_size'] * 1024);
        }

        if (! empty($payload['file_mime_types'])) {
            $validation .= '|mimes:' . implode(',', $payload['file_mime_types']);
        }

        return $validation;
    }
}
