<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Database\Factories\WorkflowVariableFactory;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MimeTypeEnum;
use App\Core\Media\Services\MediaLibrary\MediaCustomRule;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 *
 * @property int $workflow_id
 * @property int $state_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $description
 * @property string $validation
 *
 * @property WorkflowVariablesType $type
 * @property array $payload
 * @property boolean $display_in_client_form
 * @property boolean $is_key
 *
 * @property-read Workflow $workflow
 * @property-read WorkflowState $state
 */
class WorkflowVariable extends BaseModel
{
    use HasFactory;

    protected $table = 'bpms_workflow_variables';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => WorkflowVariablesType::class,
        'payload' => 'array',
        'is_key' => 'boolean',
        'display_in_client_form' => 'boolean',
    ];

    public $timestamps = false;

    protected static function newFactory()
    {
        return WorkflowVariableFactory::new();
    }

    public function isRequired()
    {
        return str_contains($this->validation, 'required');
    }

    public function normalizedName()
    {
        return strtolower(str_replace(' ', '_', $this->name_en));
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'state_id');
    }

    public function getMediaCustomRule(?MediaCollectionEnum $collectionEnum): ?MediaCustomRule
    {
        $maxSize = $this->payload['max_file_size'];

        return new MediaCustomRule(
            size: $maxSize !== null
                // convert to byte
                ? ((int) $maxSize) * 1024 * 1024
                : null,
            mimeTypes: $this->payload['file_mime_types'] ?? null,
            requiredAuth: false
        );
    }
}
