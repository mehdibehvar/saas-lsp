<?php

namespace Modules\LMS\Http\Controllers\Enrollment;

class DemoEnrollmentController
{
    public function subscribe(Request $request): Response
    {
        $product = Product::notDraft()->find($request->get('product_id'));
        $user = User::find(AuthService::user_id());

        try {
            $enrollment = Enrollment::demo($product, $user);
            $enrollment->save();
            return ResponseFactory::view('front.payment.subscribe',['product' => $product,'enrollment' => $enrollment,'type'=>'demo']);
        } catch (BusinessRuleException $e) {
            throw $e;
        }
    }
}
