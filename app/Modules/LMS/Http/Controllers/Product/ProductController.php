<?php

namespace Modules\LMS\Http\Controllers\Product;

use App\Core\User\Facades\UserService;
use App\Services\Darbaan\DarbaanService;
use App\Services\Jwt\Jwt;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\Ip;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Entities\Enrollment\ChapterEnrollment;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Entities\UserItem\UserItem;
use Modules\LMS\Exceptions\Business\EnrollmentApplicationException;
use Modules\LMS\Exceptions\Business\ProductApplicationException;
use Modules\LMS\Exceptions\Business\ProductItemApplicationException;

class ProductController extends Controller
{
    public function showProduct(Request $request, string $slug, ProductItem $productItem = null)
    {
        if (is_null($productItem)) {
            return $this->showVideoItem($request, $slug, $productItem);
        }

        return $this->showVideoItem($request, $slug, $productItem);
    }

    private function showVideoItem(Request $request, string $slug, ProductItem $productItem = null)
    {
        $isIndexProduct = is_null($productItem);
        $user = UserService::user();
        try {

            /** @var Product $product */
            $product = Product::query()->with(['items' => function ($query) {
                $query->whereNotNull('published_at');
            }])->where('slug', $slug)->first();

            if (!$product) {
                throw ProductApplicationException::couldNotFindProductItem();
            }
            if (!$product->hasNonChapterPublishedItems()) {
                throw ProductApplicationException::couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem();
            }

            $enrollment = Enrollment::findByUserAndProduct($user->id, $product->id);

            if (is_null($productItem)) {
                $productItem = $product->first_item()->id;
            }

            if (!$enrollment && !isAdministrator()) {
                if (ChapterEnrollment::exists($user->id, $productItem->parent_id)) {
                    WebResponse::redirect("/app/chapter/$productItem->parent_id/item/$productItem->id");
                }
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            if ($enrollment && !$product->isAvailableForEnrollment($enrollment)) {
                throw ProductApplicationException::couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem();
            }

            $darbaan = new DarbaanService();
            $darbaan->verify($user->id, $productItem->id);

            if ($productItem) {
                UserItem::visited($user, $productItem, Ip::fromString($request->getClientIp()));
            }
            $productItemId = is_null($productItem->equal_to) ? $productItem->id : $productItem->equal_to;
            $userItem = UserItem::findByItemAndUser($user->id, $productItemId);
            // generate user token for upload files
            $userToken = generateStorageJWTToken($user->id);
            # all chapters and items for listing
            if ($user->can('manage_options')) {
                $wizard = EnrollmentWizard::fromUserAndProduct($user->id, $product);
            } else {
                $wizard = EnrollmentWizard::fromEnrollment($enrollment);
            }
            $chapters = $wizard->getChaptersWithLogs();
            $stats = $wizard->getStats();
            return ResponseFactory::view("app.product.screen.course.index", compact('user', 'product', 'chapters', 'stats', 'productItem', 'userItem', 'userToken', 'enrollment', 'isIndexProduct'));
        } catch (CouldNotAccessProductItem $exception) {
            return ResponseFactory::view('app.errors.access', ['errorMessage' => $exception->getMessage()]);
        }
    }

    private function showKataItem(Request $request, ProductItem $productItem)
    {
        /** @var Question $kata */
        $kata = Question::query()->where('product_item_id', $productItem->id)->first();
        if ($request->get('start') && is_null($kata->answerForUser(current_user()))) {
            $kata->answer(current_user())->save();
        }
        $answer = $kata->answerForUser(current_user());
        return ResponseFactory::view('app.assessment.kata.screen', compact('productItem', 'kata', 'answer'));
    }
}
