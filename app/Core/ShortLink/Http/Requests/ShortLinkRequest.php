<?php

namespace App\Core\ShortLink\Http\Requests;

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ShortLinkRequest extends BaseRequest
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
            'domain_id' => 'required|numeric',
            'title' => 'nullable|string|max:150',
            'budget' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'domain_id.required' => 'وارد کردن دامنه الزامی است.'
        ];
    }
}
