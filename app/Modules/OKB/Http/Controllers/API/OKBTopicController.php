<?php

namespace App\Modules\OKB\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\SuperType\Entities\SuperType;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\OKB\Http\Filters\OKBTopicsFilter;
use Illuminate\Http\Request;

class OKBTopicController extends Controller
{
    private array $mapEntityType = [
        'product' => Product::class,
    ];

    public function list(Request $request)
    {
        $customTypes = SuperType::query()
            ->where('entity', '=', OKBTopic::class)
            ->get();

        $okbTopicFilter = new OKBTopicsFilter($customTypes);
        $okb = $okbTopicFilter
            ->search($request->get('s'))
            ->entityItem($request->get('entity_id'), ($this->mapEntityType[$request->get('entity_type')] ?? null))
            ->type($request->get('type'))
            ->get()
            ->toArray();

        return JsonResponse::success('', $okb);
    }

    public function find(Request $request, $id)
    {
        $customTypes = SuperType::query()
            ->where('entity', '=', OKBTopic::class)
            ->get();

        $okbTopicFilter = new OKBTopicsFilter($customTypes);
        $okb = $okbTopicFilter
            ->cloneQuery()
            ->find($id)
            ->toArray();

        if (!$okb) {
            return JsonResponse::notFound('پیدا نشد');
        }

        return JsonResponse::success('', $okb);
    }
}
