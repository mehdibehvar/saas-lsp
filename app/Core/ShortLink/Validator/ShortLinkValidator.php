<?php

namespace App\Core\ShortLink\Validator;

use App\Core\General\Contracts\EntityValidator;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use Illuminate\Validation\Rule;

class ShortLinkValidator extends EntityValidator
{
    public function rules(): array
    {
        /** @var ShortLink $shortLink */
        $shortLink = request()->route('shortLink');

        return [
            'url' => 'required|url|max:2048',
            'source' => 'nullable|string|in:' . implode(',', array_column(ShortLinkSource::cases(), 'value')),
            'slug' => [
                'nullable',
                'max:32',
                Rule::unique('core_shortlinks', 'slug')
                    ->ignore($shortLink?->id)
                    ->where(function ($query) {
                        return $query->where('slug', $this->get('slug'))
                            ->where('domain_id', $this->get('domain'));
                    })
            ],
            'domain_id' => 'nullable|numeric'
        ];
    }

    protected function attributes(): array
    {
        return [
            'url' => 'آدرس'
        ];
    }
}
