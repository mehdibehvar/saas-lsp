<?php

namespace App\Modules\HR\Shared\DTOs;

use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeDTO
{
    private string $fullName;
    private ?string $mobile = null;
    private ?string $gender = null;
    private ?string $address = null;
    private ?int $teamId = null;
    private ?int $positionId = null;
    private ?array $otherPositions = null;
    private ?string $contractType = null;
    private ?int $supervisorEmployeeId = null;
    private ?string $description = null;
    private int $salary = 0;
    private ?string $status = null;
    private ?Carbon $startsAt = null;
    private ?Carbon $endsAt = null;

    private ?string $uniqueId = null;

    public static function fromRequest(Request $request): self
    {
        $self = new self();
        $self->fullName = $request->get('full_name') ?? '';
        $self->mobile = $request->get('mobile');
        $self->gender = $request->get('gender');
        $self->address = $request->get('address');
        $self->teamId = !empty($request->get('team_id')) ? $request->get('team_id') : null;
        $self->positionId = $request->get('position_id');
        $self->otherPositions = $request->get('other_positions') ?? [];
        $self->contractType = $request->get('contract_type') ?? EmployeeContractType::Freelancing->value;
        $self->supervisorEmployeeId = $request->get('supervisor');
        $self->description = $request->get('description');
        $self->salary = $request->get('salary') ?? 0;
        $self->status = $request->get('status') ?? EmployeeStatus::Hired->value;
        $self->startsAt = Carbon::parse($request->get('starts_at'));
        $self->endsAt = $request->has('ends_at') ? Carbon::parse($request->get('ends_at')) : null;
        $self->uniqueId = $request->get('unique_id');

        return $self;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): self
    {
        $this->fullName = $fullName;

        return $this;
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

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(string $gender): self
    {
        $this->gender = $gender;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getTeamId(): ?int
    {
        return $this->teamId;
    }

    public function setTeamId(?int $teamId = null): self
    {
        $this->teamId = $teamId;

        return $this;
    }

    public function getPositionId(): ?int
    {
        return $this->positionId;
    }

    public function setPositionId(int $positionId): self
    {
        $this->positionId = $positionId;

        return $this;
    }

    public function getOtherPositions(): ?array
    {
        return $this->otherPositions;
    }

    public function setOtherPositions(array $otherPositions): self
    {
        $this->otherPositions = $otherPositions;

        return $this;
    }

    public function getContractType(): ?string
    {
        return $this->contractType;
    }

    public function setContractType(string $contractType): self
    {
        $this->contractType = $contractType;

        return $this;
    }

    public function getSupervisorEmployeeId(): ?int
    {
        return $this->supervisorEmployeeId;
    }

    public function setSupervisorEmployeeId(?int $supervisorEmployeeId = null): self
    {
        $this->supervisorEmployeeId = $supervisorEmployeeId;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description = null): self
    {
        $this->description = $description;

        return $this;
    }

    public function getSalary(): ?int
    {
        return $this->salary;
    }

    public function setSalary(int $salary): self
    {
        $this->salary = $salary;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getStartsAt(): ?Carbon
    {
        return $this->startsAt;
    }

    public function setStartsAt(?Carbon $startsAt = null): self
    {
        $this->startsAt = $startsAt;

        return $this;
    }

    public function getEndsAt(): ?Carbon
    {
        return $this->endsAt;
    }

    public function setEndsAt(?Carbon $endsAt = null): self
    {
        $this->endsAt = $endsAt;

        return $this;
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }

    public function getInfo(): array
    {
        return [
            'mobile' => $this->getMobile(),
            'gender' => $this->getGender(),
            'address' => $this->getAddress(),
        ];
    }
}
