<?php

namespace App\Core\Persona\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Persona\Entities\Casts\PersonaAnswers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\Persona\Database\Factories\PersonaFactory;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property string $name
 * @property string $image
 * @property string $description
 * @property json $persona_answers
 * @property int $is_active
 */
class Persona extends Model
{
    use HasAttachment, HasFactory;
    use EntityHasMetadataTrait;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'persona_answers' => PersonaAnswers::class,
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Persona', 'شخصیت ها');
	}


    protected static function newFactory()
    {
        return PersonaFactory::new();
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
