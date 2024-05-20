<?php

namespace App\Core\Persona\Entities;

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Models\BaseModel;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Persona\Entities\Casts\PersonaAnswers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\Persona\Database\Factories\PersonaFactory;
use Spatie\MediaLibrary\HasMedia;

/**
 * @property string $name
 * @property string $public_name
 * @property string $image
 * @property string $description
 * @property json $persona_answers
 * @property int $is_active
 */
class Persona extends BaseModel implements HasCoreMedia
{
    use HasAttachment, HasFactory, InteractsWithCoreMedia;

    protected $table = 'core_personas';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'persona_answers' => PersonaAnswers::class,
    ];

    protected static function newFactory()
    {
        return PersonaFactory::new();
    }

//    public function getModuleName(): string
//    {
//        return 'persona';
//    }
}
