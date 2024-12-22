<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Payment\DTOs\PaymentAddCommentDTO;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Admin\PaymentAddCommentRequest;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Admin\PaymentTransformer;
use App\Modules\SalesFlow\Payment\Repositories\PaymentRepository;
use App\Modules\SalesFlow\Payment\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PaymentController extends BaseAdminAPIController
{
    public function __construct(PaymentRepository $repository, PaymentTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function addComment(int $id, PaymentAddCommentRequest $request): JsonResponse
    {
        $payment = $this->repository->findOrFail($id);

        $dto = new PaymentAddCommentDTO(
            Auth::user(),
            $payment,
            $request->comment,
            $request->ip()
        );
        $dto->uniqueId = $request->unique_id;

        (new PaymentService())->addComment($dto);

        return $this->response->success([], 'با موفقیت ذخیره شد.');
    }
}
