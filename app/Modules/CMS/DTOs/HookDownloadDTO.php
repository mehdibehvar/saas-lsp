<?php

namespace App\Modules\CMS\DTOs;

use Illuminate\Http\Request;

class HookDownloadDTO
{
    private ?string $mobile = null;
    private ?string $email = null;
    private ?string $fullName = null;
    private bool $isNewUser;
    private string $page;
    private ?int $hookId = null;
    private ?int $userId = null;

    public static function fromRequest(Request $request): self
    {
        $self = new self();

        $self->mobile = $request->get('mobile');
        $self->email = $request->get('email');
        $self->fullName = $request->get('full_name');
        $self->isNewUser = true === $request->get('new_user');
        $self->page = $request->get('page');

        return $self;
    }

    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    public function setMobile(?string $mobile): self
    {
        $this->mobile = $mobile;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): self
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function isNewUser(): bool
    {
        return $this->isNewUser;
    }

    public function setIsNewUser(bool $isNewUser): self
    {
        $this->isNewUser = $isNewUser;

        return $this;
    }

    public function getPage(): string
    {
        return $this->page;
    }

    public function setPage(string $page): self
    {
        $this->page = $page;

        return $this;
    }

    public function setHookId(int $hookId): self
    {
        $this->hookId = $hookId;

        return $this;
    }

    public function getHookId(): ?int
    {
        return $this->hookId;
    }

    public function setUserId(int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

}
