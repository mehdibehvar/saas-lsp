<?php

namespace Core\WpImporter\Validations;

use Core\Contracts\EntityValidator;

class SiteValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'site_url' => 'required|url',
            'api_key' => 'required|string',
        ];
    }
}
