<?php

namespace App\Core\Attribute\Http\Controllers;

use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Enums\AttributeType;
use App\Core\Attribute\Validators\CreateOrUpdateAttributeValidator;
use App\Core\Attribute\Http\Filters\AttributeFilter;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    public function list(Request $request)
    {
        $attributes = (new AttributeFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->byEntity($request->get('entity'))
            ->byCategoryId($request->get('category_id'))
            ->byTemplate($request->get('template'))
            ->with(['categories', 'values'])
            ->latest()
            ->paginate();


        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'attributes' => $attributes,
            ]);
        }

        $categories = Term::select(['id', 'name_fa', 'type'])
            ->latest()
            ->where('type', TermType::Category->value)
            ->where('module', TermModule::Shop->value)
            ->get();
        $attributeTypes = AttributeType::persianList();
        $attributeEntities = AttributeEntity::persianList();
        $attributeTemplates = AttributeTemplate::persianList();
        $category = $categories->where('id', request()->get('category_id'))->first();
        $pageTitle = $request->get('template',AttributeTemplate::Attribute->value) == AttributeTemplate::Additive->value ? 'افزودنی' :'ویژگی';

        return WebResponse::view(
            'modules.core.attribute.list',
            get_defined_vars()
        );
    }

    public function save(Request $request)
    {
        $storeAttributeValidator = CreateOrUpdateAttributeValidator::validateOrFail($request->all());
        $attributeItem = $storeAttributeValidator->except(['_token', 'categories', 'backurl', 'attribute_id']);
        list($exist, $message) = $this->checkEffectiveInPriceInCategory($request);
        if ($exist) {
            return JsonResponse::error($message);
        }
        if ($request->filled('attribute_id')) {
            $attribute = Attribute::find($request->get('attribute_id'));
            $attribute->update($attributeItem);
        } else {
            $attribute = Attribute::create($attributeItem);
        }

        $attribute->categories()->sync($request->get('categories'));

        return JsonResponse::success('ویژگی ها با موفقیت ذخیره شد.');
    }


    public function delete($id)
    {
        $attribute = Attribute::findOrFail($id);
        $attribute->delete();
        return JsonResponse::success('ویژگی ها با موفقیت حذف شد.');
    }

    private function checkEffectiveInPriceInCategory(Request $request)
    {
        $categories = $request->get('categories');
        if ($request->filled('is_effective_in_price') && (bool)$request->get('is_effective_in_price')) {
            foreach ($categories as $categoryId) {
                $query = Attribute::where('is_effective_in_price', true);
                if ($request->filled('attribute_id')) {
                    $query->where('id', '!=', $request->get('attribute_id'));
                }
                $result = $query->whereHas('categories', function ($q) use ($categoryId) {
                    return $q->where('term_id', $categoryId);
                })->count();
                $category = Term::find($categoryId);
                $categoryName = $category->name_fa;
                if ($result > 0) {
                    return [true, "امکان افزودن بیشتر از یک ویژگی موثر در قیمت برای دسته بندی $categoryName وجود ندارد "];
                }
            }
            return [false, ''];
        }
        return [false, ''];
    }
}
