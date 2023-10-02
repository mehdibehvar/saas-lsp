<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Database\Factories\WorkflowVariableFactory;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 *
 * @property int $workflow_id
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
 */
class WorkflowVariable extends Model
{
    use EntityHasMetadataTrait, HasFactory;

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

    public function normalizedName()
    {
        return strtolower(str_replace(' ', '_', $this->name_en));
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Workflow variable', 'متغیرهای فرایند');
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }
}
