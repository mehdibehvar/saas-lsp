<?php

namespace Modules\LMS\Http\Controllers\Panel;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PaymentPlanController extends Controller
{
    private static function authorize()
    {
        authorize(['manage_products','marketing_manager']);
    }
    public function list(Request $request, $id):Response
    {
        self::authorize();

        $product = Product::find($id);
        if (!$product) {
            throw CouldNotFindProduct::withId($id);
        }
        return ResponseFactory::view('app.product.forms.payment-plans', compact('product'));
    }

    public function add(Request $request)
    {
        self::authorize();
        $params = $_POST;

        $product = Product::find($params['product_id']);
        if(!$product)
            return jsonRespond('محصول نامعتبر',null,403);

        if(($product->price + $params['price_distance']) < 0)
            return jsonRespond('قیمت منفی قابل ثبت نیست',null,403);

        if($params['installment_count'] < 1)
            return jsonRespond('تعداد اقساط درست وارد نشده است',null,403);

        $newPlan = PaymentPlan::new(
            $product,
            $params['installment_count'] ?? 1,
            $params['installment_period'] ?? 0,
            $params['title'],
            $params['price_distance'] ?? 0,
            empty($params['limit']) ? null : intval($params['limit']),
            $params['start_date'] ? new Carbon($params['start_date']) : null,
            $params['end_date'] ? new Carbon($params['end_date']) : null,
            $params['description'] ?? '',
            $params['callback_action'] ?? 0,
            $params['callback_payload'] ?? [],
            ($params['is_global'] == 1) ? 1 : 0
        );
        $newPlan->save();
        return jsonRespond('افزوده شد');
    }

    public function edit(Request $request, $plan_id):Response
    {
        self::authorize();
        $params = $_POST;

        $plan = PaymentPlan::find($plan_id);
        if(!$plan)
            return jsonRespond('محصول نامعتبر',null,403);

        if($plan->finalPrice < 0)
            return jsonRespond('قیمت منفی قابل ثبت نیست',null,403);

        if($params['installment_count'] < 1)
            return jsonRespond('تعداد اقساط درست وارد نشده است',null,403);

        $plan->installment_count = $params['installment_count'];
        $plan->installment_period = $params['installment_period'];
        $plan->is_global = ($params['is_global'] == 1) ? 1 : 0;
        $plan->title = $params['title'];
        $plan->price_distance = $params['price_distance'];
        $plan->limit = is_numeric($params['limit']) ? intval($params['limit']) : null;
        $plan->start_date = $params['start_date'] ? new Carbon($params['start_date']) : null;
        $plan->end_date = $params['end_date'] ? new Carbon($params['end_date']) : null;
        $plan->description = $params['description'] ?? '';
        // $plan->callback_action = $params['callback_action'];
        // $plan->callback_payload = $params['callback_payload']
        $plan->save();
        return jsonRespond('ذخیره شد');

    }
}
