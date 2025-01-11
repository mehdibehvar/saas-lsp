<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Http\Transformers;

use App\Core\Notify\Entities\Notification;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property Notification $resource
 */
class NotificationContentTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $this->resource->loadMissing(['items']);

        return [
            'id'               => $this->resource->id,
            'channels'         => $this->resource->channels,
            'title'            => $this->resource->title,
            'subject'          => $this->resource->subject ?? '',
            'morphClass'       => $this->resource->getMorphClass(),
            'content_sms'      => $this->resource->sms_content,
            'content_mail'     => $this->resource->email_content,
            'content_telegram' => $this->resource->telegram_content,
            'content_app'      => $this->resource->app_content,
            'mail_title'       => $this->resource->mail_title,
            'mail_theme'       => $this->resource->mail_theme,
        ];
    }
}
