<?php

namespace Modules\LMS\Http\Controllers\Product;

use App\Core\User\Facades\UserService;
use App\Services\Access\AccessService;
use App\Services\Darbaan\DarbaanService;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\Ip;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\DTOs\ProductScreenDTO;
use Modules\LMS\Entities\Enrollment\ChapterEnrollment;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Entities\UserItem\UserItem;
use Modules\LMS\Exceptions\Business\EnrollmentApplicationException;
use Modules\LMS\Exceptions\Business\ProductApplicationException;
use Modules\LMS\Services\EnrollmentWizard;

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
        $darbaan = new DarbaanService();

        try {
            $data = $this->checkVideoScreenConditions($slug, $request->getClientIp(), $productItem);
            $darbaan->verify($user->id, $productItem->id);
            $productItemId = is_null($productItem->equal_to) ? $productItem->id : $productItem->equal_to;
            $userItem = UserItem::findByItemAndUser($user->id, $productItemId);
            $userTokenForFileUpload = generateStorageJWTToken($user->id);

            if ($user->can('manage_options')) {
                $wizard = EnrollmentWizard::fromUserAndProduct($user->id, $data['product']);
            } else {
                $wizard = EnrollmentWizard::fromEnrollment($data['enrollment']);
            }

            $chapters = $wizard->getChaptersWithLogs();
            $stats = $wizard->getStats();

            $productScreenDTO = ProductScreenDTO::fromController([
                'user' => $user,
                'product' => $data['product'],
                'productItem' => $productItem,
                'chapters' => $chapters,
                'stats' => $stats,
                'userItem' => $userItem,
                'userToken' => $userTokenForFileUpload,
                'enrollment' => $data['enrollment'],
                'isIndexProduct' => $isIndexProduct,
            ]);

            return WebResponse::appView("app.product.screen.course.index", compact('productScreenDTO'));
        } catch (\Exception $exception) {
            return WebResponse::appView('app.errors.access', ['errorMessage' => $exception->getMessage()]);
        }
    }

    private function showKataItem(Request $request, ProductItem $productItem)
    {
        /** @var Question $kata */
        $kata = Question::query()->where('product_item_id', $productItem->id)->first();
        if ($request->get('start') && is_null($kata->answerForUser(UserService::user()))) {
            $kata->answer(UserService::user())->save();
        }
        $answer = $kata->answerForUser(UserService::userId());
        return WebResponse::appView('app.assessment.kata.screen', compact('productItem', 'kata', 'answer'));
    }

    private function checkVideoScreenConditions(string $slug, string $clientIp, ProductItem $productItem = null): array
    {
        $user = UserService::user();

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

        if (!$enrollment && !AccessService::isAdmin()) {
            if (ChapterEnrollment::exists($user->id, $productItem->parent_id)) {
                WebResponse::redirect("/app/chapter/$productItem->parent_id/item/$productItem->id");
            }
            throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
        }

        if ($enrollment && !$product->isAvailableForEnrollment($enrollment)) {
            throw ProductApplicationException::couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem();
        }

        if ($productItem) {
            UserItem::visited($user, $productItem, Ip::fromString($clientIp));
        }

        return [
            'product' => $product,
            'enrollment' => $enrollment,
        ];
    }
}
