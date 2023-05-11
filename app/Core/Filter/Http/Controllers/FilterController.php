<?php

namespace App\Core\Filter\Http\Controllers;

use App\Core\Filter\Entities\Filter;
use App\Core\Filter\Enums\FilterEntity;
use App\Core\Filter\Enums\FilterType;
use App\Core\Filter\Http\Filters\FilterFilter;
use App\Core\Filter\Validators\CreateOrUpdateFilterValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Location\Entities\Address;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Province;
use App\Core\Location\Http\Filters\AddressFilter;
use App\Core\Location\Validators\CreateOrUpdateAddressValidator;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    public function list(Request $request)
    {
        $filters = (new FilterFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->byEntity($request->get('entity'))
            ->with(['categories', 'values'])
            ->latest()
            ->paginate();

        $categories = Term::select(['id', 'name_fa', 'type'])
            ->latest()
            ->where('type', TermType::Category->value)
            ->get();
        $filterTypes = FilterType::persianList();
        $filterEntities = FilterEntity::persianList();

        return WebResponse::view(
            'modules.core.filter.list',
            get_defined_vars()
        );
    }

    public function save(Request $request)
    {
        $storeFilterValidator = CreateOrUpdateFilterValidator::validateOrFail($request->all());
        $filterItem = $storeFilterValidator->except(['_token', 'categories', 'backurl','filter_id']);
        if ($request->filled('filter_id')) {
            $filter = Filter::find($request->get('filter_id'));
            $filter->update($filterItem);
        } else {
            $filter = Filter::create($filterItem);
        }

        $filter->categories()->sync($request->get('categories'));

        return JsonResponse::success('فیلتر با موفقیت ذخیره شد.');
    }


    public function delete($id)
    {
        $filter = Filter::findOrFail($id);
        $filter->delete();
        return JsonResponse::success('فیلتر با موفقیت حذف شد.');
    }
}
