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

namespace App\Core\Media\Entities;

use App\Core\Media\Database\Factories\FileFactory;
use App\Core\Media\Database\Factories\MediaFactory;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class File extends BaseModel implements HasCoreMedia
{
    use InteractsWithCoreMedia;
    use HasFactory;

    protected $guarded = [];

    protected $table = 'core_files';

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }


    protected static function newFactory(): FileFactory
    {
        return FileFactory::new();
    }
//    public function getModuleName(): string
//    {
//        return 'media';
//    }
}
