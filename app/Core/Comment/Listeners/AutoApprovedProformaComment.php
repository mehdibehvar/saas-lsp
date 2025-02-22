<?php

namespace App\Core\Comment\Listeners;

use App\Core\Comment\DTOs\CommentDTO;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Services\CommentService;
use App\Modules\SalesFlow\Receivable\Events\ProformaCreated;

final class AutoApprovedProformaComment
{
    public function __construct(
        private readonly CommentService $commentService
    ) {
    }

    public function handle(ProformaCreated $event): void
    {
        if (! $this->isAutoApproved($event)) {
            return;
        }

        $dto = new CommentDTO(
            $event->user->email,
            $event->user->full_name,
            $event->proforma,
            trans(
                'receivable::messages.auto_approved_comment',
                ['date' => nice_date(now())]
            ),
            CommentStatus::Approved,
        );
        $dto->authorId = $event->user->id;
        $dto->ip = request()->ip();

        $this->commentService->create($dto);
    }

    private function isAutoApproved(ProformaCreated $event): bool
    {
        return $event->proforma->status->isPending()
            && setting('auto_approve_proforma', false);
    }
}
