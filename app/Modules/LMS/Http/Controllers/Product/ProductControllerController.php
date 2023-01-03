<?php

namespace Modules\LMS\Http\Controllers\Product;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Http\Controllers\Panel\AuthService;
use Modules\LMS\Http\Controllers\Panel\CouldNotAddProduct;
use Modules\LMS\Http\Controllers\Panel\CouldNotFindProduct;
use Modules\LMS\Http\Controllers\Panel\Enrollment;
use Modules\LMS\Http\Controllers\Panel\Pagination;
use Modules\LMS\Http\Controllers\Panel\Product;
use Modules\LMS\Http\Controllers\Panel\ProductAccessType;
use Modules\LMS\Http\Controllers\Panel\ProductInfo;
use Modules\LMS\Http\Controllers\Panel\ProductItem;
use Modules\LMS\Http\Controllers\Panel\ProductItemType;
use Modules\LMS\Http\Controllers\Panel\ProductStatus;
use Modules\LMS\Http\Controllers\Panel\ProductType;
use Modules\LMS\Http\Controllers\Panel\Response;
use Modules\LMS\Http\Controllers\Panel\ResponseFactory;
use Modules\LMS\Http\Controllers\Panel\Transaction;
use function Modules\LMS\Http\Controllers\Panel\authorize;
use function Modules\LMS\Http\Controllers\Panel\capture_exception;
use function Modules\LMS\Http\Controllers\Panel\mb_strlen;
use function Modules\LMS\Http\Controllers\Panel\sanitize_text_field;

class ProductControllerController extends Controller
{
    public function list(Request $request)
    {
        self::authorize();
        # setup pagination
        $page = $request->query->get('page') ?? 1;
        $page_size = $request->query->get('page_size') ?? 100;
        $offset = ($page - 1) * $page_size;
        #setup && apply query filters
        $products_query = Product::query();
        $filters = ['teacher_id' => ['=', 'teacher_id'], 'category' => ['=', 'category_id'], 'price_min' => ['>=', 'price'], 'price_max' => ['<=', 'price'], 'status' => ['=', 'status']];
        foreach ($filters as $query_param => [$operator, $product_field]) {
            if ($request->query->has($query_param)) {
                $products_query->where($product_field, $operator, sanitize_text_field($request->query->get($query_param)));
            }
        }
        if ($request->query->has('s')) {
            $products_query->where('title', 'like', '%' . sanitize_text_field($request->query->get('s')) . '%');
        }
        $total_products = $products_query->get();
        $products = $products_query->orderBy('created_at', 'desc')->skip($offset)->limit($page_size)->get();
        $pagination = new Pagination($total_products->count(), $page_size, $page);
        #send response
        return ResponseFactory::view('app.product.all-products', compact('products', 'pagination'));
    }

