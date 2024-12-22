<?php

namespace App\Modules\SalesFlow\Payment\Services;

use App\Core\Comment\DTOs\CommentDTO;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Services\CommentService;
use App\Modules\SalesFlow\Payment\DTOs\PaymentAddCommentDTO;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function addComment(PaymentAddCommentDTO $DTO)
    {
        DB::beginTransaction();
        try {
            $dto = new CommentDTO(
                $DTO->currentUser->email,
                $DTO->currentUser->full_name,
                $DTO->payment->getMorphClass(),
                $DTO->payment->id,
                $DTO->comment,
                CommentStatus::Approved,
            );
            $dto->authorId = $DTO->currentUser->id;
            $commentService = resolve(CommentService::class);

            $comment = $commentService->create(
                $dto
            );

            if ($DTO->uniqueId){
                $commentService->addMedia($comment, $DTO->uniqueId);
            }

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }

        return $comment;
    }
}