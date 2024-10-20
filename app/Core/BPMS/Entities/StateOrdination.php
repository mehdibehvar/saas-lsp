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

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Enums\StateOrdinationType;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\Concerns\AsPivot;

/**
 * @property int                 $id
 * @property int                 $state_id
 * @property int                 $user_id
 * @property int                 $position_id
 * @property StateOrdinationType $ordination_type
 * @property Carbon              $created_at
 *                                                * @property Carbon $updated_at
 */
class StateOrdination extends BaseModel
{
    use AsPivot;

    protected $guarded = [];

    protected $table = 'bpms_state_ordinations';

    protected $casts = [
        'type' => StateOrdinationType::class,
    ];
}
