<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Admin;

use App\Core\Comment\DTOs\CommentDTO;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Services\CommentService;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Admin\PaymentUpdateRequest;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Admin\PaymentTransformer;
use App\Modules\SalesFlow\Payment\Repositories\PaymentRepository;
use App\Modules\SalesFlow\Payment\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends BaseAdminAPIController
{
    public function __construct(PaymentRepository $repository, PaymentTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function update(int $id, PaymentUpdateRequest $request): JsonResponse
    {
        $creator = Auth::user();
        DB::beginTransaction();
        try {
            $payment = $this->repository->findOrFail($id);

            $payment = resolve(PaymentService::class)->update($payment, (bool) $request->status);

            if ($request->comment) {
                $dto = new CommentDTO(
                    $creator->email,
                    $creator->full_name,
                    $payment,
                    $request->comment,
                    CommentStatus::Approved,
                );
                $dto->authorId = $creator->id;
                $dto->ip = $request->ip();

                $commentService = resolve(CommentService::class);
                $comment = $commentService->create($dto);

                if ($request->unique_id) {
                    $commentService->addMedia($comment, $request->unique_id);
                }
            }
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }

        return $this->response->success([], 'با موفقیت ذخیره شد.');
    }
}
