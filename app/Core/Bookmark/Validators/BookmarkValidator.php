<?php

namespace App\Core\Bookmark\Validators;

use App\Core\General\Contracts\EntityValidator;
use Exception;
use Illuminate\Support\Facades\DB;

class BookmarkValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'entity_type' => 'required|string',
            'entity_id' => 'required|numeric',
            'note' => 'nullable|string',
        ];
    }

    public function hasCustomError(): bool
    {
        $et = $this->get('entity_type');
        $entity = DB::table($et)->find($this->get('entity_id'));

        if (! $entity) {
            $this->setError('موجودیت مورد نظر یافت نشد!');

            return true;
        }

        return false;
    }
}
