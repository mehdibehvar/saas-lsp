<?php

namespace Modules\LMS\Http\Controllers\Enrollment;

class FreeEnrollmentController
{
    public function subscribe(Request $request): Response
    {
        $product = Product::find($request->get('product_id'));
        $user = User::find(AuthService::user_id());
        try {
            $enrollment = Enrollment::free($product, $user);
            $enrollment->save();
            return ResponseFactory::view('front.payment.subscribe',['product' => $product,'enrollment' => $enrollment,'type'=>'free']);
        } catch (BusinessRuleException $e) {
            throw $e;
        }
    }
}
