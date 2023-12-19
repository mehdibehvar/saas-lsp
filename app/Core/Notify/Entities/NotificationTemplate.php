<?php

namespace App\Core\Notify\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Core\Notify\Enums\NotificationTemplateType;

/**
 * @property int                          $id
 * @property NotificationTemplateType     $type
 * @property string                       $name
 * @property string                       $identifier
 * @property array                        $vars
 */
class NotificationTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'notify_notification_templates';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => NotificationTemplateType::class,
        'vars' => 'json',
    ];

    public function notification(): HasOne
    {
        return $this->hasOne(Notification::class);
    }
}
