<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\Gamification\Entities\GamificationUnit;
use App\Modules\Gamification\Http\Filters\UnitsFilter;
use App\Modules\Gamification\Validators\UnitValidator;

class GamificationUnitController extends Controller
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $unites = (new UnitsFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

        return WebResponse::appView('module.gamification.unit.list', compact('unites'));
    }

    public function add()
    {
        return WebResponse::appView('module.gamification.unit.form');
    }

    public function edit(GamificationUnit $gamificationUnit)
    {
        return WebResponse::appView('module.gamification.unit.form', compact('gamificationUnit'));
    }

    public function createOrUpdate(Request $request, GamificationUnit $gamificationUnit)
    {
        $validator = UnitValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'name_en', 'name_fa', 'type',
                                     'is_cashable', 'is_active', 'is_buyable',
                                     'price', 'icon_image', 'icon_code',
                                     'convert_conditions', 'transfer_conditions', 'access_for',
                                     'payload',
                                 ]);

        $gamificationUnit->name_en = $data['name_en'];
        $gamificationUnit->name_fa = $data['name_fa'];
        $gamificationUnit->type = $data['type'];
        $gamificationUnit->price = $data['price'];
        $gamificationUnit->icon_code = $data['icon_code'];
        $gamificationUnit->is_buyable = $data['is_buyable'];
        $gamificationUnit->is_cashable = $data['is_cashable'] ?? null;
        $gamificationUnit->is_active = isset($data['is_active']);
        $gamificationUnit->payload = $data['payload'] ?? null;

        if (isset($data['icon_image'])) {
            $fileData = json_decode($data['icon_image'], true);
            $attachment = Attachment::createOrUpdate($fileData, $data['name_en']);
            $gamificationUnit->icon_image = $attachment->url;
        }

        $gamificationUnit->convert_conditions = $data['convert_conditions'] ?? null;
        $gamificationUnit->transfer_conditions = $data['transfer_conditions'] ?? null;
        $gamificationUnit->access_for = $data['access_for'] ?? null;

        $gamificationUnit->save();

        isset($attachment) && $gamificationUnit->attachments()->save($attachment);

        return JsonResponse::success('واحد با موفقیت ذخیره شد', ['backUrl' => route('gamification.unit.edit', $gamificationUnit->id)]);
    }

    public function delete(GamificationUnit $gamificationUnit)
    {
        $gamificationUnit->delete();

        return JsonResponse::success('واحد مورد نظر با موفقیت حذف شد.', ['backUrl' => route('gamification.unit.list')]);
    }

    public function assignmentConditions(GamificationUnit $gamificationUnit)
    {
        return WebResponse::appView(
            'module.gamification.unit.assignment-conditions-form',
            compact('gamificationUnit')
        );
    }

    public function storeAssignmentConditions(Request $request, GamificationUnit $gamificationUnit)
    {
        // TODO: implement storeAssignmentConditions method for units.
    }
}