    public function plans(Request $request, $id)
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
        // TODO: specify data for form
        return ResponseFactory::view('app.product.forms.product');
    }

    public function edit(Request $request, $id)
    {
        self::authorize();
        $product = Product::find($id);
        if (!$product) {
            throw CouldNotFindProduct::withId($id);
        }
        return ResponseFactory::view('app.product.forms.product', compact('product'));
    }

    public function importChapters(Request $request, $product_id)
    {
        $product = Product::find($product_id);
        $chapter_ids = $request->get('chapters');
        $chapters = ProductItem::whereIn('id',$chapter_ids)->get();
        foreach ($chapters as $sourceChapter){
            # add chapter
            $params = [
                'root_item' => $sourceChapter->id,
                'type' => $sourceChapter->type,
                'title' => $sourceChapter->title,
                'order' => $product->items->max('order') + 1,
                'created_by' => $sourceChapter->created_by,
                'description' => $sourceChapter->description
            ];
            $newChapter = $product->items()->create($params);

            # add items
            $i = 1;
            foreach ($sourceChapter->items as $sourceItem){
                $params = [
                    'root_item' => $sourceItem->id,
                    'parent_id' => $newChapter->id,
                    'type' => $sourceItem->type,
                    'title' => $sourceItem->title,
                    'order' => $product->items->max('order') + ($i++),
                    'created_by' => $sourceItem->created_by,
                    'description' => $sourceItem->description
                ];
                $newItem = $product->items()->create($params);

                # add attachments
                foreach ($sourceItem->attachments as $atch){
                    $newItem->attachments()->save($atch);
                }

            }
        }

        return ResponseFactory::json(['success' => true, 'message' => "end"]);
    }

    public function save(Request $request)
    {

        try {
            return Transaction::execute(function()use($request){
                authorize(['manage_products']);
                $product_info = ProductInfo::fromRequest($request);
                $errors = $product_info->validate();
                if (count($errors)) {
                    $firstError = array_shift($errors);
                    return ResponseFactory::json(['success' => false,'message' => $firstError[0], 'errors' => $errors],422);
                }
                if ($request->request->has('product_id')) {
                    $product = Product::find(intval($request->request->get('product_id')));
                    if (!$product)
                        return ResponseFactory::json(['success' => false, 'message' => 'محصول مورد نظر وجود ندارد'], 404);

                    $existProduct = Product::query()->where('id', '!=' , $product->id )->where('slug',$product_info->get_slug())->first();
                    if($existProduct)
                        throw CouldNotAddProduct::causeOfSlugIsNotUnique();
                    $product->update([
                        'type' => ProductType::from_string($product_info->get_product_type()),
                        'title' => $product_info->get_title(),
                        'slug' => $product_info->get_slug(),
                        'starts_at' => $product_info->get_starts_at(),
                        'sale_starts_at' => $product_info->get_sale_starts_at(),
                        'access_type' => ProductAccessType::from_string($product_info->get_access_type()),
                        'category_id' => $product_info->get_category_id(),
                        'pre_reqs' => $product_info->get_pre_reqs(),
                        'tags' => $product_info->get_tags(),
                        'gift_products' => $product_info->get_gift_products(),
                        'estimated_time' => $product_info->get_estimated_time(),
                        'teacher_id' => $product_info->get_teacher_id(),
                        'teacher_share' => $product_info->get_teacher_share(),
                        'teacher2_id' => $product_info->get_teacher2_id(),
                        'teacher2_share' => $product_info->get_teacher2_share(),
                        'teacher3_id' => $product_info->get_teacher3_id(),
                        'teacher3_share' => $product_info->get_teacher3_share(),
                        'banner_url' => $product_info->get_banner_file(),
                        'catalogue_url' => $product_info->get_catalogue_file(),
                        'price' => $product_info->get_price(),
                        'status' => ProductStatus::from_string($product_info->get_status()),
                        'demo_items' => $product_info->get_demo_items(),
                        'is_on_sale' => $product_info->get_is_on_sale(),
                        'interviewer_ids' => $product_info->get_interviewer_ids(),
                        'requires_crm' => $product_info->get_requires_crm(),
                    ]);
                } else {
                    $product = Product::forge($product_info)->save();
                }
                return ResponseFactory::json(['success' => true, 'message' => 'با موفقیت انجام شد']);
            });
        }catch (\Exception $exception)
        {
            capture_exception($exception);
            return ResponseFactory::json([
                'success' => false,
                'message' => $exception->getMessage(),
                'message_en' => $exception->getMessage()
            ],500);
        }
    }

    public function productItemsEditor(Request $request, string $slug)
    {
        $product = Product::with('items')->whereSlug($slug)->first();
        if (!$product) {
            throw CouldNotFindProduct::withSlug($slug);
        }

        return ResponseFactory::view('app.product.editor.course', compact('product'));

    }

    public function addChapter(Request $request, $slug)
    {
        $product = Product::whereSlug($slug)->first();

        $orderValue = $product->items->max('order') + 1;


        if($request->request->get('type') == ProductItemType::ASSESSMENT()->get_value() and
            ProductItem::where('product_id', $product->id)->whereIn('type', [ProductItemType::ASSESSMENT(), ProductItemType::CONTEST()])->first()){
            return ResponseFactory::json(['success' => false, 'status_code' => 403, 'message' => "سرفصل آزمون پایانی وجود دارد"], 403);
        }

        $title = $request->request->get('title');
        $type = $request->request->get('type') ? ProductItemType::from_value($request->request->get('type')) : ProductItemType::CHAPTER();
        /*if($request->request->get('type') == ProductItemType::HEADING())
            $type = ProductItemType::HEADING();*/

        if(mb_strlen($title) < 5)
            return ResponseFactory::json(['success' => false, 'status_code' => 403, 'message' => "عنوان وارد شده کوتاه است"], 403);

        if(!in_array($type,[ProductItemType::CHAPTER(),ProductItemType::HEADING(), ProductItemType::ASSESSMENT(), ProductItemType::CONTEST()]))
            return ResponseFactory::json(['success' => false, 'status_code' => 403, 'message' => "نوع بخش وارد شده نامعتبر است"], 403);

        $params = [
            'type' => $type,
            'title' => $title,
            'order' => $orderValue,
            'created_by' => AuthService::user()->ID,
            'description' => $request->request->get('description'),
            'is_wrapper' => 1,
        ];
        $product_item = $product->items()->create($params);
        if ($product_item) {
            $this->addDefaultItemsIfItIsAssessment($request, $product, $product_item,$type);
            return ResponseFactory::json(['success' => true, 'status_code' => 200, 'message' => "با موفقیت ایجاد گردید"]);
        }
        return ResponseFactory::json(['success' => false, 'status_code' => 400, 'message' => "خطایی در ایجاد بخش اتفاق افتاده است"], 500);

    }

    public function updateOrders(Request $request)
    {
        $product_id = $request->request->get('product_id');
        $product = Product::find($product_id);

        $items_orders = $request->request->get('items');
        $item_id = $request->request->get('item_id');
        $new_chapter_id = $request->request->get('new_chapter_id');
        if (!intval($product_id) || empty($items_orders)) {
            return ResponseFactory::json(['success' => false, 'status' => 422, 'message' => 'اطلاعات محصول و جایگاه آنها معتبر نمی باشد'], 422);
        }
        foreach ($items_orders as $position => $product_item_id) {
            ProductItem::query()->where('product_id', $product_id)->where('id', $product_item_id)->update(['order' => intval($position) + 1]);
        }
        if($item_id && $new_chapter_id)
        {
            ProductItem::find($item_id)->update(['parent_id' => $new_chapter_id]);
        }
        return ResponseFactory::json(['success' => true, 'message' => 'اطلاعات با موفقیت به روز رسانی شد']);

    }

    public function addItem(Request $request):Response
    {
        $product = Product::find($request->request->get('course_id'));

        if (!$product)
            return ResponseFactory::json(['success' => false, 'message' => 'محصول مورد نظر معتبر نمی باشد'], 422);


        $chapter = ProductItem::find($request->request->get('chapter_id'));
        if(in_array($chapter->type, [ProductItemType::CONTEST(), ProductItemType::ASSESSMENT()])){
            $nextItemOrder = ProductItem::where('parent_id', $chapter->id)->count();
            if($nextItemOrder > 0){
                $nextItemOrder += 1;
            }
            $product_item = new ProductItem([
                'type' => ProductItemType::from_string($request->request->get('type')),
                'title' => $request->request->get('title'),
                'created_by' => AuthService::user()->ID,
                'parent_id' => intval($chapter->id),
                'order' =>$nextItemOrder,
            ]);
        }else{
            $product_item = new ProductItem([
                'type' => ProductItemType::from_string($request->request->get('type')),
                'title' => $request->request->get('title'),
                'created_by' => AuthService::user()->ID,
                'parent_id'  => intval($request->request->get('chapter_id'))
            ]);
        }

        $product->items()->save($product_item);
        Enrollment::updateMainItemsCount($product);

        return ResponseFactory::json([
            'success' => true,
            'status' => 200,
            'message' => 'با موفقیت اضافه شد',
            'data' => [
                'id' => $product_item->id,
                'title' => $product_item->title,
                'description' => $product_item->description,
                'type' => $product_item->type->key()
            ]]);
    }

    public function remove(Request $request, $id):Response
    {
        try {

            $product = Product::find($id);
            if(!$product)
                throw CouldNotFindProduct::withId($id);


            $product->remove();
            return ResponseFactory::json(['success' => true, 'message' => 'محصول مورد نظر با موفقیت حذف شد']);
        }
        catch (\Exception $exception){
            capture_exception($exception);
            return ResponseFactory::json(['success' => false, 'message' => 'در حال حاضر امکان حذف کردن محصول وجود ندارد']);
        }

    }

    private function addDefaultItemsIfItIsAssessment(Request $request, Product $product,ProductItem $chapter,$type)
    {
        $certificationItems = [
            0 => [
                'type' => ProductItemType::INTRO()->key(),
                'title' => 'معرفی',
            ],
            1 => [
                'type' => ProductItemType::QUIZ()->key(),
                'title' => 'آزمون سطح ساده',
            ],
            2 => [
                'type' => ProductItemType::QUIZ()->key(),
                'title' => 'آزمون سطح متوسط',
            ],
            3 => [
                'type' => ProductItemType::QUIZ()->key(),
                'title' => 'آزمون سطح سخت',
            ],
            4 => [
                'type' => ProductItemType::QUIZ()->key(),
                'title' => 'آزمون سطح چالشی',
            ],
            5 => [
                'type' => ProductItemType::KATA()->key(),
                'title' => 'کاتا سطح چالشی',
            ],
            6 => [
                'type' => ProductItemType::INTERVIEW()->key(),
                'title' => 'مصاحبه',
            ],
        ];

        if(in_array($type,[ProductItemType::ASSESSMENT(), ProductItemType::CONTEST()])) {
            $request->request->add(['course_id' => $product->id]);
            foreach ($certificationItems as $order => $item){
                if($item['type'] == 'quiz'){
                    if(in_array($item['type'] . $order, $request->request->get('certificationItems'))){
                        $request->request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                }else{
                    if(in_array($item['type'], $request->request->get('certificationItems'))){
                        $request->request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                }
            }
        }
    }
}
