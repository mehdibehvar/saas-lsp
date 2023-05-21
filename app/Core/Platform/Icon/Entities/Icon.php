<?php

namespace App\Core\Platform\Icon\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property string $code
 * @property string $class
 * @property array $keywords
 * @property integer $use_count
 *
 * @property Illuminate\Support\Carbon $created_at
 * @property Illuminate\Support\Carbon $updated_at
 */
class Icon extends Model
{
    protected $table = 'platform_icons';

    protected $guarded = ['id'];

    protected $casts = ['keywords' => 'array'];

    public function getToTextKeywordsAttribute()
    {
        $str = '';
        if ($this->keywords) {
            foreach ($this->keywords as $keyword) {
                $str .= "$keyword\n";
            }
        }

        return $str;
    }
}
