<?php

namespace Modules\LMS\Http\Controllers\Front;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    /**
     * @throws \Exception
     */
    public function showProduct(Request $request, string $slug, $item_id = null): Response
    {
        //FIXME fetch first product item and make decision based on that
        if(is_null($item_id))
            return $this->showVideoItem($request, $slug, $item_id);

        $productItem = ProductItem::find($item_id);

        //  if($productItem->type->is(ProductItemType::KATA()))
        //      return  $this->showKataItem($request,$productItem);

        return $this->showVideoItem($request, $slug, $item_id);
    }

    private function showVideoItem(Request $request, string $slug, $item_id):Response
    {
// return ResponseFactory::view('app.errors.mm');
        // if(isAdministrator()){
        //     return ResponseFactory::view('app.errors.mm');
        // }
        $is_product_index = is_null($item_id) ? true : false;
        $user = AuthService::user();
        try {
            // fetch product with product items
            /** @var Product $product */
            $product = Product::query()->with(['items' => function ($query) {
                $query->whereNotNull('published_at');
            }])->where('slug', $slug)->first();
            if (!$product) throw CouldNotFindProduct::withSlug($slug);
            if (!$product->hasNonChapterPublishedItems()) throw CouldNotAccessProductItem::causeOfProductDoesNotHaveAnyItem();
            /** @var Enrollment $enrollment */
            $enrollment = Enrollment::findByUserAndProduct($user->ID, $product->id);
            # set default item to first item
            if (is_null($item_id)) $item_id = $product->first_item()->id;
            $product_item = ProductItem::findWithAllData($item_id);
            if (!$enrollment && !isAdministrator()) {
                if (ChapterEnrollment::exists($user->ID, $product_item->parent_id)) {
                    wp_redirect(site_url("/app/chapter/$product_item->parent_id/item/$item_id"));
                    die();
                }
                throw CouldNotAccessProductItem::causeOfNoEnrollment();
            }
            if($enrollment && !$product->isAvailableForEnrollment($enrollment))
            {
                throw CouldNotAccessProductItem::causeOfProductDoesNotHaveAnyItem();
            }
            $darbaan = new DarbaanService();
            $darbaan->verify($user->ID, $item_id);
            if ($product_item) UserItem::visited(User::find($user->ID), $product_item, Ip::fromString($request->getClientIp()));
            $product_item_id = is_null($product_item->equal_to) ? $product_item->id : $product_item->equal_to;
            $user_item = UserItem::findByItemAndUser($user->ID, $product_item_id);
            // generate user token for upload files
            $user_token = UserToken::generate($user->ID);
            # all chapters and items for listing
            if ($user->can('manage_options')) {
                $wizard = EnrollmentWizard::fromUserAndProduct($user->ID, $product);
            } else {
                $wizard = EnrollmentWizard::fromEnrollment($enrollment);
            }
            $chapters = $wizard->getChaptersWithLogs();
            $stats = $wizard->getStats();
            return ResponseFactory::view("app.product.screen.course.index", compact('user', 'product', 'chapters', 'stats', 'product_item', 'user_item', 'user_token', 'enrollment', 'item_id', 'is_product_index'));
        } catch (CouldNotAccessProductItem $exception) {
            return ResponseFactory::view('app.errors.access', ['errorMessage' => $exception->getMessage()]);
        }
    }

    private function showKataItem(Request $request,ProductItem $productItem):Response
    {
        /** @var Question $kata */
        $kata = Question::query()->where('product_item_id',$productItem->id)->first();
        if($request->get('start') && is_null($kata->answerForUser(current_user())))
        {
            $kata->answer(current_user())->save();
        }
        $answer = $kata->answerForUser(current_user());
        return  ResponseFactory::view('app.assessment.kata.screen',compact('productItem','kata','answer'));
    }
}
