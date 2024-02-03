<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Schema;

class ColumnExistsInTable implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(private string $tableName)
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if(!Schema::hasTable($this->tableName)){
            return false;
        }
        if(!$value){
            return false;
        }

        $fields = is_string($value) ? explode(',', $value) : $value;
        $tableColumns = Schema::getColumnListing($this->tableName);

        return empty(array_diff($fields, $tableColumns));
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return sprintf("ستون های وارد شده برای جدول %s اشتباه است", $this->tableName);
    }
}
