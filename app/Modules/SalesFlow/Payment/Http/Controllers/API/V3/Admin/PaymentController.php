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
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends BaseAdminAPIController
{
    public function __construct(PaymentRepository $repository, PaymentTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function update(int $id, PaymentUpdateRequest $request): JsonResponse
    {
        $actor = Auth::user();
        DB::beginTransaction();
        try {
            $payment = $this->repository->findOrFail($id);
            if($request->get('status')) {
                $payment = resolve(PaymentService::class)
                    ->updateToPaid($payment, $actor);
            }

            if ($request->comment) {
                $dto = new CommentDTO(
                    $actor->email ?? 'manual.approved@lsp.com',
                    $actor->full_name,
                    $payment,
                    $request->comment,
                    CommentStatus::Approved,
                );
                $dto->authorId = $actor->id;
                $dto->ip = $request->ip();

                $commentService = resolve(CommentService::class);
                $comment = $commentService->create($dto);

                if ($request->unique_id) {
                    $commentService->addMedia($comment, $request->unique_id);
                }
            }
            DB::commit();
        } catch (ProformaException $exception) {
            DB::rollBack();

            return $this->response->failed($exception->getMessage());
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            return $this->response->failed('مشکلی رخ داده است، لطفا با تیم پشتیبانی تماس بگیرید.');
        }

        return $this->response->success([], 'با موفقیت ذخیره شد.');
    }
}
