<?php

namespace App\Core\ShortLink\Validator;

use App\Core\General\Contracts\EntityValidator;
use App\Core\ShortLink\Entities\ShortLink;
use Illuminate\Validation\Rule;

class ShortLinkValidator extends EntityValidator
{
    public function rules(): array
    {
        /* @var ShortLink $shortLink */
        $shortLink = request()->route('shortLink');

        return [
            'url' => 'required|url|max:2048',
            'alias' => [
                'nullable',
                'max:32',
                Rule::unique('core_shortlinks', 'alias')
                    ->ignore($shortLink?->id)
                    ->where(function ($query) {
                        return $query->where('alias', $this->get('alias'))
                            ->where('domain_id', $this->get('domain'));
                    })
            ],
            'domain' => 'nullable|numeric'
        ];
    }
}
