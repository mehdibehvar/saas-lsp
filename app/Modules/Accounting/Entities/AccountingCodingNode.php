<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Accounting\Enums\CodingNodeType;
use App\Modules\Accounting\Enums\CodingNodeSide;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property int $created_by
 * @property string $code
 * @property string $title
 * @property boolean $editable
 * @property string $parent_code
 * @property CodingNodeType $type
 * @property CodingNodeSide $side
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

    protected $primaryKey = 'code';

    protected $casts = [
        'type' => CodingNodeType::class,
        'side' => CodingNodeSide::class,
        'editable' => 'boolean',
    ];

    public function newCode()
    {
        $latestNode = self::query()
            ->where('parent_code', '=', $this->code)
            ->orderByDesc('code')
            ->first();
        if ($latestNode) {
            return ++$latestNode->code;
        }

        return $this->code.'01';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_code');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_code')
            ->orderBy('code', 'ASC');
    }
}
