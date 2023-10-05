<?php

namespace App\Modules\Gamification\Unit\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Http\Filters\UnitsFilter;
use App\Modules\Gamification\Unit\Validators\UnitValidator;

class UnitController extends Controller
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $unites = (new UnitsFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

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
        $data = $validator->only([
                                     'name_en', 'name_fa', 'type',
                                     'is_cashable', 'is_active', 'is_buyable',
                                     'price', 'icon_url',
                                     'convert_conditions', 'transfer_conditions', 'payload',
                                 ]);

        $unit->name_en = $data['name_en'];
        $unit->name_fa = $data['name_fa'];
        $unit->type = $data['type'];
        $unit->price = $data['price'];
        $unit->is_buyable = $data['is_buyable'];
        $unit->is_cashable = $data['is_cashable'] ?? null;
        $unit->is_active = isset($data['is_active']);
        $unit->payload = $data['payload'] ?? null;

        if (isset($data['icon_url'])) {
            $fileData = json_decode($data['icon_url'], true);
            $attachment = Attachment::createOrUpdate($fileData, $data['name_en']);
            $unit->icon_url = storage_url($attachment->url);
        }

        $unit->convert_conditions = $data['convert_conditions'] ?? null;
        $unit->transfer_conditions = $data['transfer_conditions'] ?? null;

        $unit->save();

        isset($attachment) && $unit->attachments()->save($attachment);

        return JsonResponse::success('واحد با موفقیت ذخیره شد', ['backUrl' => route('gamification.unit.edit', $unit->id)]);
    }

    public function delete(Unit $unit)
    {
        $unit->delete();

        return JsonResponse::success('واحد مورد نظر با موفقیت حذف شد.', ['backUrl' => route('gamification.unit.list')]);
    }
}
