<?php

namespace Modules\LMS\Http\Controllers\API\V1;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    public function list(Request $request):Response
    {
        $user = AuthService::user();
        if(!$user->ID)
            return ResponseFactory::json([]);
        if($user->can('use_crm','publish_posts')){
            $products = Product::courses()->get(['id','title as name','title as text']);
            return ResponseFactory::json($products);
        }elseif($user->is('teacher','mentor')){
            $mentor_product_ids = Mentor::where('user_id', $user->ID)->pluck('product_id')->toArray();
            $teacher_product_ids = Product::where('teacher_id', $user->ID)->orWhere('teacher2_id', $user->ID)->orWhere('teacher3_id', $user->ID)->pluck('id')->toArray();
            $products = Product::whereIn('id',array_merge($mentor_product_ids,$teacher_product_ids))->get(['id','title as name','title as text']);
        }elseif($user->is_team_member()){
            $products = Product::courses()->get(['id','title as name','title as text']);
        }else{
            $product_ids = Enrollment::query()->where('user_id', $user->ID)->pluck('product_id')->toArray();
            $products = Product::query()->whereIn('id', $product_ids)->get(['id','title as name','title as text']);
        }
        return ResponseFactory::json($products);
    }

    public function chapters(Request $request):Response
    {
        // $user = AuthService::user();
        // if(!$user->ID)
        //     return ResponseFactory::json([]);
        $keyword = (isset($_GET['query']) && !empty($_GET['query'])) ? $_GET['query'] : '!!!';
        $chapters = ProductItem::where('type',ProductItemType::CHAPTER())->where('title','like',"%$keyword%")->whereNull('root_item')->get(['id','title as name','title as text']);
        return ResponseFactory::json($chapters);
    }

    public function majazi(Request $request):Response
    {
        global $wpdb;
        $keyword = (isset($_GET['query']) && !empty($_GET['query'])) ? $_GET['query'] : '!!!';
        $courses = $wpdb->get_results("SELECT sid id,title name FROM `lo7l_sl_courses` WHERE title like '%{$keyword}%'",ARRAY_A);
        return ResponseFactory::json($courses);
    }

    public function plans(Request $request):Response
    {
        $user = AuthService::user();
        if(!$user->ID || !$user->is_team_member())
            return ResponseFactory::json([]);

        $keyword = (isset($_GET['query']) && !empty($_GET['query'])) ? $_GET['query'] : '!!!';

        $plans = PaymentPlan::where('is_global',0)->get();
        $result = [];
        foreach($plans as $plan){
            $type = ($plan->installment_count > 1) ? "اقساطی (".to_persian($plan->installment_count)." قسط)" : 'نقدی';
            $title = "$type: {$plan->product->title_short} " . to_persian_price($plan->finalPrice) ;
            if(strContains($title,$keyword))
                $result[] = ['id'=>$plan->id,'name'=>$title,'text'=>$title];
        }

        return ResponseFactory::json($result);

    }
}
