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

namespace App\Core\Attachment\Repositories;

use App\Core\Attachment\Entities\Attachment;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class AttachmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'         => '=',
        'size'       => '=',
        'type'       => 'like',
        'created_by' => '=',
    ];

    private HasAttachmentRepository $hasAttachmentRepo;

    public function __construct()
    {
        parent::__construct(app());
        $this->hasAttachmentRepo = resolve(HasAttachmentRepository::class);
    }

    public function model()
    {
        return Attachment::class;
    }

    public function updateOrCreateAttachment(Model $model, array $attributes, array $values = [])
    {
        $attachment = $this->updateOrCreate($attributes, $values);

        $this->hasAttachmentRepo->updateOrCreate([
            'attachment_id' => $attachment->id,
            'entity_id'     => $model->getKey(),
            'entity_type'   => $model->getMorphClass(),
        ]);

        return $attachment;
    }
}
