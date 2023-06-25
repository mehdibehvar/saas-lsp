<?php

namespace App\Core\BPMS\Shared\DTOs;

use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\BPMS\Shared\Enums\TaskPriority;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Facades\ProductService;

class NewWorkflowLinkDTO
{
    private Product $product;
    private Workflow $workflow;
    private User $user;

    private int $creatorId;
    private int $priority;
    private ?int $ownerId;
    private string|array $description;
    private string $time2call;

    public static function fromRequest(array $data): self
    {
        $newWorkflowLinkDTO = new self();

        $newWorkflowLinkDTO->creatorId = $data['creator'] ?? User::SYSTEM_ID;
        $newWorkflowLinkDTO->priority = $data['priority'] ? TaskPriority::from($data['priority'])->value : TaskPriority::MEDIUM->value;
        $newWorkflowLinkDTO->product = ProductService::find($data['product_id']);
        $newWorkflowLinkDTO->workflow = Workflow::find($data['workflow']);
        $newWorkflowLinkDTO->user = UserService::findByMobileAndEmail($data['mobile'], $data['mobile']);
        $newWorkflowLinkDTO->ownerId = $data['owner_id'] ?? null;
        $newWorkflowLinkDTO->description = $data['description'];
        $newWorkflowLinkDTO->time2call = $data['time2call'];

        return $newWorkflowLinkDTO;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getWorkflow(): Workflow
    {
        return $this->workflow;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getCreatorId(): int
    {
        return $this->creatorId;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function getOwnerId(): ?int
    {
        return $this->ownerId;
    }

    public function getDescription(): string|array
    {
        return $this->description;
    }

    public function getTime2call(): string
    {
        return $this->time2call;
    }
}
