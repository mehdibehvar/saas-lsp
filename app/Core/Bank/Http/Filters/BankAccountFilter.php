<?php

namespace App\Core\Bank\Http\Filters;

use App\Core\Bank\Entities\BankAccount;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class BankAccountFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = BankAccount::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->search($searchKey);

        return $this;
    }

    public function byUserId(int $id): static
    {
        $this->query->where('user_id', $id);
        return $this;
    }
}
