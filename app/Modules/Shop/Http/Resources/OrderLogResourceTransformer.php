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

namespace App\Modules\Shop\Http\Resources;

use App\Http\Resources\BaseResourceTransformer;
use App\Transformers\DateTimeTransformer;

class OrderLogResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id'                    => $this->id,
            'type'                  => $this->type,
            'creator_id'            => $this->creator_id,
            'order_id'              => $this->order_id,
            'current_status_id'     => $this->current_status_id,
            'previous_status_id'    => $this->previous_status_id,
            'comment'               => $this->comment,
            'created_at'            => (new DateTimeTransformer($this->request))->transform($this->created_at),
        ];
    }
}
