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

namespace App\Modules\LMS\Product\Entities;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\LMS\Product\Enums\ProductOpus as ProductOpusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductOpus extends BaseModel
{
    use HasAttachment;
    use HasFactory;
    use SoftDeletes;

    public $table      = 'lms_product_opuses';
    protected $guarded = ['id'];
    protected $casts   = [
        'status' => ProductOpusEnum::class,
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'lms_product_id', 'id');
    }

    public function mediaFile(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'media_file_id', 'id');
    }

    public function sourceFile(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'source_file_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
