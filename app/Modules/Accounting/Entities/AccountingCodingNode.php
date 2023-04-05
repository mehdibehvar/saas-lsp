<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Accounting\Enums\CodingNodeType;
use App\Modules\Accounting\Enums\CodingNodeBesOrBed;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property int $created_by
 * @property string $code
 * @property string $title
 * @property boolean $editable
 * @property CodingNodeType $type
 * @property CodingNodeBesOrBed $bed_or_bes
 *
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property User $creator
 */
class AccountingCodingNode extends Model
{
    use SoftDeletes, SoftDeletes;

    protected $table = 'accounting_coding_nodes';

    protected $casts = [
        'type' => CodingNodeType::class,
        'bed_or_bes' => CodingNodeBesOrBed::class,
        'editable' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
