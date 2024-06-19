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

namespace App\Modules\Gamification\Unit\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Http\Filters\UnitsFilter;
use App\Modules\Gamification\Unit\Validators\UnitValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UnitController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    )
    {
    }

    public function list(Request $request)
    {
        $unites = (new UnitsFilter())
            ->with(['media'])
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        $unites->map(function ($unit) {
            $unit->icon_url = $unit->getFirstMediaUrl(MediaCollectionEnum::LOGO->value, MediaConversionEnum::SMALL_THUMBNAIL->value);
        });

        return WebResponse::view('modules.gamification.unit.list', compact('unites'));
    }

    public function add()
    {
        return WebResponse::view('modules.gamification.unit.form');
    }

    public function edit(Unit $unit)
    {
        return WebResponse::view('modules.gamification.unit.form', compact('unit'));
    }

    public function createOrUpdate(Request $request, Unit $unit)
    {
        $validator = UnitValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'name_en', 'name_fa', 'type',
            'is_cashable', 'is_active', 'is_buyable',
            'price', 'icon_url',
            'convert_conditions', 'transfer_conditions', 'payload', 'unique_id'
        ]);

        $unit->name_en     = $data['name_en'];
        $unit->name_fa     = $data['name_fa'];
        $unit->type        = $data['type'];
        $unit->price       = $data['price'];
        $unit->is_buyable  = $data['is_buyable'];
        $unit->is_cashable = $data['is_cashable'] ?? null;
        $unit->is_active   = isset($data['is_active']);
        $unit->payload     = $data['payload'] ?? null;

//        if (isset($data['icon_url'])) {
//            $fileData       = json_decode($data['icon_url'], true);
//            $attachment     = Attachment::createOrUpdate($fileData, $data['name_en']);
//            $unit->icon_url = storage_url($attachment->url);
//        }


        $unit->convert_conditions  = $data['convert_conditions']   ?? null;
        $unit->transfer_conditions = $data['transfer_conditions'] ?? null;

        $unit->save();

        if (isset($data['unique_id'])) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $data['unique_id'],
                entityId: $unit->id,
                entityType: $unit->getMorphClass()
            ));
        }
//        isset($attachment) && $unit->attachments()->save($attachment);

        return JsonResponse::success(
            'واحد با موفقیت ذخیره شد',
            ['backUrl' => route('gamification.unit.edit', $unit->id)]
        );
    }

    public function delete(Unit $unit)
    {
        $unit->delete();

        return JsonResponse::success(
            'واحد مورد نظر با موفقیت حذف شد.',
            ['backUrl' => route('gamification.unit.list')]
        );
    }
}
